import { defineConfig } from 'vite';
import react from '@vitejs/plugin-react';

// PHP backend runs on :8000 during development (see README)
const PHP = 'http://localhost:8000';

export default defineConfig({
  plugins: [react()],
  server: {
    port: 5173,
    proxy: {
      '/api': PHP,
      '/media': PHP,
      '/admin': PHP,
    },
  },
  build: {
    outDir: 'dist',
    assetsInlineLimit: 0,
    rollupOptions: {
      output: {
        manualChunks: { vendor: ['react', 'react-dom'], motion: ['framer-motion'] },
      },
    },
  },
});
