const percent = (part, total) => (total ? Math.round((part / total) * 100) : 0);

const time = (value) =>
  new Date(value.replace(' ', 'T')).toLocaleString('id-ID', { day: 'numeric', month: 'short', hour: '2-digit', minute: '2-digit' });

export default function Dashboard({ data }) {
  const done = percent(data.filled, data.total);
  const left = [...data.sections].sort((a, b) => b.total - b.filled - (a.total - a.filled))[0];

  return (
    <div className="dash">
      <p className="dash-takeaway">
        {done === 100 ? 'Semua isi sudah diganti dari teks contoh.' : `${done}% isi sudah diganti. Paling banyak tersisa: ${left.title}.`}
      </p>

      <div className="dash-tiles">
        <div className="dash-tile">
          <span className="dash-label">Blok diisi</span>
          <strong>{data.filled}<small> / {data.total}</small></strong>
          <span className="dash-split"><span style={{ '--w': `${done}%` }} /></span>
        </div>
        <div className="dash-tile">
          <span className="dash-label">Bagian lengkap</span>
          <strong>{data.sections.filter((s) => s.filled === s.total).length}<small> / {data.sections.length}</small></strong>
        </div>
        <div className="dash-tile">
          <span className="dash-label">Perubahan terakhir</span>
          <strong className="dash-small">{data.recent[0] ? time(data.recent[0].created_at) : 'belum ada'}</strong>
        </div>
      </div>

      <section className="dash-card">
        <h2>Per bagian</h2>
        <ul className="dash-bars">
          {data.sections.map((s, i) => (
            <li key={s.key} title={`${s.title}: ${s.filled} dari ${s.total} blok diisi`}>
              <span>{s.title}</span>
              <span className="dash-bar"><span style={{ '--w': `${percent(s.filled, s.total)}%`, '--i': i }} /></span>
              <span className="dash-value">{s.filled}/{s.total}</span>
            </li>
          ))}
        </ul>
        <p><a href="/isi">Ubah isi website</a></p>
      </section>

      <section className="dash-card">
        <h2>Perubahan terakhir</h2>
        {data.recent.length ? (
          <ol className="dash-recent">
            {data.recent.map((r, i) => (
              <li key={i}>
                <span>{r.summary}</span>
                <span className="dash-meta">{r.name ?? 'sistem'} · {time(r.created_at)}</span>
              </li>
            ))}
          </ol>
        ) : (
          <p>Belum ada perubahan.</p>
        )}
      </section>
    </div>
  );
}
