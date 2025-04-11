@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-xl-10 col-lg-11">
            <div class="card overflow-hidden border-0 shadow-lg">
                <div class="row g-0">
                    <!-- Colonne gauche - Image et appel à l'inscription -->
                    <div class="col-md-6 bg-dark d-none d-md-block position-relative">
                        <div class="h-100 d-flex align-items-center justify-content-center overflow-hidden" style="min-height: 500px;">
                            <img src="{{ asset('assets/img/douxelia_login.jpg') }}" alt="Background Image" class="position-absolute w-100 h-100" style="object-fit: cover; opacity: 0.5; top: 0; left: 0;">
                            <div class="text-center text-white p-4 position-relative z-index-1">
                                <h2 class="mb-4 fw-bold">Nouveau sur notre site ?</h2>
                                <p class="mb-4">Des avancées sont réalisées chaque jour dans la science et la technologie, et en voici un bon exemple</p>
                                <a href="{{ route('register') }}" class="btn btn-primary btn-lg px-4 py-2 fw-bold">CRÉER UN COMPTE</a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Colonne droite - Formulaire de connexion -->
                    <div class="col-md-6">
                        <div class="p-4 p-md-5">
                            <h3 class="text-center mb-4 fw-bold">CONNECTEZ-VOUS</h3>
                            
                            <form method="POST" action="{{ route('login') }}">
                                @csrf
                                
                                <div class="mb-4">
                                    <input id="email" type="email" 
                                           class="form-control @error('email') is-invalid @enderror" 
                                           name="email" value="{{ old('email') }}" 
                                           placeholder="Adresse e-mail" required autocomplete="email" autofocus>
                                    
                                    @error('email')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                
                                <div class="mb-4">
                                    <input id="password" type="password" 
                                           class="form-control @error('password') is-invalid @enderror" 
                                           name="password" placeholder="Mot de passe" 
                                           required autocomplete="current-password">
                                    
                                    @error('password')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                
                                <div class="mb-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                        <label class="form-check-label" for="remember">
                                            Se souvenir de moi
                                        </label>
                                    </div>
                                </div>
                                
                                <div class="mb-4">
                                    <button type="submit" class="btn btn-primary w-100">
                                        CONNEXION
                                    </button>
                                </div>
                                
                                <div class="text-center">
                                    @if (Route::has('password.request'))
                                        <a class="text-secondary" href="{{ route('password.request') }}">
                                            Mot de passe oublié ?
                                        </a>
                                    @endif
                                </div>
                            </form>
                            
                            <!-- Lien d'inscription uniquement pour mobile -->
                            <div class="d-block d-md-none text-center mt-4">
                                <p>Nouveau sur notre site ?</p>
                                <a href="{{ route('register') }}" class="btn btn-outline-secondary">CRÉER UN COMPTE</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection