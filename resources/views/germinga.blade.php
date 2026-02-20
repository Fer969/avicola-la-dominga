@extends('layouts.app')

@section('title', 'Germinga - Compost Orgánico Premium')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/germinga-styles.css') }}">
@endpush

@section('navbar')
    @include('components.navbar-germinga')
@endsection

@section('body_class', 'germinga-page')

@section('content')
    <!-- Hero Section Germinga -->
    <section class="germinga-hero">
        <div class="germinga-hero-overlay"></div>
        <div class="container">
            <div class="germinga-hero-content">
                <img src="{{ asset('Imagenes/logo-germinga.png') }}" alt="Logo Germinga" class="germinga-hero-logo">
                <h1 class="germinga-hero-title">Germinga</h1>
                <p class="germinga-hero-subtitle">Compost Orgánico Premium para una Agricultura Sostenible</p>
                <div class="hero-buttons">
                    <a href="#beneficios" class="btn btn-primary">Descubre los Beneficios</a>
                    <a href="#contacto-germinga" class="btn btn-secondary">Solicitar Información</a>
                </div>
            </div>
        </div>
        <div class="scroll-indicator">
            <div class="mouse"></div>
        </div>
    </section>

    <!-- About Germinga -->
    <section class="germinga-about">
        <div class="container">
            <div class="germinga-about-grid">
                <div class="germinga-about-text fade-in-element">
                    <h2>¿Qué es Compost Germinga?</h2>
                    <p class="lead-text">Compost Germinga es un abono orgánico elaborado a partir de gallinaza, sometido
                        a un proceso controlado de compostaje que garantiza un producto estable, seguro y de alta
                        calidad para uso agrícola.</p>
                    <p>En <strong>Avícola La Dominga</strong>, transformamos la gallinaza en un recurso valioso mediante
                        biotecnología aplicada, asegurando que cada gramo de nuestro compost aporte vida y salud a sus
                        suelos y cultivos de manera sostenible.</p>
                    <div class="germinga-stats">
                        <div class="stat-item">
                            <span class="stat-number">100%</span>
                            <span class="stat-label">Orgánico</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-number">0</span>
                            <span class="stat-label">Químicos</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-number">♻️</span>
                            <span class="stat-label">Sustentable</span>
                        </div>
                    </div>
                </div>
                <div class="germinga-about-image fade-in-element">
                    <div class="image-stack">
                        <img src="{{ asset('Imagenes/Compost-germinga(1).jpg') }}" alt="Germinga Compost 1" class="stack-img img-1">
                        <img src="{{ asset('Imagenes/Compost-germinga(2).jpg') }}" alt="Germinga Compost 2" class="stack-img img-2">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Video Section -->
    <section class="germinga-video-section">
        <div class="container">
            <h2 class="section-title">Germinga en Movimiento</h2>
            <p class="section-subtitle">Descubre cómo transformamos la tierra</p>

            <div class="video-wrapper fade-in-element">
                <div class="video-player-container">
                    <video controls poster="{{ asset('Imagenes/Compost-germinga(5).jpg') }}" class="germinga-video">
                        <source src="{{ asset('Videos/Germinga-compost.mp4') }}" type="video/mp4">
                        Tu navegador no soporta el elemento de video.
                    </video>
                </div>
            </div>
        </div>
    </section>

    <!-- Benefits Section -->
    <section id="beneficios" class="germinga-benefits">
        <div class="container">
            <h2 class="section-title">Beneficios de Germinga</h2>
            <p class="section-subtitle">Un abono completo para tus cultivos</p>

            <div class="benefits-grid">
                <div class="benefit-card fade-in-element">
                    <div class="benefit-icon-large">🌱</div>
                    <h3>Mejora de la fertilidad del suelo</h3>
                    <p>Incrementa el contenido de materia orgánica, mejorando la capacidad de intercambio catiónico
                        (CIC) y la disponibilidad de nutrientes esenciales para el cultivo.</p>
                </div>

                <div class="benefit-card fade-in-element">
                    <div class="benefit-icon-large">💧</div>
                    <h3>Mejor estructura y retención de humedad</h3>
                    <p>Favorece la agregación del suelo, aumentando la aireación, la infiltración y la retención de
                        agua, especialmente en suelos degradados o de baja fertilidad.</p>
                </div>

                <div class="benefit-card fade-in-element">
                    <div class="benefit-icon-large">🦠</div>
                    <h3>Estimulación de la actividad microbiana</h3>
                    <p>Aporta microorganismos benéficos que participan en la mineralización de nutrientes y en la mejora
                        de la salud del suelo.</p>
                </div>

                <div class="benefit-card fade-in-element">
                    <div class="benefit-icon-large">⚡</div>
                    <h3>Mayor eficiencia del fertilizante químico</h3>
                    <p>Reduce pérdidas por lixiviación y volatilización, optimizando el aprovechamiento del fertilizante
                        mineral aplicado en el sistema productivo.</p>
                </div>

                <div class="benefit-card fade-in-element">
                    <div class="benefit-icon-large">✅</div>
                    <h3>Producto estable y seguro</h3>
                    <p>Elaborado mediante un proceso controlado de compostaje, garantizando estabilidad, reducción de
                        patógenos y seguridad para el manejo agrícola.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Documents Download Section -->
    <section class="germinga-docs">
        <div class="container">
            <h2 class="section-title">Documentación Técnica</h2>
            <p class="section-subtitle">Descarga la información detallada de nuestro producto</p>

            <div class="docs-grid">
                <div class="doc-card fade-in-element">
                    <div class="doc-icon">📄</div>
                    <h3>Ficha Técnica</h3>
                    <p>Información detallada sobre composición, propiedades y recomendaciones de aplicación del Compost
                        Germinga.</p>
                    <a href="{{ asset('docs/ficha-tecnica.pdf') }}" class="btn btn-secondary" download>
                        <span>Descargar PDF</span>
                        <i class="download-icon">📥</i>
                    </a>
                </div>

                <div class="doc-card fade-in-element">
                    <div class="doc-icon">🛡️</div>
                    <h3>Hoja de Seguridad</h3>
                    <p>Protocolos de manejo seguro, almacenamiento y medidas de protección para el uso del producto.</p>
                    <a href="{{ asset('docs/hoja-seguridad.pdf') }}" class="btn btn-secondary" download>
                        <span>Descargar PDF</span>
                        <i class="download-icon">📥</i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Process Section -->
    <section class="germinga-process">
        <div class="container">
            <h2 class="section-title">Proceso de Producción</h2>
            <p class="section-subtitle">De la granja al campo, con amor por la tierra</p>

            <div class="process-timeline">
                <div class="process-step fade-in-element">
                    <div class="step-number">1</div>
                    <div class="step-content">
                        <h3>Recolección de Residuos</h3>
                        <p>Recolectamos la gallinaza y otros residuos orgánicos de nuestra granja de forma sistemática.
                        </p>
                    </div>
                </div>

                <div class="process-step fade-in-element">
                    <div class="step-number">2</div>
                    <div class="step-content">
                        <h3>Compostaje Controlado</h3>
                        <p>Los residuos pasan por un proceso de compostaje aeróbico controlado, donde se descomponen
                            naturalmente.</p>
                    </div>
                </div>

                <div class="process-step fade-in-element">
                    <div class="step-number">3</div>
                    <div class="step-content">
                        <h3>Maduración</h3>
                        <p>El compost madura durante varias semanas, desarrollando su perfil nutricional óptimo.</p>
                    </div>
                </div>

                <div class="process-step fade-in-element">
                    <div class="step-number">4</div>
                    <div class="step-content">
                        <h3>Control de Calidad</h3>
                        <p>Verificamos la calidad del producto final para garantizar sus propiedades nutricionales.</p>
                    </div>
                </div>

                <div class="process-step fade-in-element">
                    <div class="step-number">5</div>
                    <div class="step-content">
                        <h3>Empaque y Distribución</h3>
                        <p>Empacamos y distribuimos Germinga listo para enriquecer tus cultivos.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ICA Registrations Section -->
    <section class="germinga-ica">
        <div class="container">
            <h2 class="section-title">Registros ICA</h2>
            <p class="section-subtitle">Cumplimiento normativo y garantía de calidad</p>

            <div class="ica-grid">
                <div class="ica-card fade-in-element">
                    <div class="ica-icon">📋</div>
                    <h3>Registro ICA de Producción</h3>
                    <p>Compost Germinga cuenta con registro ICA de producción, cumpliendo con la normatividad vigente
                        para
                        la elaboración de insumos orgánicos de uso agrícola.</p>
                    <div class="ica-number">N.º ICA Producción: <span>001803</span></div>
                </div>

                <div class="ica-card fade-in-element">
                    <div class="ica-icon">🤝</div>
                    <h3>Registro ICA de Venta</h3>
                    <p>Producto autorizado para su comercialización en Colombia, garantizando trazabilidad, control y
                        respaldo legal para productores y comercializadores.</p>
                    <div class="ica-number">N.º ICA Venta: <span>7728</span></div>
                </div>
            </div>
        </div>
    </section>


    <!-- Team Section -->
    <section class="germinga-team">
        <div class="container">
            <h2 class="section-title">Equipo Germinga</h2>
            <p class="section-subtitle">Nuestra granja combina experiencia, innovación y compromiso, utilizando tecnología avanzada para ofrecer productos agrícolas que elevan la calidad y el rendimiento de sus cultivos.</p>

            <div class="team-grid">
                <div class="team-card fade-in-element">
                    <div class="team-image-container">
                        <img src="{{ asset('Imagenes/Equipo de trabajo de germinga (1).jpeg') }}" alt="Equipo Germinga 1" class="team-img">
                    </div>
                </div>

                <div class="team-card fade-in-element">
                    <div class="team-image-container">
                        <img src="{{ asset('Imagenes/Equipo de trabajo de germinga (2).jpeg') }}" alt="Equipo Germinga 2" class="team-img">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Gallery Section -->
    <section class="germinga-gallery-section">
        <div class="container">
            <h2 class="section-title">Galería Germinga</h2>
            <p class="section-subtitle">Mira la calidad de nuestro compost</p>

            <div class="germinga-masonry-grid" id="germingaMasonryGrid">
                <!-- Las imágenes se cargarán dinámicamente -->
            </div>
        </div>
    </section>

    <!-- Applications Section -->
    <section class="germinga-applications">
        <div class="container">
            <h2 class="section-title">Aplicaciones</h2>
            <p class="section-subtitle">Germinga es versátil y efectivo en múltiples usos</p>

            <div class="applications-grid">
                <div class="application-card fade-in-element">
                    <div class="application-img-container">
                        <span class="application-emoji">🌾</span>
                    </div>
                    <h3>Agricultura Profesional</h3>
                    <p>Ideal para cultivos extensivos de hortalizas, cereales y otros cultivos comerciales.</p>
                </div>

                <div class="application-card fade-in-element">
                    <div class="application-img-container">
                        <span class="application-emoji">🏡</span>
                    </div>
                    <h3>Huertos Caseros</h3>
                    <p>Perfecto para tu huerto familiar, macetas y jardineras.</p>
                </div>

                <div class="application-card fade-in-element">
                    <div class="application-img-container">
                        <span class="application-emoji">🌳</span>
                    </div>
                    <h3>Jardinería</h3>
                    <p>Excelente para jardines, céspedes, árboles ornamentales y plantas decorativas.</p>
                </div>

                <div class="application-card fade-in-element">
                    <div class="application-img-container">
                        <span class="application-emoji">🌻</span>
                    </div>
                    <h3>Viveros</h3>
                    <p>Sustrato ideal para la producción de plántulas y propagación de plantas.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Germinga Section -->
    <section id="contacto-germinga" class="germinga-contact">
        <div class="container">
            <h2 class="section-title">Solicita Germinga</h2>
            <p class="section-subtitle">Contáctanos para más información sobre nuestro compost orgánico</p>

            <div class="germinga-contact-grid">
                <div class="contact-info-germinga fade-in-element">
                    <img src="{{ asset('Imagenes/logo-germinga.png') }}" alt="Logo Germinga" class="contact-logo-germinga">

                    <div class="info-list">
                        <div class="info-item">
                            <span class="info-icon">📍</span>
                            <div>
                                <h4>Ubicación</h4>
                                <p>Avícola La Dominga<br>
                                    <a href="https://www.google.com/maps/dir/?api=1&destination=2.844951285741845,-75.26556894170504"
                                        target="_blank" class="location-link">
                                        Cómo llegar
                                    </a>
                                </p>
                            </div>
                        </div>

                        <div class="info-item">
                            <span class="info-icon">📞</span>
                            <div>
                                <h4>Teléfono y WhatsApp</h4>
                                <p><a href="https://wa.me/573203520121" target="_blank">+57 320 352 0121</a></p>
                                <p>Sandra Rios<br>Coordinadora Comercial</p>
                            </div>
                        </div>

                        <div class="info-item">
                            <span class="info-icon">✉️</span>
                            <div>
                                <h4>Email</h4>
                                <p>comercial@ladominga.com.co</p>
                            </div>
                        </div>

                        <div class="info-item">
                            <span class="info-icon">⏰</span>
                            <div>
                                <h4>Horario de Atención</h4>
                                <p>Lunes a Sábado: 7:00 AM - 5:00 PM</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="germinga-form-container fade-in-element">
                    <form class="germinga-form" id="germingaForm">
                        <h3>Formulario de Contacto</h3>

                        <div class="form-group">
                            <label>Nombre Completo *</label>
                            <input type="text" name="nombre" placeholder="Tu nombre" required>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label>Email *</label>
                                <input type="email" name="email" placeholder="correo@ejemplo.com" required>
                            </div>

                            <div class="form-group">
                                <label>Teléfono</label>
                                <input type="tel" name="telefono" placeholder="000 000 0000">
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Tipo de Cliente *</label>
                            <select name="tipo_cliente" required>
                                <option value="">Selecciona una opción</option>
                                <option value="agricultor">Agricultor Profesional</option>
                                <option value="huerto">Huerto Casero</option>
                                <option value="vivero">Vivero</option>
                                <option value="jardineria">Jardinería</option>
                                <option value="otro">Otro</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Cantidad Estimada</label>
                            <select name="cantidad">
                                <option value="">Selecciona una opción</option>
                                <option value="pequena">Pequeña (menos de 10 sacos)</option>
                                <option value="mediana">Mediana (10-50 sacos)</option>
                                <option value="grande">Grande (más de 50 sacos)</option>
                            </select>
                        </div>

                        <div class="form-group checkbox-group">
                            <label class="checkbox-label">
                                <input type="checkbox" name="solicitar_catalogo" value="si">
                                <span class="checkbox-text">Me gustaría recibir el catálogo de productos</span>
                            </label>
                        </div>

                        <!-- Static Product Info Card for Germinga -->
                        <div class="product-info-card">
                            <div class="info-card-content">
                                <img src="{{ asset('Imagenes/logo-germinga.png') }}" alt="Germinga Compost" class="info-card-img">
                                <div class="info-card-text">
                                    <h4>Germinga Compost</h4>
                                    <p>Abono orgánico rico en nutrientes. Presentación en saco.</p>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Mensaje *</label>
                            <textarea name="mensaje" rows="5" placeholder="Cuéntanos sobre tu proyecto..."
                                required></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary btn-full">Enviar Solicitud</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="germinga-cta">
        <div class="container">
            <div class="cta-content">
                <h2>¿Listo para mejorar tus cultivos?</h2>
                <p>Únete a los agricultores que ya confían en Germinga para obtener cosechas más saludables y abundantes
                </p>
                <a href="#contacto-germinga" class="btn btn-primary btn-large">Solicitar Germinga Ahora</a>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script src="{{ asset('js/germinga-script.js') }}"></script>
@endpush
