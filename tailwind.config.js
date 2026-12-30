import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    // Panel açık temada olduğu için giriş ve profil sayfaları da açık temada kalır
    darkMode: 'class',

    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './vendor/laravel/jetstream/**/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    plugins: [forms],
};
