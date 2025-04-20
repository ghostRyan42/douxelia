<template>
    <div class="product-detail container-fluid px-0">
      <!-- Banner Area -->
      <section class="banner-area organic-breadcrumb bg-light mb-4">
        <div class="w-100">
          <div 
            :style="{backgroundImage: `url(${product?.category?.image_url || ''})`}"  
            class="breadcrumb-banner d-flex flex-wrap align-items-center justify-content-end rounded shadow-sm"
          >
            <div class="col-first text-white p-4">
              <h1 class="display-4 mb-3">{{ product?.name || 'Détail produit' }}</h1>
              <nav class="d-flex align-items-center">
                <a href="/home" class="text-white text-decoration-none">Home<span class="mx-2">></span></a>
                <a href="/product/bycategory" class="text-white text-decoration-none">Shop<span class="mx-2">></span></a>
                <a :href="`/product/bycategory#${product?.category?.slug}`" class="text-white text-decoration-none">{{ product?.category?.name }}<span class="mx-2">></span></a>
                <a class="text-white text-decoration-none">{{ product?.name }}</a>
              </nav>
            </div>
          </div>
        </div>
      </section>
  
      <!-- Product Detail Area -->
      <div class="container">
        <div class="row s_product_inner bg-white p-4 rounded shadow-sm mb-5">
          <!-- Product Images -->
          <div class="col-lg-6 mb-4 mb-lg-0">
            <div id="productCarousel" class="carousel slide" data-bs-ride="carousel">
              <div class="carousel-indicators">
                <button type="button" data-bs-target="#productCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
<<<<<<< HEAD
                <button v-for="(img, index) in product?.images.filter(item=> item.image_url != product.image)" :key="index" type="button" data-bs-target="#productCarousel" :data-bs-slide-to="index + 1" :aria-label="`Slide ${index + 2}`"></button>
=======
                <button v-for="(img, index) in product?.images.filter(item=> item.image_url != product.image_url)" :key="index" type="button" data-bs-target="#productCarousel" :data-bs-slide-to="index + 1" :aria-label="`Slide ${index + 2}`"></button>
>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1
              </div>
              
              <div class="carousel-inner rounded shadow">
                <div class="carousel-item active">
                  <img :src="product?.image_url" class="d-block w-100 product-main-image" :alt="product?.name">
                </div>
<<<<<<< HEAD
                <div v-for="(img, index) in product?.images.filter(item=> item.image_url != product.image)" :key="index" class="carousel-item">
=======
                <div v-for="(img, index) in product?.images.filter(item=> item.image_url != product.image_url)" :key="index" class="carousel-item">
>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1
                  <img :src="img.image_url" class="d-block w-100 product-main-image" :alt="`${product?.name} - vue ${index + 1}`">
                </div>
              </div>
              
              <button class="carousel-control-prev" type="button" data-bs-target="#productCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon bg-secondary" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
              </button>
              <button class="carousel-control-next" type="button" data-bs-target="#productCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon bg-secondary" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
              </button>
            </div>
            
            <!-- Thumbnails -->
            <div class="mt-3 d-flex thumbnail-container">
              <div class="thumbnail-item active me-2" @click="setActiveSlide(0)">
                <img :src="product?.image_url" class="img-thumbnail" :alt="product?.name">
              </div>
              <div 
                v-for="(img, index) in product?.images.filter(item=> item.image_url != product.image_url)" 
                :key="index" 
                class="thumbnail-item me-2" 
                @click="setActiveSlide(index + 1)"
              >
                <img  :src="img.image_url" class="img-thumbnail" :alt="`${product?.name} - vue ${index + 1}`">
              </div>
            </div>
          </div>
          
          <!-- Product Info -->
          <div class="col-lg-6">
            <div class="s_product_text">
              <h3 class="product-title mb-2">{{ product?.name }}</h3>
              <div class="product-meta mb-3">
                <span class="text-muted">Référence: {{ product?.code }}</span>
                <div class="d-flex align-items-center mt-2">
                  <div class="product-rating">
<<<<<<< HEAD
                    <i v-for="i in product.rating" class="fas fa-star"></i>
                    <i v-for="i in 5-product.rating" class="far fa-star"></i>
