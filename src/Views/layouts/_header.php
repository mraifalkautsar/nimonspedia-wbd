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
    <link rel="stylesheet" href="/assets/css/loading.css">
    <script src="/assets/js/popup.js"></script>
    <script src="/assets/js/loading.js"></script>
    <?php if (isset($_ENV['APP_ENV']) && $_ENV['APP_ENV'] === 'development'): ?>
    <script src="/assets/js/cart-badge-debug.js"></script>
    <?php endif; ?>
</head>
<body>

    <?php if (isset($_SESSION['user'])): // User is logged in ?>
        <?php if (strtoupper($_SESSION['user']['role']) === 'SELLER'):?>
            <header class="main-header">
                
                <button class="mobile-menu-toggle" id="mobile-menu-toggle" aria-label="Toggle mobile menu" aria-expanded="false" aria-controls="mobile-navigation">
                    <span class="hamburger-icon">
                        <span class="hamburger-line"></span>
                        <span class="hamburger-line"></span>
                        <span class="hamburger-line"></span>
                    </span>
                </button>

                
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

                
                <div class="mobile-navigation" id="mobile-navigation" aria-hidden="true">
                    <div class="mobile-nav-backdrop" id="mobile-nav-backdrop"></div>
                    <div class="mobile-nav-container">
                        <div class="mobile-nav-header">
                            <div class="mobile-nav-logo">
                                <a href="/" class="logo">nimonspedia</a>
                                <span class="role-badge">Seller</span>
                            </div>
                            <button class="mobile-nav-close" id="mobile-nav-close" aria-label="Close mobile menu">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <line x1="18" y1="6" x2="6" y2="18"></line>
                                    <line x1="6" y1="6" x2="18" y2="18"></line>
                                </svg>
                            </button>
                        </div>

                        <div class="mobile-nav-content">
                            <nav class="mobile-nav-menu">
                                <div class="mobile-nav-section">
                                    <h3 class="mobile-nav-section-title">Navigation</h3>
                                    <a href="/seller/dashboard" class="mobile-nav-link">
                                        <svg class="mobile-nav-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <rect x="3" y="3" width="7" height="7"></rect>
                                            <rect x="14" y="3" width="7" height="7"></rect>
                                            <rect x="14" y="14" width="7" height="7"></rect>
                                            <rect x="3" y="14" width="7" height="7"></rect>
                                        </svg>
                                        Dashboard
                                    </a>
                                    <a href="/seller/products" class="mobile-nav-link">
                                        <svg class="mobile-nav-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M20 7H4"></path>
                                            <path d="M20 17H4"></path>
                                            <path d="M14 21H6a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h8"></path>
                                            <path d="M14 3v7h7"></path>
                                        </svg>
                                        Produk
                                    </a>
                                    <a href="/seller/orders" class="mobile-nav-link">
                                        <svg class="mobile-nav-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/>
                                            <rect x="8" y="2" width="8" height="4" rx="1" ry="1"/>
                                        </svg>
                                        Orders
                                    </a>
                                </div>

                                <div class="mobile-nav-section">
                                    <h3 class="mobile-nav-section-title">Account</h3>
                                    <div class="mobile-nav-user-info">
                                        <img src="https://placehold.co/40x40" alt="Foto Profil" class="mobile-nav-avatar">
                                        <div class="mobile-nav-user-details">
                                            <span class="mobile-nav-user-name"><?= htmlspecialchars($_SESSION['user']['name']) ?></span>
                                            <span class="mobile-nav-user-balance">Rp <?php echo number_format($balance, 0, ',', '.'); ?></span>
                                        </div>
                                    </div>
                                    <a href="/profile" class="mobile-nav-link">
                                        <svg class="mobile-nav-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <circle cx="12" cy="10" r="4"/>
                                            <path d="M18 20a6 6 0 0 0-12 0"/>
                                        </svg>
                                        Profile
                                    </a>
                                    <a href="/logout" class="mobile-nav-link mobile-nav-link--logout">
                                        <svg class="mobile-nav-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                                            <polyline points="16 17 21 12 16 7"/>
                                            <line x1="21" y1="12" x2="9" y2="12"/>
                                        </svg>
                                        Logout
                                    </a>
                                </div>
                            </nav>
                        </div>
                    </div>
                </div>
            </header>

        <?php else: // BUYER ?>
            <header class="main-header">
                
                <button class="mobile-menu-toggle" id="mobile-menu-toggle-buyer" aria-label="Toggle mobile menu" aria-expanded="false" aria-controls="mobile-navigation-buyer">
                    <span class="hamburger-icon">
                        <span class="hamburger-line"></span>
                        <span class="hamburger-line"></span>
                        <span class="hamburger-line"></span>
                    </span>
                </button>

                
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

                
                <div class="mobile-navigation" id="mobile-navigation-buyer" aria-hidden="true">
                    <div class="mobile-nav-backdrop" id="mobile-nav-backdrop-buyer"></div>
                    <div class="mobile-nav-container">
                        <div class="mobile-nav-header">
                            <div class="mobile-nav-logo">
                                <a href="/" class="logo">nimonspedia</a>
                            </div>
                            <button class="mobile-nav-close" id="mobile-nav-close-buyer" aria-label="Close mobile menu">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <line x1="18" y1="6" x2="6" y2="18"></line>
                                    <line x1="6" y1="6" x2="18" y2="18"></line>
                                </svg>
                            </button>
                        </div>

                        
                        <div class="mobile-nav-search">
                            <form class="search-bar mobile-search" action="/" method="GET">
                                <svg class="search-icon" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="11" cy="11" r="8"></circle>
                                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                                </svg>
                                <input type="text" name="keyword" id="mobile-product-search-input" placeholder="Cari di Nimonspedia" value="<?php echo isset($_GET['keyword']) ? htmlspecialchars($_GET['keyword']) : ''; ?>">
                            </form>
                        </div>

                        <div class="mobile-nav-content">
                            <nav class="mobile-nav-menu">
                                <div class="mobile-nav-section">
                                    <h3 class="mobile-nav-section-title">Shopping</h3>
                                    <a href="/cart" class="mobile-nav-link">
                                        <svg class="mobile-nav-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <circle cx="9" cy="21" r="1"></circle>
                                            <circle cx="20" cy="21" r="1"></circle>
                                            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                                        </svg>
                                        Shopping Cart
                                        <span class="mobile-nav-badge cart-badge-mobile">0</span>
                                    </a>
                                    <button type="button" class="mobile-nav-link mobile-nav-link--button" id="mobile-topup-button">
                                        <svg class="mobile-nav-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M12 2v20m10-10H2"/>
                                        </svg>
                                        Top-up Balance
                                    </button>
                                    <button type="button" class="mobile-nav-link mobile-nav-link--button" id="mobile-filter-button">
                                        <svg class="mobile-nav-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M10 20a1 1 0 0 0 .553.895l2 1A1 1 0 0 0 14 21v-7a2 2 0 0 1 .517-1.341L21.74 4.67A1 1 0 0 0 21 3H3a1 1 0 0 0-.742 1.67l7.225 7.989A2 2 0 0 1 10 14z"/>
                                        </svg>
                                        Filter Products
                                    </button>
                                </div>

                                <div class="mobile-nav-section">
                                    <h3 class="mobile-nav-section-title">Account</h3>
                                    <div class="mobile-nav-user-info">
                                        <img src="https://placehold.co/40x40" alt="Foto Profil" class="mobile-nav-avatar">
                                        <div class="mobile-nav-user-details">
                                            <span class="mobile-nav-user-name"><?= htmlspecialchars($_SESSION['user']['name']) ?></span>
                                            <span class="mobile-nav-user-balance">Rp <?php echo number_format($balance, 0, ',', '.'); ?></span>
                                        </div>
                                    </div>
                                    <a href="/profile" class="mobile-nav-link">
                                        <svg class="mobile-nav-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <circle cx="12" cy="10" r="4"/>
                                            <path d="M18 20a6 6 0 0 0-12 0"/>
                                        </svg>
                                        Profile
                                    </a>
                                    <a href="/orders" class="mobile-nav-link">
                                        <svg class="mobile-nav-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/>
                                            <rect x="8" y="2" width="8" height="4" rx="1" ry="1"/>
                                        </svg>
                                        Order History
                                    </a>
                                    <a href="/logout" class="mobile-nav-link mobile-nav-link--logout">
                                        <svg class="mobile-nav-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                                            <polyline points="16 17 21 12 16 7"/>
                                            <line x1="21" y1="12" x2="9" y2="12"/>
                                        </svg>
                                        Logout
                                    </a>
                                </div>
                            </nav>
                        </div>
                    </div>
                </div>
            </header>
            
        <?php endif; ?>
    <?php else: // Jika tidak ada sesi (guest) ?>
        <header class="main-header">
            
            <button class="mobile-menu-toggle" id="mobile-menu-toggle-guest" aria-label="Toggle mobile menu" aria-expanded="false" aria-controls="mobile-navigation-guest">
                <span class="hamburger-icon">
                    <span class="hamburger-line"></span>
                    <span class="hamburger-line"></span>
                    <span class="hamburger-line"></span>
                </span>
            </button>

            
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

            
            <div class="mobile-navigation" id="mobile-navigation-guest" aria-hidden="true">
                <div class="mobile-nav-backdrop" id="mobile-nav-backdrop-guest"></div>
                <div class="mobile-nav-container">
                    <div class="mobile-nav-header">
                        <div class="mobile-nav-logo">
                            <a href="/" class="logo">nimonspedia</a>
                        </div>
                        <button class="mobile-nav-close" id="mobile-nav-close-guest" aria-label="Close mobile menu">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="18" y1="6" x2="6" y2="18"></line>
                                <line x1="6" y1="6" x2="18" y2="18"></line>
                            </svg>
                        </button>
                    </div>

                    
                    <div class="mobile-nav-search">
                        <form class="search-bar mobile-search" action="/" method="GET">
                            <svg class="search-icon" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="11" cy="11" r="8"></circle>
                                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                            </svg>
                            <input type="text" name="keyword" id="mobile-product-search-input-guest" placeholder="Cari di Nimonspedia" value="<?php echo isset($_GET['keyword']) ? htmlspecialchars($_GET['keyword']) : ''; ?>">
                        </form>
                    </div>

                    <div class="mobile-nav-content">
                        <nav class="mobile-nav-menu">
                            <div class="mobile-nav-section">
                                <h3 class="mobile-nav-section-title">Shopping</h3>
                                <a href="/cart" class="mobile-nav-link">
                                    <svg class="mobile-nav-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="9" cy="21" r="1"></circle>
                                        <circle cx="20" cy="21" r="1"></circle>
                                        <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                                    </svg>
                                    Shopping Cart
                                    <span class="mobile-nav-badge cart-badge-mobile-guest">0</span>
                                </a>
                                <button type="button" class="mobile-nav-link mobile-nav-link--button" id="mobile-filter-button-guest">
                                    <svg class="mobile-nav-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M10 20a1 1 0 0 0 .553.895l2 1A1 1 0 0 0 14 21v-7a2 2 0 0 1 .517-1.341L21.74 4.67A1 1 0 0 0 21 3H3a1 1 0 0 0-.742 1.67l7.225 7.989A2 2 0 0 1 10 14z"/>
                                    </svg>
                                    Filter Products
                                </button>
                            </div>

                            <div class="mobile-nav-section">
                                <h3 class="mobile-nav-section-title">Account</h3>
                                <a href="/login" class="mobile-nav-link">
                                    <svg class="mobile-nav-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/>
                                        <polyline points="10 17 15 12 10 7"/>
                                        <line x1="15" y1="12" x2="3" y2="12"/>
                                    </svg>
                                    Login
                                </a>
                                <a href="/register" class="mobile-nav-link mobile-nav-link--primary">
                                    <svg class="mobile-nav-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                                        <circle cx="8.5" cy="7" r="4"/>
                                        <line x1="20" y1="8" x2="20" y2="14"/>
                                        <line x1="23" y1="11" x2="17" y2="11"/>
                                    </svg>
                                    Register
                                </a>
                            </div>
                        </nav>
                    </div>
                </div>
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

            // Simple Mobile Navigation Functionality
            console.log('Setting up mobile navigation...');
            console.log('Found mobile toggles:', document.querySelectorAll('.mobile-menu-toggle').length);
            console.log('Found mobile navigations:', document.querySelectorAll('.mobile-navigation').length);

            // Simple toggle function
            function toggleMobileNav(navId) {
                console.log('=== TOGGLE MOBILE NAV ===');
                console.log('Nav ID:', navId);

                const nav = document.getElementById(navId);
                console.log('Found nav element:', nav);

                if (!nav) {
                    console.error('Navigation not found:', navId);
                    return;
                }

                const toggle = document.querySelector(`[aria-controls="${navId}"]`);
                console.log('Found toggle button:', toggle);

                if (!toggle) {
                    console.error('Toggle button not found for:', navId);
                    return;
                }

                const isExpanded = toggle.getAttribute('aria-expanded') === 'true';
                console.log('Current aria-expanded state:', isExpanded);
                console.log('Current display style:', window.getComputedStyle(nav).display);
                console.log('Current classes:', nav.className);

                if (isExpanded) {
                    // Close
                    console.log('Closing navigation...');
                    nav.setAttribute('aria-hidden', 'true');
                    nav.classList.remove('mobile-navigation--active');
                    nav.style.display = 'none';
                    toggle.setAttribute('aria-expanded', 'false');
                    document.body.style.overflow = '';
                    console.log('Navigation closed. New display:', window.getComputedStyle(nav).display);
                } else {
                    // Open
                    console.log('Opening navigation...');
                    nav.setAttribute('aria-hidden', 'false');
                    nav.classList.add('mobile-navigation--active');
                    nav.style.display = 'block';
                    toggle.setAttribute('aria-expanded', 'true');
                    document.body.style.overflow = 'hidden';
                    console.log('Navigation opened. New display:', window.getComputedStyle(nav).display);
                    console.log('Navigation classes after open:', nav.className);
                }
            }

            // Setup click listeners for all mobile menu toggles
            document.querySelectorAll('.mobile-menu-toggle').forEach(toggle => {
                console.log('Setting up toggle:', toggle.id);
                toggle.addEventListener('click', (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    const navId = toggle.getAttribute('aria-controls');
                    console.log('Toggle clicked, navId:', navId);
                    toggleMobileNav(navId);
                });
            });

            // Setup close buttons
            document.querySelectorAll('.mobile-nav-close').forEach(closeBtn => {
                closeBtn.addEventListener('click', (e) => {
                    e.preventDefault();
                    const nav = closeBtn.closest('.mobile-navigation');
                    if (nav) {
                        console.log('Close button clicked');
                        toggleMobileNav(nav.id);
                    }
                });
            });

            // Setup backdrop clicks
            document.querySelectorAll('.mobile-nav-backdrop').forEach(backdrop => {
                backdrop.addEventListener('click', (e) => {
                    e.preventDefault();
                    const nav = backdrop.closest('.mobile-navigation');
                    if (nav) {
                        console.log('Backdrop clicked');
                        toggleMobileNav(nav.id);
                    }
                });
            });

            // Mobile button functionality for buyer
            const mobileTopupButton = document.getElementById('mobile-topup-button');
            if (mobileTopupButton) {
                mobileTopupButton.addEventListener('click', () => {
                    const topupModal = document.getElementById('topup-modal');
                    if (topupModal) {
                        topupModal.classList.add('show');
                        // Close mobile navigation when opening modal
                        const toggleButton = document.getElementById('mobile-menu-toggle-buyer');
                        if (toggleButton) {
                            toggleMobileNav('mobile-navigation-buyer');
                        }
                    }
                });
            }

            const mobileFilterButton = document.getElementById('mobile-filter-button');
            if (mobileFilterButton) {
                mobileFilterButton.addEventListener('click', () => {
                    const filterModal = document.getElementById('filter-modal');
                    if (filterModal) {
                        filterModal.classList.add('show');
                        // Close mobile navigation when opening modal
                        const toggleButton = document.getElementById('mobile-menu-toggle-buyer');
                        if (toggleButton) {
                            toggleMobileNav('mobile-navigation-buyer');
                        }
                    }
                });
            }

            const mobileFilterButtonGuest = document.getElementById('mobile-filter-button-guest');
            if (mobileFilterButtonGuest) {
                mobileFilterButtonGuest.addEventListener('click', () => {
                    const filterModal = document.getElementById('filter-modal');
                    if (filterModal) {
                        filterModal.classList.add('show');
                        // Close mobile navigation when opening modal
                        const toggleButton = document.getElementById('mobile-menu-toggle-guest');
                        if (toggleButton) {
                            toggleMobileNav('mobile-navigation-guest');
                        }
                    }
                });
            }

            // Close mobile navigation on escape key
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') {
                    const activeNav = document.querySelector('.mobile-navigation--active');
                    if (activeNav) {
                        console.log('ESC key pressed, closing navigation');
                        toggleMobileNav(activeNav.id);
                    }
                }
            });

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
                         wrapper.classList.toggle('active');
                    }
                }
                if (typeof initializeCartBadge === 'function') {
                    initializeCartBadge();
                }

                // ========================================
                // ROBUST CART BADGE UPDATE SYSTEM
                // ========================================

                // Global cart badge manager to handle all updates consistently
                class CartBadgeManager {
                    constructor() {
                        this.isUpdating = false;
                        this.lastUpdateCount = null;
                        this.observer = null;
                        this.updateQueue = [];
                        this.init();
                    }

                    init() {
                        // Initialize all cart badges on page load
                        this.refreshAllBadges();

                        // Setup global cart update listener for custom events
                        document.addEventListener('cartBadgeUpdate', (e) => {
                            this.updateAllBadges(e.detail.count, e.detail.source || 'unknown');
                        });

                        // Setup periodic sync as fallback
                        this.setupPeriodicSync();

                        console.log('CartBadgeManager initialized');
                    }

                    // Get all cart badge elements
                    getAllBadges() {
                        return {
                            desktop: document.querySelectorAll('.cart-badge-buyer, .cart-badge-guest'),
                            mobile: document.querySelectorAll('.cart-badge-mobile, .cart-badge-mobile-guest'),
                            generic: document.querySelectorAll('.cart-badge')
                        };
                    }

                    // Update count for all badges with proper validation
                    updateAllBadges(count, source = 'unknown') {
                        if (this.isUpdating) {
                            this.updateQueue.push({ count, source, timestamp: Date.now() });
                            return;
                        }

                        // Validate count
                        const validCount = Math.max(0, parseInt(count) || 0);

                        // Skip if same as last update
                        if (this.lastUpdateCount === validCount) {
                            return;
                        }

                        this.isUpdating = true;
                        console.log(`CartBadgeManager: Updating to ${validCount} items (source: ${source})`);

                        try {
                            const badges = this.getAllBadges();

                            // Update desktop badges
                            badges.desktop.forEach(badge => {
                                this.updateSingleBadge(badge, validCount);
                            });

                            // Update mobile badges
                            badges.mobile.forEach(badge => {
                                this.updateSingleBadge(badge, validCount);
                            });

                            // Update generic badges (fallback)
                            badges.generic.forEach(badge => {
                                // Only update if not already handled by specific badges
                                if (!badge.classList.contains('cart-badge-buyer') &&
                                    !badge.classList.contains('cart-badge-guest') &&
                                    !badge.classList.contains('cart-badge-mobile') &&
                                    !badge.classList.contains('cart-badge-mobile-guest')) {
                                    this.updateSingleBadge(badge, validCount);
                                }
                            });

                            this.lastUpdateCount = validCount;

                            // Trigger animation for updated badges
                            this.triggerUpdateAnimation();

                        } catch (error) {
                            console.error('CartBadgeManager: Error updating badges:', error);
                        } finally {
                            this.isUpdating = false;

                            // Process queued updates
                            this.processUpdateQueue();
                        }
                    }

                    // Update individual badge element
                    updateSingleBadge(badge, count) {
                        if (!badge) return;

                        // Set badge content
                        badge.textContent = count > 99 ? '99+' : count;

                        // Handle visibility
                        if (count > 0) {
                            badge.classList.remove('hidden', 'cart-badge--hidden');
                            badge.classList.add('show', 'cart-badge--visible');

                            // Ensure proper display styles
                            if (badge.style.display === 'none') {
                                badge.style.display = '';
                            }
                        } else {
                            badge.classList.add('hidden', 'cart-badge--hidden');
                            badge.classList.remove('show', 'cart-badge--visible');
                        }

                        // Add update animation class
                        badge.classList.add('cart-badge--updated');
                        setTimeout(() => {
                            badge.classList.remove('cart-badge--updated');
                        }, 300);
                    }

                    // Trigger update animation
                    triggerUpdateAnimation() {
                        const badges = document.querySelectorAll('.cart-badge--updated');
                        badges.forEach(badge => {
                            badge.style.transform = 'scale(1.2)';
                            setTimeout(() => {
                                badge.style.transform = 'scale(1)';
                            }, 200);
                        });
                    }

                    // Fetch current cart count from server
                    async fetchCartCount() {
                        try {
                            const response = await fetch('/api/cart/count', {
                                method: 'GET',
                                headers: {
                                    'X-Requested-With': 'XMLHttpRequest'
                                }
                            });

                            if (!response.ok) {
                                throw new Error(`HTTP ${response.status}`);
                            }

                            const data = await response.json();
                            if (data.success) {
                                return data.cart_count;
                            } else {
                                throw new Error(data.message || 'Failed to get cart count');
                            }
                        } catch (error) {
                            console.error('CartBadgeManager: Failed to fetch cart count:', error);
                            return this.lastUpdateCount || 0;
                        }
                    }

                    // Refresh all badges from server
                    async refreshAllBadges() {
                        const serverCount = await this.fetchCartCount();
                        this.updateAllBadges(serverCount, 'server-refresh');
                    }

                    // Setup periodic sync as fallback
                    setupPeriodicSync() {
                        // Sync every 30 seconds as fallback
                        setInterval(() => {
                            if (!this.isUpdating) {
                                this.refreshAllBadges();
                            }
                        }, 30000);
                    }

                    // Process queued updates
                    processUpdateQueue() {
                        if (this.updateQueue.length === 0) return;

                        // Get the most recent update
                        const latestUpdate = this.updateQueue.pop();
                        this.updateQueue = []; // Clear queue

                        // Process the latest update if it's recent (within 1 second)
                        if (Date.now() - latestUpdate.timestamp < 1000) {
                            this.updateAllBadges(latestUpdate.count, latestUpdate.source);
                        }
                    }

                    // Force immediate refresh (for debugging)
                    forceRefresh() {
                        this.refreshAllBadges();
                    }
                }

                // Initialize the cart badge manager
                window.cartBadgeManager = new CartBadgeManager();

                // Override conflicting functions to use the manager
                window.updateCartBadge = function(count, source) {
                    if (window.cartBadgeManager) {
                        window.cartBadgeManager.updateAllBadges(count, source);
                    }
                };

                // Global function to trigger cart updates from anywhere
                window.triggerCartBadgeUpdate = function(count, source) {
                    const event = new CustomEvent('cartBadgeUpdate', {
                        detail: { count, source }
                    });
                    document.dispatchEvent(event);
                };

                // Override existing cart.js functions if they exist
                if (typeof window.initializeCartBadge === 'function') {
                    const originalInitializeCartBadge = window.initializeCartBadge;
                    window.initializeCartBadge = function() {
                        if (window.cartBadgeManager) {
                            window.cartBadgeManager.refreshAllBadges();
                        } else {
                            originalInitializeCartBadge();
                        }
                    };
                }
            });

        });
    </script>