import { createRoot } from 'react-dom/client';
import Dashboard from './Dashboard.jsx';
import './dashboard.css';

// Versi PHP di #dashboard tampil sampai data API siap, lalu diganti sekali dengan versi interaktif.
// Kalau API gagal, versi PHP tetap dipakai.
const el = document.getElementById('dashboard');
if (el) {
  fetch(el.dataset.api, { credentials: 'same-origin', headers: { Accept: 'application/json' } })
    .then((res) => {
      if (!res.ok) throw new Error(`kode ${res.status}`);
      return res.json();
    })
    .then((data) => createRoot(el).render(<Dashboard data={data} />))
    .catch((e) => console.error('Dasbor interaktif tidak bisa dimuat:', e));
}
