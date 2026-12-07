@extends('layouts.guest')

@section('title', 'Inscription')

@section('content')
<div class="card auth-card shadow-lg mt-5">
    <div class="card-body p-4 p-md-5 pt-0">
        <div class="brand-badge">🛍️</div>

        <h1 class="h3 text-center fw-bold mb-1">Créer un compte</h1>
        <p class="text-center text-muted mb-4">Rejoignez la boutique en quelques secondes</p>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="form-floating mb-3">
                <input type="text" id="name" name="name" value="{{ old('name') }}"
                       class="form-control @error('name') is-invalid @enderror"
                       placeholder="Nom" required autofocus>
                <label for="name">Nom</label>
            </div>

            <div class="form-floating mb-3">
                <input type="email" id="email" name="email" value="{{ old('email') }}"
                       class="form-control @error('email') is-invalid @enderror"
                       placeholder="Email" required>
                <label for="email">Email</label>
            </div>

            <div class="input-group mb-3">
                <div class="form-floating">
                    <input type="password" id="password" name="password"
                           class="form-control @error('password') is-invalid @enderror"
                           placeholder="Mot de passe" required>
                    <label for="password">Mot de passe</label>
                </div>
                <button type="button" class="btn btn-outline-secondary toggle-password"
                        data-target="password" title="Afficher / masquer">👁️</button>
            </div>

            <div class="input-group mb-4">
                <div class="form-floating">
                    <input type="password" id="password_confirmation" name="password_confirmation"
                           class="form-control" placeholder="Confirmer le mot de passe" required>
                    <label for="password_confirmation">Confirmer le mot de passe</label>
                </div>
                <button type="button" class="btn btn-outline-secondary toggle-password"
                        data-target="password_confirmation" title="Afficher / masquer">👁️</button>
            </div>

            <button type="submit" class="btn btn-gradient btn-lg w-100">S'inscrire</button>
        </form>

        <hr class="my-4">

        <p class="text-center mb-2">
            Déjà inscrit ? <a href="{{ route('login') }}" class="fw-semibold">Se connecter</a>
        </p>
        <p class="text-center mb-0">
            <a href="{{ route('products.index') }}" class="text-muted small">← Retour à la boutique</a>
        </p>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('.toggle-password').forEach(function (button) {
        button.addEventListener('click', function () {
            const input = document.getElementById(button.dataset.target);
            input.type = input.type === 'password' ? 'text' : 'password';
        });
    });
</script>
@endpush