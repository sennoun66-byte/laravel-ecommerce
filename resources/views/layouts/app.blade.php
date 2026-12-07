<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Shopping')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .app-navbar {
            background: linear-gradient(135deg, #0d6efd 0%, #6610f2 100%);
        }
        .brand-logo {
            width: 38px;
            height: 38px;
            border-radius: 12px;
            background: rgba(255, 255, 255, .2);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
        }
        .nav-pill {
            color: rgba(255, 255, 255, .85) !important;
            border-radius: 50rem;
            padding: .45rem 1rem !important;
            font-weight: 500;
            transition: background .15s;
        }
        .nav-pill:hover {
            background: rgba(255, 255, 255, .15);
            color: #fff !important;
        }
        .nav-pill.active {
            background: #fff;
            color: #0d6efd !important;
        }
        .user-avatar {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: #fff;
            color: #0d6efd;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .user-toggle {
            border: 1px solid rgba(255, 255, 255, .45);
            border-radius: 50rem;
            padding: .25rem .9rem .25rem .3rem;
            color: #fff;
            background: transparent;
        }
        .user-toggle:hover,
        .user-toggle.show {
            background: rgba(255, 255, 255, .15);
            color: #fff;
        }
    </style>
</head>
<body class="bg-light d-flex flex-column min-vh-100">

@php
    $cartCount = 0;
    if (auth()->check()) {
        $navCart = \App\Models\Cart::where('user_id', auth()->id())->first();
        $cartCount = $navCart ? (int) $navCart->items()->sum('quantity') : 0;
    }
@endphp

<nav class="navbar navbar-expand-lg navbar-dark app-navbar sticky-top shadow">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="{{ url('/') }}">
            <span class="brand-logo">🛍️</span>
            Shopping
        </a>

        <button class="navbar-toggler border-0" type="button"
                data-bs-toggle="collapse" data-bs-target="#mainNav" aria-label="Menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto gap-lg-1 mt-3 mt-lg-0">
                <li class="nav-item">
                    <a class="nav-link nav-pill {{ request()->is('/') ? 'active' : '' }}"
                       href="{{ url('/') }}">Accueil</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link nav-pill {{ request()->routeIs('products.*') ? 'active' : '' }}"
                       href="{{ route('products.index') }}">Produits</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link nav-pill {{ request()->routeIs('categories.*') ? 'active' : '' }}"
                       href="{{ route('categories.index') }}">Catégories</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link nav-pill {{ request()->routeIs('cart.*') ? 'active' : '' }}"
                       href="{{ route('cart.index') }}">
                        🛒 Panier
                        @if ($cartCount > 0)
                            <span class="badge rounded-pill bg-danger ms-1">{{ $cartCount }}</span>
                        @endif
                    </a>
                </li>
                @can('access-admin')
                    <li class="nav-item">
                        <a class="nav-link nav-pill {{ request()->routeIs('admin') ? 'active' : '' }}"
                           href="{{ route('admin') }}">⚙️ Admin</a>
                    </li>
                @endcan
            </ul>

            <div class="d-flex align-items-center gap-2 mt-3 mt-lg-0">
                @auth
                    <div class="dropdown">
                        <button class="btn user-toggle d-flex align-items-center gap-2 dropdown-toggle"
                                type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                            <span>{{ auth()->user()->name }}</span>
                        </button>

                        <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2">
                            <li class="px-3 py-2">
                                <div class="fw-semibold">{{ auth()->user()->name }}</div>
                                <div class="small text-muted">{{ auth()->user()->email }}</div>
                                @can('access-admin')
                                    <span class="badge bg-warning text-dark mt-1">Administrateur</span>
                                @else
                                    <span class="badge bg-primary mt-1">Client</span>
                                @endcan
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="{{ route('dashboard') }}">📊 Tableau de bord</a></li>
                            <li><a class="dropdown-item" href="{{ route('cart.index') }}">🛒 Mon panier</a></li>
                            @can('access-admin')
                                <li><a class="dropdown-item" href="{{ route('admin') }}">⚙️ Administration</a></li>
                            @endcan
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">🚪 Déconnexion</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline-light rounded-pill px-3">Connexion</a>
                    <a href="{{ route('register') }}" class="btn btn-light text-primary fw-semibold rounded-pill px-3">Inscription</a>
                @endauth
            </div>
        </div>
    </div>
</nav>

<main class="container py-4 flex-grow-1">
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger shadow-sm">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</main>

<footer class="bg-white border-top py-3 mt-auto">
    <div class="container d-flex justify-content-between flex-wrap gap-2 small text-muted">
        <span>🛍️ Shopping · Mini projet Laravel</span>
        <span>© {{ date('Y') }} Tous droits réservés</span>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>