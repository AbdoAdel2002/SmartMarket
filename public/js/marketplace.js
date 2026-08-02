/**
 * SmartMarket UX Enhancements
 * Lightweight: no external dependencies
 */

(function() {
    'use strict';

    /**
     * Toast Notification System
     */
    const Toast = {
        container: null,

        init: function() {
            if (!this.container) {
                this.container = document.createElement('div');
                this.container.className = 'toast-container';
                document.body.appendChild(this.container);
            }
        },

        show: function(options) {
            this.init();

            const { type = 'info', title, message, duration = 4000 } = options;

            const icons = {
                success: 'bi-check-circle-fill',
                error: 'bi-x-circle-fill',
                warning: 'bi-exclamation-triangle-fill',
                info: 'bi-info-circle-fill'
            };

            const toast = document.createElement('div');
            toast.className = `toast toast-${type}`;
            toast.innerHTML = `
                <i class="bi ${icons[type]} toast-icon"></i>
                <div class="toast-content">
                    <div class="toast-title">${title}</div>
                    ${message ? `<div class="toast-message">${message}</div>` : ''}
                </div>
                <button class="toast-close" aria-label="Close">&times;</button>
            `;

            this.container.appendChild(toast);

            const closeBtn = toast.querySelector('.toast-close');
            closeBtn.addEventListener('click', () => this.remove(toast));

            if (duration > 0) {
                setTimeout(() => this.remove(toast), duration);
            }
        },

        remove: function(toast) {
            if (toast && toast.parentNode) {
                toast.style.opacity = '0';
                toast.style.transform = 'translateX(100%)';
                setTimeout(() => toast.remove(), 300);
            }
        },

        success: function(title, message) {
            this.show({ type: 'success', title, message });
        },

        error: function(title, message) {
            this.show({ type: 'error', title, message });
        },

        warning: function(title, message) {
            this.show({ type: 'warning', title, message });
        },

        info: function(title, message) {
            this.show({ type: 'info', title, message });
        }
    };

    /**
     * Confirmation Dialog
     */
    const Confirm = {
        show: function(options) {
            return new Promise((resolve) => {
                const { title, message, confirmText, cancelText, type = 'danger' } = options;

                const overlay = document.createElement('div');
                overlay.className = 'confirm-overlay';
                overlay.innerHTML = `
                    <div class="confirm-dialog" role="alertdialog" aria-modal="true">
                        <div class="confirm-title">${title}</div>
                        <div class="confirm-message">${message}</div>
                        <div class="confirm-actions">
                            <button class="btn-muted-brand" data-action="cancel">${cancelText || 'Cancel'}</button>
                            <button class="btn-${type === 'danger' ? 'outline-brand confirm-danger' : 'primary-brand'}" data-action="confirm">${confirmText || 'Confirm'}</button>
                        </div>
                    </div>
                `;

                document.body.appendChild(overlay);
                document.body.style.overflow = 'hidden';

                const handleAction = (action) => {
                    document.body.style.overflow = '';
                    overlay.remove();
                    resolve(action === 'confirm');
                };

                overlay.addEventListener('click', (e) => {
                    const action = e.target.dataset.action;
                    if (action) handleAction(action);
                });

                overlay.addEventListener('keydown', (e) => {
                    if (e.key === 'Escape') handleAction('cancel');
                });

                setTimeout(() => overlay.querySelector('[data-action="confirm"]').focus(), 100);
            });
        }
    };

    /**
     * Loading Button State
     */
    const LoadingButton = {
        setLoading: function(button, loading) {
            if (loading) {
                button.dataset.originalText = button.innerHTML;
                button.classList.add('btn-loading');
                button.disabled = true;
            } else {
                button.classList.remove('btn-loading');
                button.disabled = false;
                if (button.dataset.originalText) {
                    button.innerHTML = button.dataset.originalText;
                }
            }
        }
    };

    /**
     * Quantity Stepper
     */
    const QuantityStepper = {
        init: function(container) {
            const input = container.querySelector('input');
            const minus = container.querySelector('.step-down');
            const plus = container.querySelector('.step-up');

            if (!input || !minus || !plus) return;

            const min = parseInt(input.min) || 1;
            const max = parseInt(input.max) || 999;

            const update = () => {
                const val = parseInt(input.value) || min;
                minus.disabled = val <= min;
                plus.disabled = val >= max;
            };

            minus.addEventListener('click', () => {
                const val = parseInt(input.value) || min;
                if (val > min) {
                    input.value = val - 1;
                    input.dispatchEvent(new Event('change', { bubbles: true }));
                    update();
                }
            });

            plus.addEventListener('click', () => {
                const val = parseInt(input.value) || min;
                if (val < max) {
                    input.value = val + 1;
                    input.dispatchEvent(new Event('change', { bubbles: true }));
                    update();
                }
            });

            input.addEventListener('input', update);
            update();
        }
    };

    /**
     * Form Auto-submit on Change
     */
    const AutoSubmit = {
        init: function(form) {
            const inputs = form.querySelectorAll('select, input:not([type="hidden"])');
            inputs.forEach(input => {
                input.addEventListener('change', async () => {
                    // Find a submit button or the form wrapper
                    const wrapper = input.closest('.quantity-stepper') || form;
                    
                    if (form.closest('.cart-grid')) {
                        // AJAX submit for cart
                        wrapper.style.opacity = '0.5';
                        wrapper.style.pointerEvents = 'none';
                        
                        try {
                            const formData = new FormData(form);
                            const response = await fetch(form.action, {
                                method: 'POST',
                                body: formData,
                                headers: { 'X-Requested-With': 'XMLHttpRequest' }
                            });
                            
                            const html = await response.text();
                            const parser = new DOMParser();
                            const doc = parser.parseFromString(html, 'text/html');
                            
                            const newCartGrid = doc.querySelector('.cart-grid');
                            const oldCartGrid = document.querySelector('.cart-grid');
                            
                            if (newCartGrid && oldCartGrid) {
                                oldCartGrid.innerHTML = newCartGrid.innerHTML;
                                // Re-initialize the scripts for the newly injected HTML
                                document.querySelectorAll('.cart-grid .quantity-stepper').forEach(qs => QuantityStepper.init(qs));
                                document.querySelectorAll('.cart-grid form[data-auto-submit]').forEach(f => AutoSubmit.init(f));
                            } else {
                                window.location.reload(); // fallback
                            }
                        } catch (e) {
                            window.location.reload(); // fallback
                        }
                    } else {
                        // Normal submit
                        wrapper.style.opacity = '0.5';
                        wrapper.style.pointerEvents = 'none';
                        form.submit();
                    }
                });
            });
        }
    };

    /**
     * Skeleton Loader
     */
    const Skeleton = {
        show: function(element, count, template) {
            const container = element;
            container.innerHTML = '';

            for (let i = 0; i < count; i++) {
                const skeleton = document.createElement('div');
                skeleton.className = 'skeleton-card';
                skeleton.innerHTML = `
                    <div class="skeleton-image"></div>
                    <div style="padding: 0.75rem;">
                        <div class="skeleton-text"></div>
                        <div class="skeleton-text-sm"></div>
                        <div class="skeleton-text" style="width: 40%;"></div>
                        <div class="skeleton-button"></div>
                    </div>
                `;
                container.appendChild(skeleton);
            }
        }
    };

    /**
     * Initialize on DOM Ready
     */
    const init = function() {
        // Initialize quantity steppers
        document.querySelectorAll('.quantity-stepper').forEach(qs => {
            QuantityStepper.init(qs);
        });

        // Auto-submit forms
        document.querySelectorAll('form[data-auto-submit]').forEach(form => {
            AutoSubmit.init(form);
        });

        // Wishlist toggle with loading
        document.querySelectorAll('form[action*="wishlist"]').forEach(form => {
            form.addEventListener('submit', function(e) {
                const btn = this.querySelector('button');
                if (btn && !btn.disabled) {
                    LoadingButton.setLoading(btn, true);
                }
            });
        });

        // Cart remove with confirm dialog
        document.querySelectorAll('.cart-item form[action*="remove"], .cart-item button[type="submit"]').forEach(btn => {
            const form = btn.closest('form');
            if (form && form.action && form.action.includes('remove')) {
                btn.addEventListener('click', async function(e) {
                    e.preventDefault();
                    const confirmed = await Confirm.show({
                        title: 'Remove Item',
                        message: 'Are you sure you want to remove this item from your cart?',
                        confirmText: 'Remove',
                        cancelText: 'Cancel'
                    });
                    if (confirmed) {
                        LoadingButton.setLoading(btn, true);
                        form.submit();
                    }
                });
            }
        });

        // Show toast from session flash data
        const toastData = document.getElementById('toast-data');
        if (toastData) {
            Toast.show({
                type: toastData.dataset.type || 'info',
                title: toastData.dataset.title || '',
                message: toastData.dataset.message || ''
            });
            toastData.remove();
        }
    };

    // Initialize when DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }

    // Expose to window for programmatic use
    window.SmartMarket = {
        Toast,
        Confirm,
        LoadingButton,
        QuantityStepper,
        Skeleton,
        EnterpriseSearch
    };

    // Initialize enterprise search
    EnterpriseSearch.init();

})();

