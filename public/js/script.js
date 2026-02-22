// ===========================
// Farm Gallery Images
// ===========================
const farmImages = [
    {
        src: '/Imagenes/Galpon nuevo.jpg',
        caption: 'GalpÃ³n Nuevo - Instalaciones Modernas'
    },
    {
        src: '/Imagenes/Galpon nuevo-interior (1).jpg',
        caption: 'Interior del GalpÃ³n - TecnologÃ­a de Punta'
    },
    {
        src: '/Imagenes/Galpon nuevo-interior (2).jpg',
        caption: 'Sistema de AlimentaciÃ³n Automatizado'
    },
    {
        src: '/Imagenes/Galpon nuevo-interior (3).jpg',
        caption: 'Ambiente Controlado para las Gallinas'
    },
    {
        src: '/Imagenes/Clasificadora y empacadora de huevos.jpg',
        caption: 'Clasificadora y Empacadora de Huevos'
    },
    {
        src: '/Imagenes/Banda transportadora.jpg',
        caption: 'Banda Transportadora de Huevos'
    },
    {
        src: '/Imagenes/Maquina marcadora de huevos.jpg',
        caption: 'MÃ¡quina Marcadora de Huevos'
    },
    {
        src: '/Imagenes/Rayos-x huevos.jpg',
        caption: 'Control de Calidad - Rayos X'
    },
    {
        src: '/Imagenes/Huevos agrupados por lote.jpg',
        caption: 'Huevos Clasificados por Lote'
    },
    {
        src: '/Imagenes/Distribuidora de alimentos.jpg',
        caption: 'Sistema de DistribuciÃ³n de Alimentos'
    }
];

// ===========================
// Compost Gallery Images
// ===========================
const compostImages = [
    '/Imagenes/Compost-germinga(1).jpg',
    '/Imagenes/Compost-germinga(2).jpg',
    '/Imagenes/Compost-germinga(3).jpg',
    '/Imagenes/Compost-germinga(4).jpg',
    '/Imagenes/Compost-germinga(5).jpg',
    '/Imagenes/Compost-germinga(6).jpg',
    '/Imagenes/Compost-germinga(7).jpg',
    '/Imagenes/Compost-germinga(8).jpg'
];

// ===========================
// Navigation Menu Toggle (soporta navbar principal y Germinga)
// ===========================
function closeAllMobileMenus() {
    document.querySelectorAll('.nav-toggle').forEach(btn => {
        btn.setAttribute('aria-expanded', 'false');
        btn.setAttribute('aria-label', 'Abrir menú');
    });
    document.querySelectorAll('.nav-list.is-open').forEach(list => list.classList.remove('is-open'));
}

document.querySelectorAll('.nav-container').forEach(container => {
    const toggle = container.querySelector('.nav-toggle');
    const list = container.querySelector('.nav-list');
    if (!toggle || !list) return;
    toggle.addEventListener('click', () => {
        const isOpen = list.classList.contains('is-open');
        if (isOpen) {
            toggle.setAttribute('aria-expanded', 'false');
            toggle.setAttribute('aria-label', 'Abrir menú');
            list.classList.remove('is-open');
        } else {
            toggle.setAttribute('aria-expanded', 'true');
            toggle.setAttribute('aria-label', 'Cerrar menú');
            list.classList.add('is-open');
        }
    });
});

// Cerrar menú al hacer clic en un enlace
document.querySelectorAll('.nav-list a:not(.nav-cta), .nav-dropdown-menu a, .nav-dropdown-menu .nav-logout-btn').forEach(el => {
    el.addEventListener('click', () => closeAllMobileMenus());
});

// Dropdowns: click en el trigger
document.querySelectorAll('.nav-dropdown').forEach(dropdown => {
    const trigger = dropdown.querySelector('.nav-item--trigger');
    if (!trigger) return;
    trigger.addEventListener('click', (e) => {
        e.preventDefault();
        e.stopPropagation();
        const isOpen = dropdown.classList.contains('is-open');
        document.querySelectorAll('.nav-dropdown').forEach(d => d.classList.remove('is-open'));
        if (!isOpen) dropdown.classList.add('is-open');
        trigger.setAttribute('aria-expanded', !isOpen);
    });
});

