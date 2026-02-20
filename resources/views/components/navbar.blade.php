<nav class="navbar">
    <div class="container">
        <div class="nav-wrapper">
            <div class="logo-container">
                <a href="{{ route('home') }}">
                    <img src="{{ asset('Imagenes/Logo avicola la dominga.jpeg') }}" alt="Logo Avícola La Dominga" class="logo">
                </a>
            </div>
            <ul class="nav-menu" id="navMenu">
                <li><a href="{{ route('home') }}#inicio" class="nav-link">Inicio</a></li>
                <li><a href="{{ route('home') }}#productos" class="nav-link">Productos</a></li>
                <li><a href="{{ route('germinga') }}" class="nav-link nav-cta-germinga">Germinga Compost</a></li>
                <li class="dropdown">
                    <a href="javascript:void(0)" class="nav-link dropdown-toggle">Conócenos ▼</a>
                    <ul class="dropdown-menu">
                        <li><a href="{{ route('home') }}#granja">Nuestra Granja</a></li>
                        <li><a href="{{ route('home') }}#recetas">Recetas Saludables</a></li>
                        <li><a href="{{ route('pqrs') }}">Quejas y Reclamos</a></li>
                    </ul>
                </li>
                @auth
                    <li class="dropdown">
                        <a href="javascript:void(0)" class="nav-link dropdown-toggle">{{ Auth::user()->name }} ▼</a>
                        <ul class="dropdown-menu">
                            <li><a href="{{ route('dashboard') }}">Panel de Control</a></li>
                            <li><a href="{{ route('profile.edit') }}">Mi Perfil</a></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <a href="{{ route('logout') }}" onclick="event.preventDefault(); this.closest('form').submit();">Cerrar Sesión</a>
                                </form>
                            </li>
                        </ul>
                    </li>
                @else
                    <li><a href="{{ route('register') }}" class="nav-link">Registrarse</a></li>
                @endauth
                <li><a href="{{ route('files.index') }}" class="nav-link nav-cta-archivos">Archivos Personal Autorizado</a></li>
                <li><a href="{{ route('home') }}#contacto" class="nav-link nav-cta-contacto">Contacto</a></li>

            </ul>
            <div class="hamburger" id="hamburger">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </div>
</nav>
