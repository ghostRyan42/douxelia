<footer class="footer-area bg-dark text-white py-5">
    <div class="container">
        <div class="row g-4">
            <!-- Logo et à propos Column -->
            <div class="col-lg-3 col-md-6">
                <div class="footer-widget">
                    <div class="mb-4 bg-white rounded" style="width: fit-content;">
                        <img src="{{ asset('assets/logo/logo_douxelia.png') }}" alt="Douxelia" class="img-fluid" style="max-height: 60px;">
                    </div>
                    <p class="text-light-50 mb-4">
                        Fondée à Abidjan, Douxelia est une marque de Boue Company spécialisée dans la distribution de produits de qualité et au style unique.
                    </p>
                    <div class="social-icons">
                        <a href="https://www.facebook.com/share/16LE7WxSNC/" target="_blank" class="social-icon me-3">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <!-- <a href="#" class="social-icon me-3">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="social-icon me-3">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                        <a href="#" class="social-icon">
                            <i class="fab fa-tiktok"></i> -->
                        </a>
                    </div>
                </div>
            </div>

            <!-- Liens rapides Column -->
            <div class="col-lg-3 col-md-6">
                <div class="footer-widget">
                    <h4 class="footer-title position-relative mb-4">Liens rapides</h4>
                    <div class="row">
                        <div class="col-6">
                            <ul class="footer-links list-unstyled">
                                <li class="mb-2"><a href="{{ route('home') }}">Accueil</a></li>
                                <li class="mb-2"><a href="{{ route('product.byCategory') }}">Boutique</a></li>
                                <li class="mb-2"><a href="{{ route('aboutUs') }}">À propos</a></li>
                            </ul>
                        </div>
                        <div class="col-6">
                            <ul class="footer-links list-unstyled">
                                <li class="mb-2"><a href="{{ route('condGen') }}">CGU</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contenu conditionnel basé sur l'état d'authentification -->
            @guest
            <!-- Newsletter pour les visiteurs non connectés -->
            <div class="col-lg-3 col-md-6">
                <div class="footer-widget">
                    <h4 class="footer-title position-relative mb-4">Newsletter</h4>
                    <p class="text-light-50 mb-3">Recevez nos offres exclusives et nos dernières nouveautés</p>
                    <form method="POST" action="{{ route('newsletter.subscribe') }}" class="newsletter-form mb-3 needs-validation" novalidate>
                        @csrf
                        <div class="input-group">
                            <input type="email" name="email" class="form-control bg-dark text-white border-secondary" placeholder="Votre email" required>
                            <button class="btn btn-primary" type="submit">
                                <i class="fas fa-paper-plane"></i>
                            </button>
                        </div>
                        <div class="form-text text-light-50 small mt-2">
                            Nous respectons votre vie privée. Désabonnement à tout moment.
                        </div>
                    </form>
                </div>
            </div>
            @else
                <!-- Derniers achats pour les utilisateurs connectés -->
                <div class="col-lg-3 col-md-6">
                    <div class="footer-widget">
                        <h4 class="footer-title position-relative mb-4">Mon compte</h4>
                        <ul class="footer-links list-unstyled">
                            <li class="mb-2"><a class="cursor-pointer open-cart-sidebar">Panier</a></li>
                            <li class="mb-2"><a href="{{ route('order.liste') }}">Mes commandes</a></li>
                            <li class="mb-2"><a class="cursor-pointer open-favorite-sidebar">Ma liste de souhaits</a></li>
                            {{--<li class="mb-2"><a href="{{ route('account.profile') }}">Editer mon profil</a></li>--}}
                            <li class="mb-2">
                                <a class="cursor-pointer" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    Déconnexion
                                </a>
                                <form id="logout-form" action="/logout" method="POST" class="d-none">
                                    @csrf
                                </form>
                            </li>
                            <li class="mb-2">
                                @if(Auth::user()->isNewsLetter)

                                    <form method="POST" action="{{ route('newsletter.unsubscribe.user')}}">
                                        @csrf
                                        <a class="cursor-pointer">
                                            <button class="cursor-pointer">
                                                Se désabonner de la newsletter
                                            </button>
                                        </a>

                                    </form>

                                @else

                                    <form method="POST" action="{{ route('newsletter.subscribe')}}">
                                        @csrf
                                        <a class="cursor-pointer">
                                            <button class="cursor-pointer" >
                                             S'inscrire à la newsletter
                                             </button>
                                        </a>

                                    </form>
                                @endif
                            </li>
                        </ul>
                    </div>
                </div>
            @endguest

            <!-- Coordonnées -->
            <div class="col-lg-3 col-md-6">
                <div class="footer-widget">
                    <h4 class="footer-title position-relative mb-4">Nous contacter</h4>
                    <div class="contact-info">
                        <div class="d-flex mb-3">
                            <div class="icon me-3">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div class="text text-light-50">
                                Abidjan – Cocody Riviera Deux, Anono
                            </div>
                        </div>
                        <div class="d-flex mb-3">
                            <div class="icon me-3">
                                <i class="fas fa-phone-alt"></i>
                            </div>
                            <div class="text text-light-50">
                                <a href="tel:0142397104" class="text-reset">0142397104</a>
                            </div>
                        </div>
                        <div class="d-flex mb-3">
                            <div class="icon me-3">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div class="text text-light-50">
                                <a href="mailto:douxelia@gmail.com" class="text-reset">douxelia@gmail.com</a>
                            </div>
                        </div>
                        <div class="d-flex">
                            <div class="icon me-3">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div class="text text-light-50">
                                Lun-Sam: 9h - 18h
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Séparateur -->
        <hr class="mt-5 mb-4 border-secondary">

        <!-- Footer Bottom -->
        <div class="row align-items-center">
            <div class="col-md-6 text-center text-md-start">
                <p class="mb-md-0 text-light-50">
                    &copy; {{ date('Y') }} Douxelia. Tous droits réservés. Boue Company.
                </p>
            </div>
            <div class="col-md-6 text-center text-md-end mt-3 mt-md-0">
                <div class="payment-methods">
                    <span class="payment-method me-2"><i class="fab fa-cc-visa"></i></span>
                    <span class="payment-method me-2"><i class="fab fa-cc-mastercard"></i></span>
                    <span class="payment-method me-2"><i class="fas fa-money-bill-wave"></i></span>
                    <span class="payment-method me-2"><i class="fas fa-mobile-alt"></i></span>
                </div>
            </div>
        </div>
    </div>
