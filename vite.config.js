import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/css/sakura-animation.css',
                'resources/js/app.js',
                'resources/js/sakura-bloom.js',
                'resources/js/music.js',
            ],
            refresh: true,
        }),
    ],
});