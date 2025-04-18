@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-xl-10 col-lg-11">
            <div class="card overflow-hidden border-0 shadow-lg">
                <div class="row g-0">
                    <!-- Colonne gauche - Image et appel à la connexion -->
                    <div class="col-md-6 bg-dark d-none d-md-block position-relative">
                        <div class="h-100 d-flex align-items-center justify-content-center overflow-hidden" style="min-height: 500px;">
                            <img src="{{ asset('assets/img/douxelia_login.jpg') }}" alt="Background Image" class="position-absolute w-100 h-100" style="object-fit: cover; opacity: 0.5; top: 0; left: 0;">
                            <div class="text-center text-white p-4 position-relative z-index-1">
                                <h2 class="mb-4 fw-bold">Déjà membre ?</h2>
                                <p class="mb-4">Connectez-vous à votre compte pour accéder à toutes les fonctionnalités et services de notre plateforme</p>
                                <a href="{{ route('login') }}" class="btn btn-primary text-white btn-lg px-4 py-2 fw-bold">SE CONNECTER</a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Colonne droite - Formulaire d'inscription -->
                    <div class="col-md-6">
                        <div class="p-4 p-md-5">
                            <h3 class="text-center mb-4 fw-bold">CRÉER UN COMPTE</h3>
                            
                            <form method="POST" action="{{ route('register') }}" class="needs-validation" novalidate>
                                @csrf

                                <div class="mb-3">
                                    <input id="name" type="text" 
                                           class="form-control @error('name') is-invalid @enderror" 
                                           name="name" value="{{ old('name') }}" 
                                           placeholder="Nom" required autocomplete="name" autofocus>
                                    @error('name')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <input id="first_name" type="text" 
                                           class="form-control @error('name') is-invalid @enderror" 
                                           name="last_name" value="{{ old('last_name') }}" 
                                           placeholder="Prénoms" required autocomplete="last_name" autofocus>
                                    @error('last_name')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <input id="email" type="email" 
                                           class="form-control @error('email') is-invalid @enderror" 
                                           name="email" value="{{ old('email') }}" 
                                           placeholder="Adresse email" required autocomplete="email">
                                    @error('email')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <input id="password" type="password" 
                                           class="form-control @error('password') is-invalid @enderror" 
                                           name="password" placeholder="Mot de passe" 
                                           required autocomplete="new-password">
                                    @error('password')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div class="mb-4">
                                    <input id="password-confirm" type="password" 
                                           class="form-control" 
                                           name="password_confirmation" 
                                           placeholder="Confirmer mot de passe" 
                                           required autocomplete="new-password">
                                </div>

                                <div class="mb-4">
                                    <button type="submit" class="btn btn-primary text-white w-100 py-2 fw-bold">
                                        S'INSCRIRE
                                    </button>
                                </div>
                            </form>
                            
                            <!-- Lien de connexion uniquement pour mobile -->
                            <div class="d-block d-md-none text-center mt-4">
                                <p>Déjà membre ?</p>
                                <a href="{{ route('login') }}" class="btn btn-outline-secondary">SE CONNECTER</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection