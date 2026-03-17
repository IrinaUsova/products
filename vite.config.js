import {defineConfig} from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/sass/app.scss',
                'resources/sass/categories.scss',
                'resources/sass/products.scss',
                'resources/sass/product.scss',
                'resources/sass/register.scss',

                'resources/js/app.js',
                'resources/js/categories.js',
                'resources/js/product.js',
                'resources/js/products.js',
            ],
            refresh: true,
        }),
    ],
});