=======
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="far fa-star"></i>
>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1
                  </div>
                  <span class="ms-2 text-muted">({{ product?.reviews?.length || 0 }} avis)</span>
                </div>
              </div>
              
              <div class="price-box mb-4">
                <h2 class="current-price text-primary fw-bold">{{ parseFloat(product?.reduce_price).toFixed(2) }} fcfa</h2>
                <div v-if="product.activePromotion && product?.reduce_price" class="old-price text-decoration-line-through text-muted">
                  {{ parseFloat(product?.price).toFixed(2) }} fcfa
                </div>
              </div>
              
              <ul class="list-unstyled product-info-list mb-4">
                <li class="d-flex">
                  <span class="property">Catégorie:</span>
                  <span class="value">
                    <a :href="`/product/bycategory/#${product?.category?.slug}`" class="text-decoration-none">
                      {{ product?.category?.name }}
                    </a>
                  </span>
                </li>
                <li class="d-flex">
                  <span class="property">Disponibilité:</span>
                  <span class="value" :class="{'text-success': product?.stock > 0, 'text-danger': product?.stock <= 0}">
                    {{ product?.stock > 0 ? 'En stock' : 'Hors stock' }}
                    <small v-if="product?.stock > 0">({{ product?.stock }} unités)</small>
                  </span>
                </li>
              </ul>
              
              <div class="product-desc mb-4">
                <p>{{ product?.description }}</p>
              </div>
              
              <div class="product-actions">
                <div class="product-options mb-4">
                  <!-- Sélection des tailles -->
                  <div v-if="product.details && product.details.sizes" class="size-selection mb-3">
                    <label class="d-block mb-2 fw-bold">Taille:</label>
                    <div class="btn-group size-options">
                      <button 
                        v-for="(size, index) in JSON.parse(product.details.sizes)" 
                        :key="index" 
                        type="button" 
                        class="btn btn-outline-secondary me-2 mb-2" 
                        :class="{ 'active': selectedSize === size }"
                        @click="selectedSize = size"
                      >
                        {{ size }}
                      </button>
                    </div>
                  </div>
                  
                  <!-- Sélection des couleurs -->
                  <div v-if="product.details && product.details.colors" class="color-selection mb-3">
                    <label class="d-block mb-2 fw-bold">Couleur:</label>
                    <div class="color-options d-flex flex-wrap">
                      <button 
                        v-for="(color, index) in JSON.parse(product.details.colors)" 
                        :key="index" 
                        type="button" 
                        class="color-option me-2 mb-2 rounded-circle"
                        :style="{ backgroundColor: color }"
                        :class="{ 'active': selectedColor === color }"
                        @click="selectedColor = color"
                        :title="color"
                      >
                        <i v-if="selectedColor === color" class="fas fa-check text-white"></i>
                      </button>
                    </div>
                  </div>
                </div>
                <div class="quantity-wrapper d-flex align-items-center mb-4">
                  <label for="quantity" class="me-3">Quantité:</label>
                  <div class="input-group quantity-input-group" style="width: 150px;">
                    <button @click="decrementQuantity" class="btn btn-outline-secondary" type="button">
                      <i class="fas fa-minus"></i>
                    </button>
                    <input 
                      type="number" 
                      class="form-control text-center" 
                      id="quantity"
                      v-model.number="quantity"
                      min="1" 
                      :max="product?.stock"
                    >
                    <button @click="incrementQuantity" class="btn btn-outline-secondary" type="button">
                      <i class="fas fa-plus"></i>
                    </button>
                  </div>
                </div>
                
                <div class="d-flex flex-wrap gap-2">
                  <button 
                    @click="(e) => addToCart(product,e)" 
                    class="btn btn-primary text-white btn-lg"
                    :disabled="product?.stock <= 0"
                  >
                    <i class="fas fa-shopping-cart me-2"></i>Ajouter au panier
                  </button>
                  <button :data-product-id="product.id" :class="{'btn btn-outline-secondary btn-lg toggle-wishlist-btn':true,'in-wishlist':product.is_favorite}">
                    <i :class="product.is_favorite ? 'fas fa-heart' : 'far fa-heart'"></i>
                  </button>
<<<<<<< HEAD
                    <button 
                      @click="activateReviewsTab" 
                      class="btn btn-outline-secondary btn-lg"
                    >
                      <i class="fas fa-star"></i> Noter
                    </button>
=======
                  <button @click="shareProduct" class="btn btn-outline-secondary btn-lg">
                    <i class="fas fa-share-alt"></i>
                  </button>
