@if(count($cartDetails) > 0)
    <div class="cart-items overflow-auto flex-grow-1">
        @foreach($cartDetails as $item)
            <div class="cart-item p-3 border-bottom" data-item-id="{{ $item['id'] }}">
                <div class="d-flex">
                    <div class="cart-item-img me-3">
                        <img src="{{$item['image']}}" alt="{{ $item['product_name'] }}" 
                             class="img-fluid rounded" style="width: 80px; height: 80px; object-fit: cover;">
                    </div>
                    <div class="cart-item-details flex-grow-1">
                        <div class="d-flex flex-column">
                            <h6 class="mb-1">{{ $item['product_name'] }}</h6>
                            @if(isset($item['size']) || isset($item['color']))
                                <div class="d-flex align-items-center">
                                    @if(isset($item['size']))
                                        <span class="me-2 text-muted">Taille: {{ $item['size'] }}</span>
                                    @endif
                                    @if(isset($item['color']))
                                       couleur : <span class="d-inline-block rounded" style="width: 16px; height: 16px; background-color: {{ $item['color'] }}; border: 1px solid #ccc;"></span>
                                    @endif
                                </div>
                            @endif
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-primary fw-bold">{{ number_format($item['product_price'], 2) }} XOF</span>
                            <div class="quantity-control d-flex align-items-center">
                                <button class="btn btn-sm btn-outline-secondary cart-quantity-btn" 
                                        data-item-id="{{ $item['id'] }}" data-action="decrease">
                                    <i class="fas fa-minus"></i>
                                </button>
                                <span class="mx-2 cart-item-quantity" data-item-id="{{ $item['id'] }}">{{ $item['quantity'] }}</span>
                                <button class="btn btn-sm btn-outline-secondary cart-quantity-btn" 
                                        data-item-id="{{ $item['id'] }}" data-action="increase">
                                    <i class="fas fa-plus"></i>
                                </button>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted">Total: <span class="fw-bold">{{ number_format($item['total_price'], 2) }} XOF</span></span>
                            <button class="btn btn-sm text-danger cart-remove-item" data-item-id="{{ $item['id'] }}">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    
    <div class="cart-summary p-3 border-top mt-auto">
        <div class="d-flex justify-content-between mb-2">
            <span>Sous-total: {{ $subtotal }} Fcfa</span>
        </div>
        <div class="d-grid gap-2">
            <a href="{{ route('product.byCategory') }}" class="btn btn-primary">
                <i class="fas fa-shopping-bag me-2"></i>Continuer mes achats
            </a>
            <a href="{{ route('order.client') }}" class="btn btn-outline-primary">
                <i class="fas fa-credit-card me-2"></i>Commander
            </a>
        </div>
    </div>
@else
    <div class="empty-cart text-center p-4">
        <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
        <h5>Votre panier est vide</h5>
        <p class="text-muted">Ajoutez des produits à votre panier pour les voir apparaître ici.</p>
        <a href="{{ route('product.byCategory') }}" class="btn btn-outline-primary mt-3">
            <i class="fas fa-store me-2"></i>Continuer vos achats
        </a>
    </div>
@endif

<script>
    $(document).ready(function() {
        initCartEventListeners();
    });
    function initCartEventListeners() {
        // Gestion de la quantité
        $('.cart-quantity-btn').on('click', function() {
            const itemId = $(this).data('item-id');
            const action = $(this).data('action'); // 'increase' ou 'decrease'
            updateCartItemQuantity(itemId, action);
        });
        
        // Suppression d'un article
        $('.cart-remove-item').on('click', function() {
            const itemId = $(this).data('item-id');
            removeCartItem(itemId);
        });
    }
    
    // ====== FONCTIONS DE GESTION DU PANIER ======
    function updateCartItemQuantity(itemId, action) {
        const $quantityElement = $(`.cart-item-quantity[data-item-id="${itemId}"]`);
        const currentQuantity = parseInt($quantityElement.text());
        
        let newQuantity;
        if (action === 'increase') {
            newQuantity = currentQuantity + 1;
        } else if (action === 'decrease') {
            newQuantity = Math.max(1, currentQuantity - 1);
            if (newQuantity === currentQuantity) return; // Déjà à 1, ne rien faire
        }
        
        // Désactiver les boutons pendant l'opération
        $(`.cart-quantity-btn[data-item-id="${itemId}"]`).prop('disabled', true);
        
        axios.post("{{ route('cart.update-quantity') }}", {
            cart_id: itemId,
            quantity: newQuantity
        })
        .then(response => {
            if (response.data.success) {
                // Rafraîchir tout le contenu du panier pour être sûr que tous les totaux sont à jour
                loadCartContent();
                
                // Mettre à jour le compteur de panier global si nécessaire
                if (response.data.cart_count !== undefined) {
                    window.$emitter.emit('cart:updated', response.data.cart_count);
                }
            }
        })
        .catch(error => {
            console.error('Erreur lors de la mise à jour de la quantité:', error);
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'error',
                title: 'Impossible de mettre à jour la quantité.',
                showConfirmButton: false,
                timer: 3000
            });
        })
        .finally(() => {
            // Réactiver les boutons
            $(`.cart-quantity-btn[data-item-id="${itemId}"]`).prop('disabled', false);
        });
    }
    
    function removeCartItem(itemId) {
        Swal.fire({
            title: 'Supprimer cet article ?',
            text: 'Voulez-vous vraiment retirer cet article de votre panier ?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Supprimer',
            cancelButtonText: 'Annuler',
            buttonsStyling: false,
            customClass: {
                confirmButton: 'btn btn-danger mx-2',
                cancelButton: 'btn btn-outline-secondary mx-2'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                // Afficher un spinner sur l'article en cours de suppression
                $(`.cart-item[data-item-id="${itemId}"]`).addClass('opacity-50');
                
                axios.post("{{ route('cart.remove') }}", {
                    cart_id: itemId
                })
                .then(response => {
                    if (response.data.success) {
                        // Rafraîchir le contenu du panier
                        loadCartContent();
                        
                        // Mettre à jour le compteur de panier global
                        if (response.data.cart_count !== undefined) {
                            window.$emitter.emit('cart:updated', response.data.cart_count);
                        }
                        
                        Swal.fire({
                            toast: true,
                            position: 'top-end',
                            icon: 'success',
                            title: 'Article supprimé du panier',
                            showConfirmButton: false,
                            timer: 3000
                        });
                    }
                })
                .catch(error => {
                    console.error('Erreur lors de la suppression de l\'article:', error);
                    $(`.cart-item[data-item-id="${itemId}"]`).removeClass('opacity-50');
                    
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'error',
                        title: 'Impossible de supprimer l\'article.',
                        showConfirmButton: false,
                        timer: 3000
                    });
                });
            }
        });
    }
</script>