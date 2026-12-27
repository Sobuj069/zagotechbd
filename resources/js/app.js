import Alpine from 'alpinejs';

window.Alpine = Alpine;

const csrfToken = () => document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

Alpine.store('shop', {
    mobileMenuOpen: false,
    mobileSearchOpen: false,
    cartOpen: false,
    busy: false,
    toast: '',
    toastTimer: null,
    cart: window.__INITIAL_CART__ || {
        count: 0,
        subtotal: 0,
        shipping: 0,
        total: 0,
        items: [],
    },
    wishlistIds: window.__INITIAL_WISHLIST__ || [],
    compareIds: window.__INITIAL_COMPARE__ || [],

    hasWishlist(id) {
        return this.wishlistIds.includes(Number(id));
    },

    hasCompare(id) {
        return this.compareIds.includes(Number(id));
    },

    async toggleWishlist(productId) {
        try {
            const res = await fetch('/favorites/toggle', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrfToken(),
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: JSON.stringify({ product_id: productId }),
            });
            const data = await res.json();
            if (Array.isArray(data.ids)) {
                this.wishlistIds = data.ids.map(Number);
            }
            if (data.message) {
                this.showToast(data.message);
            }
        } catch (e) {}
    },

    async toggleCompare(productId) {
        try {
            const res = await fetch('/compare/toggle', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrfToken(),
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: JSON.stringify({ product_id: productId }),
            });
            const data = await res.json();
            if (Array.isArray(data.ids)) {
                this.compareIds = data.ids.map(Number);
            }
            if (data.message) {
                this.showToast(data.message);
            }
        } catch (e) {}
    },

    openMenu() {
        this.cartOpen = false;
        this.mobileSearchOpen = false;
        this.mobileMenuOpen = true;
    },

    closeMenu() {
        this.mobileMenuOpen = false;
    },

    openCart() {
        this.mobileMenuOpen = false;
        this.mobileSearchOpen = false;
        this.cartOpen = true;
    },

    closeCart() {
        this.cartOpen = false;
    },

    toggleSearch() {
        this.mobileMenuOpen = false;
        this.cartOpen = false;
        this.mobileSearchOpen = !this.mobileSearchOpen;
    },

    showToast(message) {
        this.toast = message;
        clearTimeout(this.toastTimer);
        this.toastTimer = setTimeout(() => {
            this.toast = '';
        }, 2800);
    },

    formatTk(value) {
        return 'Tk ' + Math.round(Number(value || 0)).toLocaleString('en-US');
    },

    async addToCart(productId, quantity = 1) {
        if (this.busy) {
            return;
        }
        this.busy = true;
        try {
            const res = await fetch('/cart/add', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrfToken(),
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: JSON.stringify({ product_id: productId, quantity: Number(quantity) || 1 }),
            });
            const data = await res.json();
            if (data.cart) {
                this.cart = data.cart;
            }
            if (res.ok) {
                this.openCart();
                if (data.message) {
                    this.showToast(data.message);
                }
            } else if (data.message) {
                this.showToast(data.message);
            }
        } finally {
            this.busy = false;
        }
    },

    async updateQty(productId, quantity) {
        if (this.busy) {
            return;
        }
        this.busy = true;
        try {
            const res = await fetch(`/cart/${productId}`, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrfToken(),
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: JSON.stringify({ quantity: Math.max(0, Number(quantity) || 0) }),
            });
            const data = await res.json();
            if (data.cart) {
                this.cart = data.cart;
            }
        } finally {
            this.busy = false;
        }
    },

    async removeItem(productId) {
        if (this.busy) {
            return;
        }
        this.busy = true;
        try {
            const res = await fetch(`/cart/${productId}`, {
                method: 'DELETE',
                headers: {
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrfToken(),
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });
            const data = await res.json();
            if (data.cart) {
                this.cart = data.cart;
            }
        } finally {
            this.busy = false;
        }
    },

    async clearCart() {
        if (this.busy) {
            return;
        }
        this.busy = true;
        try {
            const res = await fetch('/cart', {
                method: 'DELETE',
                headers: {
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrfToken(),
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });
            const data = await res.json();
            if (data.cart) {
                this.cart = data.cart;
            }
        } finally {
            this.busy = false;
        }
    },
});

Alpine.start();
