import './bootstrap';
// resources/js/app.js
import './alpine-data.js'; // Pastikan file ini berisi fungsi data()

// Kemudian, impor AlpineJS
import Alpine from 'alpinejs';

window.Alpine = Alpine;
Alpine.start();
