
document.addEventListener('DOMContentLoaded', () => {

    // 1. Scroll Reveal Animations
    const revealElements = document.querySelectorAll(
        '.reveal, .reveal-left, .reveal-scale'
    );

    if ('IntersectionObserver' in window) {

        const revealObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('active');
                    revealObserver.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.15,
            rootMargin: '0px 0px -50px 0px'
        });

        revealElements.forEach(element => {
            revealObserver.observe(element);
        });

    } else {
        revealElements.forEach(element => {
            element.classList.add('active');
        });
    }

    // 2. Global Light / Dark Theme System
    const themeToggle = document.getElementById('theme-toggle');

    function applyTheme(theme) {

        document.documentElement.setAttribute('data-theme', theme);

        localStorage.setItem('theme', theme);

        if (themeToggle) {
            themeToggle.textContent =
                theme === 'dark' ? '☀️ Light Mode' : '🌙 Dark Mode';
        }
    }

    // Load previously saved theme
    const savedTheme = localStorage.getItem('theme') || 'light';

    applyTheme(savedTheme);

    // Toggle theme on every page that has the button
    if (themeToggle) {

        themeToggle.addEventListener('click', () => {

            const currentTheme =
                document.documentElement.getAttribute('data-theme');

            const newTheme =
                currentTheme === 'dark' ? 'light' : 'dark';

            applyTheme(newTheme);

        });

    }

    // 3. Smooth Scrolling
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {

        anchor.addEventListener('click', function (event) {

            event.preventDefault();

            const target = document.querySelector(
                this.getAttribute('href')
            );

            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    // 4. Navbar Scroll Effect
    const navbar = document.querySelector('.navbar');

    if (navbar) {

        window.addEventListener('scroll', () => {

            navbar.style.boxShadow =
                window.scrollY > 50 ? 'var(--shadow-md)' : 'none';

        });

    }

});
