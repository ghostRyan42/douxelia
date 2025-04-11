<div class="wishlist-sidebar overflow-auto flex-grow-1">
    @if(count($favorites) > 0)
        <div class="wishlist-items">
            @foreach($favorites as $item)
                <div class="wishlist-item p-3 border-bottom" data-product-id="{{ $item['product_id'] }}">
                    <div class="d-flex">
                        <div class="wishlist-item-img me-3">
                            <img src="{{ $item['image'] }}" alt="{{ $item['product_name'] }}" 
                                 class="img-fluid rounded" style="width: 80px; height: 80px; object-fit: cover;">
                        </div>
                        <div class="wishlist-item-details flex-grow-1">
                            <h6 class="mb-1">{{ $item['product_name'] }}</h6>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="text-primary fw-bold">{{ number_format($item['product_price'], 2) }} XOF</span>
                                <button class="btn btn-sm text-danger wishlist-remove" data-product-id="{{ $item['product_id'] }}">
                                    <i class="fas fa-heart-broken"></i>
                                </button>
                            </div>
                            <div class="d-grid">
                                <button class="btn btn-sm btn-primary add-to-cart-btn" data-product-id="{{ $item['product_id'] }}">
                                    <i class="fas fa-cart-plus me-1"></i>Ajouter
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        
        <div class="wishlist-summary p-3 border-top mt-auto">
            <div class="d-grid gap-2">
                <a href="{{ route('wishlist.index') }}" class="btn btn-outline-primary">
                    <i class="fas fa-heart me-2"></i>Voir tous mes favoris
                </a>
                <a href="{{ route('product.byCategory') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-store me-2"></i>Continuer vos achats
                </a>
            </div>
        </div>
    @else
        <div class="empty-wishlist text-center p-4">
            <i class="fas fa-heart-broken fa-3x text-muted mb-3"></i>
            <h5>Aucun favori</h5>
            <p class="text-muted">Ajoutez des produits à vos favoris pour les voir apparaître ici.</p>
            <a href="{{ route('product.byCategory') }}" class="btn btn-outline-primary mt-3">
                <i class="fas fa-store me-2"></i>Parcourir les produits
            </a>
        </div>
    @endif
</div>

<script>
    $(document).ready(function() {
        // Initialiser les écouteurs d'événements
        initWishlistSidebarListeners();
    });
    
    function initWishlistSidebarListeners() {
        // Retrait d'un produit des favoris
        $('.wishlist-remove').on('click', function() {
            const productId = $(this).data('product-id');
            removeFromWishlistSidebar(productId);
        });
        
        // Ajout au panier depuis les favoris
        $('.add-to-cart-btn').on('click', function() {
            const productId = $(this).data('product-id');
            addToCartFromWishlist(productId);
        });
    }
    
    function removeFromWishlistSidebar(productId) {
        // Afficher un spinner sur l'article en cours de suppression
        $(`.wishlist-item[data-product-id="${productId}"]`).addClass('opacity-50');
        
        axios.post("{{ route('wishlist.remove') }}", {
            product_id: productId
        })
        .then(response => {
            if (response.data.success) {
                // Animation de disparition
                $(`.wishlist-item[data-product-id="${productId}"]`).fadeOut(300, function() {
                    $(this).remove();
                    
                    if ($('.wishlist-item').length === 0) {
                        loadWishContent(); 
                    }
                });
                
                // Mettre à jour le compteur de favoris global
                if (response.data.wishlist_count !== undefined) {
                    window.$emitter.emit('wishlist:updated', response.data.wishlist_count);
                }
                
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'success',
                    title: 'Produit retiré des favoris',
                    showConfirmButton: false,
                    timer: 2000
                });
            }
        })
        .catch(error => {
            console.error('Erreur lors de la suppression du favori:', error);
            $(`.wishlist-item[data-product-id="${productId}"]`).removeClass('opacity-50');
            
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'error',
                title: 'Impossible de retirer le produit',
                showConfirmButton: false,
                timer: 2000
            });
        });
    }
    
    function addToCartFromWishlist(productId) {
        // Désactiver le bouton pendant l'opération
        $(`.add-to-cart-btn[data-product-id="${productId}"]`)
            .prop('disabled', true)
            .html('<i class="fas fa-spinner fa-spin me-1"></i>Ajout...');
        
        axios.post("{{ route('cart.add') }}", {
            product_id: productId,
            quantity: 1
        })
        .then(response => {
            if (response.data.success) {
                // Mettre à jour le compteur de panier global
                if (response.data.cart_count !== undefined) {
                    window.$emitter.emit('cart:updated', response.data.cart_count);
                }
                
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'success',
                    title: 'Produit ajouté au panier',
                    showConfirmButton: false,
                    timer: 2000
                });
            }
        })
        .catch(error => {
            console.error('Erreur lors de l\'ajout au panier:', error);
            
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'error',
                title: 'Impossible d\'ajouter au panier',
                showConfirmButton: false,
                timer: 2000
            });
        })
        .finally(() => {
            // Réactiver le bouton
            $(`.add-to-cart-btn[data-product-id="${productId}"]`)
                .prop('disabled', false)
                .html('<i class="fas fa-cart-plus me-1"></i>Ajouter');
        });
    }

    function loadWishContent() {
        axios.get("{{ route('wishlist.index') }}")
            .then(response => {
                if (response.data) {
                    $('#cartOffcanvasLabel').text('Vos favoris');
                    $('#cart-content').html(response.data);
                }
            })
            .catch(error => {
                console.error('Erreur lors du chargement du panier:', error);
                $('#cart-content').html(`
                    <div class="p-4 text-center">
                        <i class="fas fa-exclamation-circle text-danger fa-3x mb-3"></i>
                        <p>Impossible de charger votre panier. Veuillez réessayer.</p>
                        <button class="btn btn-outline-primary mt-2" onclick="loadCartContent()">
                            <i class="fas fa-sync-alt me-2"></i>Réessayer
                        </button>
                    </div>
                `);
            });
    }
    
    // // Fonction pour charger le contenu des favoris dans la sidebar
   
</script>