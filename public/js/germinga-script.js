// ===========================
// Germinga Page JavaScript
// ===========================

// Compost Images for Germinga Gallery
const germingaGalleryImages = [
    '/Imagenes/Compost-germinga(1).jpg',
    '/Imagenes/Compost-germinga(2).jpg',
    '/Imagenes/Compost-germinga(3).jpg',
    '/Imagenes/Compost-germinga(4).jpg',
    '/Imagenes/Compost-germinga(5).jpg',
    '/Imagenes/Compost-germinga(6).jpg',
    '/Imagenes/Compost-germinga(7).jpg',
    '/Imagenes/Compost-germinga(8).jpg',
    '/Imagenes/Compost-germinga(9).jpg',
    '/Imagenes/Compost-germinga(10).jpg',
    '/Imagenes/Compost-germinga(11).jpg',
    '/Imagenes/Compost-germinga(12).jpg'
];

// ===========================
// Initialize Germinga Masonry Gallery
// ===========================
function initGermingaGallery() {
    const grid = document.getElementById('germingaMasonryGrid');

    if (!grid) return;

    germingaGalleryImages.forEach((imageSrc, index) => {
        const item = document.createElement('div');
        item.className = 'germinga-gallery-item';
        // Sin animaciones - imágenes visibles inmediatamente


        const img = document.createElement('img');
        img.src = imageSrc;
        img.alt = `Germinga Compost - Imagen ${index + 1}`;
        img.className = 'germinga-gallery-img';
        img.loading = 'lazy';

        // Altura automática manejada por CSS Bento Grid
        item.style.height = '100%';

        item.appendChild(img);
        grid.appendChild(item);

        // Click to enlarge (simple lightbox effect)
        item.addEventListener('click', () => {
            const lightbox = document.getElementById('lightbox');
            const lightboxImg = document.getElementById('lightbox-img');
            const lightboxCaption = document.getElementById('lightbox-caption');

            if (lightbox && lightboxImg) {
                lightbox.style.display = "block";
                lightboxImg.src = imageSrc;
                if (lightboxCaption) lightboxCaption.innerHTML = `Germinga Compost - Imagen ${index + 1}`;
            }
        });
    });
}

// Lightbox handlers handled by script.js global lightbox


// ===========================
// Germinga Form Submission
// ===========================
function initGermingaForm() {
    const form = document.getElementById('germingaForm');

    if (!form) return;

    form.addEventListener('submit', (e) => {
        e.preventDefault();

        // Get form data
        const formData = new FormData(form);
        const data = Object.fromEntries(formData);

        // Validation
        if (data.nombre && data.email && data.tipo_cliente && data.mensaje) {
            // Prepare data for EmailJS
            const catalogo = data.solicitar_catalogo ? 'Sí' : 'No';
            const cantidad = data.cantidad || 'No especificada';

            const submitData = {
                nombre: data.nombre,
                email: data.email,
                telefono: data.telefono || 'No especificado',
                interes: `Cliente: ${data.tipo_cliente} (Cantidad: ${cantidad})`,
                solicitar_catalogo: catalogo,
                mensaje: data.mensaje,
                reply_to: data.email,
                logo_producto: 'https://img.icons8.com/color/96/fertilizer.png'
            };

            // Loading state
            const submitBtn = form.querySelector('button[type="submit"]');
            const originalBtnText = submitBtn.textContent;
            submitBtn.innerHTML = 'Enviando... <span class="loading-spinner">↻</span>';
            submitBtn.disabled = true;

            // Send via EmailJS
            emailjs.send('service_rxb5q5d', 'template_pwcsvpc', submitData)
                .then(() => {
                    showSuccessMessage();
                    form.reset();
                    console.log('Germinga Email sent successfully via EmailJS');
                }, (error) => {
                    showErrorMessage('Hubo un error al enviar el mensaje. Intenta nuevamente.');
                    console.error('EmailJS Error:', error);
                })
                .finally(() => {
                    submitBtn.innerHTML = originalBtnText; // Restore HTML (sometimes btn has icons)
                    submitBtn.disabled = false;
                });
        } else {
            showErrorMessage('Por favor completa todos los campos requeridos (*)');
        }
    });
}