>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1
                </div>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Product Details Tabs -->
        <div class="product-tabs mb-5 bg-white rounded shadow-sm">
          <ul class="nav nav-tabs" id="productTab" role="tablist">
            <li class="nav-item" role="presentation">
              <button 
                class="nav-link active" 
                id="description-tab" 
                data-bs-toggle="tab" 
                data-bs-target="#description" 
                type="button" 
                role="tab" 
                aria-controls="description" 
                aria-selected="true"
              >
                Description
              </button>
            </li>
            <li class="nav-item" role="presentation">
              <button 
                class="nav-link" 
                id="specification-tab" 
                data-bs-toggle="tab" 
                data-bs-target="#specification" 
                type="button" 
                role="tab" 
                aria-controls="specification" 
                aria-selected="false"
              >
                Spécifications
              </button>
            </li>
            <li class="nav-item" role="presentation">
              <button 
                class="nav-link" 
                id="reviews-tab" 
                data-bs-toggle="tab" 
                data-bs-target="#reviews" 
                type="button" 
                role="tab" 
                aria-controls="reviews" 
                aria-selected="false"
              >
                Avis <span class="badge bg-secondary ms-1">{{ product?.reviews?.length || 0 }}</span>
              </button>
            </li>
          </ul>
          
          <div class="tab-content p-4" id="productTabContent">
            <!-- Description Tab -->
            <div 
              class="tab-pane fade show active" 
              id="description" 
              role="tabpanel" 
              aria-labelledby="description-tab"
            >
              <div class="row">
                <div class="col-md-12">
                  <h4 class="mb-3">À propos de ce produit</h4>
<<<<<<< HEAD
                  <p>{{ product?.details?.about || (product?.description.length > 200 ? product.description.slice(0, 200) + '...' : product.description) }}</p>
=======
                  <p>{{ product?.details?.about || (product?.description ? product.description.slice(0, 200) + '...' : 'Description non disponible') }}</p>
>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1
                  
                  <!-- Extended description (dummy text if none provided) -->
                  <!-- <p v-if="!extendedDescription">
                    Ce produit est un parfum de qualité supérieure, créé avec soin pour offrir une expérience olfactive unique. 
                    Avec ses notes distinctives et sa composition élégante, ce parfum est conçu pour durer et vous accompagner tout au long de la journée.
                  </p>
                  <p v-else>{{ extendedDescription }}</p> -->
                </div>
              </div>
            </div>
            
            <!-- Specification Tab -->
            <div 
              class="tab-pane fade" 
              id="specification" 
              role="tabpanel" 
              aria-labelledby="specification-tab"
            >
              <div class="row">
                <div class="col-lg-12">
                  <div class="table-responsive">
                    <table class="table table-bordered">
                      <tbody>
                        <tr>
                          <th scope="row" width="30%" class="bg-light">Nom</th>
                          <td>{{ product?.name }}</td>
                        </tr>
                        <tr>
                          <th scope="row" class="bg-light">Référence</th>
                          <td>{{ product?.code }}</td>
                        </tr>
                        <tr>
                          <th scope="row" class="bg-light">Catégorie</th>
                          <td>{{ product?.category?.name }}</td>
                        </tr>
                        <tr v-if="product.details && product.details.sizes">
                          <th scope="row" class="bg-light">Tailles disponibles</th>
                          <td>
                          <div class="d-flex flex-wrap gap-2">
                            <span 
                            v-for="(size, index) in JSON.parse(product.details.sizes)" 
                            :key="index" 
                            class="badge bg-secondary text-white px-3 py-2"
                            >
                            {{ size }}
                            </span>
                          </div>
                          </td>
                        </tr>
                        <tr v-if="product.details && product.details.colors">
                          <th scope="row" class="bg-light">Couleurs disponibles</th>
                          <td>
                          <div class="d-flex flex-wrap gap-2">
                            <span 
                            v-for="(color, index) in JSON.parse(product.details.colors)" 
                            :key="index" 
                            class="badge px-3 py-2" 
                            :style="{ backgroundColor: color }"
                            >
                            {{ color }}
                            </span>
                          </div>
                          </td>
                        </tr>
                        <tr>
                          <th scope="row" class="bg-light">Notes</th>
                          <td>{{ product?.details?.about ?? (product?.description ? product.description.slice(0, 200) + '...' : 'Description non disponible') }}</td>
                        </tr>
                        <!-- <tr>
                          <th scope="row" class="bg-light">Durée</th>
                          <td>Longue tenue (8-12 heures)</td>
                        </tr> -->
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
            
            <!-- Reviews Tab -->
            <div 
              class="tab-pane fade" 
              id="reviews" 
              role="tabpanel" 
              aria-labelledby="reviews-tab"
            >
              <div class="row">
                <!-- Reviews Summary -->
                <div class="col-lg-4 mb-4">
                  <div class="reviews-summary p-3 border rounded bg-light">
                    <h4 class="mb-3">Note moyenne</h4>
                    <div class="d-flex align-items-center mb-3">
