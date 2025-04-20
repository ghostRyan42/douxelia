@extends('layouts.app')

@section('content')
<section class="py-5 pt-0 bg-light">
    <section class="banner-area organic-breadcrumb bg-light mb-4">
        <div class="w-100 position-relative" style="height: 300px;">
            <img src="{{ asset('assets/img/banner/banner_billing.jpg') }}" alt="Bannière facturation"
                class="w-100 h-100 object-fit-fill rounded shadow-sm position-absolute top-0 start-0 z-0">
            
            <div class="breadcrumb-banner d-flex flex-wrap align-items-center justify-content-end h-100 position-relative z-1">
                <div class="col-first text-white p-4">
                    <h1 class="display-4 mb-3">Validation de commande</h1>
                    <nav class="d-flex align-items-center">
                        <a href="{{ route('home') }}" class="text-white text-decoration-none">Accueil<span class="mx-2">></span></a>
                        <a href="{{ route('product.byCategory') }}" class="text-white text-decoration-none">Boutique<span class="mx-2">></span></a>
                        <a href="{{ route('cart.index') }}" class="text-white text-decoration-none">Panier<span class="mx-2">></span></a>
                        <a class="text-white text-decoration-none">Validation</a>
                    </nav>
                </div>
            </div>
        </div>
    </section>
    
    <div class="container">
        <!-- Formulaire unique pour toute la page -->
        <form method="POST" id="form" action="{{ route('order.store_client') }}">
            @csrf
            <!-- Coupon Area -->
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-5 fs-6">
                            <p class="mb-md-0 text-primary">Vous avez un coupon ? <a href="#" class="text-decoration-none">Cliquez ici pour saisir votre code</a></p>
                        </div>
                        <div class="col-md-5 mt-3 mt-md-0">
                            <input type="text" name="coupon_code" class="form-control form-control-lg" placeholder="Entrez votre code coupon">
                        </div>
                        <div class="col-md-2 mt-3 mt-md-0">
                            <button type="button" class="btn btn-primary text-white w-100 py-2">APPLIQUER</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                <!-- Billing Details -->
                <div class="col-lg-8">
                    <div class="card shadow-sm">
                        <div class="card-header bg-white">
                            <h3 class="mb-0 py-2 text-secondary">Détails utilisateurs</h3>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="firstName" class="form-label fw-bold">Prénom <span class="text-danger">*</span></label>
                                    <input name="last_name" type="text" value="{{ $user->last_name ?? '' }}" class="form-control" id="firstName" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="lastName" class="form-label fw-bold">Nom <span class="text-danger">*</span></label>
                                    <input name="name" type="text" value="{{ $user->name ?? '' }}" class="form-control" id="lastName" required>
                                </div>
                                <div class="col-12">
                                    <label for="companyName"  class="form-label fw-bold">Nom de l'entreprise</label>
                                    <input name="company_name" type="text" value="{{ $user->details->company_name ?? '' }}" class="form-control" id="companyName">
                                </div>
                                <div class="col-md-6">
                                    <label for="phone" class="form-label fw-bold">Numéro de téléphone <span class="text-danger">*</span></label>
                                    <input name="phone" type="tel" value="{{ $user->details->phone ?? '' }}" class="form-control" id="phone" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="email" class="form-label fw-bold">Adresse e-mail <span class="text-danger">*</span></label>
                                    <input type="email" name="email" value="{{ $user->email ?? '' }}" class="form-control" id="email" required readonly>
                                </div>
                                <div class="col-12">
                                    <label for="country" class="form-label fw-bold">Pays</label>
                                    <select class="form-select" id="country" name="country" disabled>
                                        <option>Sélectionnez un pays</option>
                                        <option selected>Côte d'Ivoire</option>
                                    </select>
                                    <input type="hidden" name="country" value="Côte d'Ivoire">
                                </div>
                                <div class="col-md-6">
                                    <label for="city" class="form-label fw-bold">Ville <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="city" name="city" required value="Abidjan" readonly>
                                    <input type="hidden" name="city" value="Abidjan">
                                </div>
                                <div class="col-md-6">
                                    <label for="district" class="form-label fw-bold">Commune</label>
                                    <select name="commune" class="form-select" id="district">
                                        <option>Sélectionnez une commune</option>
                                        <option {{ ($user->details->address_line2 ?? '') == 'Abobo' ? 'selected' : '' }}>Abobo</option>
                                        <option {{ ($user->details->address_line2 ?? '') == 'Adjamé' ? 'selected' : '' }}>Adjamé</option>
                                        <option {{ ($user->details->address_line2 ?? '') == 'Attécoubé' ? 'selected' : '' }}>Attécoubé</option>
                                        <option {{ ($user->details->address_line2 ?? '') == 'Cocody' ? 'selected' : '' }}>Cocody</option>
                                        <option {{ ($user->details->address_line2 ?? '') == 'Plateau' ? 'selected' : '' }}>Plateau</option>
                                        <option {{ ($user->details->address_line2 ?? '') == 'Koumassi' ? 'selected' : '' }}>Koumassi</option>
                                        <option {{ ($user->details->address_line2 ?? '') == 'Marcory' ? 'selected' : '' }}>Marcory</option>
                                        <option {{ ($user->details->address_line2 ?? '') == 'Port-Bouët' ? 'selected' : '' }}>Port-Bouët</option>
                                        <option {{ ($user->details->address_line2 ?? '') == 'Treichville' ? 'selected' : '' }}>Treichville</option>
                                        <option {{ ($user->details->address_line2 ?? '') == 'Yopougon' ? 'selected' : '' }}>Yopougon</option>
                                        <option {{ ($user->details->address_line2 ?? '') == 'Songon' ? 'selected' : '' }}>Songon</option>
                                        <option {{ ($user->details->address_line2 ?? '') == 'Bingerville' ? 'selected' : '' }}>Bingerville</option>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label for="address1" class="form-label fw-bold">Adresse<span class="text-danger">*</span></label>
                                    <input type="text" name="address_line1" value="{{ $user->details->address_line1 ?? '' }}" class="form-control" id="address1" required>
                                </div>
                            </div>

                            <hr class="my-4">

                            <h4 class="mb-3 text-secondary">Détails de livraison</h4>
                            <div class="mb-3">
                                <label for="orderNotes" class="form-label fw-bold">Notes de commande</label>
