import { resolve } from 'node:path'
import tailwindcss from '@tailwindcss/vite'
import { defineConfig } from 'vite'
import kirby from 'vite-plugin-kirby'

export default defineConfig(({ mode }) => ({
  root: 'src',
  base: mode === 'development' ? '/' : '/dist/',

  build: {
    outDir: resolve(process.cwd(), 'public/dist'),
    emptyOutDir: true,
    rollupOptions: {
      input: resolve(process.cwd(), 'src/index.js'),
    },
  },

  plugins: [
    kirby({
      watch: [
        '../site/(templates|snippets|controllers|models|layouts|blueprints)/**/*.php',
        '../site/blueprints/**/*.yml',
        '../data/storage/content/**/*',
      ],
    }),
    tailwindcss(),
  ],

  server: {
    host: '0.0.0.0',
    port: 5173,
    strictPort: true,
    origin: `${process.env.DDEV_PRIMARY_URL_WITHOUT_PORT}:5173`,
    cors: {
      origin: /https?:\/\/([A-Za-z0-9\-.]+)?(\.ddev\.site)(?::\d+)?$/,
    },
  },
}))
