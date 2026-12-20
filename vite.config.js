import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { bunny } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                // css
                'resources/css/app.css',
                'resources/css/auth/login.css',
                'resources/css/home/about.css',
                'resources/css/home/contact.css',
                'resources/css/home/gallery.css',
                'resources/css/home/home.css',
                'resources/css/layouts/footer.css',
                'resources/css/layouts/navbar.css',
                'resources/css/order/order.css',
                'resources/css/layouts/footer.css',
                'resources/css/products/kamasan-products.css',
                'resources/css/tracking/tracking-product.css',
                'resources/css/layouts/sidebar-admin.css',

                // js
                'resources/js/app.js',
                'resources/js/admin/sidebar.js',
            ],
            refresh: true,
            fonts: [
                bunny('Instrument Sans', {
                    weights: [400, 500, 600],
                }),
            ],
        }),
        tailwindcss(),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});