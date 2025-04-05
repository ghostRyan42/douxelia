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
            <slider-component :products="{{ json_encode($newArrivals) }}" ></slider-component>
            <!-- <div class="col-lg-3 col-md-6">
                <div class="card h-100 border-0 shadow-sm product-card">
                    <img class="card-img-top" src="assets/img/product/p1.jpg" alt="Product">
                    <div class="card-body">
                        <h5 class="card-title">addidas New Hammer sole for Sports person</h5>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <span class="fw-bold text-primary">$150.00</span>
                                <span class="text-muted text-decoration-line-through ms-2">$210.00</span>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between">
                            <a href="#" class="btn btn-sm btn-primary"><i class="ti-bag"></i> Add to Bag</a>
                            <div>
                                <a href="#" class="btn btn-sm btn-outline-secondary me-1"><i class="lnr lnr-heart"></i></a>
                                <a href="#" class="btn btn-sm btn-outline-secondary"><i class="lnr lnr-move"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            
            <div class="col-lg-3 col-md-6">
                <div class="card h-100 border-0 shadow-sm product-card">
                    <img class="card-img-top" src="assets/img/product/p2.jpg" alt="Product">
                    <div class="card-body">
                        <h5 class="card-title">addidas New Hammer sole for Sports person</h5>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <span class="fw-bold text-primary">$150.00</span>
                                <span class="text-muted text-decoration-line-through ms-2">$210.00</span>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between">
                            <a href="#" class="btn btn-sm btn-primary"><i class="ti-bag"></i> Add to Bag</a>
                            <div>
                                <a href="#" class="btn btn-sm btn-outline-secondary me-1"><i class="lnr lnr-heart"></i></a>
                                <a href="#" class="btn btn-sm btn-outline-secondary"><i class="lnr lnr-move"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            
            <div class="col-lg-3 col-md-6">
                <div class="card h-100 border-0 shadow-sm product-card">
                    <img class="card-img-top" src="assets/img/product/p3.jpg" alt="Product">
                    <div class="card-body">
                        <h5 class="card-title">addidas New Hammer sole for Sports person</h5>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <span class="fw-bold text-primary">$150.00</span>
                                <span class="text-muted text-decoration-line-through ms-2">$210.00</span>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between">
                            <a href="#" class="btn btn-sm btn-primary"><i class="ti-bag"></i> Add to Bag</a>
                            <div>
                                <a href="#" class="btn btn-sm btn-outline-secondary me-1"><i class="lnr lnr-heart"></i></a>
                                <a href="#" class="btn btn-sm btn-outline-secondary"><i class="lnr lnr-move"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            
            <div class="col-lg-3 col-md-6">
                <div class="card h-100 border-0 shadow-sm product-card">
                    <img class="card-img-top" src="assets/img/product/p4.jpg" alt="Product">
                    <div class="card-body">
                        <h5 class="card-title">addidas New Hammer sole for Sports person</h5>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <span class="fw-bold text-primary">$150.00</span>
                                <span class="text-muted text-decoration-line-through ms-2">$210.00</span>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between">
                            <a href="#" class="btn btn-sm btn-primary"><i class="ti-bag"></i> Add to Bag</a>
                            <div>
                                <a href="#" class="btn btn-sm btn-outline-secondary me-1"><i class="lnr lnr-heart"></i></a>
                                <a href="#" class="btn btn-sm btn-outline-secondary"><i class="lnr lnr-move"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div> -->
    </div>
</section>

