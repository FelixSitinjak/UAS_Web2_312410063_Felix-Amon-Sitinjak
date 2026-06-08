import { defineConfig } from 'vite'
import vue from '@vitejs/plugin-vue'

export default defineConfig({
  plugins: [vue()],
  server: {
    port: 3000,
    proxy: {
      '/backend': {
        target: 'http://localhost/Sistem%20Manajemen%20Inventaris%20Barang',
        changeOrigin: true,
        rewrite: (path) => path
      }
    }
  }
})