<<<<<<< HEAD
                                <textarea class="form-control" name="order_notes" id="orderNotes" rows="3" placeholder="Notes concernant votre commande, ex. instructions spéciales pour la livraison">{{ $user->details->order_notes ?? "" }}</textarea>
=======
                                <textarea class="form-control" name="order_notes" id="orderNotes" rows="3" placeholder="Notes concernant votre commande, ex. instructions spéciales pour la livraison">{{ $user->details->order_notes }}</textarea>
>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Order Summary -->
                <div class="col-lg-4">
                    <div class="card shadow-sm">
                        <div class="card-header bg-primary text-white">
                            <h3 class="mb-0 py-2">Votre Commande</h3>
                        </div>
                        <div class="card-body">
                            <ul class="list-group mb-3">
                                <li class="list-group-item d-flex justify-content-between align-items-center bg-light">
                                    <strong>Produit</strong>
                                    <strong>Total</strong>
                                </li>
                                @foreach ( $cartDetails as $item)
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        <div>{{ $item['product_name'] }} <span class="badge bg-secondary rounded-pill ms-2">x {{$item['quantity']}}</span></div>
                                        <span>{{ $item['total_price'] }} FCFA</span>
                                    </li> 
                                @endforeach
                            </ul>
                            
                            <ul class="list-group mb-4">
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    Sous-total
                                    <span>{{ $subtotal }}</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    Livraison
                                    <span>Tarif fixe: 1 500 FCFA</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center fw-bold">
                                    Total
                                    <span class="text-primary">{{$subtotal + 1500}} FCFA</span>
                                </li>
                                <!-- Champ caché pour le total -->
                                <input type="hidden" name="total_amount" value="{{$subtotal + 1500}}">
                            </ul>

                            <div class="card mb-3">
                                <div class="card-body">
                                    <div class="form-check">
                                        <input class="form-check-input" value="cash_on_delivery" type="radio" name="paymentMethod" id="checkPayment">
                                        <label class="form-check-label fw-bold" for="checkPayment">
                                            Paiement en espèce
                                        </label>
                                    </div>
                                    <p class="mt-2 mb-0 small text-muted">Vous allez payez directement à la livraison.</p>
                                </div>
                            </div>

                            <div class="card mb-3 border-primary">
                                <div class="card-body">
                                    <div class="form-check d-flex align-items-center">
                                        <input class="form-check-input" value="orange_money" type="radio" name="paymentMethod" id="paypalPayment" checked>
                                        <label class="form-check-label fw-bold" for="paypalPayment">
                                            Orange Money
                                        </label>
                                        <img src="https://tse1.mm.bing.net/th/id/OIP.YQTGbL51DMwurQmFm1fp_QHaE8?rs=1&pid=ImgDetMain" alt="Orange Money" class="ms-2 rounded" style="height: 20px;">
                                    </div>
                                    <p class="mt-2 mb-0 small text-muted">Payez via Orange Money.</p>
                                </div>
                            </div>

                            <div class="card mb-3">
                                <div class="card-body">
                                    <div class="form-check d-flex align-items-center">
                                        <input class="form-check-input" value="wave" type="radio" name="paymentMethod" id="wave">
                                        <label class="form-check-label fw-bold" for="wave">
                                            Wave
                                        </label>
                                        <img src="https://tse1.mm.bing.net/th/id/OIP.TKgSuj8bTqsu4DH_KB_dBAHaEK?rs=1&pid=ImgDetMain" alt="wave" class="ms-2 rounded" style="height: 20px;">
                                    </div>
                                    <p class="mt-2 mb-0 small text-muted">Payez via Wave.</p>
                                </div>
                            </div>
                            <div class="form-check mb-4">
                                <input class="form-check-input" type="checkbox" id="termsConditions" name="terms_accepted" required>
                                <label class="form-check-label" for="termsConditions">
                                    J'ai lu et j'accepte les <a href="#" class="text-decoration-none">conditions générales*</a>
                                </label>
                            </div>

                            <button id="submit" type="submit" class="btn btn-primary w-100 btn-lg py-3" disabled>PROCÉDER AU PAIEMENT</button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>

