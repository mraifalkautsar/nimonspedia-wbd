import { defineConfig } from 'vite'
import react from '@vitejs/plugin-react'
import tailwindcss from '@tailwindcss/vite'

export default defineConfig({
    base: '/app/',
    plugins: [react(),tailwindcss()],
    build: {
        outDir: 'dist',
        emptyOutDir: true
    },
    server: {
        port: 5173,
        host: '0.0.0.0',
        watch: {
            usePolling: true,
            interval: 100
        },
        hmr: {
            host: 'localhost',
            port: 5173,
            protocol: 'ws'
        }
    }
})
