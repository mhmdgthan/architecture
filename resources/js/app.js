import './bootstrap';
import './home';
import './header';
import './modal';
import './carousel';

import AOS from 'aos';

document.addEventListener('DOMContentLoaded', () => {
    AOS.init();
});

import.meta.glob([
  '../images/**',
]);