@section('scripts')
<script>
    $(document).ready(function() {
        $('input[name="paymentMethod"]').on('change', function () {
            $('.card').removeClass('border-primary');
            $(this).closest('.card').addClass('border-primary');
        });

        $('#termsConditions').on('change', function() {
            if ($(this).is(':checked')) {
                $('#submit').prop('disabled', false);
            } else {
                $('#submit').prop('disabled', true);
            }
        });

        // $('#submit').on('click', function(){
        //    $('#form').submit();
        // })
    });
</script>
@endsection

@endsection

@section('styles')
<style>
    /* Ajout de styles personnalisés en complément des classes Bootstrap */
    .breadcrumb-banner {
    background-size: cover;
    background-position: center;
    background-blend-mode: darken;
    background-color: rgba(0, 0, 0, 0.5);
    border-radius: 8px;
    height: 100%;
    position: relative;
    overflow: hidden;
    transition: all 0.3s ease;
    box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
}

.breadcrumb-banner::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(45deg, rgba(0, 0, 0, 0.7), rgba(var(--bs-secondary-rgb), 0.4));
    z-index: 1;
}

.breadcrumb-banner .col-first {
    position: relative;
    z-index: 2;
    padding: 1.5rem;
}

.breadcrumb-banner h1 {
    font-weight: 700;
    text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
    margin-bottom: 1rem;
}

.breadcrumb-banner nav {
    font-size: 0.95rem;
    background: rgba(255, 255, 255, 0.15);
    border-radius: 25px;
    padding: 6px 16px;
    display: inline-flex;
    backdrop-filter: blur(5px);
    z-index: 2;
}

.breadcrumb-banner nav a {
    opacity: 0.9;
    transition: opacity 0.2s ease;
}

.breadcrumb-banner nav a:hover {
    opacity: 1;
    text-decoration: underline !important;
}

.breadcrumb-banner img {
    object-fit: fill;
    border-radius: 8px;
    box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
}
.card{
    transition: all 0.3s ease;
}
</style>
@endsection