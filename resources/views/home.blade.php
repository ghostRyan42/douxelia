@extends('layouts.app')

@section('content')

<!-- Banner Area -->
<section class="banner-area py-0 pb-0" style="background: linear-gradient(135deg, #f5f7fa 0%, #e4e8f0 100%);">
    @if(count($featuredProducts) <= 1)
        <banner-component-2 :products="{{ json_encode($featuredProducts) }}" :status-map="{{ json_encode(collect(App\Enums\Product_status::cases())->mapWithKeys(fn($statut) => [$statut->value => $statut->label()])) }}"></banner-component-2>
    @elseif ($config->getLabelNumero('first_banner')=='1')
        <banner-component :products="{{ json_encode($featuredProducts) }}" :status-map="{{ json_encode(collect(App\Enums\Product_status::cases())->mapWithKeys(fn($statut) => [$statut->value => $statut->label()])) }}"></banner-component>
    @else
        <banner-component-2 :products="{{ json_encode($featuredProducts) }}" :status-map="{{ json_encode(collect(App\Enums\Product_status::cases())->mapWithKeys(fn($statut) => [$statut->value => $statut->label()])) }}"></banner-component-2>
    @endif
</section>

<!-- Features Area -->
<section class="features-area py-5">
    <div class="container">
    <div class="col-lg-6 mx-auto py-5 text-center">
            <h2 class="display-6 fw-bold">Nos services</h2>
            <p class="lead text-muted">{{ !empty($config->getLabelNumero('service_description')) ? $config->getLabelNumero('service_description') : "Profitez d'une expérience optimisée grâce à nos fonctionnalités avancées" }}</p>
        </div>
        <div class="row mt-4 g-4">
            <!-- Single Feature -->
            <div class="col-lg-3 col-md-6">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body text-center">
                        <div class="mb-3">
                            <img src="assets/img/features/f-icon1.png" alt="Free Delivery" class="mb-3" height="50">
                        </div>
                        <h5 class="card-title">Free Delivery</h5>
                        <p class="card-text text-muted">Free Shipping on all order</p>
                    </div>
                </div>
            </div>
            
            <!-- Single Feature -->
            <div class="col-lg-3 col-md-6">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body text-center">
                        <div class="mb-3">
                            <img src="assets/img/features/f-icon2.png" alt="Return Policy" class="mb-3" height="50">
                        </div>
                        <h5 class="card-title">Return Policy</h5>
                        <p class="card-text text-muted">Free Shipping on all order</p>
                    </div>
                </div>
            </div>
            
            <!-- Single Feature -->
            <div class="col-lg-3 col-md-6">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body text-center">
                        <div class="mb-3">
                            <img src="assets/img/features/f-icon3.png" alt="24/7 Support" class="mb-3" height="50">
                        </div>
                        <h5 class="card-title">24/7 Support</h5>
                        <p class="card-text text-muted">Free Shipping on all order</p>
                    </div>
                </div>
            </div>
            
            <!-- Single Feature -->
            <div class="col-lg-3 col-md-6">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body text-center">
                        <div class="mb-3">
                            <img src="assets/img/features/f-icon4.png" alt="Secure Payment" class="mb-3" height="50">
                        </div>
                        <h5 class="card-title">Secure Payment</h5>
                        <p class="card-text text-muted">Free Shipping on all order</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Category Area -->
<section class="category-area py-5 bg-white">
  <div class="container">
    <div class="row py-5 ">
        <div class="col-lg-6 mx-auto text-center">
            <h2 class="display-6 fw-bold">Nos Catégories</h2>
            <p class="lead text-muted">{{ !empty($config->getLabelNumero('categ_description')) ? $config->getLabelNumero('categ_description') : "Explorez toutes nos catégories pour découvrir une gamme variée de produits adaptés à vos besoins et vos envies."  }}</p>
        </div>
    </div>
    <div class="row mt-4 g-4">
      @php
        // On saute la première catégorie si nécessaire
        $displayCategories = $categories->toArray();
      @endphp
      
      @foreach($displayCategories as $index => $category)
        @php
          // Pour la dernière catégorie, on utilise une colonne plus large
          $isLast = $index === count($displayCategories) - 1;
          $colClass =  'col-lg-3 col-md-4 col-sm-6';
          
          // Vérification de l'URL de l'image
   

          $imageUrl = $category['image_url']
        @endphp
        
        <div class="{{ $colClass }}">
          <div class="category-card position-relative overflow-hidden rounded shadow h-100">
            <a href="{{ route('product.byCategory') }}#{{ $category['slug'] }}"><img 
              class="img-fluid w-100 h-100" 
              style="object-fit: cover; max-height: 300px;" 
              src="{{ $imageUrl }}" 
              alt="{{ $category['name'] }}"
            ></a>
            <div class="category-overlay position-absolute bottom-0 start-0 w-100 p-3 bg-dark bg-opacity-50 text-white">
              <h5 class="mb-0">{{ $category['name'] }}</h5>
            </div>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</section>

