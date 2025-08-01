<header class="bg-white shadow-sm sticky-top">
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container">
            {{-- Logo ou Nom du site --}}
            <a class="navbar-brand fw-bold" href="{{ route('client.accueil') }}">
                {{ config('app.name', 'E-Shop') }}
            </a>

            {{-- Bouton "Hamburger" pour le mode mobile --}}
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#main-navbar" aria-controls="main-navbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="main-navbar">
                {{-- Liens de navigation principaux (à gauche) --}}
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('client.accueil') ? 'active' : '' }}" href="{{ route('client.accueil') }}">Accueil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('client.catalogue') ? 'active' : '' }}" href="{{ route('client.catalogue') }}">Catalogue</a>
                    </li>
                    {{-- Vous pouvez ajouter d'autres liens ici (ex: Contact, À propos) --}}
                </ul>

                {{-- Liens de navigation (à droite) --}}
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('client.panier.afficher') }}">
                            <i class="bi bi-cart"></i> Panier
                            {{-- Compteur d'articles dans le panier --}}
                            @php
                                $cartCount = session('panier') ? count(session('panier')) : 0;
                            @endphp
                            @if($cartCount > 0)
                                <span class="badge rounded-pill bg-danger">{{ $cartCount }}</span>
                            @endif
                        </a>
                    </li>

                    {{-- Liens conditionnels : si l'utilisateur est un invité (non connecté) --}}
                    @guest
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">Connexion</a>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-primary btn-sm" href="{{ route('register') }}">Inscription</a>
                        </li>
                    @endguest

                    {{-- Liens conditionnels : si l'utilisateur est connecté --}}
                    @auth
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-person-circle"></i> {{ Auth::user()->name }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                                <li><a class="dropdown-item" href="{{ route('client.profil.index') }}">Mon Profil</a></li>
                                <li><a class="dropdown-item" href="{{ route('client.profil.historique') }}">Mes Commandes</a></li>

                                {{-- Lien vers l'admin panel si l'utilisateur est un admin --}}
                                @if(Auth::user()->isAdmin())
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}">Administration</a></li>
                                @endif

                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    {{-- Bouton de déconnexion --}}
                                    <form method="POST" action="{{ route('logout') }}" class="mb-0">
                                        @csrf
                                        <button type="submit" class="dropdown-item">Déconnexion</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>
</header>
