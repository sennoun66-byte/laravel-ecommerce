@extends('layouts.guest')

@section('title', 'Connexion')

@section('content')
<div class="card auth-card shadow-lg mt-5">
    <div class="card-body p-4 p-md-5 pt-0">
        <div class="brand-badge">🛍️</div>

        <h1 class="h3 text-center fw-bold mb-1">Bienvenue</h1>
        <p class="text-center text-muted mb-4">Connectez-vous pour accéder à votre compte</p>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="form-floating mb-3">
                <input type="email" id="email" name="email" value="{{ old('email') }}"
                       class="form-control @error('email') is-invalid @enderror"
                       placeholder="Email" required autofocus>
                <label for="email">Email</label>
            </div>

            <div class="input-group mb-3">
                <div class="form-floating">
                    <input type="password" id="password" name="password"
                           class="form-control @error('password') is-invalid @enderror"
                           placeholder="Mot de passe" required>
                    <label for="password">Mot de passe</label>
                </div>
                <button type="button" id="togglePassword" class="btn btn-outline-secondary"
                        title="Afficher / masquer">👁️</button>
            </div>

            <div class="form-check mb-4">
                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                <label class="form-check-label" for="remember">Se souvenir de moi</label>
            </div>

            <button type="submit" class="btn btn-gradient btn-lg w-100">Se connecter</button>
        </form>

        <hr class="my-4">

        <p class="text-center mb-2">
            Pas de compte ? <a href="{{ route('register') }}" class="fw-semibold">S'inscrire</a>
        </p>
        <p class="text-center mb-0">
            <a href="{{ route('products.index') }}" class="text-muted small">← Retour à la boutique</a>
        </p>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('togglePassword').addEventListener('click', function () {
        const input = document.getElementById('password');
        input.type = input.type === 'password' ? 'text' : 'password';
    });
</script>
@endpush