<<<<<<< HEAD
                      <div class="display-4 me-3 fw-bold">{{product.rating}}</div>
                      <div>
                        <div class="product-rating fs-4 mb-2">
                          <i v-for="i in product.rating" class="fas fa-star"></i>
                          <i v-for="i in 5-product.rating" class="far fa-star"></i>
=======
                      <div class="display-4 me-3 fw-bold">4.0</div>
                      <div>
                        <div class="product-rating fs-4 mb-2">
                          <i class="fas fa-star"></i>
                          <i class="fas fa-star"></i>
                          <i class="fas fa-star"></i>
                          <i class="fas fa-star"></i>
                          <i class="far fa-star"></i>
>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1
                        </div>
                        <span>Basé sur {{ product?.reviews?.length || 0 }} avis</span>
                      </div>
                    </div>
                    
                    <!-- Rating breakdown -->
                    <div class="ratings-breakdown">
<<<<<<< HEAD
                      <div v-for="(percentage, star) in product.review_stats" :key="star" class="d-flex align-items-center mb-2">
                      <span class="me-2">{{ star.replace('_star', '') }} <i class="fas fa-star"></i></span>
                      <div class="progress flex-grow-1" style="height: 8px;">
                        <div class="progress-bar bg-primary" role="progressbar" :style="{ width: `${percentage}%` }"></div>
                      </div>
                      <span class="ms-2">{{ percentage }}%</span>
=======
                      <div class="d-flex align-items-center mb-2">
                        <span class="me-2">5 <i class="fas fa-star"></i></span>
                        <div class="progress flex-grow-1" style="height: 8px;">
                          <div class="progress-bar bg-primary" role="progressbar" style="width: 60%"></div>
                        </div>
                        <span class="ms-2">60%</span>
                      </div>
                      <div class="d-flex align-items-center mb-2">
                        <span class="me-2">4 <i class="fas fa-star"></i></span>
                        <div class="progress flex-grow-1" style="height: 8px;">
                          <div class="progress-bar bg-primary" role="progressbar" style="width: 25%"></div>
                        </div>
                        <span class="ms-2">25%</span>
                      </div>
                      <div class="d-flex align-items-center mb-2">
                        <span class="me-2">3 <i class="fas fa-star"></i></span>
                        <div class="progress flex-grow-1" style="height: 8px;">
                          <div class="progress-bar bg-primary" role="progressbar" style="width: 10%"></div>
                        </div>
                        <span class="ms-2">10%</span>
                      </div>
                      <div class="d-flex align-items-center mb-2">
                        <span class="me-2">2 <i class="fas fa-star"></i></span>
                        <div class="progress flex-grow-1" style="height: 8px;">
                          <div class="progress-bar bg-primary" role="progressbar" style="width: 5%"></div>
                        </div>
                        <span class="ms-2">5%</span>
                      </div>
                      <div class="d-flex align-items-center">
                        <span class="me-2">1 <i class="fas fa-star"></i></span>
                        <div class="progress flex-grow-1" style="height: 8px;">
                          <div class="progress-bar bg-primary" role="progressbar" style="width: 0%"></div>
                        </div>
                        <span class="ms-2">0%</span>
>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1
                      </div>
                    </div>
                  </div>
                </div>
                
                <!-- Reviews List -->
                <div class="col-lg-8">
                  <h4 class="mb-3">Avis des clients</h4>
                  
                  <!-- No reviews state -->
                  <div v-if="!product?.reviews?.length" class="text-center py-4 border rounded">
                    <i class="far fa-comment-alt fa-3x text-muted mb-3"></i>
                    <h5>Aucun avis pour le moment</h5>
                    <p class="text-muted">Soyez le premier à donner votre avis sur ce produit !</p>
                  </div>
                  
                  <!-- Reviews -->
                  <div v-else class="reviews-list">
                    <div 
                      v-for="(review, index) in product?.reviews" 
                      :key="index"
                      class="review-item p-3 mb-3 border rounded"
                    >
                      <div class="d-flex justify-content-between mb-2">
                        <div class="d-flex align-items-center">
                          <div class="avatar me-3">
