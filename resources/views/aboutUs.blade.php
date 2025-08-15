@extends('layouts.app')

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-xl-10 col-lg-11">
                <div class="card overflow-hidden border-0 shadow-sm">
                    <div class="card-body p-0">
                        <div class="row g-0">
                            <!-- Bannière image avec superposition de texte -->
                            <div class="col-12 position-relative bg-dark" style="height: 300px;">
                                <!-- <img src="{{ asset('assets/img/banner/banner-bg.jpg') }}" alt="Douxelia" class="w-100 h-100" style="object-fit: cover; opacity: 0.6;"> -->
                                <div class="position-absolute top-50 start-50 translate-middle text-center text-white">
                                    <h1 class="fw-bold mb-0">QUI SOMMES-NOUS</h1>
                                </div>
                            </div>

                            <!-- Contenu principal -->
                            <div class="col-12">
                                <div class="p-4 p-md-5">
                                    <div class="row mb-5">
                                        <div class="col-md-6 mb-4 mb-md-0">
                                            <h3 class="fw-bold text-primary mb-4">Notre Histoire</h3>
                                            <p class="text-muted">
                                                Fondée à Abidjan, Douxelia est une marque de Boue Company spécialisée dans la distribution de produits cosmétiques, de literie, d'ameublement, de chaussures, de baskets et de vêtements streetwear de qualité.
                                            </p>
                                            <p class="text-muted">
                                                Notre mission est simple : vous offrir des produits de qualité qui allient confort, style et durabilité, le tout à des prix accessibles et avec un service client irréprochable.
                                            </p>
                                        </div>
                                        <div class="col-md-6">
                                            <h3 class="fw-bold text-primary mb-4">Notre Vision</h3>
                                            <p class="text-muted">
                                                Nous aspirons à devenir la référence en Côte d'Ivoire dans nos domaines d'activité en proposant une expérience d'achat en ligne fluide et sécurisée.
                                            </p>
                                            <p class="text-muted">
                                                Chez Douxelia, nous croyons que chaque client mérite le meilleur, c'est pourquoi nous sélectionnons rigoureusement chaque produit proposé sur notre plateforme.
                                            </p>
                                        </div>
                                    </div>

                                    <div class="row mb-5">
                                        <div class="col-12">
                                            <h3 class="fw-bold text-primary mb-4">Nos Valeurs</h3>
                                            <div class="row g-4">
                                                <div class="col-md-4">
                                                    <div class="card h-100 border-0 shadow-sm">
                                                        <div class="card-body text-center p-4">
                                                            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 60px; height: 60px;">
                                                                <i class="fas fa-medal fa-2x"></i>
                                                            </div>
                                                            <h5 class="fw-bold">Qualité</h5>
                                                            <p class="text-muted mb-0">Nous nous engageons à proposer uniquement des produits qui répondent à nos standards de qualité élevés.</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="card h-100 border-0 shadow-sm">
                                                        <div class="card-body text-center p-4">
                                                            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 60px; height: 60px;">
                                                                <i class="fas fa-handshake fa-2x"></i>
                                                            </div>
                                                            <h5 class="fw-bold">Confiance</h5>
                                                            <p class="text-muted mb-0">Nous bâtissons des relations de confiance durables avec nos clients à travers l'honnêteté et la transparence.</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="card h-100 border-0 shadow-sm">
                                                        <div class="card-body text-center p-4">
                                                            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 60px; height: 60px;">
                                                                <i class="fas fa-heart fa-2x"></i>
                                                            </div>
                                                            <h5 class="fw-bold">Satisfaction</h5>
                                                            <p class="text-muted mb-0">La satisfaction de nos clients est notre priorité absolue et guide toutes nos décisions.</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-12">
                                            <h3 class="fw-bold text-primary mb-4">Contactez-Nous</h3>
                                            <div class="row g-4">
                                                <div class="col-md-6">
                                                    <div class="d-flex mb-3">
                                                        <div class="flex-shrink-0">
                                                            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                                                <i class="fas fa-map-marker-alt"></i>
                                                            </div>
                                                        </div>
                                                        <div class="flex-grow-1 ms-3">
                                                            <h5 class="fw-bold">Adresse</h5>
                                                            <p class="text-muted mb-0">Abidjan – Cocody Riviera Deux, Abobo</p>
                                                        </div>
                                                    </div>

                                                    <div class="d-flex mb-3">
                                                        <div class="flex-shrink-0">
                                                            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                                                <i class="fas fa-phone"></i>
                                                            </div>
                                                        </div>
                                                        <div class="flex-grow-1 ms-3">
                                                            <h5 class="fw-bold">Téléphone</h5>
                                                            <p class="text-muted mb-0">0142397104</p>
                                                        </div>
                                                    </div>

                                                    <div class="d-flex">
                                                        <div class="flex-shrink-0">
                                                            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                                                <i class="fas fa-envelope"></i>
                                                            </div>
                                                        </div>
                                                        <div class="flex-grow-1 ms-3">
                                                            <h5 class="fw-bold">Email</h5>
                                                            <p class="text-muted mb-0">
                                                                <a href="mailto:douxeliaboutique@gmail.com" class="text-decoration-none text-muted">douxeliaboutique@gmail.com</a>
                                                            </p>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-md-6">
                                                    <form method="POST" action="{{ route('aboutUs.message') }}">
                                                        @csrf

                                                        @auth
                                                            <input type="hidden" name="user_id" value="{{ Auth::user()->id }}">
                                                            <div class="mb-3">
                                                                <input type="text" name = "nom" class="form-control" readonly value="{{ Auth::user()->fullname }}" >
                                                            </div>
                                                            <div class="mb-3">
                                                                <input type="text" name = "email" class="form-control" readonly value="{{ Auth::user()->email }}" >
                                                            </div>
                                                        @else
                                                            <div class="mb-3">
                                                                <input type="text" name="nom" class="form-control" placeholder="Votre nom" required>
                                                            </div>
                                                            <div class="mb-3">
                                                                <input type="text" name="email" class="form-control" placeholder="Votre mail" required>
                                                            </div>
                                                        @endauth

                                                        <div class="mb-3">
                                                            <textarea name="message" class="form-control" rows="4" placeholder="Votre message" required></textarea>
                                                        </div>
                                                        <button type="submit" class="btn btn-primary text-white fw-bold px-4">ENVOYER</button>
                                                    </form>

                                                    @if(session('success'))
                                                        <div class="alert alert-success mt-2">
                                                            {{ session('success') }}
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