// Cerrar dropdowns al hacer clic fuera
document.addEventListener('click', () => {
    document.querySelectorAll('.nav-dropdown').forEach(d => d.classList.remove('is-open'));
});
document.querySelectorAll('.nav-dropdown').forEach(dropdown => {
    dropdown.addEventListener('click', e => e.stopPropagation());
});

// ===========================
// Navbar Scroll Effect
// ===========================
window.addEventListener('scroll', () => {
    const navbar = document.querySelector('.navbar');
    if (navbar) {
        if (window.scrollY > 50) {
            navbar.classList.add('scrolled');
            document.body.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
            document.body.classList.remove('scrolled');
        }
    }
});

// ===========================
// Farm Gallery Slider
// ===========================
let currentSlide = 0;
const galleryContainer = document.getElementById('galleryContainer');
const galleryIndicators = document.getElementById('galleryIndicators');

// Create gallery items
function initGallery() {
    if (!galleryContainer) return;
    farmImages.forEach((image, index) => {
        const item = document.createElement('div');
        item.className = 'gallery-item';
        item.innerHTML = `
            <img src="${image.src}" alt="${image.caption}" class="gallery-image" loading="lazy">
            <div class="gallery-caption">${image.caption}</div>
        `;
        galleryContainer.appendChild(item);

        // Create indicator
        if (galleryIndicators) {
            const indicator = document.createElement('div');
            indicator.className = `indicator ${index === 0 ? 'active' : ''}`;
            indicator.addEventListener('click', () => goToSlide(index));
            galleryIndicators.appendChild(indicator);
        }
    });
}

// Navigate to specific slide
function goToSlide(index) {
    currentSlide = index;
    updateGallery();
}

// Update gallery position and indicators
function updateGallery() {
    if (!galleryContainer) return;
    const offset = -currentSlide * 100;
    galleryContainer.style.transform = `translateX(${offset}%)`;

    // Update indicators
    const indicators = document.querySelectorAll('.indicator');
    indicators.forEach((indicator, index) => {
        if (index === currentSlide) {
            indicator.classList.add('active');
        } else {
            indicator.classList.remove('active');
        }
    });
}

// Next slide
function nextSlide() {
    currentSlide = (currentSlide + 1) % farmImages.length;
    updateGallery();
}

// Previous slide
function prevSlide() {
    currentSlide = (currentSlide - 1 + farmImages.length) % farmImages.length;
    updateGallery();
}

// Button controls
const prevBtn = document.getElementById('prevBtn');
const nextBtn = document.getElementById('nextBtn');

if (prevBtn) prevBtn.addEventListener('click', prevSlide);
if (nextBtn) nextBtn.addEventListener('click', nextSlide);

// Auto-advance slides every 5 seconds
let autoSlideInterval = setInterval(nextSlide, 5000);

// Pause auto-advance on hover
const gallerySlider = document.querySelector('.gallery-slider');
if (gallerySlider) {
    gallerySlider.addEventListener('mouseenter', () => {
        clearInterval(autoSlideInterval);
    });

    gallerySlider.addEventListener('mouseleave', () => {
        autoSlideInterval = setInterval(nextSlide, 5000);
    });
}

// ===========================
// Compost Gallery with Zoom Effect
// ===========================
const compostGrid = document.getElementById('compostGrid');
let currentCompostIndex = 0;

function initCompostGallery() {
    if (!compostGrid) return;
    // Show first 4 images initially
    const imagesToShow = compostImages.slice(0, 4);

    imagesToShow.forEach((imageSrc, index) => {
        const img = document.createElement('img');
        img.src = imageSrc;
        img.alt = `Germinga Compost ${index + 1}`;
        img.className = 'compost-img';
        img.loading = 'lazy';
        img.style.animation = `zoomIn 1.5s ease-out ${index * 0.2}s backwards`;
        compostGrid.appendChild(img);
    });

    // Cycle through images every 6 seconds
    setInterval(() => {
        cycleCompostImages();
    }, 6000);
}

function cycleCompostImages() {
    if (!compostGrid) return;
    const images = compostGrid.querySelectorAll('.compost-img');

    // Fade out current images
    images.forEach((img, index) => {
        img.style.opacity = '0';
        img.style.transform = 'scale(0.9)';

        setTimeout(() => {
            // Update to next set of images
            currentCompostIndex = (currentCompostIndex + 4) % compostImages.length;
            const newImageSrc = compostImages[(currentCompostIndex + index) % compostImages.length];
            img.src = newImageSrc;

            // Fade in new images with zoom
            setTimeout(() => {
                img.style.opacity = '1';
                img.style.transform = 'scale(1)';
                img.style.animation = 'zoomIn 1.5s ease-out';
            }, 100);
        }, 600);
    });
}

