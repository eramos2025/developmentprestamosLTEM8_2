{{--
    ═══════════════════════════════════════════════════════════════════
    PARTIAL: _sidebar_menu.blade.php
    ═══════════════════════════════════════════════════════════════════
    Menú lateral dinámico de AdminLTE con @can para mostrar/ocultar
    opciones según los permisos del usuario autenticado.

    Incluir en el layout principal:
        @include('admin.layouts.partials._sidebar_menu')
    ═══════════════════════════════════════════════════════════════════
--}}

<nav class="mt-2">
    <ul class="nav nav-pills nav-sidebar flex-column"
        data-widget="treeview"
        role="menu"
        data-accordion="false">

        {{-- ── DASHBOARD ──────────────────────────────────────────────── --}}
        <li class="nav-item">
            <a href="{{ route('admin.dashboard') }}"
               class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="nav-icon fas fa-tachometer-alt"></i>
                <p>Dashboard</p>
            </a>
        </li>

        {{-- ── CONFIGURACIÓN (solo ADMINISTRADOR) ────────────────────── --}}
        @can('configuracion.index')
        <li class="nav-item">
            <a href="{{ route('admin.configuracion.index') }}"
               class="nav-link {{ request()->routeIs('admin.configuracion.*') ? 'active' : '' }}">
                <i class="nav-icon fas fa-cog"></i>
                <p>Configuración</p>
            </a>
        </li>
        @endcan

        {{-- ── SEDES (solo ADMINISTRADOR) ─────────────────────────────── --}}
        @can('sedes.index')
        <li class="nav-item">
            <a href="{{ route('admin.sedes.index') }}"
               class="nav-link {{ request()->routeIs('admin.sedes.*') ? 'active' : '' }}">
                <i class="nav-icon fas fa-building"></i>
                <p>Sedes</p>
            </a>
        </li>
        @endcan

        {{-- ── SEGURIDAD (Roles + Usuarios) ───────────────────────────── --}}
        @if(auth()->user()->can('roles.index') || auth()->user()->can('usuarios.index'))
        <li class="nav-item has-treeview {{ request()->routeIs('admin.roles.*') || request()->routeIs('admin.usuarios.*') ? 'menu-open' : '' }}">
            <a href="#" class="nav-link {{ request()->routeIs('admin.roles.*') || request()->routeIs('admin.usuarios.*') ? 'active' : '' }}">
                <i class="nav-icon fas fa-users-cog"></i>
                <p>
                    Seguridad
                    <i class="right fas fa-angle-left"></i>
                </p>
            </a>
            <ul class="nav nav-treeview">
                @can('roles.index')
                <li class="nav-item">
                    <a href="{{ route('admin.roles.index') }}"
                       class="nav-link {{ request()->routeIs('admin.roles.*') ? 'active' : '' }}">
                        <i class="fas fa-shield-alt nav-icon"></i>
                        <p>Roles</p>
                    </a>
                </li>
                @endcan

                @can('usuarios.index')
                <li class="nav-item">
                    <a href="{{ route('admin.usuarios.index') }}"
                       class="nav-link {{ request()->routeIs('admin.usuarios.*') ? 'active' : '' }}">
                        <i class="fas fa-user nav-icon"></i>
                        <p>Usuarios</p>
                    </a>
                </li>
                @endcan
            </ul>
        </li>
        @endif

        {{-- ── CATÁLOGOS (Tipo Préstamo) ───────────────────────────────── --}}
        @can('tipo_prestamos.index')
        <li class="nav-item has-treeview {{ request()->routeIs('admin.tipo_prestamos.*') ? 'menu-open' : '' }}">
            <a href="#" class="nav-link {{ request()->routeIs('admin.tipo_prestamos.*') ? 'active' : '' }}">
                <i class="nav-icon fas fa-tags"></i>
                <p>
                    Catálogos
                    <i class="right fas fa-angle-left"></i>
                </p>
            </a>
            <ul class="nav nav-treeview">
                <li class="nav-item">
                    <a href="{{ route('admin.tipo_prestamos.index') }}"
                       class="nav-link {{ request()->routeIs('admin.tipo_prestamos.*') ? 'active' : '' }}">
                        <i class="fas fa-list nav-icon"></i>
                        <p>Tipo Préstamo</p>
                    </a>
                </li>
            </ul>
        </li>
        @endcan

        {{-- ── CLIENTES ────────────────────────────────────────────────── --}}
        @can('clientes.index')
        <li class="nav-item">
            <a href="{{ route('admin.clientes.index') }}"
               class="nav-link {{ request()->routeIs('admin.clientes.*') ? 'active' : '' }}">
                <i class="nav-icon fas fa-users"></i>
                <p>Clientes</p>
            </a>
        </li>
        @endcan

        {{-- ── INVERSIONISTAS ──────────────────────────────────────────── --}}
        @can('inversionistas.index')
        <li class="nav-item">
            <a href="{{ route('admin.inversionistas.index') }}"
               class="nav-link {{ request()->routeIs('admin.inversionistas.*') ? 'active' : '' }}">
                <i class="nav-icon fas fa-hand-holding-usd"></i>
                <p>Inversionistas</p>
            </a>
        </li>
        @endcan

        {{-- ── PRÉSTAMOS ───────────────────────────────────────────────── --}}
        @can('prestamos.index')
        <li class="nav-item">
            <a href="{{ route('admin.prestamos.index') }}"
               class="nav-link {{ request()->routeIs('admin.prestamos.*') ? 'active' : '' }}">
                <i class="nav-icon fas fa-file-invoice-dollar"></i>
                <p>Préstamos</p>
            </a>
        </li>
        @endcan

        {{-- ── PAGOS ───────────────────────────────────────────────────── --}}
        @can('pagos.index')
        <li class="nav-item">
            <a href="#"
               class="nav-link {{ request()->routeIs('admin.pagos.*') ? 'active' : '' }}">
                <i class="nav-icon fas fa-money-bill-wave"></i>
                <p>Pagos</p>
            </a>
        </li>
        @endcan

        {{-- ── APROBACIONES (no para AGENTE) ──────────────────────────── --}}
        @can('aprobaciones.index')
        <li class="nav-item">
            <a href="#"
               class="nav-link {{ request()->routeIs('admin.aprobaciones.*') ? 'active' : '' }}">
                <i class="nav-icon fas fa-check-double"></i>
                <p>Aprobaciones</p>
            </a>
        </li>
        @endcan

        {{-- ── REPORTES ─────────────────────────────────────────────────── --}}
        @can('reportes.index')
        <li class="nav-item">
            <a href="#"
               class="nav-link {{ request()->routeIs('admin.reportes.*') ? 'active' : '' }}">
                <i class="nav-icon fas fa-chart-bar"></i>
                <p>Reportes</p>
            </a>
        </li>
        @endcan

    </ul>
</nav>
