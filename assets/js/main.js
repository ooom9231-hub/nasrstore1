// Shifaei Medical Store Main Scripts

document.addEventListener('DOMContentLoaded', () => {
    // Mobile Menu Toggle
    const mobileMenuBtn = document.querySelector('.mobile-menu-btn');
    const mobileNav = document.querySelector('.mobile-nav');

    if (mobileMenuBtn && mobileNav) {
        mobileMenuBtn.addEventListener('click', () => {
            mobileNav.classList.toggle('open');
        });

        // Toggle Password Visibility Logic
        document.querySelectorAll('.toggle-password').forEach(toggle => {
            toggle.addEventListener('click', function () {
                const input = this.previousElementSibling;
                if (input.type === 'password') {
                    input.type = 'text';
                    this.textContent = '🔒'; // إخفاء
                } else {
                    input.type = 'password';
                    this.textContent = '👁️'; // إظهار
                }
            });
        });

        // Close menu when clicking a link
        mobileNav.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => {
                mobileNav.classList.remove('open');
            });
        });
    }

    // Smooth Scroll
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            const targetId = this.getAttribute('href');
            if (targetId === '#login') return; // Handled by Modal logic
            if (targetId.startsWith('#products')) return; // Handled by Filter logic

            e.preventDefault();
            if (targetId === '#') return;

            const targetElement = document.querySelector(targetId);
            if (targetElement) {
                targetElement.scrollIntoView({
                    behavior: 'smooth'
                });
            }
        });
    });

    // Sticky Header Shadow on Scroll
    const header = document.querySelector('header');
    window.addEventListener('scroll', () => {
        if (window.scrollY > 10) {
            header.style.boxShadow = '0 4px 6px -1px rgba(0, 0, 0, 0.1)';
        } else {
            header.style.boxShadow = 'none';
            header.style.borderBottom = '1px solid var(--border-color)';
        }
    });

    // AUTH MODAL LOGIC
    const authModal = document.getElementById('auth-modal');
    const openLoginBtns = document.querySelectorAll('#open-login-btn, [href="#login"]');
    const closeModalBtn = document.getElementById('close-modal-btn');
    const tabBtns = document.querySelectorAll('.tab-btn');
    const authForms = document.querySelectorAll('.auth-form');
    const switchLinks = document.querySelectorAll('.auth-switch a');

    // Open Modal
    openLoginBtns.forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            authModal.classList.add('active');
            document.body.style.overflow = 'hidden'; // Prevent background scrolling
        });
    });

    // Close Modal
    function closeAuthModal() {
        authModal.classList.remove('active');
        document.body.style.overflow = '';
    }

    if (closeModalBtn) {
        closeModalBtn.addEventListener('click', closeAuthModal);
    }

    // Close on outside click
    if (authModal) {
        authModal.addEventListener('click', (e) => {
            if (e.target === authModal) {
                closeAuthModal();
            }
        });
    }

    // Tab Switching
    tabBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            const targetTab = btn.getAttribute('data-tab'); // 'login' or 'signup'

            // Update Buttons
            tabBtns.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');

            // Update Forms
            authForms.forEach(form => form.classList.remove('active'));
            const activeForm = targetTab === 'login' ? document.getElementById('login-form') : document.getElementById('signup-form');
            if (activeForm) activeForm.classList.add('active');
        });
    });

    // Switch Links (e.g. "Don't have an account? Sign Up")
    switchLinks.forEach(link => {
        link.addEventListener('click', (e) => {
            e.preventDefault();
            const target = link.getAttribute('data-target');

            // Find the tab button corresponding to this target and click it
            const targetTabBtn = document.querySelector(`.tab-btn[data-tab="${target}"]`);
            if (targetTabBtn) {
                targetTabBtn.click();
            }
        });
    });

    // Form Submissions
    const loginForm = document.getElementById('login-form');
    const signupForm = document.getElementById('signup-form');

    const handleAuthSubmit = async (e, action) => {
        e.preventDefault();
        const form = e.target;
        const formData = new FormData(form);
        formData.append('action', action);

        const submitBtn = form.querySelector('button[type="submit"]');
        const originalBtnText = submitBtn.innerText;
        submitBtn.disabled = true;
        submitBtn.innerText = 'جاري المعالجة...';

        try {
            const response = await fetch('auth.php', {
                method: 'POST',
                body: formData
            });
            const text = await response.text(); // قراءة خام أولاً للتأكد
            let result;
            try {
                result = JSON.parse(text);
            } catch (e) {
                console.error('Server response was not JSON:', text);
                alert('حدث خطأ في رد السيرفر، يرجى مراجعة الكونسول');
                return;
            }

            if (result.success) {
                alert(result.message);
                if (action === 'login') {
                    window.location.reload();
                } else {
                    const loginTabBtn = document.querySelector('.tab-btn[data-tab="login"]');
                    if (loginTabBtn) loginTabBtn.click();
                }
            } else {
                alert(result.message);
            }
        } catch (error) {
            console.error('Error:', error);
            alert('حدث خطأ في الاتصال بالسيرفر');
        } finally {
            submitBtn.disabled = false;
            submitBtn.innerText = originalBtnText;
        }
    };

    if (loginForm) {
        loginForm.addEventListener('submit', (e) => handleAuthSubmit(e, 'login'));
    }

    if (signupForm) {
        signupForm.addEventListener('submit', (e) => handleAuthSubmit(e, 'signup'));
    }

    // PRODUCT FILTERING LOGIC
    const filterLinks = document.querySelectorAll('.filter-link');
    const productCards = document.querySelectorAll('.product-card');

    filterLinks.forEach(link => {
        link.addEventListener('click', (e) => {
            e.preventDefault();
            const filter = link.getAttribute('data-filter');

            // Scroll to products
            const productsSection = document.querySelector('#products');
            if (productsSection) {
                productsSection.scrollIntoView({ behavior: 'smooth' });
            }

            // Filter logic
            productCards.forEach(card => {
                const category = card.getAttribute('data-category');
                if (filter === 'all' || category === filter) {
                    card.style.display = 'block';
                    // Optional: Add animation
                    card.style.animation = 'fadeIn 0.5s ease';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    });


    // ==========================================
    // ANIMATIONS & VISUAL EFFECTS
    // ==========================================

    // 1. Scroll Reveal Animation
    const observerOptions = {
        threshold: 0.15,
        rootMargin: "0px 0px -50px 0px"
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('active');
                observer.unobserve(entry.target);

                // Cleanup after animation to ensure hover effects remain snappy
                setTimeout(() => {
                    entry.target.classList.remove('reveal', 'active', 'delay-100', 'delay-200');
                    // Ensure transitions are reset
                    entry.target.style.transition = "";
                }, 1000);
            }
        });
    }, observerOptions);

    // Elements to animate - Targeting all elements with .reveal class
    const animatedElements = document.querySelectorAll('.reveal');

    animatedElements.forEach((el, index) => {
        el.classList.add('reveal');
        // Add staggered delays for grids
        if (el.classList.contains('product-card') || el.classList.contains('benefit-item') || el.classList.contains('review-card')) {
            const delay = (index % 3) * 100; // 0ms, 100ms, 200ms
            if (delay === 100) el.classList.add('delay-100');
            if (delay === 200) el.classList.add('delay-200');
        }
        observer.observe(el);
    });

    // 2. 3D Tilt Effect for Hero Image
    const heroSection = document.querySelector('.hero');
    const heroImage = document.querySelector('.hero-img-wrapper');

    if (heroSection && heroImage) {
        heroSection.addEventListener('mousemove', (e) => {
            const { offsetWidth: width, offsetHeight: height } = heroSection;
            const { clientX: x, clientY: y } = e;

            // Calculate rotation
            // Center is (width/2, height/2)
            // Range is -1 to 1
            const xVal = (x / width - 0.5) * 2;
            const yVal = (y / height - 0.5) * 2;

            // Max rotation deg
            const maxRot = 15;

            // Immediate update for responsiveness
            heroImage.style.transition = 'transform 0.1s ease-out';
            heroImage.style.transform = `perspective(1000px) rotateY(${xVal * maxRot}deg) rotateX(${-yVal * maxRot}deg) scale(1.02)`;
        });

        heroSection.addEventListener('mouseleave', () => {
            heroImage.style.transition = 'transform 0.5s ease-out';
            heroImage.style.transform = `perspective(1000px) rotateY(0deg) rotateX(0deg) scale(1)`;
        });
    }

    // 3. Floating Shapes Animation
    const shapes = document.querySelectorAll('.shape-blob');
    shapes.forEach((shape, index) => {
        shape.style.animation = `float ${4 + index}s ease-in-out infinite alternate`;
    });

    // 4. Button Ripple Effect
    const buttons = document.querySelectorAll('.btn, .btn-primary, .btn-sm, .secondary-btn, .btn-edit, .btn-delete, .tab-btn');
    buttons.forEach(btn => {
        btn.addEventListener('click', function (e) {
            const rect = this.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;

            const circle = document.createElement('span');
            circle.style.width = circle.style.height = `${Math.max(rect.width, rect.height) * 2}px`;
            circle.style.left = `${x}px`;
            circle.style.top = `${y}px`;
            circle.classList.add('ripple');

            // Allow multiple ripples by not removing immediately, but removing after anim
            const existingRipple = this.querySelector('.ripple');
            if (existingRipple) existingRipple.remove();

            this.appendChild(circle);

            setTimeout(() => circle.remove(), 600);
        });
    });

});
