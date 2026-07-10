/**
 * PhotoBoxStudio - Main JavaScript File
 * Fitur: Animasi, Mobile Menu, Form Validation, dll
 */

// ========== WAIT UNTIL DOM IS READY ==========
document.addEventListener('DOMContentLoaded', function() {
    
    // ========== 1. SMOOTH SCROLL ==========
    const smoothScroll = function() {
        const links = document.querySelectorAll('a[href^="#"]');
        links.forEach(link => {
            link.addEventListener('click', function(e) {
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    e.preventDefault();
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    };
    smoothScroll();

    // ========== 2. MOBILE NAVIGATION TOGGLE ==========
    const createMobileNav = function() {
        const header = document.querySelector('header');
        const nav = document.querySelector('nav');
        
        if (window.innerWidth <= 768 && !document.querySelector('.menu-toggle')) {
            const toggleBtn = document.createElement('button');
            toggleBtn.innerHTML = '☰';
            toggleBtn.className = 'menu-toggle';
            toggleBtn.style.cssText = `
                background: #ff6b35;
                color: white;
                border: none;
                font-size: 24px;
                padding: 8px 16px;
                border-radius: 8px;
                cursor: pointer;
                display: block;
            `;
            
            const container = document.querySelector('header .container');
            if (container && !container.contains(toggleBtn)) {
                container.appendChild(toggleBtn);
            }
            
            if (nav) {
                nav.style.cssText = `
                    display: none;
                    width: 100%;
                    text-align: center;
                `;
            }
            
            toggleBtn.addEventListener('click', function() {
                if (nav) {
                    if (nav.style.display === 'none' || nav.style.display === '') {
                        nav.style.display = 'block';
                        toggleBtn.innerHTML = '✕';
                    } else {
                        nav.style.display = 'none';
                        toggleBtn.innerHTML = '☰';
                    }
                }
            });
        }
        
        if (window.innerWidth > 768) {
            const toggle = document.querySelector('.menu-toggle');
            if (toggle) toggle.remove();
            const nav = document.querySelector('nav');
            if (nav) nav.style.display = '';
        }
    };
    
    createMobileNav();
    window.addEventListener('resize', createMobileNav);

    // ========== 3. BACK TO TOP BUTTON ==========
    const createBackToTop = function() {
        if (document.querySelector('.back-to-top')) return;
        
        const btn = document.createElement('button');
        btn.innerHTML = '↑';
        btn.className = 'back-to-top';
        btn.style.cssText = `
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: linear-gradient(135deg, #ff6b35, #f39c12);
            color: white;
            border: none;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            font-size: 24px;
            cursor: pointer;
            display: none;
            z-index: 999;
            box-shadow: 0 5px 20px rgba(255,107,53,0.3);
            transition: all 0.3s ease;
        `;
        
        btn.addEventListener('mouseenter', () => {
            btn.style.transform = 'translateY(-3px)';
            btn.style.boxShadow = '0 8px 25px rgba(255,107,53,0.4)';
        });
        btn.addEventListener('mouseleave', () => {
            btn.style.transform = 'translateY(0)';
            btn.style.boxShadow = '0 5px 20px rgba(255,107,53,0.3)';
        });
        
        btn.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
        
        document.body.appendChild(btn);
        
        window.addEventListener('scroll', () => {
            if (window.scrollY > 300) {
                btn.style.display = 'block';
            } else {
                btn.style.display = 'none';
            }
        });
    };
    createBackToTop();

    // ========== 4. SCROLL REVEAL ANIMATION ==========
    const revealElements = function() {
        const reveals = document.querySelectorAll('.paket-card, .layanan-card, .portofolio-item, .section-title');
        
        reveals.forEach(el => {
            const windowHeight = window.innerHeight;
            const revealTop = el.getBoundingClientRect().top;
            const revealPoint = 150;
            
            if (revealTop < windowHeight - revealPoint) {
                el.style.opacity = '1';
                el.style.transform = 'translateY(0)';
            }
        });
    };
    
    // Set initial styles
    const elementsToReveal = document.querySelectorAll('.paket-card, .layanan-card, .portofolio-item');
    elementsToReveal.forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(30px)';
        el.style.transition = 'all 0.6s ease';
    });
    
    document.querySelectorAll('.section-title').forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(20px)';
        el.style.transition = 'all 0.6s ease';
    });
    
    revealElements();
    window.addEventListener('scroll', revealElements);

    // ========== 5. FORM VALIDATION ==========
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const inputs = form.querySelectorAll('input[required], select[required], textarea[required]');
            let isValid = true;
            
            inputs.forEach(input => {
                if (!input.value.trim()) {
                    isValid = false;
                    input.style.borderColor = '#e74c3c';
                    input.style.backgroundColor = '#fee';
                    
                    // Show error message
                    let errorMsg = input.parentElement.querySelector('.error-msg');
                    if (!errorMsg) {
                        errorMsg = document.createElement('small');
                        errorMsg.className = 'error-msg';
                        errorMsg.style.color = '#e74c3c';
                        errorMsg.style.display = 'block';
                        errorMsg.style.marginTop = '5px';
                        input.parentElement.appendChild(errorMsg);
                    }
                    errorMsg.textContent = 'Field ini harus diisi!';
                    
                    setTimeout(() => {
                        input.style.borderColor = '';
                        input.style.backgroundColor = '';
                        if (errorMsg) errorMsg.remove();
                    }, 3000);
                } else {
                    input.style.borderColor = '';
                    input.style.backgroundColor = '';
                }
            });
            
            // Email validation
            const emailInput = form.querySelector('input[type="email"]');
            if (emailInput && emailInput.value) {
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailRegex.test(emailInput.value)) {
                    isValid = false;
                    emailInput.style.borderColor = '#e74c3c';
                    alert('Masukkan email yang valid!');
                }
            }
            
            // Phone validation (WhatsApp)
            const phoneInput = form.querySelector('input[name="wa"], input[type="tel"]');
            if (phoneInput && phoneInput.value) {
                const phoneRegex = /^[0-9]{10,13}$/;
                const cleanPhone = phoneInput.value.replace(/\D/g, '');
                if (!phoneRegex.test(cleanPhone)) {
                    isValid = false;
                    phoneInput.style.borderColor = '#e74c3c';
                    alert('Masukkan nomor WhatsApp yang valid (10-13 digit)!');
                }
            }
            
            if (!isValid) {
                e.preventDefault();
            }
        });
        
        // Remove error style on input
        const inputs = form.querySelectorAll('input, select, textarea');
        inputs.forEach(input => {
            input.addEventListener('input', function() {
                this.style.borderColor = '';
                this.style.backgroundColor = '';
                const errorMsg = this.parentElement.querySelector('.error-msg');
                if (errorMsg) errorMsg.remove();
            });
        });
    });

    // ========== 6. LAZY LOAD IMAGES ==========
    if ('IntersectionObserver' in window) {
        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    const src = img.getAttribute('data-src');
                    if (src) {
                        img.src = src;
                        img.removeAttribute('data-src');
                    }
                    imageObserver.unobserve(img);
                }
            });
        });
        
        document.querySelectorAll('img[data-src]').forEach(img => {
            imageObserver.observe(img);
        });
    }

    // ========== 7. NAVBAR SCROLL EFFECT ==========
    const header = document.querySelector('header');
    if (header) {
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                header.style.padding = '10px 0';
                header.style.background = 'rgba(26, 26, 46, 0.98)';
            } else {
                header.style.padding = '15px 0';
                header.style.background = 'rgba(26, 26, 46, 0.95)';
            }
        });
    }

    // ========== 8. TOAST NOTIFICATION ==========
    window.showToast = function(message, type = 'success') {
        const toast = document.createElement('div');
        toast.className = 'toast-notification';
        toast.innerHTML = `
            <div style="
                position: fixed;
                bottom: 20px;
                left: 50%;
                transform: translateX(-50%);
                background: ${type === 'success' ? '#27ae60' : '#e74c3c'};
                color: white;
                padding: 12px 24px;
                border-radius: 50px;
                font-size: 14px;
                z-index: 10000;
                box-shadow: 0 5px 20px rgba(0,0,0,0.2);
                animation: slideUp 0.3s ease;
            ">
                ${message}
            </div>
        `;
        document.body.appendChild(toast);
        setTimeout(() => {
            toast.remove();
        }, 3000);
    };

    // ========== 9. WHATSAPP FLOATING BUTTON (OPTIONAL) ==========
    const createWhatsAppFloat = function() {
        if (document.querySelector('.wa-float')) return;
        
        const waNumber = document.querySelector('footer a[href*="wa.me"]')?.href || 'https://wa.me/6281234567890';
        
        const waBtn = document.createElement('a');
        waBtn.href = waNumber;
        waBtn.target = '_blank';
        waBtn.className = 'wa-float';
        waBtn.innerHTML = '💬';
        waBtn.style.cssText = `
            position: fixed;
            bottom: 100px;
            right: 30px;
            background: #25D366;
            color: white;
            width: 55px;
            height: 55px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            text-decoration: none;
            z-index: 998;
            box-shadow: 0 5px 20px rgba(37,211,102,0.3);
            transition: all 0.3s ease;
        `;
        
        waBtn.addEventListener('mouseenter', () => {
            waBtn.style.transform = 'scale(1.1)';
        });
        waBtn.addEventListener('mouseleave', () => {
            waBtn.style.transform = 'scale(1)';
        });
        
        document.body.appendChild(waBtn);
    };
    createWhatsAppFloat();
});

// ========== 10. ADD CSS ANIMATIONS ==========
const style = document.createElement('style');
style.textContent = `
    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateX(-50%) translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateX(-50%) translateY(0);
        }
    }
    
    @keyframes pulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.05); }
    }
    
    .wa-float {
        animation: pulse 2s infinite;
    }
    
    button, a, .paket-card, .layanan-card, .portofolio-item {
        -webkit-tap-highlight-color: transparent;
    }
    
    /* Loading spinner */
    .loading {
        display: inline-block;
        width: 20px;
        height: 20px;
        border: 2px solid #fff;
        border-radius: 50%;
        border-top-color: transparent;
        animation: spin 0.6s linear infinite;
    }
    
    @keyframes spin {
        to { transform: rotate(360deg); }
    }
`;
document.head.appendChild(style);

console.log('PhotoBoxStudio - Website siap! 🎉');