<!-- Latest Products Area -->
<section class="products-area py-5">
    <div class="container">
        <div class="row mb-5">
            <div class="col-lg-6 mx-auto text-center">
                <h2 class="display-6 fw-bold">Derniers Produits</h2>
                <p class="lead text-muted">{{ !empty($config->getLabelNumero('product_description')) ? $config->getLabelNumero('product_description') : "Découvrez nos dernières nouveautés, ajoutées récemment pour vous offrir le meilleur du shopping. Ne manquez pas ces produits fraîchement arrivés !" }}</p>
            </div>
        </div>
        
        <div class="row d-flex justify-content-center g-4">
<<<<<<< HEAD
            @if ($config->getLabelNumero("lastest_prods")=="1")
                <slider-component :products="{{ json_encode($newArrivals) }}" ></slider-component>
            @elseif($config->getLabelNumero("lastest_prods")=="2")
                <responsive-slider-component :products="{{ json_encode($newArrivals) }}"></responsive-slider-component>
            @else
                <slider-component :products="{{ json_encode($newArrivals) }}" ></slider-component>
            @endif
=======
            <slider-component :products="{{ json_encode($newArrivals) }}" ></slider-component>
>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1
        </div> 
    </div>
</section>

<!-- Exclusive Deal Area -->
<<<<<<< HEAD
@if (!empty($topDeal))
=======
>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1
<section class="exclusive-deal-area py-5 bg-primary text-white">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <h2 class="display-5 fw-bold">Offre Exceptionnelle à Durée Limitée!</h2>
                <p class="lead">{{ $config->getLabelNumero('deal_of_week') }}<p>
                
                <div class="row mt-4 mb-4 text-center countdown-timer" data-end-date="{{ $topDeal->activePromotion->date_end ?? '' }}">
                    <div class="col-3">
                        <div class="p-3 bg-white text-dark rounded">
                            <h3 class="mb-0 text-primary" id="days">00</h3>
                            <small>Jours</small>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="p-3 bg-white text-dark rounded">
                            <h3 class="mb-0 text-primary" id="hours">00</h3>
                            <small>Heures</small>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="p-3 bg-white text-dark rounded">
                            <h3 class="mb-0 text-primary" id="minutes">00</h3>
<<<<<<< HEAD
                            <small class="d-none d-sm-inline">Minutes</small>
                            <small class="d-inline d-sm-none">Mins</small>
=======
                            <small>Minutes</small>
>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="p-3 bg-white text-dark rounded">
                            <h3 class="mb-0 text-primary" id="seconds">00</h3>
<<<<<<< HEAD
                            <small class="d-none d-sm-inline">Secondes</small>
                            <small class="d-inline d-sm-none">Secs</small>
=======
                            <small>Secondes</small>
>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1
                        </div>
                    </div>
                </div>
                
                <a href="{{ route('product.detail', $topDeal->slug ) }}" class="btn btn-light btn-lg">Acheter Maintenant</a>
            </div>
<<<<<<< HEAD
                <div class="col-lg-6">
                    <div class="card border-0">
                        <div class="row g-0">
                            <div class="col-md-6">
                                <img src="{{$topDeal->image_url }}" class="img-fluid rounded-start" alt="{{ $topDeal->name }}">
                            </div>
                            <div class="col-md-6">
                                <div class="card-body">
                                    <h4 class="card-title">{{ $topDeal->name}}</h4>
                                    <div class="mb-3">
                                        <span class="fw-bold text-primary">{{ $topDeal->reduce_price }} Fcfa</span>
                                        @if(isset($topDeal->reduce_price))
                                        <span class="text-muted text-decoration-line-through ms-2">{{ $topDeal->price }} Fcfa</span>
                                        @endif
                                    </div>
                                    <a href="{{ isset($topDeal) ? route('product.detail', $topDeal->slug ) : '' }}" class="btn btn-primary">Ajouter au Panier</a>
                                </div>