// ===========================
// Improved Entrance Animations
// ===========================
function fadeInOnScroll() {
    const elements = document.querySelectorAll('.fade-in-element, .stagger-entrance');
    const containers = new Set();
    elements.forEach(el => containers.add(el.parentElement));

    containers.forEach(container => {
        const children = Array.from(container.querySelectorAll('.fade-in-element, .stagger-entrance'));
        let visibleInThisContainer = 0;

        children.forEach((element) => {
            const rect = element.getBoundingClientRect();
            const windowHeight = window.innerHeight;

            if (rect.top < windowHeight * 0.9 && rect.bottom > 0) {
                if (!element.classList.contains('visible')) {
                    const delay = (visibleInThisContainer % 10) * 100;
                    element.style.transitionDelay = `${delay}ms`;
                    element.classList.add('visible');
                    visibleInThisContainer++;
                }
            }
        });
    });
}

window.addEventListener('scroll', fadeInOnScroll);
window.addEventListener('load', fadeInOnScroll);

// ===========================
// Dynamic Product Info in Contact Form
// ===========================
const productDetails = {
    'huevos-30': {
        title: 'Panal de Huevos AA x30',
        desc: 'Bandeja de 30 unidades de huevos frescos seleccionados. Ideal para el consumo semanal.',
        img: 'Imagenes/huevos la dominga.png',
        email_logo: 'https://img.icons8.com/color/96/eggs.png'
    },
    'huevos-60': {
        title: 'Panal de Huevos AA x60',
        desc: 'Dos bandejas de 30 unidades. La opciÃ³n perfecta para familias grandes o negocios.',
        img: 'Imagenes/huevos la dominga.png',
        email_logo: 'https://img.icons8.com/color/96/eggs.png'
    },
    'compost': {
        title: 'Germinga Compost',
        desc: 'Abono orgÃ¡nico 100% natural. Mejora la fertilidad de tu suelo de manera sostenible.',
        img: 'Imagenes/logo-germinga.png',
        email_logo: 'https://img.icons8.com/color/96/fertilizer.png'
    }
};

const interestSelect = document.querySelector('select[name="interes"]');
const infoCard = document.getElementById('product-info-card');
const infoImg = document.getElementById('info-card-img');
const infoTitle = document.getElementById('info-card-title');
const infoDesc = document.querySelector('#product-info-card p');

if (interestSelect && infoCard) {
    interestSelect.addEventListener('change', function () {
        const selectedValue = this.value;
        const details = productDetails[selectedValue];

        if (details) {
            if (infoImg) infoImg.src = details.img;
            if (infoTitle) infoTitle.textContent = details.title;
            if (infoDesc) infoDesc.textContent = details.desc;

            infoCard.style.display = 'block';
            infoCard.style.opacity = '0';
            setTimeout(() => {
                infoCard.style.opacity = '1';
                infoCard.style.transition = 'opacity 0.3s ease';
            }, 10);
        } else {
            infoCard.style.display = 'none';
        }
    });
}

// ===========================
// Form Submission
// ===========================
const contactForm = document.getElementById('contactForm');

if (contactForm) {
    contactForm.addEventListener('submit', (e) => {
        e.preventDefault();
        const formData = new FormData(contactForm);
        const data = Object.fromEntries(formData);

        if (data.nombre && data.email && data.mensaje) {
            const catalogo = data.solicitar_catalogo ? 'SÃ­' : 'No';
            let logoUrl = 'https://img.icons8.com/color/96/new-post.png';
            if (data.interes && productDetails[data.interes]) {
                logoUrl = productDetails[data.interes].email_logo;
            }

            const submitData = {
                nombre: data.nombre,
                email: data.email,
                telefono: data.telefono || 'No especificado',
                interes: data.interes,
                solicitar_catalogo: catalogo,
                mensaje: data.mensaje,
                reply_to: data.email,
                logo_producto: logoUrl
            };

            const submitBtn = contactForm.querySelector('button[type="submit"]');
            const originalBtnText = submitBtn.textContent;
            submitBtn.textContent = 'Enviando...';
            submitBtn.disabled = true;

            emailjs.send('service_rxb5q5d', 'template_pwcsvpc', submitData)
                .then(() => {
                    showCustomAlert('Â¡Mensaje Enviado!', 'Gracias por escribirnos. Pronto nos pondremos en contacto contigo.', 'success');
                    contactForm.reset();
                }, (error) => {
                    showCustomAlert('Error', 'Hubo un error al enviar el mensaje. Por favor intenta nuevamente.', 'error');
                })
                .finally(() => {
                    submitBtn.textContent = originalBtnText;
                    submitBtn.disabled = false;
                });
        } else {
            showCustomAlert('AtenciÃ³n', 'Por favor completa todos los campos requeridos.', 'error');
        }
    });
}