/**
 * Enterprise Search Module
 */
(function() {
    'use strict';

    const EnterpriseSearch = {
        input: null,
        dropdown: null,
        debounceTimer: null,

        init: function() {
            this.input = document.getElementById('global-search');
            this.dropdown = document.getElementById('search-results');

            if (!this.input || !this.dropdown) return;

            this.input.addEventListener('input', (e) => this.handleInput(e));
            this.input.addEventListener('focus', () => this.showDropdown());
            this.input.addEventListener('blur', () => this.delayHide());
            this.input.addEventListener('keydown', (e) => this.handleKeydown(e));

            document.addEventListener('click', (e) => {
                if (!e.target.closest('.search-enterprise')) {
                    this.hideDropdown();
                }
            });
        },

        handleInput: function(e) {
            const query = e.target.value.trim();

            clearTimeout(this.debounceTimer);

            if (query.length < 2) {
                this.dropdown.innerHTML = '';
                this.dropdown.classList.remove('active');
                return;
            }

            this.debounceTimer = setTimeout(() => this.search(query), 300);
        },

        search: async function(query) {
            this.showLoading();

            try {
                const response = await fetch(`/shop/search?q=${encodeURIComponent(query)}`);
                const results = await response.json();

                this.renderResults(results);
            } catch (error) {
                console.error('Search error:', error);
                this.dropdown.innerHTML = '<div class="search-no-results">Search unavailable</div>';
            }
        },

        renderResults: function(results) {
            if (!results || results.length === 0) {
                this.dropdown.innerHTML = '<div class="search-no-results">No products found</div>';
                this.dropdown.classList.add('active');
                return;
            }

            const html = results.map(product => `
                <a href="/shop/products/${product.slug}" class="search-result-item" role="option">
                    <img src="${product.image || ''}" alt="${product.name}">
                    <div class="search-result-info">
                        <div class="search-result-name">${product.name}</div>
                        <div class="search-result-price">${product.price_formatted}</div>
                    </div>
                </a>
            `).join('');

            this.dropdown.innerHTML = html;
            this.dropdown.classList.add('active');
            this.dropdown.hidden = false;
        },

        showLoading: function() {
            this.dropdown.innerHTML = '<div class="search-no-results">Searching...</div>';
            this.dropdown.classList.add('active');
        },

        showDropdown: function() {
            if (this.dropdown.innerHTML) {
                this.dropdown.classList.add('active');
            }
        },

        hideDropdown: function() {
            setTimeout(() => {
                this.dropdown.classList.remove('active');
            }, 200);
        },

        handleKeydown: function(e) {
            const items = this.dropdown.querySelectorAll('.search-result-item');
            const focused = this.dropdown.querySelector('.search-result-item.focused');
            const index = Array.from(items).indexOf(focused);

            if (e.key === 'ArrowDown') {
                e.preventDefault();
                if (focused && index < items.length - 1) {
                    items[index].classList.remove('focused');
                    items[index + 1].classList.add('focused');
                } else if (items.length > 0) {
                    items[0].classList.add('focused');
                }
            } else if (e.key === 'ArrowUp') {
                e.preventDefault();
                if (focused && index > 0) {
                    items[index].classList.remove('focused');
                    items[index - 1].classList.add('focused');
                }
            } else if (e.key === 'Enter' && focused) {
                e.preventDefault();
                window.location.href = focused.href;
            } else if (e.key === 'Escape') {
                this.hideDropdown();
                this.input.blur();
            }
        }
    };

    window.SmartMarket = window.SmartMarket || {};
    window.SmartMarket.EnterpriseSearch = EnterpriseSearch;

    /**
     * Password Visibility Toggle
     */
    window.togglePassword = function(inputId) {
        const input = document.getElementById(inputId);
        if (!input) return;

        const wrapper = input.parentElement;
        let button = wrapper.querySelector('.password-toggle');

        if (!button) {
            button = document.createElement('button');
            button.type = 'button';
            button.className = 'password-toggle';
            button.setAttribute('aria-label', 'Toggle password visibility');
            button.innerHTML = '<i class="bi bi-eye"></i>';
            wrapper.appendChild(button);
        }

        const icon = button.querySelector('i');

        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('bi-eye');
            icon.classList.add('bi-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('bi-eye-slash');
            icon.classList.add('bi-eye');
        }
    };

    /**
     * Enhanced Toast System
     */
    window.EnhancedToast = {
        container: null,

        init: function() {
            if (!this.container) {
                this.container = document.createElement('div');
                this.container.className = 'toast-stack';
                document.body.appendChild(this.container);
            }
        },

        show: function(options) {
            this.init();

            const { type = 'info', title, message, duration = 5000, action = null } = options;

            const icons = {
                success: 'bi-check-circle-fill',
                error: 'bi-x-circle-fill',
                warning: 'bi-exclamation-triangle-fill',
                info: 'bi-info-circle-fill'
            };

            const toast = document.createElement('div');
            toast.className = `toast toast-${type}`;

            let actionHtml = '';
            if (action) {
                actionHtml = `<button class="toast-action" onclick="${action.onClick}">${action.text}</button>`;
            }

            toast.innerHTML = `
                <div class="toast-icon">
                    <i class="bi ${icons[type]}"></i>
                </div>
                <div class="toast-content">
                    <div class="toast-title">${title}</div>
                    ${message ? `<div class="toast-message">${message}</div>` : ''}
                </div>
                ${actionHtml}
                <button class="toast-close" aria-label="Close">&times;</button>
            `;

            this.container.appendChild(toast);

            const closeBtn = toast.querySelector('.toast-close');
            closeBtn.addEventListener('click', () => this.remove(toast));

            if (duration > 0) {
                setTimeout(() => this.remove(toast), duration);
            }

            return toast;
        },

        remove: function(toast) {
            if (toast.classList.contains('removing')) return;

            toast.classList.add('removing');
            toast.style.opacity = '0';
            toast.style.transform = 'translateX(100%)';

            setTimeout(() => {
                toast.remove();
            }, 300);
        },

        success: function(title, message) {
            return this.show({ type: 'success', title, message });
        },

        error: function(title, message) {
            return this.show({ type: 'error', title, message });
        },

        warning: function(title, message) {
            return this.show({ type: 'warning', title, message });
        },

        info: function(title, message) {
            return this.show({ type: 'info', title, message });
        }
    };

    window.SmartMarket = window.SmartMarket || {};
    window.SmartMarket.EnhancedToast = EnhancedToast;

})();