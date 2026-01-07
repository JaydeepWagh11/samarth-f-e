// Mobile Navigation Toggle
const hamburger = document.getElementById('hamburger');
const navMenu = document.getElementById('navMenu');

if (hamburger && navMenu) {
    hamburger.addEventListener('click', () => {
        navMenu.classList.toggle('active');
        hamburger.classList.toggle('active');
    });

    document.querySelectorAll('.nav-link').forEach(link => {
        link.addEventListener('click', () => {
            navMenu.classList.remove('active');
            hamburger.classList.remove('active');
        });
    });
}

// Highlight active nav based on page
(function setActiveNav() {
    const current = (window.location.pathname.split('/').pop() || 'index.html').toLowerCase();
    document.querySelectorAll('.nav-link').forEach(link => {
        const href = (link.getAttribute('href') || '').toLowerCase();
        if (href === current) {
            link.classList.add('active');
        } else {
            link.classList.remove('active');
        }
    });
})();

// Smooth scrolling for in-page anchors (if any)
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        const targetId = this.getAttribute('href');
        const target = document.querySelector(targetId);
        if (target) {
            e.preventDefault();
            const offset = target.getBoundingClientRect().top + window.scrollY - 70;
            window.scrollTo({ top: offset, behavior: 'smooth' });
        }
    });
});

// Status alerts based on query params
(function showStatusAlerts() {
    const params = new URLSearchParams(window.location.search);
    const contactStatus = params.get('contact');
    const error = params.get('error');
    const registered = params.get('registered');
    const loginSuccess = params.get('login');
    const onLoginPage = !!document.getElementById('loginForm');
    const onRegisterPage = !!document.getElementById('registerForm');

    if (contactStatus) {
        const messages = {
            sent: 'Thank you! We received your message and will respond shortly.',
            missing: 'Please fill in required fields: name, email, and message.',
            invalid_email: 'Please enter a valid email address.',
            error: 'Sorry, something went wrong while sending your message.'
        };
        alert(messages[contactStatus] || messages.error);
    }

    if (registered && onLoginPage) {
        alert('Registration successful. Please sign in.');
    }

    if (onRegisterPage && error) {
        const registerErrors = {
            missing: 'Please fill in all fields.',
            invalid_email: 'Enter a valid email address.',
            nomatch: 'Passwords do not match.',
            weak: 'Password should be at least 6 characters.',
            exists: 'An account with that email already exists.',
            server: 'Server error. Please try again.'
        };
        alert(registerErrors[error] || registerErrors.server);
        }

    if (onLoginPage && error) {
        const loginErrors = {
            missing: 'Please enter both email and password.',
            invalid: 'Email or password is incorrect.',
            server: 'Server error. Please try again.'
        };
        alert(loginErrors[error] || loginErrors.server);
    }

    if (loginSuccess && !onLoginPage) {
        alert('Login successful.');
    }
})();

// Reveal animations on scroll (simple)
const revealElements = document.querySelectorAll('.service-card, .portfolio-item, .about-content, .contact-content, .stats-grid');
const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.style.opacity = '1';
            entry.target.style.transform = 'translateY(0)';
        }
    });
}, { threshold: 0.12, rootMargin: '0px 0px -50px 0px' });

revealElements.forEach(el => {
    el.style.opacity = '0';
    el.style.transform = 'translateY(24px)';
    el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
    observer.observe(el);
});