<<<<<<< HEAD
                            <div 
                              class="avatar-initials px-3 py-3 rounded-circle d-flex text-dark bg-light align-items-center justify-content-center" 
                              v-if="!review.user?.avatar"
                            >
                                {{ (review.user?.fullname || 'Utilisateur').split(' ').map(n => n[0]).join('').toUpperCase() }}
                            </div>
                            <img 
                              v-else 
                              :src="review.user.avatar" 
                              class="rounded-circle" 
                              alt="Avatar"
                            >
                          </div>
                          <div>
                            <h5 class="mb-0">{{ review.user?.fullname || 'Utilisateur' }}</h5>
=======
                            <img src="/api/placeholder/50/50" class="rounded-circle" alt="Avatar">
                          </div>
                          <div>
                            <h5 class="mb-0">{{ review.user_name || 'Utilisateur' }}</h5>
>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1
                            <div class="product-rating">
                              <template v-for="n in 5" :key="n">
                                <i :class="n <= review.rating ? 'fas fa-star' : 'far fa-star'"></i>
                              </template>
                            </div>
                          </div>
                        </div>
                        <small class="text-muted">{{ formatDate(review.created_at) }}</small>
                      </div>
                      <p class="mb-0">{{ review.comment }}</p>
                    </div>
                  </div>
                  
                  <!-- Write Review Form -->
                  <div class="write-review mt-4 p-3 border rounded">
                    <h4 class="mb-3">Écrire un avis</h4>
<<<<<<< HEAD
                    <form @submit.prevent="submitReview" id="form" >
                      <input type="hidden" name="rating" id="rating">
                      <input type="hidden" name="product_id" :value="product.id">
=======
                    <form @submit.prevent="submitReview">
>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1
                      <div class="mb-3">
                        <label>Votre note:</label>
                        <div class="rating-selector d-flex align-items-center">
                          <div class="product-rating fs-4">
                            <template v-for="n in 5" :key="n">
                              <i 
                                :class="n <= reviewRating ? 'fas fa-star' : 'far fa-star'" 
                                @click="reviewRating = n"
                                class="rating-star"
                              ></i>
                            </template>
                          </div>
                          <span class="ms-2 text-muted">{{ getRatingText() }}</span>
                        </div>
                      </div>
                      
                      <div class="mb-3">
                        <label for="reviewComment" class="form-label">Votre avis</label>
                        <textarea 
                          class="form-control" 
                          id="reviewComment" 
                          v-model="reviewComment"
                          rows="3" 
                          placeholder="Partagez votre expérience avec ce produit..."
<<<<<<< HEAD
                          name="comment"
                        ></textarea>
                      </div>
                      
                        <button 
                        type="submit" 
                        class="btn btn-primary d-flex align-items-center"
                        :disabled="!isLoggedIn || reviewRating === 0 || isloading"
                        >
                        <span v-if="isloading" class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                        Soumettre l'avis
                        </button>
=======
                        ></textarea>
                      </div>
                      
                      <button 
                        type="submit" 
                        class="btn btn-primary"
                        :disabled="!isLoggedIn || reviewRating === 0"
                      >
                        Soumettre l'avis
                      </button>
>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1
                      
                      <div v-if="!isLoggedIn" class="alert alert-warning mt-3">
                        <i class="fas fa-info-circle me-2"></i>
                        Vous devez être connecté pour laisser un avis.
                        <a href="/login" class="alert-link">Se connecter</a>
                      </div>
                    </form>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Related Products Section -->
        <div v-if="product.similaires.length > 0" class="related-products mb-5">
          <h3 class="section-title mb-4">Produits similaires</h3>
