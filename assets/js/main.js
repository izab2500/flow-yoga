
const menuToggle = document.querySelector('.menu-toggle');
const primaryNavigation = document.querySelector('.primary-navigation');

if (menuToggle && primaryNavigation) {
    menuToggle.addEventListener('click', () => {
        const isExpanded = menuToggle.getAttribute('aria-expanded') === 'true';

        menuToggle.setAttribute('aria-expanded', String(!isExpanded));
        primaryNavigation.classList.toggle('is-open');

        const screenReaderText = menuToggle.querySelector('.screen-reader-text');

        if (screenReaderText) {
            screenReaderText.textContent = isExpanded ? 'Open menu' : 'Close menu';
        }
    });
}
