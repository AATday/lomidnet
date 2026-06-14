// ==================== LOADER ====================
window.addEventListener('load', () => {
    const loader = document.querySelector('.loader');
    setTimeout(() => {
        if (loader) loader.classList.add('hide');
    }, 2000);
});

// ==================== SCROLL INDICATOR & NAVBAR ====================
window.addEventListener('scroll', () => {
    const winScroll = document.documentElement.scrollTop;
    const height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
    const scrolled = (winScroll / height) * 100;
    const progressBar = document.querySelector('.scroll-progress');
    if (progressBar) progressBar.style.width = scrolled + '%';
    
    const navbar = document.querySelector('.navbar');
    if (navbar) {
        if (window.scrollY > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    }
    
    const parallaxBg = document.querySelector('.parallax-bg');
    if (parallaxBg) {
        parallaxBg.style.transform = `translateY(${window.pageYOffset * 0.3}px)`;
    }
});

// ==================== SLIDER ====================
const slides = document.querySelectorAll('.slide');
const prevBtn = document.querySelector('.slider-prev');
const nextBtn = document.querySelector('.slider-next');
const dotsContainer = document.querySelector('.slider-dots');
let currentSlide = 0;
const slideCount = slides.length;

if (dotsContainer && slideCount > 0) {
    slides.forEach((_, index) => {
        const dot = document.createElement('div');
        dot.classList.add('dot');
        if (index === 0) dot.classList.add('active');
        dot.addEventListener('click', () => goToSlide(index));
        dotsContainer.appendChild(dot);
    });
}

const dots = document.querySelectorAll('.dot');

function goToSlide(index) {
    slides[currentSlide].classList.remove('active');
    if (dots.length) dots[currentSlide].classList.remove('active');
    currentSlide = (index + slideCount) % slideCount;
    slides[currentSlide].classList.add('active');
    if (dots.length) dots[currentSlide].classList.add('active');
}

if (nextBtn) nextBtn.addEventListener('click', () => goToSlide(currentSlide + 1));
if (prevBtn) prevBtn.addEventListener('click', () => goToSlide(currentSlide - 1));

let autoSlide = setInterval(() => goToSlide(currentSlide + 1), 6000);
const hero = document.querySelector('.hero');
if (hero) {
    hero.addEventListener('mouseenter', () => clearInterval(autoSlide));
    hero.addEventListener('mouseleave', () => {
        autoSlide = setInterval(() => goToSlide(currentSlide + 1), 6000);
    });
}

// ==================== SCROLL ANIMATIONS ====================
const observerOptions = { threshold: 0.1, rootMargin: '0px 0px -50px 0px' };
const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('visible');
        }
    });
}, observerOptions);

document.querySelectorAll('.service-card, .article-card, .gallery-item, .testimonial-card, .stat-card, .cta-wrapper').forEach(el => {
    observer.observe(el);
});

// ==================== بستن خودکار منو ====================
document.querySelectorAll('.nav-link').forEach(link => {
    link.addEventListener('click', () => {
        const navbarCollapse = document.querySelector('.navbar-collapse');
        const navbarToggler = document.querySelector('.navbar-toggler');
        if (navbarCollapse && navbarCollapse.classList.contains('show') && navbarToggler) {
            navbarToggler.click();
        }
    });
});

