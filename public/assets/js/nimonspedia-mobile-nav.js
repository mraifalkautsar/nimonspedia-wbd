

(function(window, document) {
    'use strict';

    
    const NimonspediaMobileNav = (function() {
        
        const config = {
            apiEndpoints: {
                
                cartCount: '/api/cart/count',
                cartAdd: '/api/cart/add',
                cartUpdate: '/api/cart/update',
                cartRemove: '/api/cart/remove',
                userProfile: '/api/user/profile',
                notifications: '/api/notifications'
            },
            selectors: {
                
                toggles: '.mobile-menu-toggle',
                navigation: '.mobile-navigation',
                closeButtons: '.mobile-nav-close',
                backdrop: '.mobile-nav-backdrop',
                container: '.mobile-nav-container',
                searchInputs: '.mobile-search input[type="text"]',
                mobileCartBadges: '.cart-badge-mobile, .cart-badge-mobile-guest',
                notificationBadge: '.notification-badge-mobile'
            },
            classes: {
                active: 'mobile-navigation--active',
                loading: 'mobile-nav--loading',
                touchHover: 'touch-hover'
            },
            animationDuration: 300,
            debounceDelay: 300
        };

        
        let state = {
            isOpen: false,
            activeNavigation: null,
            activeToggle: null,
            bodyScrollLock: false,
            lastScrollPosition: 0,
            isInitialized: false,
            currentRole: null,
            userId: null
        };

        
        const utils = {
        
            debounce: function(func, wait) {
                let timeout;
                return function executedFunction(...args) {
                    const later = () => {
                        clearTimeout(timeout);
                        func(...args);
                    };
                    clearTimeout(timeout);
                    timeout = setTimeout(later, wait);
                };
            },

            safeQuerySelector: function(selector, context = document) {
                try {
                    return context.querySelector(selector);
                } catch (error) {
                    console.warn(`Invalid selector: ${selector}`, error);
                    return null;
                }
            },

            safeQuerySelectorAll: function(selector, context = document) {
                try {
                    return context.querySelectorAll(selector);
                } catch (error) {
                    console.warn(`Invalid selector: ${selector}`, error);
                    return [];
                }
            },

            
            isTouchDevice: function() {
                return 'ontouchstart' in window ||
                       navigator.maxTouchPoints > 0 ||
                       navigator.msMaxTouchPoints > 0;
            },

            
            getUserRole: function() {
                
                const userData = window.NimonspediaData || {};
                return userData.userRole || 'guest';
            },

            makeRequest: function(url, options = {}) {
                return new Promise((resolve, reject) => {
                    const xhr = new XMLHttpRequest();

                    
                    const defaultOptions = {
                        method: 'GET',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        },
                        timeout: 10000
                    };

                    
                    const finalOptions = Object.assign(defaultOptions, options);

                    xhr.open(finalOptions.method, url, true);

                    
                    Object.keys(finalOptions.headers).forEach(key => {
                        xhr.setRequestHeader(key, finalOptions.headers[key]);
                    });

                    xhr.timeout = finalOptions.timeout;

                    xhr.onload = function() {
                        if (xhr.status >= 200 && xhr.status < 300) {
                            try {
                                const response = JSON.parse(xhr.responseText);
                                resolve(response);
                            } catch (e) {
                                reject(new Error('Invalid JSON response'));
                            }
                        } else {
                            reject(new Error(`HTTP ${xhr.status}: ${xhr.statusText}`));
                        }
                    };

                    xhr.onerror = function() {
                        reject(new Error('Network error'));
                    };

                    xhr.ontimeout = function() {
                        reject(new Error('Request timeout'));
                    };

                    xhr.send(finalOptions.body);
                });
            },

            showLoading: function(element) {
                if (element) {
                    element.classList.add(config.classes.loading);
                }
            },

            hideLoading: function(element) {
                if (element) {
                    element.classList.remove(config.classes.loading);
                }
            },

            triggerEvent: function(eventName, detail = {}) {
                const event = new CustomEvent(eventName, {
                    detail: detail,
                    bubbles: true,
                    cancelable: true
                });
                document.dispatchEvent(event);
            }
        };

        
        const NavigationController = {
            init: function() {
                if (state.isInitialized) {
                    console.warn('Nimonspedia Mobile Navigation already initialized');
                    return;
                }

                console.log('Initializing Nimonspedia Mobile Navigation...');

                
                state.currentRole = utils.getUserRole();

                
                this.bindEventListeners();

                
                this.setupAccessibility();

                
                this.setupKeyboardNavigation();

                
                this.setupTouchInteractions();

                
                this.initializeDynamicContent();

                state.isInitialized = true;
                console.log('Nimonspedia Mobile Navigation initialized successfully');

                
                utils.triggerEvent('nimonspediaMobileNav:initialized', {
                    role: state.currentRole
                });
            },

            toggle: function(navId) {
                const nav = document.getElementById(navId);
                const toggle = utils.safeQuerySelector(`[aria-controls="${navId}"]`);

                if (!nav || !toggle) {
                    console.warn(`Navigation elements not found for ID: ${navId}`);
                    return false;
                }

                if (state.isOpen && state.activeNavigation === nav) {
                    this.close(nav, toggle);
                } else {
                    this.open(nav, toggle);
                }

                return true;
            },

            open: function(nav, toggle) {
                
                if (state.isOpen && state.activeNavigation !== nav) {
                    this.close(state.activeNavigation, state.activeToggle);
                }

                
                state.isOpen = true;
                state.activeNavigation = nav;
                state.activeToggle = toggle;

                
                nav.setAttribute('aria-hidden', 'false');
                nav.classList.add(config.classes.active);
                toggle.setAttribute('aria-expanded', 'true');

                
                this.lockBodyScroll();

                
                this.setInitialFocus(nav);

                
                utils.triggerEvent('nimonspediaMobileNav:opened', {
                    navId: nav.id,
                    role: state.currentRole
                });

                
                this.loadDynamicContent(nav);
            },

            close: function(nav, toggle) {
                
                state.isOpen = false;
                state.activeNavigation = null;
                state.activeToggle = null;

                
                nav.setAttribute('aria-hidden', 'true');
                nav.classList.remove(config.classes.active);
                toggle.setAttribute('aria-expanded', 'false');

                
                this.unlockBodyScroll();

                
                this.returnFocus(toggle);

                
                utils.triggerEvent('nimonspediaMobileNav:closed', {
                    navId: nav.id,
                    role: state.currentRole
                });
            },

            lockBodyScroll: function() {
                if (state.bodyScrollLock) return;

                state.lastScrollPosition = window.scrollY;
                state.bodyScrollLock = true;

                document.body.style.overflow = 'hidden';
                document.body.style.position = 'fixed';
                document.body.style.top = `-${state.lastScrollPosition}px`;
                document.body.style.width = '100%';
            },

            unlockBodyScroll: function() {
                if (!state.bodyScrollLock) return;

                document.body.style.overflow = '';
                document.body.style.position = '';
                document.body.style.top = '';
                document.body.style.width = '';

                if (state.lastScrollPosition) {
                    window.scrollTo(0, state.lastScrollPosition);
                    state.lastScrollPosition = 0;
                }

                state.bodyScrollLock = false;
            },

            setInitialFocus: function(nav) {
                setTimeout(() => {
                    const focusableElements = nav.querySelectorAll(
                        'button, [href], input, select, textarea, [tabindex]:not([tabindex="-1"])'
                    );
                    if (focusableElements.length > 0) {
                        focusableElements[0].focus();
                    }
                }, 100);
            },

            returnFocus: function(toggle) {
                setTimeout(() => {
                    if (toggle) {
                        toggle.focus();
                    }
                }, 100);
            },

            bindEventListeners: function() {
                
                const toggles = utils.safeQuerySelectorAll(config.selectors.toggles);
                toggles.forEach(toggle => {
                    toggle.addEventListener('click', (e) => {
                        e.preventDefault();
                        e.stopPropagation();
                        const navId = toggle.getAttribute('aria-controls');
                        this.toggle(navId);
                    });
                });

                
                const closeButtons = utils.safeQuerySelectorAll(config.selectors.closeButtons);
                closeButtons.forEach(button => {
                    button.addEventListener('click', (e) => {
                        e.preventDefault();
                        const nav = button.closest(config.selectors.navigation);
                        const toggle = utils.safeQuerySelector(`[aria-controls="${nav.id}"]`);
                        if (nav && toggle) {
                            this.close(nav, toggle);
                        }
                    });
                });

                
                const backdrops = utils.safeQuerySelectorAll(config.selectors.backdrop);
                backdrops.forEach(backdrop => {
                    backdrop.addEventListener('click', (e) => {
                        e.preventDefault();
                        const nav = backdrop.closest(config.selectors.navigation);
                        const toggle = utils.safeQuerySelector(`[aria-controls="${nav.id}"]`);
                        if (nav && toggle) {
                            this.close(nav, toggle);
                        }
                    });
                });

                
                const debouncedResize = utils.debounce(() => {
                    this.handleResize();
                }, 250);
                window.addEventListener('resize', debouncedResize);

                
                window.addEventListener('orientationchange', () => {
                    setTimeout(() => {
                        this.handleResize();
                    }, 100);
                });
            },

           
            setupAccessibility: function() {
                
                const liveRegion = document.createElement('div');
                liveRegion.id = 'nimonspedia-nav-live-region';
                liveRegion.setAttribute('aria-live', 'polite');
                liveRegion.setAttribute('aria-atomic', 'true');
                liveRegion.style.cssText = `
                    position: absolute;
                    left: -10000px;
                    width: 1px;
                    height: 1px;
                    overflow: hidden;
                `;
                document.body.appendChild(liveRegion);

                
                this.liveRegion = liveRegion;
            },

           
            setupKeyboardNavigation: function() {
                document.addEventListener('keydown', (e) => {
                    
                    if (e.key === 'Escape' && state.isOpen && state.activeNavigation) {
                        e.preventDefault();
                        const toggle = utils.safeQuerySelector(`[aria-controls="${state.activeNavigation.id}"]`);
                        if (toggle) {
                            this.close(state.activeNavigation, toggle);
                        }
                    }

                    
                    if (e.key === 'Tab' && state.isOpen && state.activeNavigation) {
                        this.handleTabKey(e);
                    }

                    
                    if (state.isOpen && state.activeNavigation) {
                        this.handleArrowKeys(e);
                    }
                });
            },

            
            handleTabKey: function(e) {
                const focusableElements = state.activeNavigation.querySelectorAll(
                    'button, [href], input, select, textarea, [tabindex]:not([tabindex="-1"])'
                );

                if (focusableElements.length === 0) return;

                const firstElement = focusableElements[0];
                const lastElement = focusableElements[focusableElements.length - 1];

                if (e.shiftKey) {
                    
                    if (document.activeElement === firstElement) {
                        e.preventDefault();
                        lastElement.focus();
                    }
                } else {
                    
                    if (document.activeElement === lastElement) {
                        e.preventDefault();
                        firstElement.focus();
                    }
                }
            },

           
            handleArrowKeys: function(e) {
                const focusableElements = Array.from(
                    state.activeNavigation.querySelectorAll(
                        'a.mobile-nav-link, button.mobile-nav-link'
                    )
                );

                if (focusableElements.length === 0) return;

                const currentIndex = focusableElements.indexOf(document.activeElement);
                let newIndex;

                switch (e.key) {
                    case 'ArrowDown':
                        e.preventDefault();
                        newIndex = (currentIndex + 1) % focusableElements.length;
                        focusableElements[newIndex].focus();
                        break;
                    case 'ArrowUp':
                        e.preventDefault();
                        newIndex = currentIndex <= 0 ? focusableElements.length - 1 : currentIndex - 1;
                        focusableElements[newIndex].focus();
                        break;
                }
            },

        
            setupTouchInteractions: function() {
                if (!utils.isTouchDevice()) return;

                
                const navLinks = utils.safeQuerySelectorAll('.mobile-nav-link');
                navLinks.forEach(link => {
                    link.addEventListener('touchstart', () => {
                        link.classList.add(config.classes.touchHover);
                    }, { passive: true });

                    link.addEventListener('touchend', () => {
                        setTimeout(() => {
                            link.classList.remove(config.classes.touchHover);
                        }, 300);
                    }, { passive: true });
                });
            },

           
            handleResize: function() {
                
                if (window.innerWidth > 920 && state.isOpen) {
                    const toggle = utils.safeQuerySelector(`[aria-controls="${state.activeNavigation.id}"]`);
                    if (toggle) {
                        this.close(state.activeNavigation, toggle);
                    }
                }

                
                const containers = utils.safeQuerySelectorAll(config.selectors.container);
                containers.forEach(container => {
                    const viewportWidth = window.innerWidth;
                    if (viewportWidth <= 400) {
                        container.style.width = '100%';
                        container.style.maxWidth = '100%';
                    } else {
                        const maxWidth = Math.min(320, viewportWidth * 0.9);
                        container.style.width = `${maxWidth}px`;
                        container.style.maxWidth = `${viewportWidth * 0.85}vw`;
                    }
                });
            },

           
            initializeDynamicContent: function() {
                
                this.updateCartBadges();

                
                // this.loadNotifications(); // This function does not exist, causing an error.

                
                this.setupSearch();
            },

            loadDynamicContent: function(nav) {
                
                this.loadRecentCartItems(nav);

                
                this.loadQuickActions(nav);
            },

            
            updateCartBadges: function() {
                const badges = utils.safeQuerySelectorAll(config.selectors.mobileCartBadges);
                if (badges.length === 0) return;

                utils.makeRequest(config.apiEndpoints.cartCount)
                    .then(response => {
                        if (response.success) {
                            badges.forEach(badge => {
                                const count = response.cart_count;
                                badge.textContent = count > 99 ? '99+' : count;
                                badge.style.display = count > 0 ? 'flex' : 'none';
                            });
                        }
                    })
                    .catch(error => {
                        console.warn('Failed to fetch cart count:', error);
                    });
            },

            setupSearch: function() {
                const searchInputs = utils.safeQuerySelectorAll(config.selectors.searchInputs);
                searchInputs.forEach(input => {
                    const debouncedSearch = utils.debounce((event) => {
                        const query = event.target.value.trim();
                        if (query.length >= 2) {
                            this.performSearch(query);
                        }
                    }, config.debounceDelay);

                    input.addEventListener('input', debouncedSearch);
                });
            },

           
            performSearch: function(query) {
                
                window.location.href = `/?keyword=${encodeURIComponent(query)}`;
            },

            
            loadRecentCartItems: function(nav) {
                const cartItemsContainer = nav.querySelector('.recent-cart-items');
                if (!cartItemsContainer) return;

                utils.makeRequest('/api/cart/recent')
                    .then(response => {
                        if (response.success && response.items.length > 0) {
                            this.renderRecentCartItems(cartItemsContainer, response.items);
                        }
                    })
                    .catch(error => {
                        console.warn('Failed to load recent cart items:', error);
                    });
            },

           
            renderRecentCartItems: function(container, items) {
                container.innerHTML = items.map(item => `
                    <div class="recent-cart-item">
                        <img src="${item.image}" alt="${item.name}" class="recent-cart-item-image">
                        <div class="recent-cart-item-info">
                            <span class="recent-cart-item-name">${item.name}</span>
                            <span class="recent-cart-item-quantity">x${item.quantity}</span>
                        </div>
                        <span class="recent-cart-item-price">Rp ${item.price.toLocaleString('id-ID')}</span>
                    </div>
                `).join('');
            },

           
            loadQuickActions: function(nav) {
                const quickActionsContainer = nav.querySelector('.quick-actions');
                if (!quickActionsContainer) return;

                let actions = [];

                switch (state.currentRole) {
                    case 'buyer':
                        actions = [
                            { icon: '🛒', text: 'View Cart', href: '/cart' },
                            { icon: '💰', text: 'Top Up', action: 'topup' },
                            { icon: '📋', text: 'Orders', href: '/orders' }
                        ];
                        break;
                    case 'seller':
                        actions = [
                            { icon: '📊', text: 'Dashboard', href: '/seller/dashboard' },
                            { icon: '📦', text: 'Products', href: '/seller/products' },
                            { icon: '📋', text: 'Orders', href: '/seller/orders' }
                        ];
                        break;
                    default:
                        actions = [
                            { icon: '🔍', text: 'Browse', href: '/' },
                            { icon: '👤', text: 'Login', href: '/login' },
                            { icon: '📝', text: 'Register', href: '/register' }
                        ];
                }

                quickActionsContainer.innerHTML = actions.map(action => {
                    if (action.href) {
                        return `<a href="${action.href}" class="quick-action">
                            <span class="quick-action-icon">${action.icon}</span>
                            <span class="quick-action-text">${action.text}</span>
                        </a>`;
                    } else if (action.action) {
                        return `<button class="quick-action" data-action="${action.action}">
                            <span class="quick-action-icon">${action.icon}</span>
                            <span class="quick-action-text">${action.text}</span>
                        </button>`;
                    }
                }).join('');

                
                const actionButtons = quickActionsContainer.querySelectorAll('[data-action]');
                actionButtons.forEach(button => {
                    button.addEventListener('click', (e) => {
                        this.handleQuickAction(e.target.dataset.action);
                    });
                });
            },

          
            handleQuickAction: function(action) {
                switch (action) {
                    case 'topup':
                        this.close(state.activeNavigation, state.activeToggle);
                        setTimeout(() => {
                            this.openModal('topup-modal');
                        }, 300);
                        break;
                    
                }
            },

          
            openModal: function(modalId) {
                const modal = document.getElementById(modalId);
                if (modal) {
                    modal.classList.add('show');
                    modal.style.display = 'block';
                }
            },

            announce: function(message) {
                if (this.liveRegion) {
                    this.liveRegion.textContent = message;
                    setTimeout(() => {
                        this.liveRegion.textContent = '';
                    }, 1000);
                }
            },

          
            closeAll: function() {
                if (state.isOpen && state.activeNavigation) {
                    const toggle = utils.safeQuerySelector(`[aria-controls="${state.activeNavigation.id}"]`);
                    this.close(state.activeNavigation, toggle);
                }
            },

          
            getState: function() {
                return {
                    isOpen: state.isOpen,
                    activeNavId: state.activeNavigation ? state.activeNavigation.id : null,
                    role: state.currentRole,
                    isInitialized: state.isInitialized
                };
            },

            destroy: function() {
                this.closeAll();

                
                

                
                if (this.liveRegion) {
                    this.liveRegion.remove();
                }

                state = {
                    isOpen: false,
                    activeNavigation: null,
                    activeToggle: null,
                    bodyScrollLock: false,
                    lastScrollPosition: 0,
                    isInitialized: false,
                    currentRole: null,
                    userId: null
                };
            }
        };

        
        return {
            init: function() {
                return NavigationController.init();
            },

            toggle: function(navId) {
                return NavigationController.toggle(navId);
            },

            open: function(navId) {
                const nav = document.getElementById(navId);
                const toggle = utils.safeQuerySelector(`[aria-controls="${navId}"]`);
                if (nav && toggle) {
                    NavigationController.open(nav, toggle);
                }
            },

            close: function(navId) {
                if (navId) {
                    const nav = document.getElementById(navId);
                    const toggle = utils.safeQuerySelector(`[aria-controls="${navId}"]`);
                    if (nav && toggle) {
                        NavigationController.close(nav, toggle);
                    }
                } else {
                    NavigationController.closeAll();
                }
            },

            closeAll: function() {
                NavigationController.closeAll();
            },

            getState: function() {
                return NavigationController.getState();
            },

            destroy: function() {
                NavigationController.destroy();
            },

            
            utils: utils,
            config: config
        };
    })();

    
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function() {
            NimonspediaMobileNav.init();
        });
    } else {
        
        NimonspediaMobileNav.init();
    }

    
    window.NimonspediaMobileNav = NimonspediaMobileNav;

    
    window.mobileNavigation = NimonspediaMobileNav;

    
    if (window.location.hostname === 'localhost' || window.location.hostname.includes('.dev')) {
        console.log('Nimonspedia Mobile Navigation Module loaded');
        console.log('Available methods:', Object.keys(NimonspediaMobileNav));
    }

})(window, document);