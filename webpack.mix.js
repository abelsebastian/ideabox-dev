const mix = require('laravel-mix');
const tailwindcss = require('tailwindcss');
const cssNesting = require('postcss-nesting');

/*
 |--------------------------------------------------------------------------
 | Mix Asset Management
 |--------------------------------------------------------------------------
 |
 | Mix provides a clean, fluent API for defining some Webpack build steps
 | for your Laravel applications. By default, we are compiling the CSS
 | file for the application as well as bundling up all the JS files.
 |
 */

mix.js('resources/js/app.js', 'public/js')
    .js('resources/js/home.js', 'public/js')
    .sass('resources/scss/app.scss', 'public/css')
    .sass('resources/scss/print.scss', 'public/css')
    .options({
        postCss: [
            require('postcss-import'),
            cssNesting(),
            tailwindcss('./tailwind.config.js')
        ],
    })
    .browserSync('localhost:9000')
    .version()
;
