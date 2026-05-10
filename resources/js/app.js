import './bootstrap';

import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';
import * as lucide from 'lucide';

window.Alpine = Alpine;
Alpine.plugin(collapse);
Alpine.start();

// Expose globally so it can be re-called after dynamic content
window.lucide = lucide;

// Initialize icons after DOM is fully loaded
document.addEventListener('DOMContentLoaded', () => {
    lucide.createIcons();
});
