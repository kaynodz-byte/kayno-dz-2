// assets/js/main.js
class EcommerceStore {
    constructor() {
        this.cart = this.loadCart();
        this.init();
    }

    init() {
        this.updateCartCount();
        this.setupEventListeners();
    }

    loadCart() {
        const cart = localStorage.getItem('cart');
        return cart ? JSON.parse(cart) : [];
    }

    saveCart() {
        localStorage.setItem('cart', JSON.stringify(this.cart));
        this.updateCartCount();
    }

    updateCartCount() {
        const totalItems = this.cart.reduce((total, item) => total + item.quantity, 0);
        document.querySelectorAll('.cart-count').forEach(element => {
            element.textContent = totalItems;
        });
    }

    async addToCart(productId, quantity = 1, options = {}) {
        try {
            const response = await fetch(`api/products.php?id=${productId}`);
            const product = await response.json();

            const cartItem = {
                id: `${productId}-${Date.now()}`,
                productId: productId,
                name: product.name_ar,
                price: product.price,
                image: product.image,
                quantity: parseInt(quantity),
                ...options
            };

            this.cart.push(cartItem);
            this.saveCart();
            this.showNotification('تمت إضافة المنتج إلى السلة');
        } catch (error) {
            console.error('Error adding to cart:', error);
            this.showNotification('خطأ في إضافة المنتج إلى السلة');
        }
    }

    removeFromCart(itemId) {
        this.cart = this.cart.filter(item => item.id !== itemId);
        this.saveCart();
    }

    showNotification(message) {
        // إنشاء إشعار بسيط
        const notification = document.createElement('div');
        notification.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            background: #2ecc71;
            color: white;
            padding: 15px 20px;
            border-radius: 5px;
            z-index: 10000;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        `;
        notification.textContent = message;
        document.body.appendChild(notification);

        setTimeout(() => {
            notification.remove();
        }, 3000);
    }

    setupEventListeners() {
        // أحداث إضافة إلى السلة
        document.addEventListener('click', (e) => {
            if (e.target.classList.contains('add-to-cart-btn')) {
                const productId = e.target.dataset.id;
                this.addToCart(productId);
            }
        });
    }
}

// تهيئة المتجر عند تحميل الصفحة
document.addEventListener('DOMContentLoaded', () => {
    window.ecommerceStore = new EcommerceStore();
});