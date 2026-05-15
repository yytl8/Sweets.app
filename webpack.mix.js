const mix = require('laravel-mix');

mix.sass('resources/sass/soft-design-system.scss', 'public/css')
   .postCss('resources/css/soft-design-system.css', 'public/css', [
    require('@tailwindcss/postcss'),
   ]);
