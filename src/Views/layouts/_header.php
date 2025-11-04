<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$balance = 0;
$categories = [];

try {
    $pdo = \Core\Database::getInstance();
    
    if (isset($_SESSION['user'])) {
        if (strtoupper($_SESSION['user']['role']) === 'SELLER') {
            if (isset($_SESSION['user']['store_id'])) {
                $stmt = $pdo->prepare("SELECT balance FROM stores WHERE store_id = ?");
                $stmt->execute([$_SESSION['user']['store_id']]);
                $balance = $stmt->fetchColumn();
            }
        } else { // BUYER
            $stmt = $pdo->prepare("SELECT balance FROM users WHERE user_id = ?");
            $stmt->execute([$_SESSION['user']['user_id']]);
            $balance = $stmt->fetchColumn();
        }
    }
    $categories = $pdo->query("SELECT distinct * FROM categories ORDER BY category_id ASC")->fetchAll();

} catch (\PDOException $e) {
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nimonspedia</title>
    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="stylesheet" href="/assets/css/popup.css">
    <link rel="stylesheet" href="/assets/css/header.css">
    <script src="/assets/js/popup.js"></script>
</head>
<body>

    <?php if (isset($_SESSION['user'])): // User is logged in ?>
        <?php if (strtoupper($_SESSION['user']['role']) === 'SELLER'):?>
            <header class="main-header">
                <div class="seller-header-logo">
                    <a href="/" class="logo">nimonspedia</a>
                    <span class="role-badge">Seller</span>
                </div>
                <nav class="seller-nav">
                    <a href="/seller/dashboard">Dashboard</a>
                    <a href="/seller/products">Produk</a>
                    <a href="/seller/orders">Orders</a>
                </nav>
                <div class="balance-display-seller">
                    <span>Balance:</span>
                    <span>Rp <?php echo number_format($balance, 0, ',', '.'); ?></span>
                </div>
                <div class="separator"></div>
                <div class="user-profile-wrapper">
                    <button type="button" class="user-profile-button">
                        <img src="https://placehold.co/26x26" alt="Foto Profil">
                        <span class="user-name"><?= htmlspecialchars($_SESSION['user']['name']) ?></span>
                        <svg class="profile-arrow" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="6 9 12 15 18 9"></polyline>
                        </svg>
                    </button>
                    <div class="profile-dropdown">
                        <a href="/profile" class="dropdown-item">
                            <svg class="dropdown-icon" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="10" r="4"/><path d="M18 20a6 6 0 0 0-12 0"/></svg>
                            <span>Profile</span>
                        </a>
                        <a href="/logout" class="dropdown-item dropdown-item--logout">
                            <svg class="dropdown-icon" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                            <span>Logout</span>
                        </a>
                    </div>
                </div>
            </header>

        <?php else: // BUYER ?>
            <header class="main-header">
                <a href="/" class="logo">nimonspedia</a>
                <form class="search-bar" action="/" method="GET">
                    <svg class="search-icon" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                    <input type="text" name="keyword" id="product-search-input" placeholder="Cari di Nimonspedia" value="<?php echo isset($_GET['keyword']) ? htmlspecialchars($_GET['keyword']) : ''; ?>">
                </form>

                <div class="filter-dropdown">
                    <button type="button" class="filter-button" id="open-filter-modal-buyer">
                        <span>Pilih Filter</span>
                        <svg class="filter-icon" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M10 20a1 1 0 0 0 .553.895l2 1A1 1 0 0 0 14 21v-7a2 2 0 0 1 .517-1.341L21.74 4.67A1 1 0 0 0 21 3H3a1 1 0 0 0-.742 1.67l7.225 7.989A2 2 0 0 1 10 14z"/>
                        </svg>
                    </button>
                </div>

                <button type="button" class="balance-display-buyer" id="open-topup-modal">
                    <span>Balance:</span>
                    <span>Rp <?php echo number_format($balance, 0, ',', '.'); ?></span>
                </button>

                <a href="/cart" class="cart-icon" aria-label="Lihat keranjang belanja">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
                    <span class="cart-badge cart-badge-buyer">0</span>
                </a>
                <div class="separator"></div>
                
                <div class="user-profile-wrapper">
                    <button type="button" class="user-profile-button">
                        <img src="https://placehold.co/26x26" alt="Foto Profil">
                        <span class="user-name"><?= htmlspecialchars($_SESSION['user']['name']) ?></span>
                        <svg class="profile-arrow" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="6 9 12 15 18 9"></polyline>
                        </svg>
                    </button>
                    <div class="profile-dropdown">
                        <a href="/profile" class="dropdown-item">
                            <svg class="dropdown-icon" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="10" r="4"/><path d="M18 20a6 6 0 0 0-12 0"/></svg>
                            <span>Profile</span>
                        </a>
                        <a href="/orders" class="dropdown-item">
                            <svg class="dropdown-icon" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><rect x="8" y="2" width="8" height="4" rx="1" ry="1"/></svg>
                            <span>Order History</span>
                        </a>
                        <a href="/logout" class="dropdown-item dropdown-item--logout">
                            <svg class="dropdown-icon" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                            <span>Logout</span>
                        </a>
                    </div>
                </div>
            </header>
            
        <?php endif; ?>
    <?php else: // Jika tidak ada sesi (guest) ?>
        <header class="main-header">
            <a href="/" class="logo">nimonspedia</a>
            <form class="search-bar" action="/" method="GET">
                <svg class="search-icon" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                <input type="text" name="keyword" id="product-search-input" placeholder="Cari di Nimonspedia" value="<?php echo isset($_GET['keyword']) ? htmlspecialchars($_GET['keyword']) : ''; ?>">
            </form>

            <div class="filter-dropdown">
                <button type="button" class="filter-button" id="open-filter-modal-guest">
                    <span>Pilih Filter</span>
                    <svg class="filter-icon" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M10 20a1 1 0 0 0 .553.895l2 1A1 1 0 0 0 14 21v-7a2 2 0 0 1 .517-1.341L21.74 4.67A1 1 0 0 0 21 3H3a1 1 0 0 0-.742 1.67l7.225 7.989A2 2 0 0 1 10 14z"/>
                    </svg>
                </button>
            </div>

            <a href="/cart" class="cart-icon" aria-label="Lihat keranjang belanja">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
                <span class="cart-badge cart-badge-guest">0</span>
            </a>
            <div class="separator"></div>
            <div class="auth-buttons">
                <a href="/login" class="btn btn-outline">Masuk</a>
                <a href="/register" class="btn btn-primary">Daftar</a>
            </div>
        </header>

    <?php endif; ?>

    <?php if (isset($_SESSION['user']) && strtoupper($_SESSION['user']['role']) === 'BUYER'): ?>
    <div class="modal" id="topup-modal">
        <div class="modal-content topup-modal-content"> 
            <h3 class="component-title text-center">Top-Up Balance</h3>
            
            <form action="/balance/topup" method="POST" id="topup-form">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf'] ?? '') ?>">
                
                <div class="form-group">
                    <label for="topup-amount" class="form-label topup-label">Masukkan jumlah (minimal Rp 10.000, kelipatan Rp 1.000)</label>
                    <input type="number" id="topup-amount" name="amount" class="form-input topup-input" 
                           placeholder="Contoh: 50000" 
                           min="10000" 
                           step="1000" 
                           required>
                </div>

                <div class="modal-actions gap-4 topup-actions">
                    <button type="button" class="btn btn-close-popup flex-1 topup-btn-cancel" id="close-topup-modal">
                        Batal
                    </button>
                    <button type="submit" class="btn btn-primary flex-1 topup-btn-submit">
                        Top-Up
                    </button>
                </div>
            </form>
        </div>
    </div>
    <?php endif; ?>

    <?php if (!isset($_SESSION['user']) || (isset($_SESSION['user']) && strtoupper($_SESSION['user']['role']) === 'BUYER')): ?>
    <div class="modal" id="filter-modal">
        <div class="modal-content filter-modal">
            <h3 class="component-title text-center">Filter</h3>
            
            <form action="/search" method="GET" id="filter-form">
                
                <div class="form-group">
                    <label class="form-checkbox-group">
                        <input type="checkbox" name="advanced_search" value="1" <?php echo isset($_GET['advanced_search']) ? 'checked' : ''; ?>>
                        <span class="custom-checkbox"></span>
                        <span class="checkbox-label">Enable advanced search</span>
                    </label>
                </div>

                <div class="form-group">
                    <label class="form-label filter-section-title">Kategori</label>
                    <div class="filter-category-list">
                        <?php if (empty($categories)): ?>
                            <p class="text-muted text-sm">Tidak ada kategori tersedia.</p>
                        <?php else: ?>
                            <?php foreach ($categories as $category): ?>
                                <label class="form-checkbox-group">
                                    <input type="checkbox" name="categories[]" value="<?= htmlspecialchars($category['category_id']) ?>">
                                    <span class="custom-checkbox"></span>
                                    <span class="checkbox-label"><?= htmlspecialchars($category['name']) ?></span>
                                </label>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label filter-section-title">Range Harga</label>
                    <div class="filter-price-range">
                        <div class="price-input-group">
                            <span class="price-prefix">Rp</span>
                            <input type="number" name="min_price" class="form-input" placeholder="Harga Minimum" min="0">
                        </div>
                        <div class="price-input-group">
                            <span class="price-prefix">Rp</span>
                            <input type="number" name="max_price" class="form-input" placeholder="Harga Maksimum" min="0">
                        </div>
                    </div>
                    <button type="button" class="btn btn-secondary flex-1" id="reset-filter-button">
                        Reset Filter
                    </button>
                </div>

                <div class="modal-actions gap-4">
                    <button type="button" class="btn btn-outline flex-1" id="close-filter-modal">
                        Batal
                    </button>
                    <button type="submit" class="btn btn-primary flex-1">
                        Terapkan Filter
                    </button>
                </div>
                
            </form>
        </div>
    </div>
    <?php endif; ?>

    <div class="modal" id="confirmation-modal">
        <div class="modal-content confirmation-modal-content">
            <h3 class="component-title text-center" id="confirmation-modal-title">Konfirmasi</h3>
            <p class="text-center" id="confirmation-modal-message">Apakah Anda yakin?</p>
            <div class="modal-actions gap-4">
                <button type="button" class="btn btn-outline flex-1" id="confirmation-cancel-btn">Batal</button>
                <button type="button" class="btn btn-primary flex-1" id="confirmation-confirm-btn">Ya</button>
            </div>
        </div>
    </div>
    
    <main class="main-content">

    <script>
        document.addEventListener("DOMContentLoaded", () => {
            
            const topupModal = document.getElementById('topup-modal');
            const openTopupBtn = document.getElementById('open-topup-modal');
            const closeTopupBtn = document.getElementById('close-topup-modal');
            const topupForm = document.getElementById('topup-form');

            if (topupModal && openTopupBtn && closeTopupBtn && topupForm) {
                
                openTopupBtn.addEventListener('click', () => {
                    topupModal.classList.add('show');
                });

                const closeTopupModal = () => {
                    topupModal.classList.remove('show');
                };

                closeTopupBtn.addEventListener('click', closeTopupModal);

                topupModal.addEventListener('click', (e) => {
                    if (e.target === topupModal) {
                        closeTopupModal();
                    }
                });

                topupForm.addEventListener('submit', function(e) {
                    e.preventDefault(); 
                    
                    const submitButton = this.querySelector('.topup-btn-submit');
                    submitButton.textContent = 'Memproses...';
                    submitButton.disabled = true;

                    fetch('/balance/topup', {
                        method: 'POST',
                        body: new FormData(this)
                    })
                    .then(response => {
                        if (!response.ok) {
                            return response.json().then(err => { 
                                throw new Error(err.message || 'Terjadi kesalahan server.') 
                            });
                        }
                        return response.json();
                    })
                    .then(data => {
                        if (data.success) {
                            if(typeof showFlashPopup === 'function') {
                                showFlashPopup(data.message, 'success');
                            }
                            
                            const balanceDisplay = openTopupBtn.querySelector('span:last-child');
                            if (balanceDisplay) {
                                balanceDisplay.textContent = data.new_balance_formatted;
                            }
                            
                            closeTopupModal();
                            topupForm.reset(); 

                        } else {
                            throw new Error(data.message || 'Gagal melakukan top-up.');
                        }
                    })
                    .catch(error => {
                        console.error('Fetch Error:', error);
                        if(typeof showFlashPopup === 'function') {
                            showFlashPopup(error.message, 'error');
                        }
                    })
                    .finally(() => {
                        submitButton.textContent = 'Top-Up';
                        submitButton.disabled = false;
                    });
                });
            }

            const filterModal = document.getElementById('filter-modal');
            const openFilterBtns = document.querySelectorAll('#open-filter-modal-buyer, #open-filter-modal-guest');
            const closeFilterBtn = document.getElementById('close-filter-modal');

            if (filterModal && openFilterBtns.length > 0 && closeFilterBtn) {
                
                const openFilterModal = () => {
                    filterModal.classList.add('show');
                };

                const closeFilterModal = () => {
                    filterModal.classList.remove('show');
                };

                openFilterBtns.forEach(btn => {
                    btn.addEventListener('click', openFilterModal);
                });

                closeFilterBtn.addEventListener('click', closeFilterModal);

                filterModal.addEventListener('click', (e) => {
                    if (e.target === filterModal) {
                        closeFilterModal();
                    }
                });

                const filterForm = document.getElementById('filter-form');
                const resetFilterBtn = document.getElementById('reset-filter-button');

                if (filterForm && resetFilterBtn) {
                    resetFilterBtn.addEventListener('click', () => {
                        // Reset checkboxes
                        filterForm.querySelectorAll('input[type="checkbox"]').forEach(checkbox => {
                            checkbox.checked = false;
                        });
                        // Reset number inputs
                        filterForm.querySelectorAll('input[type="number"]').forEach(input => {
                            input.value = '';
                        });
                        // Optionally, reset keyword search input if it's part of the filter form
                        const keywordInput = document.getElementById('product-search-input');
                        if (keywordInput) {
                            keywordInput.value = '';
                        }

                        // Submit the form to apply the reset filters
                        filterForm.submit();
                    });
                }

                const syncFiltersWithURL = () => {
                    const urlParams = new URLSearchParams(window.location.search);
                    
                    const selectedCategories = urlParams.getAll('categories[]');
                    if (selectedCategories.length > 0) {
                        const categoryCheckboxes = filterForm.querySelectorAll('input[name="categories[]"]');
                        categoryCheckboxes.forEach(checkbox => {
                            checkbox.checked = selectedCategories.includes(checkbox.value);
                        });
                    }

                    const minPrice = urlParams.get('min_price');
                    if (minPrice) {
                        const minPriceInput = filterForm.querySelector('input[name="min_price"]');
                        if (minPriceInput) minPriceInput.value = minPrice;
                    }

                    const maxPrice = urlParams.get('max_price');
                    if (maxPrice) {
                        const maxPriceInput = filterForm.querySelector('input[name="max_price"]');
                        if (maxPriceInput) maxPriceInput.value = maxPrice;
                    }
                };

                syncFiltersWithURL();

                if (filterForm) {
                    filterForm.addEventListener('submit', () => {
                    });
                }
            }

            document.body.addEventListener('click', function(e) {
                const wrapper = e.target.closest('.user-profile-wrapper');
                
                document.querySelectorAll('.user-profile-wrapper.active').forEach(d => {
                    if (d !== wrapper) {
                        d.classList.remove('active');
                    }
                });

                if (wrapper) {
                    if (e.target.closest('.user-profile-button')) {
                         wrapper.lassList.toggle('active');
                    }
                }
                if (typeof initializeCartBadge === 'function') {
                    initializeCartBadge();
                }
            });

        });
    </script>