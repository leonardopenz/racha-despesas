import { fileURLToPath, URL } from 'node:url'

import { defineConfig, loadEnv } from 'vite'
import vue from '@vitejs/plugin-vue'
import vueDevTools from 'vite-plugin-vue-devtools'

// https://vite.dev/config/
export default defineConfig(({ mode }) => {
  // Portas diferentes do padrão vão no .env.local: docs/tecnica/arquitetura.md.
  const env = loadEnv(mode, fileURLToPath(new URL('./', import.meta.url)), '')
  const backend = env.BACKEND_URL || 'http://localhost:8000'

  return {
    plugins: [vue(), vueDevTools()],
    resolve: {
      alias: {
        '@': fileURLToPath(new URL('./src', import.meta.url)),
      },
    },
    server: {
      port: Number(env.FRONTEND_PORTA || 5173),
      strictPort: true,
      proxy: {
        '/api': backend,
        '/sanctum': backend,
        '/login': backend,
        '/logout': backend,
        '/register': backend,
      },
    },
  }
})
