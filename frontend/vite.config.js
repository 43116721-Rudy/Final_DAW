import { defineConfig } from 'vite';
import react from '@vitejs/plugin-react';
import path from 'node:path';

export default defineConfig({
  plugins: [react()],
  base: process.env.VITE_BASE_PATH || '/Final_DAW/',
  build: {
    outDir: path.resolve(__dirname, '..'),
    emptyOutDir: false,
    assetsDir: 'assets',
  },
  server: {
    port: 5173,
    strictPort: true,
  },
});
