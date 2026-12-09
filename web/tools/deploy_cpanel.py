"""Deploy website + CMS ke cPanel lewat UAPI/API2, tanpa SSH dan tanpa Node di server.

Pemakaian (dari folder web/):
  python3 tools/deploy_cpanel.py              upload ulang kode; config dan database di server tidak disentuh
  python3 tools/deploy_cpanel.py --install    pemasangan pertama: juga config server, migrasi dan admin
  python3 tools/deploy_cpanel.py --dry-run    hanya membuat paket zip dan menampilkan isinya

Kredensial dibaca dari ../.deploy-secrets (lihat .deploy-secrets.example) dan tidak pernah dicetak.
Struktur di server ($CPANEL_HOME):
  $APP_DIR/shared, $APP_DIR/database, $APP_DIR/tools   kode bersama, di luar docroot
  $SITE_DIR                                            docroot website
  $CMS_DIR                                             docroot CMS
"""
import json
import os
import secrets
import sys
import tempfile
import time
import urllib.error
import urllib.parse
import urllib.request
import uuid
import zipfile

WEB = os.path.abspath(os.path.join(os.path.dirname(__file__), ".."))
SECRETS = os.path.join(WEB, "..", ".deploy-secrets")
REQUIRED = ["CPANEL_HOST", "CPANEL_USER", "CPANEL_TOKEN", "CPANEL_HOME", "APP_DIR", "SITE_DIR", "CMS_DIR",
            "SITE_URL", "CMS_URL", "DB_NAME", "DB_USER", "DB_PASS", "ADMIN_EMAIL"]
SKIP_NAMES = {"router.php", ".DS_Store", "config.php"}  # config.php lokal tidak pernah ikut
INSTALL = "--install" in sys.argv
DRY_RUN = "--dry-run" in sys.argv


def load_secrets():
    if not os.path.exists(SECRETS):
        sys.exit("File .deploy-secrets belum ada. Salin .deploy-secrets.example lalu isi.")
    data = dict(l.strip().split("=", 1) for l in open(SECRETS) if "=" in l and not l.startswith("#"))
    missing = [k for k in REQUIRED if not data.get(k)]
    if missing:
        sys.exit("Isi dulu di .deploy-secrets: " + ", ".join(missing))
    # Nilai yang dibuat sekali lalu disimpan, supaya deploy berikutnya memakai yang sama.
    for key, make in (("APP_SECRET", lambda: secrets.token_hex(32)), ("ADMIN_PASS", lambda: secrets.token_urlsafe(14))):
        data.setdefault(key, make())
    with open(SECRETS, "w") as f:
        f.write("".join(f"{k}={v}\n" for k, v in data.items()))
    os.chmod(SECRETS, 0o600)
    return data


def call(s, path, data=None, headers=None, timeout=120):
    auth = {"Authorization": f"cpanel {s['CPANEL_USER']}:{s['CPANEL_TOKEN']}"}
    req = urllib.request.Request(f"https://{s['CPANEL_HOST']}:2083{path}", data=data, headers={**auth, **(headers or {})})
    with urllib.request.urlopen(req, timeout=timeout) as r:
        return json.load(r)


def api2(s, module, func, **params):
    q = {"cpanel_jsonapi_user": s["CPANEL_USER"], "cpanel_jsonapi_apiversion": "2",
         "cpanel_jsonapi_module": module, "cpanel_jsonapi_func": func, **params}
    return call(s, "/json-api/cpanel", data=urllib.parse.urlencode(q).encode())


def upload(s, local_path, remote_dir):
    boundary = uuid.uuid4().hex
    parts = [f'--{boundary}\r\nContent-Disposition: form-data; name="{k}"\r\n\r\n{v}\r\n'.encode()
             for k, v in (("dir", remote_dir), ("overwrite", "1"))]
    with open(local_path, "rb") as f:
        parts.append(f'--{boundary}\r\nContent-Disposition: form-data; name="file-1"; filename="{os.path.basename(local_path)}"\r\n'
                     f"Content-Type: application/octet-stream\r\n\r\n".encode() + f.read() + b"\r\n")
    parts.append(f"--{boundary}--\r\n".encode())
    return call(s, "/execute/Fileman/upload_files", data=b"".join(parts),
                headers={"Content-Type": f"multipart/form-data; boundary={boundary}"}, timeout=600)


def zput(z, name, data, mode=0o644):
    # Izin file harus ikut di zip; tanpa ini cPanel mengekstrak sebagai 0600 dan web server tidak bisa membaca.
    # Waktu sekarang: asset() memakai filemtime untuk ?v=, jadi cache browser ikut berganti.
    info = zipfile.ZipInfo(name, date_time=time.localtime()[:6])
    info.compress_type = zipfile.ZIP_DEFLATED
    info.external_attr = (0o100000 | mode) << 16
    z.writestr(info, data)


