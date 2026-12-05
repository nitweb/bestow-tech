import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
                'resources/css/admin.css',
                'resources/js/admin.js',
                'resources/css/frontend.css',
                'resources/js/frontend/core.js',
                'resources/js/frontend/pages/account.js',
                'resources/js/frontend/pages/home.js',
                'resources/js/frontend/pages/listing.js',
                'resources/js/frontend/pages/misc.js',
                'resources/js/frontend/pages/pc-builder.js',
                'resources/js/frontend/pages/policy.js',
                'resources/js/frontend/pages/preview.js',
                'resources/js/frontend/pages/product.js',
                'resources/js/frontend/pages/register.js',
                'resources/js/frontend/pages/service.js',
                'resources/js/frontend/pages/shop.js',
                'resources/js/frontend/components/countdown.js',
                'resources/js/frontend/components/share.js',
            ],
            refresh: true,
        }),
        tailwindcss(),
    ],
});
