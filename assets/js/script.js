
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

    const themeTranslations = {
        en: {
            dark: '🌙 Dark Mode',
            light: '☀️ Light Mode'
        },
        or: {
            dark: '🌙 Haala Dukkanaa',
            light: '☀️ Haala Ifaa'
        },
        am: {
            dark: '🌙 ጨለማ ሁኔታ',
            light: '☀️ ብርሃን ሁኔታ'
        },
        ti: {
            dark: '🌙 ጸልማት ሁነታ',
            light: '☀️ ብርሃን ሁነታ'
        }
    };

    function updateThemeButton(theme) {
        if (!themeToggle) return;

        // First use translations provided by PHP
        const darkText = themeToggle.dataset.darkText;
        const lightText = themeToggle.dataset.lightText;

        if (darkText && lightText) {
            themeToggle.textContent =
                theme === 'dark' ? lightText : darkText;
            return;
        }

        // Fallback for pages without PHP data attributes
        const language = document.documentElement.lang;
        const translations = themeTranslations[language] || themeTranslations.en;

        themeToggle.textContent =
            theme === 'dark'
                ? translations.light
                : translations.dark;
    }

    function applyTheme(theme) {
        document.documentElement.setAttribute('data-theme', theme);
        localStorage.setItem('theme', theme);
        updateThemeButton(theme);
    }

    // Load saved theme
    const savedTheme = localStorage.getItem('theme') || 'light';
    applyTheme(savedTheme);

    // Toggle theme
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
