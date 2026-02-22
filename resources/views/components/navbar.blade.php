<nav class="navbar" id="mainNavbar">
    <div class="container nav-container">
        <a href="{{ route('home') }}" class="nav-brand">
            <img src="{{ asset('Imagenes/Logo avicola la dominga.jpeg') }}" alt="Avícola La Dominga" class="nav-logo">
        </a>

        <ul class="nav-list" id="navMenu">
            <li><a href="{{ route('home') }}#inicio" class="nav-item">Inicio</a></li>
            <li><a href="{{ route('catalog.index') }}" class="nav-item">Productos</a></li>
            <li><a href="{{ route('recipes.index') }}" class="nav-item">Recetas</a></li>
            <li><a href="{{ route('germinga') }}" class="nav-item nav-item--germinga">Germinga</a></li>
            <li><a href="{{ route('quote.form') }}" class="nav-item">Cotización</a></li>

            <li class="nav-dropdown">
                <button type="button" class="nav-item nav-item--trigger" aria-expanded="false" aria-haspopup="true" aria-controls="menu-conocenos">
                    Conócenos <span class="nav-chevron" aria-hidden="true">▼</span>
                </button>
                <ul id="menu-conocenos" class="nav-dropdown-menu" role="menu">
                    <li role="none"><a href="{{ route('home') }}#granja" role="menuitem">Nuestra Granja</a></li>
                    <li role="none"><a href="{{ route('home') }}#recetas" role="menuitem">Recetas Saludables</a></li>
                    <li role="none"><a href="{{ route('pqrs') }}" role="menuitem">PQRS</a></li>
                </ul>
            </li>

            @auth
                @if(Auth::user()->isAdmin())
                <li><a href="{{ route('admin.dashboard') }}" class="nav-item nav-item--admin">Admin</a></li>
                @endif
                <li class="nav-dropdown nav-dropdown--user">
                    <button type="button" class="nav-item nav-item--trigger nav-item--user" aria-expanded="false" aria-haspopup="true" aria-controls="menu-user">
                        <span class="nav-user-name">{{ Auth::user()->name }}</span>
                        <span class="nav-chevron" aria-hidden="true">▼</span>
                    </button>
                    <ul id="menu-user" class="nav-dropdown-menu nav-dropdown-menu--user" role="menu">
                        <li role="none"><a href="{{ route('dashboard') }}" role="menuitem">Panel de Control</a></li>
                        <li role="none"><a href="{{ route('profile.edit') }}" role="menuitem">Mi Perfil</a></li>
                        <li role="none"><a href="{{ route('files.index') }}" role="menuitem">Archivos Autorizados</a></li>
                        <li role="none" class="nav-dropdown-divider"></li>
                        <li role="none">
                            <form method="POST" action="{{ route('logout') }}" class="nav-logout-form">
                                @csrf
                                <button type="submit" class="nav-logout-btn" role="menuitem">Cerrar sesión</button>
                            </form>
                        </li>
                    </ul>
                </li>
            @else
                <li><a href="{{ route('register') }}" class="nav-item">Registrarse</a></li>
                <li><a href="{{ route('files.index') }}" class="nav-item nav-item--archivos">Archivos Autorizados</a></li>
            @endauth
        </ul>

        <a href="{{ route('home') }}#contacto" class="nav-cta">Contacto</a>

        <button type="button" class="nav-toggle" id="navToggle" aria-label="Abrir menú" aria-expanded="false">
            <span></span>
            <span></span>
            <span></span>
        </button>
    </div>
</nav>