// ===========================
// Success/Error Messages
// ===========================
function showSuccessMessage() {
    const message = document.createElement('div');
    message.style.cssText = `
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        background: linear-gradient(135deg, #2d5016 0%, #6b8e23 100%);
        color: white;
        padding: 40px 60px;
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.3);
        z-index: 10000;
        text-align: center;
        animation: fadeInUp 0.5s ease;
    `;

    message.innerHTML = `
        <div style="font-size: 4rem; margin-bottom: 20px;">✓</div>
        <h3 style="font-size: 1.8rem; margin-bottom: 15px;">¡Mensaje Enviado!</h3>
        <p style="font-size: 1.1rem;">Gracias por tu interés en Germinga. Pronto nos pondremos en contacto contigo.</p>
    `;

    document.body.appendChild(message);

    setTimeout(() => {
        message.style.animation = 'fadeOut 0.5s ease';
        setTimeout(() => {
            document.body.removeChild(message);
        }, 500);
    }, 3000);
}

function showErrorMessage(text) {
    const message = document.createElement('div');
    message.style.cssText = `
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        background: linear-gradient(135deg, #DC143C 0%, #8B0000 100%);
        color: white;
        padding: 30px 50px;
        border-radius: 15px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.3);
        z-index: 10000;
        text-align: center;
        animation: fadeInUp 0.5s ease;
    `;

    message.innerHTML = `
        <div style="font-size: 3rem; margin-bottom: 15px;">⚠️</div>
        <p style="font-size: 1.2rem;">${text}</p>
    `;

    document.body.appendChild(message);

    setTimeout(() => {
        message.style.animation = 'fadeOut 0.5s ease';
        setTimeout(() => {
            document.body.removeChild(message);
        }, 500);
    }, 3000);
}

// ===========================
// Parallax Effect for Hero
// ===========================
function germingaParallax() {
    const hero = document.querySelector('.germinga-hero');
    if (hero) {
        window.addEventListener('scroll', () => {
            const scrolled = window.pageYOffset;
            const rate = scrolled * 0.4;
            hero.style.backgroundPositionY = rate + 'px';
        });
    }
}

// ===========================
// Animate Stats on Scroll
// ===========================
function animateStats() {
    const stats = document.querySelectorAll('.stat-item');

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.animation = 'fadeInUp 0.6s ease forwards';
            }
        });
    }, { threshold: 0.3 });

    stats.forEach(stat => observer.observe(stat));
}

// ===========================
// Animate Process Steps
// ===========================
function animateProcessSteps() {
    const steps = document.querySelectorAll('.process-step');

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry, index) => {
            if (entry.isIntersecting) {
                setTimeout(() => {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }, index * 200);
            }
        });
    }, { threshold: 0.2 });

    steps.forEach(step => {
        step.style.opacity = '0';
        step.style.transform = 'translateY(30px)';
        step.style.transition = 'all 0.6s ease';
        observer.observe(step);
    });
}

// ===========================
// Smooth Scroll Enhancement
// ===========================
function setupSmoothScroll() {
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));

            if (target) {
                const offsetTop = target.offsetTop - 90;

                window.scrollTo({
                    top: offsetTop,
                    behavior: 'smooth'
                });
            }
        });
    });
}

// Benefit Cards Hover Effect handled by VanillaTilt


// ===========================
// Image Lazy Loading Enhancement
// ===========================
function enhancedLazyLoading() {
    // Función deshabilitada - imágenes visibles inmediatamente
    // Las imágenes se cargan normalmente sin transiciones de opacidad
}

// ===========================
// Initialize All Germinga Functions
// ===========================
document.addEventListener('DOMContentLoaded', () => {
    // Check if we're on the Germinga page
    if (document.querySelector('.germinga-page')) {
        console.log('🌱 Germinga Page - Initializing...');

        initGermingaGallery();
        initGermingaForm();
        germingaParallax();
        animateStats();
        animateProcessSteps();
        setupSmoothScroll();
        // enhanceBenefitCards(); // Handled by VanillaTilt in script.js
        enhancedLazyLoading();

        console.log('✓ Germinga Page - All features loaded successfully!');
    }
});

// ===========================
// Counter Animation for Stats
// ===========================
function animateValue(element, start, end, duration, suffix = '') {
    let startTimestamp = null;
    const step = (timestamp) => {
        if (!startTimestamp) startTimestamp = timestamp;
        const progress = Math.min((timestamp - startTimestamp) / duration, 1);
        const value = Math.floor(progress * (end - start) + start);
        element.textContent = value + suffix;
        if (progress < 1) {
            window.requestAnimationFrame(step);
        }
    };
    window.requestAnimationFrame(step);
}

// Apply counter animation to numeric stats
window.addEventListener('load', () => {
    const statNumbers = document.querySelectorAll('.stat-number');

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const text = entry.target.textContent.trim();
                if (text === '100%') {
                    entry.target.textContent = '0%';
                    animateValue(entry.target, 0, 100, 2000, '%');
                } else if (text === '0') {
                    // Keep as 0
                }
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.5 });

    statNumbers.forEach(stat => observer.observe(stat));
});
