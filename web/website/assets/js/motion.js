// Gerak di beranda: logo 3D WebGL dan panel layanan yang terhubung ke kantor garis isometrik.
// Tanpa library. Tanpa JavaScript semua isi tetap terbaca; dengan prefers-reduced-motion tidak ada gerak otomatis.
(() => {
  const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;

  const createProgram = (gl, vertex, fragment) => {
    const program = gl.createProgram();
    [[gl.VERTEX_SHADER, vertex], [gl.FRAGMENT_SHADER, fragment]].forEach(([type, source]) => {
      const shader = gl.createShader(type);
      gl.shaderSource(shader, source);
      gl.compileShader(shader);
      gl.attachShader(program, shader);
    });
    gl.linkProgram(program);
    if (!gl.getProgramParameter(program, gl.LINK_STATUS)) return null;
    gl.useProgram(program);
    return program;
  };

  const fitCanvas = (gl) => {
    const ratio = Math.min(devicePixelRatio || 1, 2);
    const width = Math.round(gl.canvas.clientWidth * ratio);
    const height = Math.round(gl.canvas.clientHeight * ratio);
    if (gl.canvas.width !== width || gl.canvas.height !== height) {
      gl.canvas.width = width;
      gl.canvas.height = height;
    }
    gl.viewport(0, 0, width, height);
  };

  // Memanggil draw tiap frame hanya selama elemennya terlihat.
  const loop = (element, draw) => {
    let frame = 0;
    const tick = (t) => { draw(t / 1000); frame = requestAnimationFrame(tick); };
    new IntersectionObserver(([entry]) => {
      cancelAnimationFrame(frame);
      if (entry.isIntersecting) frame = requestAnimationFrame(tick);
    }).observe(element);
  };

  // Matriks 4x4 kolom-mayor
  const multiply = (a, b) => {
    const out = new Float32Array(16);
    for (let c = 0; c < 4; c++) for (let r = 0; r < 4; r++) for (let k = 0; k < 4; k++) out[c * 4 + r] += a[k * 4 + r] * b[c * 4 + k];
    return out;
  };
  const translate = (x, y, z) => new Float32Array([1, 0, 0, 0, 0, 1, 0, 0, 0, 0, 1, 0, x, y, z, 1]);
  const rotateX = (a) => new Float32Array([1, 0, 0, 0, 0, Math.cos(a), Math.sin(a), 0, 0, -Math.sin(a), Math.cos(a), 0, 0, 0, 0, 1]);
  const rotateY = (a) => new Float32Array([Math.cos(a), 0, -Math.sin(a), 0, 0, 1, 0, 0, Math.sin(a), 0, Math.cos(a), 0, 0, 0, 0, 1]);

  // ---------- Logo 3D ----------
  // Gambar logo (latar transparan) digambar berlapis ke belakang, lapisan belakang lebih gelap,
  // sehingga logo tampak seperti balok tebal yang dipotong mengikuti bentuknya.
  const logo = document.querySelector('[data-logo3d]');
  const logoGl = logo && logo.getContext('webgl', { antialias: true, premultipliedAlpha: true });
  if (logoGl && logo.dataset.src) {
    const gl = logoGl;
    const program = createProgram(gl, `
      attribute vec2 position;
      uniform mat4 model; uniform mat4 projection;
      varying vec2 uv;
      void main() {
        uv = vec2(position.x * 0.5 + 0.5, 0.5 - position.y * 0.5);
        gl_Position = projection * model * vec4(position * 1.45, 0.0, 1.0);
      }`, `
      precision mediump float;
      uniform sampler2D image; uniform float shade;
      varying vec2 uv;
      void main() {
        vec4 c = texture2D(image, uv);
        if (c.a < 0.5) discard;
        gl_FragColor = vec4(c.rgb / c.a * shade, 1.0);
      }`);
    const picture = new Image(512, 512);
    picture.src = logo.dataset.src;
    if (program) picture.decode().then(() => {
      gl.bindBuffer(gl.ARRAY_BUFFER, gl.createBuffer());
      gl.bufferData(gl.ARRAY_BUFFER, new Float32Array([-1, -1, 1, -1, -1, 1, -1, 1, 1, -1, 1, 1]), gl.STATIC_DRAW);
      const position = gl.getAttribLocation(program, 'position');
      gl.enableVertexAttribArray(position);
      gl.vertexAttribPointer(position, 2, gl.FLOAT, false, 0, 0);

      gl.bindTexture(gl.TEXTURE_2D, gl.createTexture());
      gl.pixelStorei(gl.UNPACK_PREMULTIPLY_ALPHA_WEBGL, true);
      gl.texImage2D(gl.TEXTURE_2D, 0, gl.RGBA, gl.RGBA, gl.UNSIGNED_BYTE, picture);
      gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_MIN_FILTER, gl.LINEAR);
      [gl.TEXTURE_WRAP_S, gl.TEXTURE_WRAP_T].forEach((p) => gl.texParameteri(gl.TEXTURE_2D, p, gl.CLAMP_TO_EDGE));
      const uniform = Object.fromEntries(['model', 'projection', 'shade'].map((n) => [n, gl.getUniformLocation(program, n)]));

      const focal = 1 / Math.tan((32 * Math.PI) / 360);
      const projection = multiply(new Float32Array([focal, 0, 0, 0, 0, focal, 0, 0, 0, 0, -1.002, -1, 0, 0, -0.2, 0]), translate(0, 0, -7));
      const speed = reduce ? 0 : ({ pelan: 1, sedang: 2, diam: 0 })[logo.dataset.speed] ?? 1;
      const pointer = { x: 0, y: 0 }, eased = { x: 0, y: 0 };
      if (logo.dataset.follow === '1' && !reduce) {
        const host = logo.parentElement;
        host.addEventListener('pointermove', (e) => {
          if (e.pointerType !== 'mouse') return;
          const box = host.getBoundingClientRect();
          pointer.x = ((e.clientX - box.left) / box.width) * 2 - 1;
          pointer.y = ((e.clientY - box.top) / box.height) * 2 - 1;
        });
        host.addEventListener('pointerleave', () => { pointer.x = 0; pointer.y = 0; });
      }

      const LAYERS = 20, DEPTH = 0.34;
      gl.enable(gl.DEPTH_TEST);
      logo.parentElement.classList.add('is-live');
      loop(logo, (seconds) => {
        const t = seconds * speed;
        eased.x += (pointer.x - eased.x) * 0.06;
        eased.y += (pointer.y - eased.y) * 0.06;
        fitCanvas(gl);
        gl.clearColor(0, 0, 0, 0);
        gl.clear(gl.COLOR_BUFFER_BIT | gl.DEPTH_BUFFER_BIT);
        gl.uniformMatrix4fv(uniform.projection, false, projection);
        const group = multiply(translate(0, Math.sin(t * 0.8) * 0.06, 0),
          multiply(rotateX(-0.12 + Math.sin(t * 0.3) * 0.05 + eased.y * 0.35), rotateY(-0.42 + Math.sin(t * 0.4) * 0.3 + eased.x * 0.6)));
        for (let i = LAYERS; i >= 0; i--) {
          gl.uniformMatrix4fv(uniform.model, false, multiply(group, translate(0, 0, (-i / LAYERS) * DEPTH)));
          gl.uniform1f(uniform.shade, i === 0 ? 1 : 0.42 + 0.2 * (1 - i / LAYERS));
          gl.drawArrays(gl.TRIANGLES, 0, 6);
        }
      });
    });
  }

  // ---------- Panel layanan + kantor ----------
  // Membuka panel menyalakan ruangnya dan mengangkat atap; mengklik ruang membuka panelnya.
  const panels = document.querySelector('[data-panels]');
  if (panels) {
    const items = [...panels.children];
    const office = document.querySelector('[data-office]');
    const rooms = office ? [...office.querySelectorAll('.office-room')] : [];
    const open = (item) => {
      items.forEach((other) => {
        other.classList.toggle('is-open', other === item);
        other.querySelector('button').setAttribute('aria-expanded', String(other === item));
      });
      const index = items.indexOf(item);
      rooms.forEach((room, i) => room.classList.toggle('is-on', i === index));
      office?.classList.toggle('is-open', index < rooms.length);
    };
    panels.classList.add('is-live');
    items.forEach((item) => {
      item.querySelector('button').addEventListener('click', () => open(item));
      item.addEventListener('pointerenter', (e) => { if (e.pointerType === 'mouse') open(item); });
      if (reduce) return;
      item.addEventListener('pointermove', (e) => {
        if (e.pointerType !== 'mouse') return;
        const box = item.getBoundingClientRect();
        item.style.transform = `rotateY(${((e.clientX - box.left) / box.width - 0.5) * 8}deg) rotateX(${-((e.clientY - box.top) / box.height - 0.5) * 6}deg)`;
      });
      item.addEventListener('pointerleave', () => { item.style.transform = ''; });
    });
    if (office) {
      office.classList.add('is-live');
      rooms.forEach((room, i) => room.addEventListener('click', () => open(items[i])));
      if (!reduce) {
        const svg = office.querySelector('svg');
        office.addEventListener('pointermove', (e) => {
          if (e.pointerType !== 'mouse') return;
          const box = office.getBoundingClientRect();
          svg.style.transform = `rotateY(${((e.clientX - box.left) / box.width - 0.5) * 16}deg) rotateX(${-((e.clientY - box.top) / box.height - 0.5) * 12}deg)`;
        });
        office.addEventListener('pointerleave', () => { svg.style.transform = ''; });
      }
    }
    open(items[0]);
  }
})();