<<<<<<< HEAD
          <div class="products-scroll-container">
            <div class="products-row">
              <div v-for="(item,n) in product.similaires" :key="n" class="product-col">
                <div class="card h-100 product-card shadow-sm">
                  <img
                    @click="gotoDetail(item.slug)"
                    :src="item.image_url"
                    alt="Produit similaire"
                    class="card-img-top cursor-pointer object-fit-fill"
                  >
                  <div class="card-body">
                    <h5 class="card-title">{{ item.name }}</h5>
                    <div class="d-flex justify-content-between align-items-center">
                      <div class="price">
                        <strong class="text-primary">{{ item.price}} fcfa</strong>
                      </div>
                    </div>
                  </div>
                  <div class="card-footer bg-transparent">
                    <div class="d-flex justify-content-between">
                      <a href="javascript:;" @click="gotoDetail(item.slug)" class="btn btn-sm btn-outline-primary">
                        <i class="fas fa-shopping-bag me-1"></i><span class="d-lg-inline d-md-none d-sm-inline">Ajouter au panier</span>
                      </a>
                      <button :data-product-id="item.id" :class="{'btn btn-sm btn-outline-secondary toggle-wishlist-btn':true,'in-wishlist':item.is_favorite}">
                        <i :class=" {'me-1':true, 'fas fa-heart': item.is_favorite , 'far fa-heart' : !item.is_favorite} "></i><span class="d-lg-inline d-md-none d-sm-inline">Favoris</span>
                      </button>
                    </div>
=======
          <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4 " style="overflow-x: auto;">
            <!-- Placeholder related products -->
            <div v-for="(item,n) in product.similaires" :key="n" class="col">
              <div class="card h-100 product-card shadow-sm">
                <img 
                  @click="gotoDetail(item.slug)"
                  :src="item.image_url" 
                  alt="Produit similaire" 
                  class="card-img-top cursor-pointer object-fit-fill"
                >
                <div class="card-body">
                  <h5 class="card-title">{{ item.name }}</h5>
                  <div class="d-flex justify-content-between align-items-center">
                    <div class="price">
                      <strong class="text-primary">{{ item.price}} fcfa</strong>
                    </div>
                  </div>
                </div>
                <div class="card-footer bg-transparent">
                  <div class="d-flex justify-content-between">
                    <a href="javascript:;" @click="gotoDetail(item.slug)" class="btn btn-sm btn-outline-primary">
                      <i class="fas fa-shopping-bag me-1"></i><span class="d-lg-inline d-md-none d-sm-inline">Ajouter au panier</span>
                    </a>
                    <button :data-product-id="item.id" :class="{'btn btn-sm btn-outline-secondary toggle-wishlist-btn':true,'in-wishlist':item.is_favorite}">
                      <i :class=" {'me-1':true, 'fas fa-heart': item.is_favorite , 'far fa-heart' : !item.is_favorite} "></i><span class="d-lg-inline d-md-none d-sm-inline">Favoris</span>
                    </button>
>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </template>
  
  <script setup>
  import { ref, computed, onMounted, watch } from 'vue'
  
  // Props
  const props = defineProps({
    pageTitle: {
      type: String,
      default: 'Détail produit'
    },
    product: {
      type: Object,
      default: () => ({})
    },
    isLoggedIn: {
      type: Boolean,
      default: false
    }
  })
  
  // State
  const quantity = ref(1)
  const reviewRating = ref(0)
  const reviewComment = ref('')
  const extendedDescription = ref(null)
  let carouselInstance = null;
  const selectedSize = ref('')
  const selectedColor = ref('')
<<<<<<< HEAD
  const isloading = ref(false);
=======
>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1
  
  // Methods
  function setActiveSlide(index) {
    if (carouselInstance) {
      carouselInstance.to(index);
    }
  }
  
  function incrementQuantity() {
    if (quantity.value < props.product?.stock) {
      quantity.value++
    }
  }
  
  function decrementQuantity() {
    if (quantity.value > 1) {
      quantity.value--
    }
  }
  
  function addToCart(product ,e) {
    if (props.isLoggedIn) {
      const productOptions = {
        size: selectedSize.value,
        color: selectedColor.value
      }
      window.addToCart(product.id, quantity.value, e.currentTarget ,productOptions )
    } else {
      requireLogin()
    }
  }

  function gotoDetail(slug) {
    // if (props.isLoggedIn) {
      window.location.replace(`/product/detail/${slug}`)
    // } else {
    //   requireLogin()
    // }
  }
  
  function addToWishlist(product,e) {
    if (props.isLoggedIn) {
        window.toggleWishlist(product.id, e.currentTarget);
      // Implement wishlist logic here
    } else {
      requireLogin()
    }
  }
  
