<aside class="sidebar">
    <button type="button" class="sidebar-close-btn !mt-4">
        <iconify-icon icon="radix-icons:cross-2"></iconify-icon>
    </button>
    <div>
        <a href="{{ route('admin.dashboard') }}" class="sidebar-logo">
            <img src="{{ asset('assets/images/logo.png') }}" alt="YoCiudadano" class="light-logo">
            <img src="{{ asset('assets/images/logo-light.png') }}" alt="YoCiudadano" class="dark-logo">
            <img src="{{ asset('assets/images/logo-icon.png') }}" alt="YoCiudadano" class="logo-icon">
        </a>
    </div>
    <div class="sidebar-menu-area">
        <ul class="sidebar-menu" id="sidebar-menu">

            {{-- Dashboard --}}
            <li>
                <a href="{{ route('admin.dashboard') }}"
                   class="{{ request()->routeIs('admin.dashboard') ? 'active-page' : '' }}">
                    <iconify-icon icon="solar:home-smile-angle-outline" class="menu-icon"></iconify-icon>
                    <span>Dashboard</span>
                </a>
            </li>

            <li class="sidebar-menu-group-title">Contenido</li>

            {{-- Artículos --}}
            <li class="dropdown">
                <a href="javascript:void(0)">
                    <iconify-icon icon="solar:document-text-outline" class="menu-icon"></iconify-icon>
                    <span>Notas</span>
                </a>
                <ul class="sidebar-submenu">
                    <li>
                        <a href="{{ route('admin.articulos.index') }}"
                           class="{{ request()->routeIs('admin.articulos.index') ? 'active-page' : '' }}">
                            <i class="ri-circle-fill circle-icon text-primary-600 w-auto"></i> Todas las notas
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.articulos.create') }}"
                           class="{{ request()->routeIs('admin.articulos.create') ? 'active-page' : '' }}">
                            <i class="ri-circle-fill circle-icon text-success-600 w-auto"></i> Nueva nota
                        </a>
                    </li>
                </ul>
            </li>

            {{-- Categorías --}}
            <li>
                <a href="{{ route('admin.categorias.index') }}"
                   class="{{ request()->routeIs('admin.categorias.*') ? 'active-page' : '' }}">
                    <iconify-icon icon="solar:tag-outline" class="menu-icon"></iconify-icon>
                    <span>Categorías</span>
                </a>
            </li>

            {{-- La Mensual --}}
            <li>
                <a href="{{ route('admin.mensual.index') }}"
                   class="{{ request()->routeIs('admin.mensual.*') ? 'active-page' : '' }}">
                    <iconify-icon icon="solar:calendar-mark-outline" class="menu-icon"></iconify-icon>
                    <span>La Mensual</span>
                </a>
            </li>

            {{-- Series --}}
            <li>
                <a href="{{ route('admin.series.index') }}"
                   class="{{ request()->routeIs('admin.series.*') ? 'active-page' : '' }}">
                    <iconify-icon icon="solar:book-2-outline" class="menu-icon"></iconify-icon>
                    <span>Series</span>
                </a>
            </li>

            {{-- Autores --}}
            <li>
                <a href="{{ route('admin.autores.index') }}"
                   class="{{ request()->routeIs('admin.autores.*') ? 'active-page' : '' }}">
                    <iconify-icon icon="solar:user-outline" class="menu-icon"></iconify-icon>
                    <span>Autores</span>
                </a>
            </li>

            {{-- Agenda Cultural --}}
            <li>
                <a href="{{ route('admin.eventos.index') }}"
                   class="{{ request()->routeIs('admin.eventos.*') ? 'active-page' : '' }}">
                    <iconify-icon icon="solar:calendar-outline" class="menu-icon"></iconify-icon>
                    <span>Agenda Cultural</span>
                </a>
            </li>

            <li class="sidebar-menu-group-title">Analítica</li>

            <li>
                <a href="{{ route('admin.analytics') }}"
                   class="{{ request()->routeIs('admin.analytics') ? 'active-page' : '' }}">
                    <iconify-icon icon="solar:chart-square-outline" class="menu-icon"></iconify-icon>
                    <span>Google Analytics</span>
                </a>
            </li>

            <li class="sidebar-menu-group-title">Portal</li>

            {{-- Ver portal --}}
            <li>
                <a href="{{ route('home') }}" target="_blank">
                    <iconify-icon icon="solar:eye-outline" class="menu-icon"></iconify-icon>
                    <span>Ver portal</span>
                </a>
            </li>

        </ul>
    </div>
</aside>
