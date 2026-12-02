import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        tailwindcss(),
        laravel({
            input: [
                'resources/css/tailwind.css',
                'resources/js/musperin-user.js',
                'resources/js/musperin-user-home.js',
                'resources/js/musperin-user-activity.js',
                'resources/js/musperin-user-collection-detail.js',
                'resources/js/musperin-user-news-detail.js',
                'resources/js/musperin-user-profile.js',
                'resources/js/musperin-admin.js',
                'resources/js/musperin-admin-profile.js',
            ],
            refresh: true,
        }),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
