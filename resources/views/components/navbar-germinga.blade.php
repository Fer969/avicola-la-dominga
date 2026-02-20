<nav class="navbar navbar-germinga">
    <div class="container">
        <div class="nav-wrapper">
            <div class="logo-container dual-logo">
                <a href="{{ route('home') }}" class="logo-link">
                    <img src="{{ asset('Imagenes/Logo avicola la dominga.jpeg') }}" alt="Logo Avícola La Dominga" class="logo logo-main">
                </a>
                <span class="logo-separator">|</span>
                <a href="{{ route('germinga') }}" class="logo-link">
                    <img src="{{ asset('Imagenes/logo-germinga.png') }}" alt="Logo Germinga" class="logo logo-germinga">
                </a>
            </div>
            <ul class="nav-menu" id="navMenu">
                <li><a href="{{ route('home') }}" class="nav-link">Inicio</a></li>
                <li><a href="{{ route('home') }}#productos" class="nav-link">Productos</a></li>
                <li><a href="{{ route('germinga') }}" class="nav-link active">Germinga</a></li>
                <li><a href="{{ route('pqrs') }}" class="nav-link">Quejas y Reclamos</a></li>
                <li><a href="{{ route('home') }}#contacto" class="nav-link">Contacto</a></li>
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
                <li><a href="{{ route('files.index') }}" class="nav-link nav-cta-archivos">Archivos</a></li>
            </ul>
            <div class="hamburger" id="hamburger">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </div>
</nav>
