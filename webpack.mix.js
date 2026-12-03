const mix = require('laravel-mix');

/*
 |--------------------------------------------------------------------------
 | Mix Asset Management
 |--------------------------------------------------------------------------
 |
 | Compiles JavaScript (with Bootstrap JS) and SCSS (with Bootstrap CSS)
 | into the public directory.
 |
 */

mix.setPublicPath('public')
    .js('resources/js/app.js', 'js')
    .sass('resources/sass/app.scss', 'css')
    .options({ fileLoaderDirs: { fonts: 'fonts' } });