// ===========================
// Smooth Scrolling Enhancement
// ===========================
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        const targetAttr = this.getAttribute('href');
        if (targetAttr === '#' || targetAttr.startsWith('#')) {
            e.preventDefault();
            const target = document.querySelector(targetAttr);
            if (target) {
                const offsetTop = target.offsetTop - 90;
                window.scrollTo({
                    top: offsetTop,
                    behavior: 'smooth'
                });
            }
        }
    });
});

// ===========================
// 3D Tilt Effect (VanillaTilt)
// ===========================
if (typeof VanillaTilt !== 'undefined') {
    VanillaTilt.init(document.querySelectorAll(".product-card, .recipe-card"), {
        max: 10,
        speed: 400,
        glare: true,
        "max-glare": 0.3,
    });

    VanillaTilt.init(document.querySelectorAll(".stat-card, .benefit-item, .contact-card, .benefit-card"), {
        max: 15,
        speed: 400,
        scale: 1.05
    });
}

// ===========================
// Parallax Effect for Hero
// ===========================
window.addEventListener('scroll', () => {
    const hero = document.querySelector('.hero');
    if (hero) {
        const scrolled = window.pageYOffset;
        const rate = scrolled * 0.5;
        hero.style.backgroundPositionY = rate + 'px';
    }
});

// ===========================
// Initialize All Functions
// ===========================

// ===========================
// Nuevas Animaciones de Scroll
// ===========================
function revelarElementos() {
    const elementos = document.querySelectorAll(".animar");
    elementos.forEach(el => {
        const posicion = el.getBoundingClientRect().top;
        const alturaPantalla = window.innerHeight;
        if (posicion < alturaPantalla - 100) {
            el.classList.add("mostrar");
        }
    });
}
window.addEventListener("scroll", revelarElementos);
window.addEventListener("load", revelarElementos);

// ===========================
// Image Preloading
// ===========================
// Image Preloading removed to optimize bandwidth on slow connections (ngrok)

// ===========================
// Lightbox Functionality
// ===========================
const lightbox = document.getElementById('lightbox');
const lightboxImg = document.getElementById('lightbox-img');
const lightboxCaption = document.getElementById('lightbox-caption');
const closeBtn = document.querySelector('.lightbox-close');

if (lightbox) {
    document.addEventListener('click', (e) => {
        if (e.target.classList.contains('gallery-image')) {
            lightbox.style.display = "block";
            if (lightboxImg) lightboxImg.src = e.target.src;
            if (lightboxCaption) {
                lightboxCaption.innerHTML = e.target.nextElementSibling ? e.target.nextElementSibling.innerHTML : '';
            }
        }
    });

    if (closeBtn) {
        closeBtn.onclick = function () {
            lightbox.style.display = "none";
        }
    }

    window.onclick = function (event) {
        if (event.target == lightbox) {
            lightbox.style.display = "none";
        }
    }

    document.addEventListener('keydown', function (event) {
        if (event.key === "Escape") {
            lightbox.style.display = "none";
        }
    });
}

