@extends('layouts.app')

@section('title', 'Avícola La Dominga - Huevos Frescos y Compost Orgánico')

@section('navbar')
    @include('components.navbar')
@endsection

@section('content')
    <!-- Hero Section -->
    <section id="inicio" class="hero">
        <div class="info-ribbon">
            <div class="ribbon-track"></div>
        </div>
        <div class="hero-overlay"></div>
        <div class="hero-content">
            <h1 class="hero-title">Avícola La Dominga</h1>
            <p class="hero-subtitle">Producción de huevos frescos de la más alta calidad</p>
            <div class="hero-buttons">
                <a href="#productos" class="btn btn-primary">Ver Productos</a>
                <a href="#contacto" class="btn btn-secondary">Contactar</a>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section class="about-section">
        <div class="container">
            <div class="about-content">
                <div class="about-text fade-in-element">
                    <h2>Tradición y Calidad</h2>
                    <p>En <strong>Avícola La Dominga</strong>, nos dedicamos a la producción de huevos frescos con los
                        más altos estándares de calidad. Nuestra granja cuenta con tecnología de punta y un compromiso
                        unquebrantable con el bienestar animal.</p>
                    <p>Además, transformamos los residuos orgánicos en <strong>Germinga</strong>, un compost de
                        excelente calidad que contribuye a la agricultura sostenible.</p>
                </div>
                <div class="about-stats fade-in-element">
                    <div class="stat-card">
                        <h3>100%</h3>
                        <p>Natural</p>
                    </div>
                    <div class="stat-card">
                        <h3>+15</h3>
                        <p>Años de Experiencia</p>
                    </div>
                    <div class="stat-card">
                        <h3>Fresh</h3>
                        <p>Huevos Frescos Diarios</p>
                    </div>
                </div>
            </div>

            <div class="about-blocks-grid fade-in-element">
                <div class="about-block">
                    <h3>Objeto Social</h3>
                    <p>Producción y explotación avícola, compra de aves para LEVANTE, VENTA DE GALLINAS y HUEVOS.</p>
                </div>
                <div class="about-block">
                    <h3>Nuestra Misión</h3>
                    <p>Alimentar los hogares Huilenses con huevos frescos de gallina. Actuamos con responsabilidad
                        social, ambiental y eficiencia productiva, contribuyendo a mejorar la calidad de vida y el
                        bienestar de nuestros clientes, colaboradores y accionistas.</p>
                </div>
                <div class="about-block">
                    <h3>Nuestra Visión</h3>
                    <p>Seremos reconocidos en 2028, como la Avícola número 1 del sur de país en productividad y con la
                        mayor participación del mercado con nuestra marca Huevos La Dominga.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Nutritional Section -->
    <section class="nutrition-section">
        <div class="container animar">
            <h2 class="section-title">El Huevo: Un Superalimento Asombroso</h2>
            <p class="section-subtitle">Descubre por qué es la joya de la nutrición natural</p>

            <div class="nutrition-premium-grid">
                <div class="anatomy-card card">
                    <div class="anatomy-header">
                        <span class="anatomy-icon">🥚</span>
                        <h3>¿Qué hay dentro de un huevo?</h3>
                    </div>
                    <div class="anatomy-content">
                        <div class="anatomy-item">
                            <span class="part-label label-yema">La Yema</span>
                            <p>Centro nutricional rico en vitaminas <strong>A, D, E, K</strong>, hierro y colina.
                                Contiene antioxidantes protectores.</p>
                        </div>
                        <div class="anatomy-item">
                            <span class="part-label label-clara">La Clara</span>
                            <p>Proteína pura (albúmina) y agua. 0% grasas, ideal para la reparación muscular.</p>
                        </div>
                        <div class="anatomy-item">
                            <span class="part-label label-cascara">La Cáscara</span>
                            <p>Barrera natural de carbonato de calcio que protege la pureza del interior.</p>
                        </div>
                    </div>
                </div>

                <div class="benefits-premium-grid">
                    <div class="benefit-premium-card card">
                        <span class="benefit-emoji">🧠</span>
                        <h4>Impulso Cerebral</h4>
                        <p>La colina mejora la memoria y la concentración diaria.</p>
                    </div>
                    <div class="benefit-premium-card card">
                        <span class="benefit-emoji">💪</span>
                        <h4>Fuerza Muscular</h4>
                        <p>Proteína de alto valor biológico para tus músculos.</p>
                    </div>
                    <div class="benefit-premium-card card">
                        <span class="benefit-emoji">👁️</span>
                        <h4>Visión Saludable</h4>
                        <p>La Luteína protege tus ojos del daño oxidativo.</p>
                    </div>
                    <div class="benefit-premium-card card">
                        <span class="benefit-emoji">🛡️</span>
                        <h4>Inmunidad</h4>
                        <p>Zinc y Selenio para un sistema de defensa fuerte.</p>
                    </div>
                </div>
            </div>

            <div class="nutrition-footer-grid">
                <div class="stats-premium-card card">
                    <div class="stats-header">
                        <h4>Energía y Nutrición</h4>
                        <span class="tag-fresco">100% Natural</span>
                    </div>
                    <div class="stats-row">
                        <div class="stat-item"><strong>72</strong> <span>Kcal</span></div>
                        <div class="stat-item"><strong>6.3g</strong> <span>Proteína</span></div>
                        <div class="stat-item"><strong>5g</strong> <span>Grasas</span></div>
                        <div class="stat-item"><strong>&lt; 1g</strong> <span>Carbohidratos</span></div>
                    </div>
                </div>

                <div class="myth-premium-card card">
                    <div class="myth-header">
                        <span class="myth-icon">✨</span>
                        <h4>El Mito del Colesterol</h4>
                    </div>
                    <p>La ciencia confirma que el huevo no es perjudicial; para aprovechar al máximo su valor
                        nutricional, prepáralo cocido, pochado o sin aceites añadidos. ¡Pura salud en tu plato!</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Products Section -->
    <section id="productos" class="products-section">
        <div class="container">
            <h2 class="section-title animar fade">Nuestros Productos</h2>
            <p class="section-subtitle animar fade">Calidad superior en cada presentación</p>
            @if(isset($products) && $products->isNotEmpty())
            <div class="products-grid">
                @foreach($products->take(6) as $product)
                <div class="product-row animar izquierda">
                    <div class="product-visual">
                        <span class="product-bg-text">{{ strtoupper(Str::limit($product->category->name ?? 'PRO', 4)) }}</span>
                        @if($product->image_url_display)
                            <img src="{{ $product->image_url_display }}" alt="{{ $product->name }}" class="product-main-img" loading="lazy">
                        @else
                            <div class="product-main-img" style="background:#f0f0f0;min-height:200px;"></div>
                        @endif
                    </div>
                    <div class="product-content">
                        <div class="product-tagline">{{ $product->category->name ?? 'Producto' }}</div>
                        <h3>{{ $product->name }}</h3>
                        <p>{{ Str::limit($product->description, 100) }}</p>
                        <a href="{{ route('catalog.show', $product) }}" class="btn-modern">Ver detalle</a>
                        <a href="{{ route('quote.form') }}?product={{ $product->id }}" class="btn-modern" style="margin-left:0.5rem;">Cotizar</a>
                    </div>
                </div>
                @endforeach
            </div>
            <p class="animar fade" style="text-align:center;margin-top:1.5rem;">
                <a href="{{ route('catalog.index') }}" class="btn btn-primary">Ver catálogo completo</a>
            </p>
            @else
            <div class="products-grid">
                <!-- Producto 1: Bandeja x30 -->
                <div class="product-row animar izquierda">
                    <div class="product-visual">
                        <span class="product-bg-text">BIG</span>
                        <img src="{{ asset('Imagenes/Fotos Editadas/AAx30 EST/2789.jpg') }}" alt="Huevos La Dominga x30"
                            class="product-main-img" loading="lazy">
                    </div>
                    <div class="product-content">
                        <div class="product-tagline">El más vendido</div>
                        <h3>Bandeja de Huevos x30</h3>
                        <p>30 huevos frescos de primera calidad, seleccionados y empacados con nuestro sello de garantía
                            La Dominga.</p>
                        <a href="#contacto" class="btn-modern">Pedir ahora</a>
                    </div>
                </div>

                <!-- Producto 2: Bandeja x15 -->
                <div class="product-row animar derecha">
                    <div class="product-visual">
                        <span class="product-bg-text">FRESCO</span>
                        <img src="{{ asset('Imagenes/Fotos Editadas/Ax15 AMR/2840.jpg') }}" alt="Huevos La Dominga x15"
                            class="product-main-img" loading="lazy">
                    </div>
                    <div class="product-content">
                        <div class="product-tagline">Ideal Familia</div>
                        <h3>Bandeja de Huevos x15</h3>
                        <p>15 unidades de huevos frescos, el tamaño justo para el consumo diario en hogares que buscan
                            calidad y frescura.</p>
                        <a href="#contacto" class="btn-modern">Saber más</a>
                    </div>
                </div>

                <!-- Producto 3: Germinga Compost -->
                <div class="product-row compost-row animar izquierda">
                    <div class="product-visual">
                        <span class="product-bg-text">ECO</span>
                        <img src="{{ asset('Imagenes/logo-germinga.png') }}" alt="Germinga Compost" class="product-main-img" loading="lazy">
                    </div>
                    <div class="product-content">
                        <div class="product-tagline">Abono Orgánico</div>
                        <h3>Germinga Compost</h3>
                        <p>Transformamos los residuos orgánicos en vida. Un producto sostenible para enriquecer tus
                            suelos de forma natural.</p>
                        <a href="{{ route('germinga') }}" class="btn-modern">Ver Detalles</a>
                    </div>
                </div>

                <!-- Producto 4: Elite x12 -->
                <div class="product-row animar derecha">
                    <div class="product-visual">
                        <span class="product-bg-text">ELITE</span>
                        <img src="{{ asset('Imagenes/Fotos Editadas/Elite x 12 EST/2824.jpg') }}" alt="Huevos Elite x12"
                            class="product-main-img" loading="lazy">
                    </div>
                    <div class="product-content">
                        <div class="product-tagline">Calidad Premium</div>
                        <h3>Huevos Elite x12</h3>
                        <p>Seleccionados meticulosamente para quienes no aceptan menos que la perfección. Nuestra línea
                            más exclusiva.</p>
                        <a href="#contacto" class="btn-modern">Solicitar</a>
                    </div>
                </div>

                <!-- Producto 5: Ax30 AMR -->
                <div class="product-row animar izquierda">
                    <div class="product-visual">
                        <span class="product-bg-text">TRADICIÓN</span>
                        <img src="{{ asset('Imagenes/Fotos Editadas/Ax30 AMR/2867.jpg') }}" alt="Huevos La Dominga x30 Tradicional"
                            class="product-main-img" loading="lazy">
                    </div>
                    <div class="product-content">
                        <div class="product-tagline">Gran Tamaño</div>
                        <h3>Bandeja de Huevos AAx30</h3>
                        <p>Bandeja de 30 unidades con el balance perfecto entre tamaño y nutrición. Frescura garantizada
                            de nuestra granja a su mesa.</p>
                        <a href="#contacto" class="btn-modern">Pedir ahora</a>
                    </div>
                </div>

                <!-- Producto 6: Ax12 -->
                <div class="product-row animar derecha">
                    <div class="product-visual">
                        <span class="product-bg-text">PRÁCTICO</span>
                        <img src="{{ asset('Imagenes/Fotos Editadas/Ax12 - AAx12/2736.jpg') }}" alt="Huevos La Dominga x12"
                            class="product-main-img" loading="lazy">
                    </div>
                    <div class="product-content">
                        <div class="product-tagline">Formato Familiar</div>
                        <h3>Estuche de Huevos x12</h3>
                        <p>El formato ideal para el consumo semanal. Protegidos y listos para nutrir a tu familia con la
                            calidad de La Dominga.</p>
                        <a href="#contacto" class="btn-modern">Saber más</a>
                    </div>
                </div>

                <!-- Producto 7: Ax6 -->
                <div class="product-row animar izquierda">
                    <div class="product-visual">
                        <span class="product-bg-text">SNACK</span>
                        <img src="{{ asset('Imagenes/Fotos Editadas/Ax6/2763.jpg') }}" alt="Huevos La Dominga x6"
                            class="product-main-img" loading="lazy">
                    </div>
                    <div class="product-content">
                        <div class="product-tagline">Presentación Personal</div>
                        <h3>Estuche de Huevos x6</h3>
                        <p>Perfecto para quienes viven solos o necesitan un suministro pequeño y siempre fresco. La
                            misma calidad en empaque compacto.</p>
                        <a href="#contacto" class="btn-modern">Solicitar</a>
                    </div>
                </div>

                <!-- Producto 8: Huevo a Granel -->
                <div class="product-row animar derecha">
                    <div class="product-visual">
                        <span class="product-bg-text">VOLUMEN</span>
                        <img src="{{ asset('Imagenes/Fotos Editadas/Huevo a granel/2895.jpg') }}" alt="Huevo a Granel"
                            class="product-main-img" loading="lazy">
                    </div>
                    <div class="product-content">
                        <div class="product-tagline">Para Negocios</div>
                        <h3>Huevo a Granel</h3>
                        <p>Suministro constante y de alta calidad para reposterías, restaurantes y negocios. Precio
                            competitivo con frescura inigualable.</p>
                        <a href="#contacto" class="btn-modern">Contacto Mayorista</a>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </section>

    <!-- Recipes Section -->
    <section id="recetas" class="recipes-section">
        <div class="container">
            <h2 class="section-title fade-in-element">Recetas 100% con Nuestros Huevos</h2>
            <p class="section-subtitle fade-in-element">Disfruta de platillos nutritivos y balanceados para toda la familia</p>

            @if(isset($recipes) && $recipes->isNotEmpty())
            <div class="recipes-grid">
                @foreach($recipes as $recipe)
                <div class="recipe-card stagger-entrance">
                    <div class="recipe-image">
                        @if($recipe->image_url_display)
                            <img src="{{ $recipe->image_url_display }}" alt="{{ $recipe->title }}" loading="lazy">
                        @else
                            <div style="background:#e8e8e8;min-height:200px;"></div>
                        @endif
                    </div>
                    <div class="recipe-info">
                        <h3>{{ $recipe->title }}</h3>
                        <p>{{ Str::limit(strip_tags($recipe->content), 100) }}</p>
                        @if($recipe->nutritional_info)
                            <div class="recipe-stats">{{ Str::limit($recipe->nutritional_info, 60) }}</div>
                        @endif
                        <a href="{{ route('recipes.show', $recipe) }}" class="btn-recipe">Ver receta</a>
                    </div>
                </div>
                @endforeach
            </div>
            <p class="fade-in-element" style="text-align:center;margin-top:1.5rem;">
                <a href="{{ route('recipes.index') }}" class="btn btn-primary">Ver todas las recetas</a>
            </p>
            @else
            <div class="recipes-grid">
                <div class="recipe-card stagger-entrance">
                    <div class="recipe-image">
                        <img src="{{ asset('Imagenes/platillo 1.png') }}" alt="Shakshuka Saludable" loading="lazy">
                        <div class="recipe-time">20 min</div>
                    </div>
                    <div class="recipe-info">
                        <div class="recipe-tag">Desayuno Fitness</div>
                        <h3>Shakshuka de La Dominga</h3>
                        <p>Huevos pochados en una base de tomate natural, pimientos y especias aromáticas.</p>
                        <div class="recipe-stats">
                            <span>🔥 250 kcal</span>
                            <span>💪 Alta Proteína</span>
                        </div>
                    </div>
                </div>
                <div class="recipe-card stagger-entrance">
                    <div class="recipe-image">
                        <img src="{{ asset('Imagenes/platillo 2.png') }}" alt="Ensalada Power" loading="lazy">
                        <div class="recipe-time">15 min</div>
                    </div>
                    <div class="recipe-info">
                        <div class="recipe-tag">Almuerzo Ligero</div>
                        <h3>Ensalada Power Egg</h3>
                        <p>Mix de verdes, aguacate y huevo cocido, cargado de grasas saludables y energía.</p>
                        <div class="recipe-stats">
                            <span>🔥 320 kcal</span>
                            <span>🥬 Bajo en Carbohidratos</span>
                        </div>
                    </div>
                </div>
                <div class="recipe-card fade-in-element">
                    <div class="recipe-image">
                        <img src="{{ asset('Imagenes/platillo 3.png') }}" alt="Omelette Vitalidad" loading="lazy">
                        <div class="recipe-time">10 min</div>
                    </div>
                    <div class="recipe-info">
                        <div class="recipe-tag">Cena Nutritiva</div>
                        <h3>Omelette Vitalidad</h3>
                        <p>Tortilla esponjosa rellena de espinacas y champiñones perfecta para cerrar el día.</p>
                        <div class="recipe-stats">
                            <span>🔥 180 kcal</span>
                            <span>⚡ Energía Natural</span>
                        </div>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </section>

    <!-- Farm Gallery Section -->
    <section id="granja" class="farm-section">
        <div class="container">
            <h2 class="section-title fade-in-element">Nuestra Granja</h2>
            <p class="section-subtitle fade-in-element">Instalaciones modernas con tecnología de punta</p>

            <div class="gallery-slider">
                <div class="gallery-container" id="galleryContainer"></div>
                <div class="gallery-controls">
                    <button class="gallery-btn prev" id="prevBtn">&#10094;</button>
                    <button class="gallery-btn next" id="nextBtn">&#10095;</button>
                </div>
                <div class="gallery-indicators" id="galleryIndicators"></div>
            </div>
        </div>
    </section>

    <!-- Biosecurity Section -->
    <section id="bioseguridad" class="biosecurity-section">
        <div class="container">
            <h2 class="section-title">Normas de Bioseguridad</h2>
            <p class="section-subtitle">Protocolo de ingreso a las granjas</p>

            <div class="biosecurity-steps fade-in-element">
                <div class="step-card">
                    <div class="step-header">
                        <div class="step-number">1</div>
                        <h3 class="step-title">Ingreso y Registro</h3>
                    </div>
                    <div class="step-content">
                        <ul class="step-list">
                            <li>Realizar el registro de ingreso en la bitácora de visitas con datos claros y veraces de
                                su estado de salud.</li>
                            <li>Traer su toalla y zapatos de baño propios para el uso en las duchas.</li>
                            <li>Retirar su calzado antes de ingresar a la zona de vestier.</li>
                            <li>Colocar su ropa de calle en los casilleros o zonas destinadas para tal fin.</li>
                            <li>Desvestirse completamente en los vestidores; no ingresar pertenencias personales (gafas,
                                relojes, accesorios).</li>
                        </ul>
                    </div>
                </div>

                <div class="step-card">
                    <div class="step-header">
                        <div class="step-number">2</div>
                        <h3 class="step-title">Higiene Personal</h3>
                    </div>
                    <div class="step-content">
                        <ul class="step-list">
                            <li>Bañarse exhaustivamente con agua y jabón, incluyendo el lavado de cabello. Usar el jabón
                                suministrado.</li>
                            <li>Utilizar <strong>únicamente</strong> la ropa suministrada por la granja (overol, botas).
                            </li>
                            <li><strong>Prohibido</strong> usar prendas personales (pantaloneta, camisilla) debajo del
                                overol.</li>
                            <li>Las pertenencias de uso obligado (ej. lentes formulados) deben ser desinfectadas antes
                                de ingresar.</li>
                            <li><strong>Prohibido</strong> el ingreso de alimentos. Consumirlos solo en zonas
                                habilitadas en la entrada.</li>
                        </ul>
                    </div>
                </div>

                <div class="step-card">
                    <div class="step-header">
                        <div class="step-number">3</div>
                        <h3 class="step-title">Normas Generales</h3>
                    </div>
                    <div class="step-content">
                        <ul class="step-list">
                            <li>Desinfectar calzado en pediluvios al ingresar a áreas críticas (molino, clasificadora,
                                galpones).</li>
                            <li>Uso obligatorio de tapabocas según reglamentación de la granja.</li>
                            <li>Prohibido el ingreso de armas de fuego y armas blancas.</li>
                            <li>Prohibido fumar, consumir licor o sustancias alucinógenas.</li>
                            <li>Prohibido el uso de maquillaje, esmalte o uñas largas en áreas de trabajo.</li>
                        </ul>
                    </div>
                </div>

                <div class="step-card">
                    <div class="step-header">
                        <div class="step-number">4</div>
                        <h3 class="step-title">Restricciones y Salida</h3>
                    </div>
                    <div class="step-content">
                        <ul class="step-list">
                            <li>No permitido el ingreso de vehículos, cámaras, o celulares sin autorización y
                                desinfección previa.</li>
                            <li>Al salir: lavar botas y dejarlas en la estructura destinada.</li>
                            <li>La ropa de granja (overoles) debe dejarse en el área de "ropa sucia" o canecas
                                destinadas.</li>
                            <li>Desinfectar las manos al finalizar las labores.</li>
                            <li><strong>Ninguna prenda</strong> o implemento de la granja puede ser retirado de las
                                instalaciones.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SAGRILAFT Compliance Section -->
    <section class="compliance-section">
        <div class="container">
            <div class="compliance-container">
                <div class="compliance-icon">🛡️</div>
                <div class="compliance-text">
                    <h2>Compromiso y Transparencia (SAGRILAFT)</h2>
                    <p>En <strong>Avícola La Dominga</strong>, operamos con los más altos estándares éticos. Nuestra
                        empresa cumple con todas las disposiciones de <strong>SAGRILAFT</strong> (Sistema de Autocontrol
                        y Gestión del Riesgo Integral de Lavado de Activos y Financiación del Terrorismo) y el Programa
                        de Transparencia y Ética Empresarial (<strong>PTEE</strong>).</p>
                    <p>Garantizamos que todos nuestros procesos comerciales y productivos se realizan bajo principios de
                        legalidad, transparencia y seguridad jurídica.</p>
                    <div class="compliance-badge">Empresa Cumplida</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Compost Section -->
    <section id="compost" class="compost-section">
        <div class="container">
            <div class="compost-content">
                <div class="compost-text fade-in-element">
                    <img src="{{ asset('Imagenes/logo-germinga.png') }}" alt="Logo Germinga" class="compost-logo">
                    <h2>Germinga - Compost Orgánico</h2>
                    <p>En Avícola La Dominga, creemos en la sostenibilidad. Por eso, transformamos los residuos
                        orgánicos de nuestra granja en <strong>Germinga</strong>, un compost orgánico de primera
                        calidad.</p>
                    <div class="compost-benefits">
                        <div class="benefit-item">
                            <span class="benefit-icon">🌱</span>
                            <h4>100% Orgánico</h4>
                            <p>Sin químicos ni aditivos artificiales</p>
                        </div>
                        <div class="benefit-item">
                            <span class="benefit-icon">♻️</span>
                            <p>Producción sustentable y ecológica</p>
                        </div>
                        <div class="benefit-item">
                            <span class="benefit-icon">💪</span>
                            <h4>Rico en Nutrientes</h4>
                            <p>Mejora la fertilidad del suelo</p>
                        </div>
                    </div>
                </div>
                <div class="compost-gallery fade-in-element">
                    <div class="compost-grid" id="compostGrid"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contacto" class="contact-section">
        <div class="container">
            <h2 class="section-title">Contáctanos</h2>
            <p class="section-subtitle">Estamos aquí para atenderte</p>

            @if(session('success'))
                <div class="fade-in-element" style="padding:1rem;background:#d4edda;border:1px solid #c3e6cb;border-radius:8px;margin-bottom:1.5rem;">
                    {{ session('success') }}
                </div>
            @endif
            @if($errors->any())
                <div class="fade-in-element" style="padding:1rem;background:#f8d7da;border:1px solid #f5c6cb;border-radius:8px;margin-bottom:1.5rem;">
                    <ul style="margin:0;padding-left:1.2rem;">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                </div>
            @endif

            <div class="contact-content">
                <div class="contact-info fade-in-element">
                    <div class="contact-card">
                        <div class="contact-icon">📍</div>
                        <h3>Dirección</h3>
                        <p>Avícola La Dominga<br>
                            <a href="https://www.google.com/maps/dir/?api=1&destination=2.844951285741845,-75.26556894170504"
                                target="_blank" class="location-link">
                                Cómo llegar
                            </a>
                        </p>
                    </div>

                    <div class="contact-card">
                        <div class="contact-icon">📞</div>
                        <h3>Teléfono y WhatsApp</h3>
                        <p><a href="https://wa.me/573203520121" target="_blank">+57 320 352 0121</a></p>
                        <p>Sandra Rios<br>Coordinadora Comercial</p>
                    </div>

                    <div class="contact-card">
                        <div class="contact-icon">✉️</div>
                        <h3>Email</h3>
                        <p>comercial@ladominga.com.co</p>
                    </div>

                    <div class="contact-card">
                        <div class="contact-icon">⏰</div>
                        <h3>Horario</h3>
                        <p>Lunes a Sábado<br>8:00 AM - 6:00 PM</p>
                    </div>
                </div>

                <div class="contact-form-container fade-in-element">
                    <form class="contact-form" id="contactForm" action="{{ route('inquiry.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="type" value="contact">
                        <div class="form-group">
                            <input type="text" name="nombre" placeholder="Nombre completo" value="{{ old('nombre') }}" required>
                        </div>
                        <div class="form-group">
                            <input type="email" name="email" placeholder="Correo electrónico" value="{{ old('email') }}" required>
                        </div>
                        <div class="form-group">
                            <input type="tel" name="telefono" placeholder="Teléfono" value="{{ old('telefono') }}">
                        </div>
                        <div class="form-group">
                            <select name="interes" required>
                                <option value="">Seleccione su interés</option>
                                <option value="huevos-30" {{ old('interes') === 'huevos-30' ? 'selected' : '' }}>Bandeja de Huevos x30</option>
                                <option value="huevos-60" {{ old('interes') === 'huevos-60' ? 'selected' : '' }}>Bandeja de Huevos x60</option>
                                <option value="compost" {{ old('interes') === 'compost' ? 'selected' : '' }}>Germinga Compost</option>
                                <option value="otro" {{ old('interes') === 'otro' ? 'selected' : '' }}>Otro</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <textarea name="mensaje" rows="5" placeholder="Mensaje" required>{{ old('mensaje') }}</textarea>
                        </div>
                        <button type="submit" class="btn btn-primary btn-full">Enviar Mensaje</button>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection
