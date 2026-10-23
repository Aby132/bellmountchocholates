// Bell Mount Chocolates - Zero-G Interactions

document.addEventListener('DOMContentLoaded', () => {
    // initCustomCursor(); // Removed as per user request
    initParallax();
    initScrollAnimations();
});

// Custom Cursor Removed


// Parallax Effect on Mouse Move
function initParallax() {
    const heroSection = document.querySelector('.hero');
    const parallaxElements = document.querySelectorAll('[data-parallax]');

    if (!heroSection) return;

    heroSection.addEventListener('mousemove', (e) => {
        const x = (window.innerWidth - e.pageX * 2) / 100;
        const y = (window.innerHeight - e.pageY * 2) / 100;

        parallaxElements.forEach(el => {
            const speed = el.getAttribute('data-parallax');
            const xPos = x * speed * 20; // Multiplier for effect strength
            const yPos = y * speed * 20;

            el.style.transform = `translate(${xPos}px, ${yPos}px)`;
        });
    });
}

// Scroll Triggered Animations
function initScrollAnimations() {
    const observerOptions = {
        threshold: 0.1,
        rootMargin: "0px 0px -50px 0px"
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('in-view');
                observer.unobserve(entry.target); // Only animate once
            }
        });
    }, observerOptions);

    // Elements to animate
    const elementsToAnimate = document.querySelectorAll('.product-card, .section-title, .about__text, .contact__form');

    elementsToAnimate.forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(30px)';
        el.style.transition = 'opacity 0.8s ease-out, transform 0.8s ease-out';
        observer.observe(el);
    });

    // Add class for CSS to trigger
    document.addEventListener('scroll', () => {
        const scrolled = window.scrollY;
        elementsToAnimate.forEach(el => {
            if (el.classList.contains('in-view')) {
                el.style.opacity = '1';
                el.style.transform = 'translateY(0)';
            }
        });
    });
}
