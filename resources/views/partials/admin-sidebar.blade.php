<nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block bg-light sidebar collapse">
    <div class="position-sticky pt-3">
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                    <i class="bi bi-speedometer2 me-2"></i>
                    Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.commandes.*') ? 'active' : '' }}" href="{{ route('admin.commandes.index') }}">
                    <i class="bi bi-receipt me-2"></i>
                    Commandes
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.produits.*') ? 'active' : '' }}" href="{{ route('admin.produits.index') }}">
                    <i class="bi bi-box-seam me-2"></i>
                    Produits
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}" href="{{ route('admin.categories.index') }}">
                    <i class="bi bi-tags me-2"></i>
                    Catégories
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.utilisateurs.*') ? 'active' : '' }}" href="{{ route('admin.utilisateurs.index') }}">
                    <i class="bi bi-people me-2"></i>
                    Clients
                </a>
            </li>
        </ul>

        <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-4 mb-1 text-muted">
            <span>Rapports (Exemple)</span>
        </h6>
        <ul class="nav flex-column mb-2">
            <li class="nav-item">
                <a class="nav-link" href="#">
                    <i class="bi bi-file-earmark-bar-graph me-2"></i>
                    Ventes mensuelles
                </a>
            </li>
            {{-- Ajoutez d'autres liens de rapport ici --}}
        </ul>
    </div>
</nav>
