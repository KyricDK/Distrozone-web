// ================================================
// DISTROZONE - MAIN JAVASCRIPT
// ================================================

document.addEventListener('DOMContentLoaded', function() {
    
    // === NAVBAR SCROLL EFFECT ===
    const navbar = document.querySelector('.navbar');
    
    window.addEventListener('scroll', function() {
        if (window.scrollY > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    });
    
    // === SMOOTH SCROLL ===
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                const offsetTop = target.offsetTop - 90;
                window.scrollTo({
                    top: offsetTop,
                    behavior: 'smooth'
                });
            }
        });
    });
    
    // === CART FUNCTIONS ===
    let cart = JSON.parse(localStorage.getItem('distrozone_cart')) || [];
    
    function updateCartBadge() {
        const badge = document.querySelector('.cart-badge');
        if (badge) {
            const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
            badge.textContent = totalItems;
            badge.style.display = totalItems > 0 ? 'block' : 'none';
        }
    }
    
    function addToCart(productId, productName, price, image, size) {
        const existingItem = cart.find(item => item.id === productId && item.size === size);
        
        if (existingItem) {
            existingItem.quantity += 1;
        } else {
            cart.push({
                id: productId,
                name: productName,
                price: price,
                image: image,
                size: size,
                quantity: 1
            });
        }
        
        localStorage.setItem('distrozone_cart', JSON.stringify(cart));
        updateCartBadge();
        
        // Show notification
        showNotification('Produk berhasil ditambahkan ke keranjang!', 'success');
    }
    
    function removeFromCart(productId, size) {
        cart = cart.filter(item => !(item.id === productId && item.size === size));
        localStorage.setItem('distrozone_cart', JSON.stringify(cart));
        updateCartBadge();
    }
    
    function updateCartQuantity(productId, size, quantity) {
        const item = cart.find(item => item.id === productId && item.size === size);
        if (item) {
            item.quantity = parseInt(quantity);
            if (item.quantity <= 0) {
                removeFromCart(productId, size);
            } else {
                localStorage.setItem('distrozone_cart', JSON.stringify(cart));
                updateCartBadge();
            }
        }
    }
    
    function getCartTotal() {
        return cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
    }
    
    function getCartItemCount() {
        return cart.reduce((sum, item) => sum + item.quantity, 0);
    }
    
    // Initialize cart badge
    updateCartBadge();
    
    // === NOTIFICATIONS ===
    function showNotification(message, type = 'info') {
        // Remove existing notification
        const existing = document.querySelector('.notification');
        if (existing) {
            existing.remove();
        }
        
        // Create notification
        const notification = document.createElement('div');
        notification.className = `notification notification-${type}`;
        notification.innerHTML = `
            <span>${message}</span>
            <button class="notification-close">&times;</button>
        `;
        
        document.body.appendChild(notification);
        
        // Add styles
        const styles = {
            position: 'fixed',
            top: '100px',
            right: '30px',
            background: type === 'success' ? '#25d366' : type === 'error' ? '#ff3b30' : '#333',
            color: '#fff',
            padding: '15px 25px',
            borderRadius: '8px',
            boxShadow: '0 4px 20px rgba(0,0,0,0.2)',
            zIndex: '9999',
            display: 'flex',
            alignItems: 'center',
            gap: '15px',
            animation: 'slideInRight 0.3s ease'
        };
        
        Object.assign(notification.style, styles);
        
        // Close button
        const closeBtn = notification.querySelector('.notification-close');
        closeBtn.style.cssText = 'background: none; border: none; color: #fff; font-size: 20px; cursor: pointer; padding: 0; margin: 0;';
        
        closeBtn.addEventListener('click', () => {
            notification.style.animation = 'slideOutRight 0.3s ease';
            setTimeout(() => notification.remove(), 300);
        });
        
        // Auto remove after 3 seconds
        setTimeout(() => {
            if (notification.parentElement) {
                notification.style.animation = 'slideOutRight 0.3s ease';
                setTimeout(() => notification.remove(), 300);
            }
        }, 3000);
    }
    
    // Add animation keyframes
    if (!document.querySelector('#notification-animations')) {
        const style = document.createElement('style');
        style.id = 'notification-animations';
        style.textContent = `
            @keyframes slideInRight {
                from {
                    transform: translateX(400px);
                    opacity: 0;
                }
                to {
                    transform: translateX(0);
                    opacity: 1;
                }
            }
            @keyframes slideOutRight {
                from {
                    transform: translateX(0);
                    opacity: 1;
                }
                to {
                    transform: translateX(400px);
                    opacity: 0;
                }
            }
        `;
        document.head.appendChild(style);
    }
    
    // === IMAGE LAZY LOADING ===
    const images = document.querySelectorAll('img[data-src]');
    const imageObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                img.src = img.dataset.src;
                img.removeAttribute('data-src');
                observer.unobserve(img);
            }
        });
    });
    
    images.forEach(img => imageObserver.observe(img));
    
    // === EXPOSE FUNCTIONS GLOBALLY ===
    window.DistroZone = {
        addToCart,
        removeFromCart,
        updateCartQuantity,
        getCartTotal,
        getCartItemCount,
        showNotification,
        cart: () => cart
    };
});

// === FORM VALIDATION ===
function validateForm(formId) {
    const form = document.getElementById(formId);
    if (!form) return false;
    
    const inputs = form.querySelectorAll('input[required], textarea[required], select[required]');
    let isValid = true;
    
    inputs.forEach(input => {
        if (!input.value.trim()) {
            input.classList.add('error');
            isValid = false;
        } else {
            input.classList.remove('error');
        }
    });
    
    return isValid;
}

// === FORMAT CURRENCY ===
function formatRupiah(amount) {
    return 'Rp ' + parseInt(amount).toLocaleString('id-ID');
}