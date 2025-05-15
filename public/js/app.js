window.addEventListener('scroll', e => {
    document.documentElement.style.setProperty('--scrollTop', `${this.scrollY}px`) // Update method
})
gsap.registerPlugin(ScrollTrigger, ScrollSmoother)
ScrollSmoother.create({
    wrapper: '.wrapper',
    content: '.content'
})


document.addEventListener('DOMContentLoaded', () => {
    const burger = document.getElementById('burger');
    const navMenu = document.getElementById('nav-menu');

    // Перемикач меню
    burger.addEventListener('click', (e) => {
        e.stopPropagation();
        burger.classList.toggle('active');
        navMenu.classList.toggle('active');
    });

    // Закриття при кліку поза меню
    document.addEventListener('click', (e) => {
        if (!navMenu.contains(e.target) {
            burger.classList.remove('active');
            navMenu.classList.remove('active');
        }
    });

    // Закриття при скролі
    window.addEventListener('scroll', () => {
        burger.classList.remove('active');
        navMenu.classList.remove('active');
    });
});