def add_tree(z, src, dest):
    for dirpath, _, files in os.walk(src):
        for name in files:
            if name in SKIP_NAMES:
                continue
            full = os.path.join(dirpath, name)
            with open(full, "rb") as f:
                zput(z, os.path.join(dest, os.path.relpath(full, src)), f.read())


def php_str(v):
    return "'" + v.replace("\\", "\\\\").replace("'", "\\'") + "'"


def build(zpath, s, token, installer):
    app = s["APP_DIR"]
    shared_path = f"<?php return {php_str(s['CPANEL_HOME'] + '/' + app + '/shared')};\n"
    with zipfile.ZipFile(zpath, "w", zipfile.ZIP_DEFLATED) as z:
        add_tree(z, os.path.join(WEB, "shared"), f"{app}/shared")
        add_tree(z, os.path.join(WEB, "database", "migrations"), f"{app}/database/migrations")
        with open(os.path.join(WEB, "tools", "migrate.php"), "rb") as f:
            zput(z, f"{app}/tools/migrate.php", f.read())
        add_tree(z, os.path.join(WEB, "website"), s["SITE_DIR"])
        add_tree(z, os.path.join(WEB, "cms"), s["CMS_DIR"])
        zput(z, f"{s['SITE_DIR']}/shared-path.php", shared_path)
        zput(z, f"{s['CMS_DIR']}/shared-path.php", shared_path)
        if INSTALL:
            config = f"""<?php
define('APP_ENV', 'production');
define('DB_HOST', 'localhost');
define('DB_NAME', {php_str(s['DB_NAME'])});
define('DB_USER', {php_str(s['DB_USER'])});
define('DB_PASS', {php_str(s['DB_PASS'])});
define('SITE_URL', {php_str(s['SITE_URL'])});
define('CMS_URL', {php_str(s['CMS_URL'])});
define('APP_SECRET', {php_str(s['APP_SECRET'])});
define('SITE_NOINDEX', {'true' if s.get('SITE_NOINDEX', '1') == '1' else 'false'});
"""
            zput(z, f"{app}/shared/config.php", config, 0o600)
            with open(os.path.join(WEB, "tools", "install_server.php")) as f:
                zput(z, f"{s['CMS_DIR']}/{installer}", f.read().replace("__TOKEN__", token), 0o600)


def main():
    s = load_secrets()
    token = secrets.token_hex(24)
    installer = f"_install_{secrets.token_hex(8)}.php"
    zpath = os.path.join(tempfile.mkdtemp(prefix="cpdeploy"), "cp-deploy.zip")
    build(zpath, s, token, installer)
    print(f"Paket: {os.path.getsize(zpath) / 1e6:.2f} MB")
    if DRY_RUN:
        with zipfile.ZipFile(zpath) as z:
            for info in z.infolist():
                print(f"  {(info.external_attr >> 16) & 0o777:o}  {info.filename}")
        print(f"Tidak diunggah (--dry-run). Paket: {zpath}")
        return

    home = s["CPANEL_HOME"]
    r = upload(s, zpath, home)
    if not r.get("status"):
        sys.exit(f"Upload gagal: {r.get('errors')}")
    r = api2(s, "Fileman", "fileop", op="extract", sourcefiles=f"{home}/cp-deploy.zip", destfiles=home, doubledecode="0")
    error = (r.get("cpanelresult") or {}).get("error")
    print("Ekstrak:", error or "ok")
    api2(s, "Fileman", "fileop", op="unlink", sourcefiles=f"{home}/cp-deploy.zip", doubledecode="0")
    os.remove(zpath)
    if error or not INSTALL:
        return

    body = urllib.parse.urlencode({"token": token, "admin_name": "Admin", "admin_email": s["ADMIN_EMAIL"],
                                   "admin_password": s["ADMIN_PASS"]}).encode()
    try:
        with urllib.request.urlopen(urllib.request.Request(f"{s['CMS_URL'].rstrip('/')}/{installer}", data=body), timeout=600) as resp:
            result = json.load(resp)
    except urllib.error.HTTPError as e:
        result = {"http": e.code, "body": e.read().decode()[:500]}
    finally:
        api2(s, "Fileman", "fileop", op="unlink", sourcefiles=f"{home}/{s['CMS_DIR']}/{installer}", doubledecode="0")
    print("Installer:", json.dumps(result, ensure_ascii=False))
    print("Password admin tersimpan di .deploy-secrets (ADMIN_PASS).")


if __name__ == "__main__":
    main()
