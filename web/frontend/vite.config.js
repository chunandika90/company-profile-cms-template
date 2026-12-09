import { defineConfig } from 'vite';
import react from '@vitejs/plugin-react';

// Hasil build masuk ke cms/assets/build dan ikut di-commit, jadi hosting tidak perlu Node.
// PHP membaca .vite/manifest.json untuk nama file (cms_vite() di cms/index.php).
const DEV_PORT = 5173;

export default defineConfig({
  plugins: [react()],
  base: './',
  build: {
    outDir: '../cms/assets/build',
    emptyOutDir: true,
    manifest: true,
    rolldownOptions: { input: 'src/main.jsx' },
  },
  server: {
    port: DEV_PORT,
    strictPort: true,
    origin: `http://localhost:${DEV_PORT}`,
    cors: { origin: /^http:\/\/(localhost|127\.0\.0\.1):8081$/ },
  },
});
