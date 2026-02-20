@extends('layouts.app')

@section('title', 'Política de Privacidad | Avícola La Dominga')

@push('styles')
    <style>
        .policy-page {
            background: #f8f9fa;
            color: #333;
        }

        .policy-header {
            background: linear-gradient(135deg, var(--primary-red) 0%, #a0102e 100%);
            color: white;
            padding: 120px 0 80px;
            text-align: center;
        }

        .policy-header h1 {
            font-size: 3rem;
            font-family: 'Montserrat', sans-serif;
            margin-bottom: 20px;
        }

        .policy-container {
            max-width: 900px;
            margin: -40px auto 100px;
            background: white;
            padding: 60px;
            border-radius: 30px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.05);
            position: relative;
            z-index: 10;
        }

        .policy-section {
            margin-bottom: 40px;
        }

        .policy-section h2 {
            color: var(--primary-red);
            font-size: 1.8rem;
            margin-bottom: 20px;
            border-bottom: 2px solid #f0f0f0;
            padding-bottom: 10px;
        }

        .policy-section p {
            line-height: 1.8;
            margin-bottom: 15px;
            color: #555;
        }

        .policy-section ul {
            padding-left: 20px;
            margin-bottom: 20px;
        }

        .policy-section ul li {
            margin-bottom: 10px;
            line-height: 1.6;
            color: #555;
        }

        .last-updated {
            font-style: italic;
            color: #888;
            margin-top: 50px;
            text-align: center;
            border-top: 1px solid #eee;
            padding-top: 20px;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            color: var(--primary-red);
            text-decoration: none;
            font-weight: 700;
            margin-bottom: 30px;
            transition: transform 0.3s ease;
        }

        .back-link:hover {
            transform: translateX(-5px);
        }

        @media (max-width: 768px) {
            .policy-container {
                padding: 30px;
                margin-top: -20px;
                border-radius: 0;
            }
            .policy-header h1 {
                font-size: 2rem;
            }
        }
    </style>
@endpush

@section('navbar')
    <nav class="navbar scrolled">
        <div class="container">
            <div class="nav-wrapper">
                <a href="{{ route('home') }}" class="logo-link">
                    <img src="{{ asset('Imagenes/Logo avicola la dominga.jpeg') }}" alt="Logo La Dominga" class="logo">
                </a>
                <ul class="nav-menu">
                    <li><a href="{{ route('home') }}" class="nav-link">Volver al Inicio</a></li>
                </ul>
            </div>
        </div>
    </nav>
@endsection

@section('body_class', 'policy-page')

@section('content')
    <header class="policy-header">
        <div class="container">
            <h1>Tratamiento de Datos Personales</h1>
            <p>Comprometidos con la seguridad y privacidad de nuestra comunidad.</p>
        </div>
    </header>

    <main class="container">
        <div class="policy-container">
            <a href="{{ route('home') }}" class="back-link">← Volver al sitio principal</a>
            
            <section class="policy-section">
                <h2>1. Identificación del Responsable</h2>
                <p><strong>AVÍCOLA LA DOMINGA S.A.S.</strong>, con domicilio principal en el Huila, Colombia, es responsable del tratamiento de sus datos personales. Nuestra empresa se compromete a proteger la privacidad de proveedores, clientes, empleados y visitantes del sitio web.</p>
            </section>

            <section class="policy-section">
                <h2>2. Finalidad del Tratamiento</h2>
                <p>Los datos personales recolectados a través de formularios de contacto, PQRS y registros de bioseguridad serán utilizados para:</p>
                <ul>
                    <li>Gestión de solicitudes de información comercial de productos (Huevos y Germinga).</li>
                    <li>Atención y seguimiento de Quejas, Sugerencias y Reclamos (PQRS).</li>
                    <li>Cumplimiento de protocolos legales de bioseguridad en nuestras granjas.</li>
                    <li>Envío de información sobre promociones, novedades y catálogos (previa autorización).</li>
                    <li>Gestión administrativa y contable de proveedores y clientes.</li>
                </ul>
            </section>

            <section class="policy-section">
                <h2>3. Derechos del Titular</h2>
                <p>Usted, como titular de los datos, tiene derecho a:</p>
                <ul>
                    <li>Conocer, actualizar y rectificar su información personal.</li>
                    <li>Solicitar prueba de la autorización otorgada.</li>
                    <li>Ser informado sobre el uso que se le ha dado a sus datos.</li>
                    <li>Revocar la autorización o solicitar la supresión del dato cuando no se respeten principios legales.</li>
                    <li>Acceder de forma gratuita a sus datos personales tratados.</li>
                </ul>
            </section>

            <section class="policy-section">
                <h2>4. Procedimiento para ejercer sus derechos</h2>
                <p>Para realizar cualquier consulta, actualización o retiro de sus datos, puede comunicarse con nuestra área administrativa a través de los siguientes canales:</p>
                <ul>
                    <li><strong>Correo electrónico:</strong> comercial@ladominga.com.co</li>
                    <li><strong>Teléfono/WhatsApp:</strong> +57 320 352 0121</li>
                    <li><strong>Ubicación Física:</strong> Instalaciones Avícola La Dominga.</li>
                </ul>
            </section>

            <section class="policy-section">
                <h2>5. Seguridad de la Información</h2>
                <p>Contamos con medidas técnicas y administrativas de seguridad para evitar el acceso no autorizado, pérdida, alteración o uso indebido de sus datos. El acceso a la información personal está restringido únicamente al personal autorizado para el cumplimiento de las finalidades mencionadas.</p>
            </section>

            <div class="last-updated">
                <p>Última actualización: Febrero de 2026</p>
                <p>Avícola La Dominga - Del campo a su mesa con integridad.</p>
            </div>
        </div>
    </main>
@endsection