=======
            <div class="col-lg-6">
                <div class="card border-0">
                    <div class="row g-0">
                        <div class="col-md-6">
                            <img src="{{$topDeal->image_url }}" class="img-fluid rounded-start" alt="{{ $topDeal->name }}">
                        </div>
                        <div class="col-md-6">
                            <div class="card-body">
                                <h4 class="card-title">{{ $topDeal->name}}</h4>
                                <div class="mb-3">
                                    <span class="fw-bold text-primary">{{ $topDeal->reduce_price }} Fcfa</span>
                                    @if(isset($topDeal->reduce_price))
                                    <span class="text-muted text-decoration-line-through ms-2">{{ $topDeal->reduce_price }} Fcfa</span>
                                    @endif
                                </div>
                                <a href="{{ route('product.detail', $topDeal->slug ) }}" class="btn btn-primary">Ajouter au Panier</a>
>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1
                            </div>
                        </div>
                    </div>
                </div>
<<<<<<< HEAD
        </div>
    </div>
</section>
@endif

<!-- Deals of the Week Area -->
 @if (count($promotedProducts)>0)
    <section class="related-product-area py-5 bg-white">
        <div class="container">
            <div class="row mb-5">
                <div class="col-lg-6 mx-auto text-center">
                    <h2 class="display-6 fw-bold">Occasions de la semaine</h2>
                    <p class="lead text-muted">{{ $config->getLabelNumero('deal_of_week')  }}</p>
                </div>
            </div>
            
            <div class="row">
                <div class="col-lg-9">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                @foreach ($promotedProducts as $item)
                    <div class="bg-white rounded-lg shadow-sm hover:shadow transition-shadow duration-200">
                        <div class="flex items-center p-2">
                            <!-- Image du produit (prend 1/3 de l'espace) -->
                            <div class="w-1/3 flex-shrink-0">
                                <a href="{{ route('product.detail', $item->slug) }}" class="block">
                                    <img src="{{ $item->image_url }}" 
                                        class="w-full aspect-square object-cover rounded-md" 
                                        alt="{{ $item->name }}">
                                </a>
                            </div>
                            
                            <!-- Informations produit (prend 2/3 de l'espace) -->
                            <div class="w-2/3 pl-3">
                                <p class="fs-5 text-gray-800 mb-1"></p>
                                    {{ $item->name }}
                                </p>
                                
                                <div class="flex flex-wrap items-center">
                                    <span class="text-sm font-bold text-primary">{{ number_format($item->reduce_price) }} F</span>
                                    @if($item->reduce_price < $item->price)
                                        <span class="text-xs text-gray-400 line-through ml-2">{{ number_format($item->price) }} F</span>
                                    @endif
                                </div>
                                
                                <!-- Bouton d'action - visible uniquement sur écrans > sm -->
                                <div class="hidden sm:block mt-2">
                                    <a href="{{ route('product.detail', $item->slug) }}"
                                            class="w-full py-1 px-2 btn btn-primary text-white text-xs font-medium rounded-md transition-colors duration-200 flex items-center justify-center">
                                        <i class="fas fa-shopping-cart mr-1"></i>
                                        Ajouter
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
                </div>
                
                <div class="col-lg-3 mt-4 mt-lg-0">
                    <div class="card border-0 shadow">
                        <img class="img-fluid rounded" src="assets/img/category/c5.jpg" alt="Banner">
                    </div>
                </div>
            </div>
        </div>
    </section>
@else
    <section class="related-product-area py-5 bg-white">
        <div class="container">
            <div class="row mb-4">
                <div class="col-lg-6 mx-auto text-center">
                    <h2 class="display-6 fw-bold">Occasions de la semaine</h2>
                    <p class="lead text-muted">{{ $config->getLabelNumero('deal_of_week') }}</p>
                </div>
            </div>
            
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="bg-white rounded-lg shadow p-5 text-center">
                        <div class="mb-4">
                            <i class="fas fa-tags fa-3x text-primary opacity-75"></i>
                        </div>
                        <h3 class="h4 mb-3">Pas de promotions en ce moment</h3>
                        <p class="text-muted mb-4">Nos meilleures offres sont temporairement indisponibles. Revenez bientôt pour découvrir nos nouvelles promotions exceptionnelles!</p>
                        
                        <!-- Option pour être notifié -->
                        <div class="mt-4 pt-3 border-top">
                            <p class="small mb-3">Soyez informé(e) en premier des prochaines promotions</p>
                            <form class="row g-2 justify-content-center" action="*" method="POST">
                                @csrf
                                <div class="col-md-7">
                                    <input type="email" class="form-control" placeholder="Votre email" required>
                                </div>
                                <div class="col-md-auto">
                                    <button type="submit" class="btn btn-primary w-100">M'alerter</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-3 mt-4 mt-lg-0">
                    <div class="card border-0 shadow h-100">
                        <div class="card-body d-flex flex-column justify-content-center">
                            <h4 class="mb-3">Explorez nos catégories</h4>
                            <p class="text-muted mb-4">Découvrez notre sélection de produits à prix réguliers</p>
                            <a href="{{ route('product.byCategory') }}" class="btn btn-outline-primary">Voir les catégories</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endif
=======
            </div>
        </div>
    </div>
</section>


<!-- Deals of the Week Area -->
<section class="related-product-area py-5 bg-light">
    <div class="container">
        <div class="row mb-5">
            <div class="col-lg-6 mx-auto text-center">
                <h2 class="display-6 fw-bold">Occasions de la semaine</h2>
                <p class="lead text-muted">{{ $config->getLabelNumero('deal_of_week')  }}</p>
            </div>
        </div>
        
        <div class="row">
            <div class="col-lg-9">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
            @foreach ($promotedProducts as $item)
                <div class="bg-white rounded-lg shadow-sm hover:shadow transition-shadow duration-200">
                    <div class="flex items-center p-2">
                        <!-- Image du produit (prend 1/3 de l'espace) -->
                        <div class="w-1/3 flex-shrink-0">
                            <a href="{{ route('product.detail', $item->slug) }}" class="block">
                                <img src="{{ $item->image_url }}" 
                                    class="w-full aspect-square object-cover rounded-md" 
                                    alt="{{ $item->name }}">
                            </a>
                        </div>
                        
                        <!-- Informations produit (prend 2/3 de l'espace) -->
                        <div class="w-2/3 pl-3">
                            <p class="fs-5 text-gray-800 mb-1"></p>
                                {{ $item->name }}
                            </p>
                            
                            <div class="flex flex-wrap items-center">
                                <span class="text-sm font-bold text-primary">{{ number_format($item->reduce_price) }} F</span>
                                @if($item->reduce_price < $item->price)
                                    <span class="text-xs text-gray-400 line-through ml-2">{{ number_format($item->price) }} F</span>
                                @endif
                            </div>
                            
                            <!-- Bouton d'action - visible uniquement sur écrans > sm -->
                            <div class="hidden sm:block mt-2">
                                <a href="{{ route('product.detail', $item->slug) }}"
                                        class="w-full py-1 px-2 btn btn-primary text-white text-xs font-medium rounded-md transition-colors duration-200 flex items-center justify-center">
                                    <i class="fas fa-shopping-cart mr-1"></i>
                                    Ajouter
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
            </div>
            
            <div class="col-lg-3 mt-4 mt-lg-0">
                <div class="card border-0 shadow">
                    <img class="img-fluid rounded" src="assets/img/category/c5.jpg" alt="Banner">
                </div>
            </div>
        </div>
    </div>
</section>
>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1
@endsection

@section('scripts')
 <script>
    $(document).ready(function() {
        let endDateStr = $('.countdown-timer').data('end-date');
        let endDate;
        
        if (endDateStr && endDateStr.trim() !== '') {
            endDate = new Date(endDateStr);
        } else {
            // Par défaut, 30 jours à partir de maintenant
            endDate = new Date();
            endDate.setDate(endDate.getDate() + 30);
        }
        
        // Mise à jour du compte à rebours toutes les secondes
        const countdownTimer = setInterval(function() {
            // Date actuelle
            const now = new Date().getTime();
            
            // Calcul du temps restant
            const timeRemaining = endDate - now;
            
            // Calcul des jours, heures, minutes et secondes
            const days = Math.floor(timeRemaining / (1000 * 60 * 60 * 24));
            const hours = Math.floor((timeRemaining % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((timeRemaining % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((timeRemaining % (1000 * 60)) / 1000);
            
            // Affichage du compte à rebours
            $('#days').text(days < 10 ? '0' + days : days);
            $('#hours').text(hours < 10 ? '0' + hours : hours);
            $('#minutes').text(minutes < 10 ? '0' + minutes : minutes);
            $('#seconds').text(seconds < 10 ? '0' + seconds : seconds);
            
            // Si le compte à rebours est terminé
            if (timeRemaining < 0) {
                clearInterval(countdownTimer);
                $('.countdown-timer').html('<div class="col-12"><div class="p-3 bg-danger text-white rounded"><h3 class="mb-0">Offre Terminée!</h3></div></div>');
            }
        }, 1000);
    });
 </script>
@endsection