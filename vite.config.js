import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
                'resources/css/musperin-user.css',
                'resources/js/musperin-user.js',
                'resources/css/musperin-user-home.css',
                'resources/js/musperin-user-home.js',
                'resources/css/musperin-user-activity.css',
                'resources/js/musperin-user-activity.js',
                'resources/css/musperin-user-collection.css',
                'resources/js/musperin-user-collection.js',
                'resources/css/musperin-user-collection-detail.css',
                'resources/js/musperin-user-collection-detail.js',
                'resources/css/musperin-user-news.css',
                'resources/css/musperin-user-news-detail.css',
                'resources/js/musperin-user-news-detail.js',
                'resources/css/musperin-user-profile.css',
                'resources/js/musperin-user-profile.js',
                'resources/css/musperin-admin.css',
                'resources/js/musperin-admin.js',
            ],
            refresh: true,
        }),
        tailwindcss(),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