</footer>

@section('styles')
<style>
/* Footer Styles - Elegant & Polished */
.footer-area {
    background-color: #212529;
    position: relative;
    z-index: 1;
}

.footer-area::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: linear-gradient(to right, var(--bs-primary), var(--bs-secondary));
    z-index: 2;
}

.text-light-50 {
    color: rgba(255, 255, 255, 0.6) !important;
}

/* Footer Title Styling with accent line */
.footer-title {
    font-size: 1.25rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.05rem;
    margin-bottom: 1.5rem;
    padding-bottom: 0.75rem;
    position: relative;
}

.footer-title::after {
    content: '';
    position: absolute;
    left: 0;
    bottom: 0;
    height: 2px;
    width: 50px;
    background-color: var(--bs-primary);
}

/* Footer Links */
.footer-links li a {
    color: rgba(255, 255, 255, 0.6);
    text-decoration: none;
    transition: all 0.3s ease;
    position: relative;
    padding-left: 15px;
    display: inline-block;
}

.footer-links li a::before {
    content: '\f105';
    font-family: 'Font Awesome 5 Free';
    font-weight: 900;
    position: absolute;
    left: 0;
    top: 50%;
    transform: translateY(-50%);
    color: var(--bs-primary);
    font-size: 12px;
    opacity: 0.8;
    transition: all 0.3s ease;
}

.footer-links li a:hover {
    color: #fff;
    padding-left: 20px;
}

.footer-links li a:hover::before {
    left: 5px;
    opacity: 1;
}

/* Social Icons */
.social-icons {
    display: flex;
}

.social-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 36px;
    height: 36px;
    border-radius: 50%;
    background-color: rgba(255, 255, 255, 0.1);
    color: #fff;
    transition: all 0.3s ease;
}

.social-icon:hover {
    background-color: var(--bs-primary);
    color: #fff;
    transform: translateY(-3px);
}

/* Newsletter Form */
.newsletter-form .form-control {
    height: 46px;
    background-color: rgba(255, 255, 255, 0.08);
    border: 1px solid rgba(255, 255, 255, 0.1);
    color: #fff;
}

.newsletter-form .form-control:focus {
    background-color: rgba(255, 255, 255, 0.05);
    border-color: var(--bs-primary);
    box-shadow: none;
}

.newsletter-form .btn {
    padding: 0.65rem 1rem;
}

/* Contact Info */
.contact-info .icon {
    color: var(--bs-primary);
    font-size: 1rem;
    min-width: 20px;
}

.contact-info .text a {
    transition: all 0.3s ease;
}

.contact-info .text a:hover {
    color: var(--bs-primary) !important;
}

/* Payment Methods */
.payment-methods {
    font-size: 1.5rem;
}

.payment-method {
    color: rgba(255, 255, 255, 0.6);
    transition: all 0.3s ease;
}

.payment-method:hover {
    color: #fff;
}

@media (max-width: 767.98px) {
    .footer-title {
        margin-top: 1.5rem;
    }

    .footer-title::after {
        left: 50%;
        transform: translateX(-50%);
    }

    .footer-links li a {
        padding-left: 0;
    }

    .footer-links li a::before {
        display: none;
    }
}
</style>
@endsection
