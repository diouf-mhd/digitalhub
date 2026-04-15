// ============================================
// DIGITAL HUB - JavaScript Principal
// ============================================

'use strict';

// === THEME MANAGER ===
const ThemeManager = {
    init() {
        const saved = localStorage.getItem('dh-theme') || 'dark';
        this.apply(saved);
        document.getElementById('themeToggle')?.addEventListener('click', () => this.toggle());
    },
    apply(theme) {
        document.documentElement.setAttribute('data-theme', theme);
        localStorage.setItem('dh-theme', theme);
        const icon = document.querySelector('.theme-icon');
        if (icon) icon.textContent = theme === 'dark' ? '☀️' : '🌙';
    },
    toggle() {
        const current = document.documentElement.getAttribute('data-theme');
        this.apply(current === 'dark' ? 'light' : 'dark');
    }
};

// === PAGE LOADER ===
const Loader = {
    hide() {
        const loader = document.getElementById('pageLoader');
        if (loader) {
            setTimeout(() => loader.classList.add('hidden'), 800);
        }
    }
};

// === TOAST NOTIFICATIONS ===
const Toast = {
    show(message, type = 'info', duration = 4000) {
        const icons = { success: '✅', error: '❌', info: 'ℹ️', warning: '⚠️' };
        const container = document.getElementById('toastContainer');
        if (!container) return;

        const toast = document.createElement('div');
        toast.className = `toast ${type} glass`;
        toast.innerHTML = `<span>${icons[type] || icons.info}</span><span>${message}</span>`;
        container.appendChild(toast);

        setTimeout(() => {
            toast.style.animation = 'slideInRight 0.3s ease reverse';
            setTimeout(() => toast.remove(), 300);
        }, duration);
    }
};

// === PRODUCT FILTER ===
const ProductFilter = {
    init() {
        const btns = document.querySelectorAll('.filter-btn');
        btns.forEach(btn => {
            btn.addEventListener('click', () => {
                btns.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                this.filter(btn.dataset.filter);
            });
        });
    },
    filter(category) {
        const cards = document.querySelectorAll('.product-card');
        cards.forEach(card => {
            if (category === 'all' || card.dataset.category === category) {
                card.classList.remove('hidden');
                card.style.animation = 'fadeIn 0.3s ease';
            } else {
                card.classList.add('hidden');
            }
        });
    }
};

// === PURCHASE MODAL ===
let currentProductData = {};

function openModal(productId, title, price, icon) {
    currentProductData = { productId, title, price, icon };

    document.getElementById('productId').value = productId;
    document.getElementById('modalTitle').textContent = title;
    document.getElementById('modalIcon').textContent = icon;
    document.getElementById('modalPrice').textContent = formatPrice(price);

    const modal = document.getElementById('purchaseModal');
    modal.style.display = 'flex';
    document.body.style.overflow = 'hidden';

    // Focus first input
    setTimeout(() => document.getElementById('customerName')?.focus(), 100);
}

function closeModal() {
    const modal = document.getElementById('purchaseModal');
    modal.style.display = 'none';
    document.body.style.overflow = '';
    document.getElementById('purchaseForm')?.reset();
}

function formatPrice(price) {
    return new Intl.NumberFormat('fr-FR').format(price) + ' FCFA';
}

// Close on overlay click
document.getElementById('purchaseModal')?.addEventListener('click', function(e) {
    if (e.target === this) closeModal();
});

// Keyboard
document.addEventListener('keydown', e => {
    if (e.key === 'Escape') closeModal();
});

// === PURCHASE FORM ===
const PurchaseForm = {
    init() {
        const form = document.getElementById('purchaseForm');
        if (!form) return;

        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const email = document.getElementById('customerEmail').value.trim();
            const emailConfirm = document.getElementById('customerEmailConfirm').value.trim();

            if (email !== emailConfirm) {
                Toast.show('Les emails ne correspondent pas !', 'error');
                return;
            }

            if (!this.validateEmail(email)) {
                Toast.show('Adresse email invalide.', 'error');
                return;
            }

            const btn = document.getElementById('payBtn');
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner">⏳</span> Connexion au paiement...';

            const formData = new FormData(form);

            try {
                const response = await fetch('process_payment.php', {
                    method: 'POST',
                    body: formData
                });

                const data = await response.json();

                if (data.success && data.redirect_url) {
                    Toast.show('Redirection vers le paiement...', 'success');
                    setTimeout(() => window.location.href = data.redirect_url, 1000);
                } else {
                    Toast.show(data.message || 'Erreur lors du paiement.', 'error');
                    btn.disabled = false;
                    btn.innerHTML = '<span>💳</span> Procéder au paiement';
                }
            } catch (err) {
                Toast.show('Erreur réseau. Veuillez réessayer.', 'error');
                btn.disabled = false;
                btn.innerHTML = '<span>💳</span> Procéder au paiement';
            }
        });
    },
    validateEmail(email) {
        return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
    }
};

// === SCROLL ANIMATIONS ===
const ScrollAnimations = {
    init() {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, { threshold: 0.1 });

        document.querySelectorAll('.product-card, .step-card, .section-header').forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(30px)';
            el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            observer.observe(el);
        });
    }
};

// === MOBILE MENU ===
const MobileMenu = {
    init() {
        const btn = document.getElementById('mobileMenuBtn');
        const links = document.querySelector('.nav-links');
        if (!btn || !links) return;

        btn.addEventListener('click', () => {
            links.style.display = links.style.display === 'flex' ? 'none' : 'flex';
            links.style.flexDirection = 'column';
            links.style.position = 'absolute';
            links.style.top = '70px';
            links.style.left = '0';
            links.style.right = '0';
            links.style.background = 'var(--navbar-bg)';
            links.style.padding = '20px 24px';
            links.style.borderBottom = '1px solid var(--border-color)';
            links.style.backdropFilter = 'blur(16px)';
        });
    }
};

// === INIT ===
document.addEventListener('DOMContentLoaded', () => {
    ThemeManager.init();
    Loader.hide();
    ProductFilter.init();
    PurchaseForm.init();
    ScrollAnimations.init();
    MobileMenu.init();

    console.log('%c⚡ Digital Hub', 'color:#6366f1;font-size:20px;font-weight:bold;');
    console.log('%cDéveloppé par Moussa Diouf', 'color:#8b5cf6;font-size:12px;');
    console.log('%chttps://moussadioufportfolio.kesug.com', 'color:#06b6d4;');
});