<style>

</style>

<nav class="sidebar sidebar-offcanvas custom-sidebar" id="sidebar">
    <ul class="nav pt-5">
        
        <li class="nav-item mb-1">
            <a class="nav-link {{ request()->routeIs('dashboard.index') ? 'active' : '' }}" href="{{ route('dashboard.index') }}">
                <i class="menu-icon mdi mdi-view-dashboard-outline icon-blue"></i>
                <span class="menu-title">Dashboard</span>
            </a>
        </li>
        @role('admin')
        <li class="nav-item mb-1">
            <a class="nav-link {{ request()->routeIs('categories.index') ? 'active' : '' }}" href="{{ route('categories.index') }}">
                <i class="menu-icon mdi mdi-shape-outline icon-green"></i>
                <span class="menu-title">Categorias</span>
            </a>
        </li>

        <li class="nav-item mb-1">
            <a class="nav-link {{ request()->routeIs('products.index') ? 'active' : '' }}" href="{{ route('products.index') }}">
                <i class="menu-icon mdi mdi-package-variant-closed icon-purple"></i>
                <span class="menu-title">Produtos</span>
            </a>
        </li>

        <li class="nav-item mb-1">
            <a class="nav-link {{ request()->routeIs('broken-products.index') ? 'active' : '' }}" href="{{ route('broken-products.index') }}">
                <i class="menu-icon mdi mdi-alert-octagon-outline icon-red"></i>
                <span class="menu-title">Quebras</span>
            </a>
        </li>

        <li class="nav-item mb-1">
            <a class="nav-link {{ request()->routeIs('debts.index') ? 'active' : '' }}" href="{{ route('debts.index') }}">
                <i class="menu-icon mdi mdi-cash-minus icon-orange"></i>
                <span class="menu-title">Dívidas</span>
            </a>
        </li>

        <li class="nav-item mb-1">
            <a class="nav-link {{ request()->routeIs('warehouses.index') ? 'active' : '' }}" href="{{ route('warehouses.index') }}">
                <i class="menu-icon mdi mdi-home-analytics icon-gray"></i>
                <span class="menu-title">Armazém</span>
            </a>
        </li>

        <li class="nav-item mb-1">
            <a class="nav-link {{ request()->routeIs('stocks.index') ? 'active' : '' }}" href="{{ route('stocks.index') }}">
                <i class="menu-icon mdi mdi-warehouse icon-gray"></i>
                <span class="menu-title">Estoque</span>
            </a>
        </li>

        <li class="nav-item mb-1">
            <a class="nav-link {{ request()->routeIs('expenses.index') ? 'active' : '' }}" href="{{ route('expenses.index') }}">
                <i class="menu-icon mdi mdi-cash-check icon-dark-red"></i>
                <span class="menu-title">Despesas</span>
            </a>
        </li>
        @endrole

        <li class="nav-item mb-1">
            <a class="nav-link {{ request()->routeIs('sales.index') ? 'active' : '' }}" href="{{ route('sales.index') }}">
                <i class="menu-icon mdi mdi-cart-outline icon-blue"></i>
                <span class="menu-title">Vendas</span>
            </a>
        </li>
    </ul>
</nav>