// ===========================
// Custom Alert Function
// ===========================
function showCustomAlert(title, message, type = 'success') {
    const overlay = document.createElement('div');
    overlay.className = 'custom-alert-overlay';

    let icon = 'âœ“';
    let btnText = 'Genial';
    let typeClass = 'alert-success';

    if (type !== 'success') {
        icon = 'âœ•';
        btnText = 'Entendido';
        typeClass = 'alert-error';
    }

    overlay.innerHTML = `
        <div class="custom-alert-box ${typeClass}">
            <div class="custom-alert-icon">${icon}</div>
            <h3>${title}</h3>
            <p>${message}</p>
            <button class="custom-alert-btn">${btnText}</button>
        </div>
    `;

    document.body.appendChild(overlay);

    setTimeout(() => {
        overlay.classList.add('active');
    }, 10);

    const closeAlert = () => {
        overlay.classList.remove('active');
        setTimeout(() => {
            if (overlay.parentNode === document.body) {
                document.body.removeChild(overlay);
            }
        }, 300);
    };

    const alertBtn = overlay.querySelector('.custom-alert-btn');
    if (alertBtn) alertBtn.addEventListener('click', closeAlert);
    overlay.addEventListener('click', (e) => {
        if (e.target === overlay) closeAlert();
    });
}

// ===========================
// PQRS Form Handler
// ===========================
function initPQRS() {
    const pqrsForm = document.getElementById('pqrsForm');
    if (!pqrsForm) return;

    pqrsForm.addEventListener('submit', function (e) {
        e.preventDefault();

        const submitBtn = document.getElementById('pqrsSubmitBtn');
        const originalBtnText = submitBtn ? submitBtn.innerHTML : 'Enviar';

        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.innerHTML = 'Enviando...';
        }

        // Format message to include all PQRS specific fields for the common template
        const fullMessage = `TIPO DE SOLICITUD: ${this.tipo_solicitud.value.toUpperCase()}
IDENTIFICACIÓN: ${this.identificacion.value || 'No proporcionada'}
CIUDAD: ${this.ciudad.value || 'No proporcionada'}

MENSAJE:
${this.mensaje.value}`;

        const templateParams = {
            nombre: this.nombre.value,
            email: this.email.value,
            telefono: this.telefono.value,
            interes: `PQRS - ${this.tipo_solicitud.value}`,
            mensaje: fullMessage,
            solicitar_catalogo: 'No',
            reply_to: this.email,
            logo_producto: 'https://img.icons8.com/color/96/shield.png'
        };

        // Using the same service and template as the main contact form
        emailjs.send('service_rxb5q5d', 'template_pwcsvpc', templateParams)
            .then(function () {
                showCustomAlert('¡Enviado con éxito!', 'Tu solicitud PQRS ha sido recibida. Nos contactaremos contigo pronto.', 'success');
                pqrsForm.reset();
            }, function (error) {
                console.error('EmailJS Error:', error);
                showCustomAlert('Error al enviar', 'Hubo un problema al procesar tu solicitud. Por favor intenta de nuevo.', 'error');
            })
            .finally(() => {
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalBtnText;
                }
            });
    });
}

// ===========================
// Initialize All Functions
// ===========================
document.addEventListener('DOMContentLoaded', () => {
    initGallery();
    initCompostGallery();
    fadeInOnScroll();
    revelarElementos();
    initPQRS();

    console.log('🐔 Avícola La Dominga - Website Loaded Successfully!');
});

// Preload images after page load
// Preloading disabled pre-optimization
// window.addEventListener('load', () => {
//     setTimeout(preloadImages, 1000);
// });
// ===========================
// Privacy Banner (Habeas Data) Logic
// ===========================
function initPrivacyBanner() {
    const banner = document.getElementById('privacy-banner');
    const acceptBtn = document.getElementById('accept-privacy');

    if (!banner || !acceptBtn) return;

    // Check if user already accepted
    const hasAccepted = localStorage.getItem('ladominga_privacy_accepted');

    if (!hasAccepted) {
        // Show banner after a short delay for smooth feeling
        setTimeout(() => {
            banner.classList.add('show');
        }, 1500);
    }

    // Accept action
    acceptBtn.addEventListener('click', () => {
        banner.classList.remove('show');
        localStorage.setItem('ladominga_privacy_accepted', 'true');

        // Optional: wait for animation to finish before removing from DOM (better for accessibility/cleanup)
        setTimeout(() => {
            banner.style.display = 'none';
        }, 600);
    });
}

// ===========================
// Initialize All Features
// ===========================
document.addEventListener('DOMContentLoaded', () => {
    // Other initializations...
    initPrivacyBanner();

    // Si tienes otras funciones de inicialización aquí, asegúrate de mantenerlas.
});