<<<<<<< HEAD
  function getRandomColor() {
      // Génère une couleur aléatoire en format HEX
      const letters = '0123456789ABCDEF';
      let color = '#';
      for (let i = 0; i < 6; i++) {
          color += letters[Math.floor(Math.random() * 16)];
      }
      return color;
  }
  
  function submitReview() {
    isloading.value = true;
=======
  function shareProduct() {
    // Implement share functionality
    console.log(`Sharing product: ${props.product?.name}`)
  }
  
  function submitReview() {
>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1
    if (!props.isLoggedIn) {
      requireLogin()
      return
    }
    
    if (reviewRating.value === 0) {
      return
    }
<<<<<<< HEAD

    
    axios.post('/rewiews/rate-product', {
      rating: reviewRating.value,
      comment: reviewComment.value,
      product_id: props.product.id
    })
    .then(response => {
      if (response.data.success) {
        Swal.fire({
          icon: 'success',
          title: 'Avis soumis',
          text: 'Votre avis a été soumis avec succès.',
          timer: 1000,
          showConfirmButton: false
        }).then(() => {
        window.location.reload();
      });
      } 
    })
    .catch(error => {
      console.error('Error submitting review:', error);
      Swal.fire({
        icon: 'error',
        title: 'Erreur',
        text: 'Une erreur est survenue lors de la soumission de votre avis. Veuillez réessayer.',
        timer: 3000,
        showConfirmButton: false
      }).then(() => {
        window.location.reload();
      });
    });
    // Reset form
    isloading.value=false
    reviewRating.value = 0
    reviewComment.value = ''
  }
  function activateReviewsTab(){
    $('#reviews-tab').click();
  }
=======
    
    console.log('Submitting review:', {
      product_id: props.product?.id,
      rating: reviewRating.value,
      comment: reviewComment.value
    })
    
    // Reset form
    reviewRating.value = 0
    reviewComment.value = ''
  }
>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1
  
  function getRatingText() {
    const ratingTexts = [
      '',
      'Mauvais',
      'Moyen',
      'Bon',
      'Très bon',
      'Excellent'
    ]
    return ratingTexts[reviewRating.value]
  }
  
  function formatDate(dateString) {
    if (!dateString) return ''
    
    const date = new Date(dateString)
    return new Intl.DateTimeFormat('fr-FR', {
      day: '2-digit',
      month: 'long',
      year: 'numeric'
    }).format(date)
  }
  
  // Lifecycle hooks
  onMounted(() => {
    console.log('Product detail component mounted:', props.product)
    const carouselElement = document.getElementById("productCarousel");
    if (carouselElement) {
      carouselInstance = new bootstrap.Carousel(carouselElement);
    }
    if(props.product.details && props.product.details.sizes.length > 0) {
      selectedSize.value = JSON.parse(props.product.details.sizes)[0]
    }
    if(props.product.details && props.product.details.colors.length > 0) {
      selectedColor.value = JSON.parse(props.product.details.colors)[0]
    }
  })
  
  // Watch for product changes
  watch(() => props.product, (newProduct) => {
    if (newProduct) {
      quantity.value = 1,
      selectedSize.value = ''
      selectedColor.value = ''
    }
  }, { deep: true })
  </script>
  
<<<<<<< HEAD
  <style scoped>.products-scroll-container {
  width: 100%;
  overflow-x: auto;
  overflow-y: hidden;
  -webkit-overflow-scrolling: touch; /* Pour un défilement fluide sur iOS */
  scrollbar-width: thin; /* Pour Firefox */
  padding-bottom: 10px; /* Espace pour la scrollbar */
}

/* Masquer la scrollbar sur Chrome/Safari tout en gardant la fonctionnalité */
.products-scroll-container::-webkit-scrollbar {
  height: 6px;
}

.products-scroll-container::-webkit-scrollbar-thumb {
  background-color: rgba(0, 0, 0, 0.2);
  border-radius: 3px;
}

.products-scroll-container::-webkit-scrollbar-track {
  background-color: rgba(0, 0, 0, 0.05);
}

/* Rangée de produits */
.products-row {
  display: flex;
  flex-wrap: nowrap; /* Empêche le retour à la ligne */
  gap: 1rem; /* Espace entre les produits */
  padding: 4px; /* Espace pour éviter que le shadow soit coupé */
}

/* Colonnes de produits */
.product-col {
  flex: 0 0 auto; /* Ne pas grandir, ne pas rétrécir, taille automatique */
  width: 280px; /* Largeur fixe pour chaque produit */
}

/* Adaptations responsives */
@media (max-width: 576px) {
  .product-col {
    width: 80%; /* Plus petit sur mobile */
  }
}