<!-- Exclusive Deal Area -->
<section class="exclusive-deal-area py-5 bg-primary text-white">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <h2 class="display-5 fw-bold">Exclusive Hot Deal Ends Soon!</h2>
                <p class="lead">Who are in extremely love with eco friendly system.</p>
                
                <div class="row mt-4 mb-4 text-center">
                    <div class="col-3">
                        <div class="p-3 bg-white text-dark rounded">
                            <h3 class="mb-0 text-primary">150</h3>
                            <small>Days</small>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="p-3 bg-white text-dark rounded">
                            <h3 class="mb-0 text-primary">23</h3>
                            <small>Hours</small>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="p-3 bg-white text-dark rounded">
                            <h3 class="mb-0 text-primary">47</h3>
                            <small>Mins</small>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="p-3 bg-white text-dark rounded">
                            <h3 class="mb-0 text-primary">59</h3>
                            <small>Secs</small>
                        </div>
                    </div>
                </div>
                
                <a href="#" class="btn btn-light btn-lg">Shop Now</a>
            </div>
            <div class="col-lg-6">
                <div class="card border-0">
                    <div class="row g-0">
                        <div class="col-md-6">
                            <img src="assets/img/product/e-p1.png" class="img-fluid rounded-start" alt="Exclusive Product">
                        </div>
                        <div class="col-md-6">
                            <div class="card-body">
                                <h4 class="card-title">addidas New Hammer sole for Sports person</h4>
                                <div class="mb-3">
                                    <span class="fw-bold text-primary">$150.00</span>
                                    <span class="text-muted text-decoration-line-through ms-2">$210.00</span>
                                </div>
                                <a href="#" class="btn btn-primary">Add to Bag</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Brand Area -->
<section class="brand-area py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col text-center">
                <img class="img-fluid mx-auto px-3 py-2" src="assets/img/brand/1.png" alt="Brand">
            </div>
            <div class="col text-center">
                <img class="img-fluid mx-auto px-3 py-2" src="assets/img/brand/2.png" alt="Brand">
            </div>
            <div class="col text-center">
                <img class="img-fluid mx-auto px-3 py-2" src="assets/img/brand/3.png" alt="Brand">
            </div>
            <div class="col text-center">
                <img class="img-fluid mx-auto px-3 py-2" src="assets/img/brand/4.png" alt="Brand">
            </div>
            <div class="col text-center">
                <img class="img-fluid mx-auto px-3 py-2" src="assets/img/brand/5.png" alt="Brand">
            </div>
        </div>
    </div>
</section>

<!-- Deals of the Week Area -->
<section class="related-product-area py-5 bg-light">
    <div class="container">
        <div class="row mb-5">
            <div class="col-lg-6 mx-auto text-center">
                <h2 class="display-6 fw-bold">Deals of the Week</h2>
                <p class="lead text-muted">Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
            </div>
        </div>
        
        <div class="row">
            <div class="col-lg-9">
                <div class="row g-4">
                    <!-- Single Related Product -->
                    <div class="col-lg-4 col-md-4 col-sm-6">
                        <div class="card border-0 bg-transparent">
                            <div class="row g-0 align-items-center">
                                <div class="col-4">
                                    <img src="assets/img/r1.jpg" class="img-fluid rounded" alt="Product">
                                </div>
                                <div class="col-8">
                                    <div class="card-body ps-3">
                                        <h6 class="card-title mb-1">Black lace Heels</h6>
                                        <div>
                                            <span class="fw-bold text-primary">$189.00</span>
                                            <span class="text-muted text-decoration-line-through ms-2">$210.00</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Additional related products here -->
                    <div class="col-lg-4 col-md-4 col-sm-6">
                        <div class="card border-0 bg-transparent">
                            <div class="row g-0 align-items-center">
                                <div class="col-4">
                                    <img src="assets/img/r2.jpg" class="img-fluid rounded" alt="Product">
                                </div>
                                <div class="col-8">
                                    <div class="card-body ps-3">
                                        <h6 class="card-title mb-1">Black lace Heels</h6>
                                        <div>
                                            <span class="fw-bold text-primary">$189.00</span>
                                            <span class="text-muted text-decoration-line-through ms-2">$210.00</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-4 col-md-4 col-sm-6">
                        <div class="card border-0 bg-transparent">
                            <div class="row g-0 align-items-center">
                                <div class="col-4">
                                    <img src="assets/img/r3.jpg" class="img-fluid rounded" alt="Product">
                                </div>
                                <div class="col-8">
                                    <div class="card-body ps-3">
                                        <h6 class="card-title mb-1">Black lace Heels</h6>
                                        <div>
                                            <span class="fw-bold text-primary">$189.00</span>
                                            <span class="text-muted text-decoration-line-through ms-2">$210.00</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Repeat for more items -->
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
@endsection