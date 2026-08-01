import axios from 'axios';

/**
 * Helpers panier / favoris.
 *
 * Ces fonctions vivaient dans un <script> inline de layouts/app.blade.php.
 * Elles sont désormais exposées sur `window` depuis un module afin que les
 * composants Vue (ProductDetail, ProductCatalogue, ...) les retrouvent aussi
 * bien sur une page Inertia que sur une vue Blade restante.
 */

const swal = () => window.Swal;

function toast(icon, title, timer = 3000, extra = {}) {
    if (!swal()) return;
    swal().fire({ toast: true, position: 'top-end', icon, title, showConfirmButton: false, timer, ...extra });
}

export function requireLogin() {
    if (!swal()) {
        window.location.href = '/login';
        return;
    }

    swal().fire({
        title: 'Connexion requise',
        text: 'Vous devez être connecté pour poursuivre cette opération.',
        icon: 'warning',
        confirmButtonText: 'Se connecter',
        showCancelButton: true,
        cancelButtonText: 'Annuler',
        buttonsStyling: false,
        customClass: {
            confirmButton: 'btn btn-outline-primary mx-2',
            cancelButton: 'btn btn-secondary mx-2',
        },
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = '/login';
        }
    });
}

function withButtonSpinner(button, label) {
    if (!button) return () => {};

    const originalContent = button.innerHTML;
    const originalWidth = button.offsetWidth;

    button.disabled = true;
    button.style.minWidth = `${originalWidth}px`;
    button.innerHTML = label;

    return () => {
        setTimeout(() => {
            button.disabled = false;
            button.style.minWidth = '';
            button.innerHTML = originalContent;
        }, 500);
    };
}

/**
 * Ajoute un produit au panier.
 */
export function addToCart(productId, quantity = 1, button, prodOptions = null, callback = null) {
    const restore = withButtonSpinner(button, '<i class="fas fa-spinner fa-spin"></i> Ajout en cours...');

    const data = prodOptions
        ? { product_id: productId, quantity, size: prodOptions.size, color: prodOptions.color }
        : { product_id: productId, quantity };

    return axios.post('/cart/add', data)
        .then((response) => {
            window.$emitter?.emit('cart:updated', response.data.cart_count);
            toast('success', 'Produit ajouté au panier avec succès!');

            if (typeof callback === 'function') {
                callback(response.data);
            }

            return response.data;
        })
        .catch((error) => {
            if (error.response?.status === 401) {
                requireLogin();
                return;
            }
            toast('error', error.response?.data?.message ?? 'Une erreur est survenue. Veuillez réessayer.', 4000);
        })
        .finally(restore);
}

/**
 * Ajoute / retire un produit des favoris.
 * `button` porte la classe `in-wishlist` quand le produit y est déjà.
 */
export function toggleWishlist(productId, button) {
    const isInWishlist = button?.classList.contains('in-wishlist');
    const restore = withButtonSpinner(button, '<i class="fas fa-spinner fa-spin"></i>');

    return axios.post(isInWishlist ? '/wishlist/remove' : '/wishlist/add', { product_id: productId })
        .then((response) => {
            if (!response.data.success) return response.data;

            toast(
                'success',
                isInWishlist ? 'Produit retiré des favoris' : 'Produit ajouté aux favoris',
                3000,
                { iconHtml: isInWishlist ? '<i class="far fa-heart"></i>' : '<i class="fas fa-heart"></i>' },
            );

            button?.classList.toggle('in-wishlist', !isInWishlist);
            window.$emitter?.emit('wishlist:updated', response.data);

            return response.data;
        })
        .catch((error) => {
            if (error.response?.status === 401) {
                requireLogin();
                return;
            }
            toast('error', error.response?.data?.message ?? 'Une erreur est survenue. Veuillez réessayer.', 4000);
        })
        .finally(restore);
}

export function markNotificationAsRead(id) {
    return axios.post(`/notifications/markAsRead/${id}`)
        .then(() => window.$emitter?.emit('notifications:updated'));
}

export function markAllNotificationsAsRead() {
    return axios.post('/notifications/markAllAsRead')
        .then(() => window.$emitter?.emit('notifications:updated'));
}

/**
 * Expose les helpers en global : les composants migrés les appellent
 * via `window.addToCart(...)` / `window.toggleWishlist(...)`.
 */
export function installShopHelpers() {
    window.addToCart = addToCart;
    window.toggleWishlist = toggleWishlist;
    window.handleToggleWishlist = toggleWishlist;
    window.requireLogin = requireLogin;
    window.markNotificationAsRead = markNotificationAsRead;
    window.markAllNotificationsAsRead = markAllNotificationsAsRead;
}