@media (min-width: 768px) and (max-width: 991px) {
  .product-col {
    width: 250px; /* Taille moyenne sur tablette */
  }
}
=======
  <style scoped>
  /* Banner Area Styles */

  /* Styles pour les options de produit */
>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1
.size-options .btn {
  min-width: 45px;
  height: 45px;
  padding: 0.5rem;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  border-radius: 4px;
  transition: all 0.2s ease;
}

.size-options .btn.active {
  background-color: var(--bs-primary);
  color: white;
  border-color: var(--bs-primary);
}

.color-option {
  width: 40px;
  height: 40px;
  border: 2px solid transparent;
  cursor: pointer;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  transition: all 0.2s ease;
  box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.color-option:hover {
  transform: scale(1.1);
}

.color-option.active {
  border: 2px solid var(--bs-primary);
  box-shadow: 0 0 0 2px rgba(var(--bs-primary-rgb), 0.3);
}

.color-option i {
  opacity: 0;
  transition: opacity 0.2s ease;
}

.color-option.active i {
  opacity: 1;
}
  .breadcrumb-banner {
    background-size: cover;
    background-position: center;
    background-blend-mode: overlay;
    background-color: rgba(0, 0, 0, 0.5);
    border-radius: 8px;
    height: 320px;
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
  }
  
  .breadcrumb-banner nav a {
    opacity: 0.9;
    transition: opacity 0.2s ease;
  }
  
  .breadcrumb-banner nav a:hover {
    opacity: 1;
    text-decoration: underline !important;
  }
  
  /* Product Detail Styles */
  .product-main-image {
    height: 400px;
    object-fit: fill;
  }
  
  .thumbnail-container {
    overflow-x: auto;
    padding-bottom: 5px;
  }
  
  .thumbnail-item {
    cursor: pointer;
    opacity: 0.7;
    transition: all 0.2s ease;
    flex: 0 0 80px;
  }
  
  .thumbnail-item:hover, .thumbnail-item.active {
    opacity: 1;
  }
  
  .thumbnail-item img {
    height: 80px;
    width: 80px;
    object-fit: cover;
  }
  
  .product-title {
    font-weight: 600;
  }
  
  .product-rating {
    color: #ffc107;
  }
  
  .price-box {
    display: flex;
    align-items: center;
    gap: 10px;
  }
  
  .current-price {
    font-size: 1.8rem;
    margin: 0;
  }
  
  .product-info-list li {
    padding: 8px 0;
    border-bottom: 1px solid rgba(0, 0, 0, 0.05);
  }
  
  .product-info-list li:last-child {
    border-bottom: none;
  }
  
  .product-info-list .property {
    font-weight: 600;
    width: 120px;
  }
  
  .quantity-input-group input {
    border-left: none;
    border-right: none;
  }
  
  /* Product Tabs */
  .product-tabs .nav-tabs {
    border-bottom: none;
    background-color: #f8f9fa;
    border-radius: 8px 8px 0 0;
    padding: 0 10px;
  }
  
  .product-tabs .nav-link {
    border: none;
    border-bottom: 3px solid transparent;
    font-weight: 500;
    padding: 1rem 1.5rem;
    color: var(--bs-gray-700);
    transition: all 0.2s ease;
  }
  
  .product-tabs .nav-link:hover {
    border-bottom-color: rgba(var(--bs-primary-rgb), 0.3);
  }
  
  .product-tabs .nav-link.active {
    background-color: transparent;
    border-bottom-color: var(--bs-primary);
    color: var(--bs-primary);
  }
  
  /* Reviews Section */
  .rating-star {
    cursor: pointer;
    transition: transform 0.1s ease;
  }
  
  .rating-star:hover {
    transform: scale(1.1);
  }
  
  /* Related Products */
  .product-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    border: none;
    overflow: hidden;
  }
  
  .product-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1) !important;
  }
  
  .product-card .card-img-top {
    height: 220px;
    object-fit: cover;
    transition: transform 0.5s ease;
  }
  
  .product-card:hover .card-img-top {
    transform: scale(1.05);
  }
  
  .section-title {
    position: relative;
    padding-bottom: 15px;
    font-weight: 600;
  }
  
  .section-title::after {
    content: '';
    position: absolute;
    left: 0;
    bottom: 0;
    width: 50px;
    height: 3px;
    background-color: var(--bs-primary);
  }

  .btn-outline-secondary:hover {
      color: white !important; /* Texte en blanc */
  }
</style>