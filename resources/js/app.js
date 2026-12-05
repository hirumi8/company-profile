import { Collapse } from 'bootstrap';
import './slideshow';

const navigation = document.getElementById('main-navigation');

navigation?.addEventListener('click', (event) => {
    if (event.target.closest('a') && navigation.classList.contains('show')) {
        Collapse.getOrCreateInstance(navigation, { toggle: false }).hide();
    }
});
