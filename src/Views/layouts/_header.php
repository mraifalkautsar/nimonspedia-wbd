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
    <script src="/assets/js/nimonspedia-mobile-nav.js"></script>
    <script src="/assets/js/popup.js"></script>
    <script src="/assets/js/loading.js"></script>
    <script src="/assets/js/loading.js"></script>
    <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="Mid-client-N63C3sTvznnOUCx9"></script>
    <?php if (isset($_ENV['APP_ENV']) && $_ENV['APP_ENV'] === 'development'): ?>
    <script src="/assets/js/cart-badge-debug.js"></script>
    <?php endif; ?>
    <script src="/assets/js/push-notifications.js" defer></script>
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
                    <a href="/app/auctions">Lelang</a>
                    <a href="/app/chat">Chat</a>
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
                                    <a href="/app/auctions" class="mobile-nav-link">
                                        <svg class="mobile-nav-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"></path></svg>
                                        Lelang
                                    </a>
                                    <a href="/app/chat" class="mobile-nav-link">
                                        <svg class="mobile-nav-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>
                                        Chat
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

                <a href="/app/auctions" class="nav-link">Lelang</a>
                <a href="/app/chat" class="nav-link">Chat</a>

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
                                    <a href="/app/auctions" class="mobile-nav-link">
                                        <svg class="mobile-nav-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"></path></svg>
                                        Lelang
                                    </a>
                                    <a href="/app/chat" class="mobile-nav-link">
                                        <svg class="mobile-nav-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>
                                        Chat
                                    </a>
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
document.addEventListener("DOMContentLoaded", function() {

    function setupMobileNavigation() {
        var mobileToggleSeller = document.getElementById('mobile-menu-toggle');
        var mobileToggleBuyer = document.getElementById('mobile-menu-toggle-buyer');
        var mobileToggleGuest = document.getElementById('mobile-menu-toggle-guest');
        
        var mobileNavSeller = document.getElementById('mobile-navigation');
        var mobileNavBuyer = document.getElementById('mobile-navigation-buyer');
        var mobileNavGuest = document.getElementById('mobile-navigation-guest');
        
        var mobileCloseSeller = document.getElementById('mobile-nav-close');
        var mobileCloseBuyer = document.getElementById('mobile-nav-close-buyer');
        var mobileCloseGuest = document.getElementById('mobile-nav-close-guest');
        
        var backdropSeller = document.getElementById('mobile-nav-backdrop');
        var backdropBuyer = document.getElementById('mobile-nav-backdrop-buyer');
        var backdropGuest = document.getElementById('mobile-nav-backdrop-guest');

        function openMobileNav(nav, toggle) {
            if (nav && toggle) {
                nav.style.display = 'block';
                nav.classList.add('mobile-navigation--active');
                toggle.setAttribute('aria-expanded', 'true');
                document.body.style.overflow = 'hidden';
            }
        }

        function closeMobileNav(nav, toggle) {
            if (nav && toggle) {
                nav.classList.remove('mobile-navigation--active');
                toggle.setAttribute('aria-expanded', 'false');
                document.body.style.overflow = '';
                setTimeout(function() {
                    nav.style.display = 'none';
                }, 300);
            }
        }

        function closeAllMobileNavs() {
            closeMobileNav(mobileNavSeller, mobileToggleSeller);
            closeMobileNav(mobileNavBuyer, mobileToggleBuyer);
            closeMobileNav(mobileNavGuest, mobileToggleGuest);
        }

        if (mobileToggleSeller && mobileNavSeller) {
            mobileToggleSeller.addEventListener('click', function() {
                openMobileNav(mobileNavSeller, mobileToggleSeller);
            });
        }
        if (mobileCloseSeller) {
            mobileCloseSeller.addEventListener('click', function() {
                closeMobileNav(mobileNavSeller, mobileToggleSeller);
            });
        }
        if (backdropSeller) {
            backdropSeller.addEventListener('click', function() {
                closeMobileNav(mobileNavSeller, mobileToggleSeller);
            });
        }

        if (mobileToggleBuyer && mobileNavBuyer) {
            mobileToggleBuyer.addEventListener('click', function() {
                openMobileNav(mobileNavBuyer, mobileToggleBuyer);
            });
        }
        if (mobileCloseBuyer) {
            mobileCloseBuyer.addEventListener('click', function() {
                closeMobileNav(mobileNavBuyer, mobileToggleBuyer);
            });
        }
        if (backdropBuyer) {
            backdropBuyer.addEventListener('click', function() {
                closeMobileNav(mobileNavBuyer, mobileToggleBuyer);
            });
        }

        if (mobileToggleGuest && mobileNavGuest) {
            mobileToggleGuest.addEventListener('click', function() {
                openMobileNav(mobileNavGuest, mobileToggleGuest);
            });
        }
        if (mobileCloseGuest) {
            mobileCloseGuest.addEventListener('click', function() {
                closeMobileNav(mobileNavGuest, mobileToggleGuest);
            });
        }
        if (backdropGuest) {
            backdropGuest.addEventListener('click', function() {
                closeMobileNav(mobileNavGuest, mobileToggleGuest);
            });
        }

        var mobileFilterBtn = document.getElementById('mobile-filter-button');
        var mobileFilterBtnGuest = document.getElementById('mobile-filter-button-guest');
        var mobileTopupBtn = document.getElementById('mobile-topup-button');

        if (mobileFilterBtn) {
            mobileFilterBtn.addEventListener('click', function() {
                closeAllMobileNavs();
                openFilterModal();
            });
        }

        if (mobileFilterBtnGuest) {
            mobileFilterBtnGuest.addEventListener('click', function() {
                closeAllMobileNavs();
                openFilterModal();
            });
        }

        if (mobileTopupBtn) {
            mobileTopupBtn.addEventListener('click', function() {
                closeAllMobileNavs();
                openTopupModal();
            });
        }

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeAllMobileNavs();
            }
        });
    }

    function openTopupModal() {
        var topupModal = document.getElementById('topup-modal');
        if (topupModal) {
            topupModal.classList.add('show');
        }
    }

    function closeTopupModal() {
        var topupModal = document.getElementById('topup-modal');
        if (topupModal) {
            topupModal.classList.remove('show');
        }
    }

    function openFilterModal() {
        var filterModal = document.getElementById('filter-modal');
        if (filterModal) {
            filterModal.classList.add('show');
        }
    }

    function closeFilterModal() {
        var filterModal = document.getElementById('filter-modal');
        if (filterModal) {
            filterModal.classList.remove('show');
        }
    }

    var topupModal = document.getElementById('topup-modal');
    var openTopupBtn = document.getElementById('open-topup-modal');
    var closeTopupBtn = document.getElementById('close-topup-modal');
    var topupForm = document.getElementById('topup-form');

    if (openTopupBtn) {
        openTopupBtn.addEventListener('click', openTopupModal);
    }

    if (closeTopupBtn) {
        closeTopupBtn.addEventListener('click', closeTopupModal);
    }

    if (topupModal) {
        topupModal.addEventListener('click', function(e) {
            if (e.target === topupModal) {
                closeTopupModal();
            }
        });
    }

    if (topupForm) {
        topupForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            var submitButton = this.querySelector('.topup-btn-submit');
            var originalText = submitButton.textContent;
            submitButton.textContent = 'Memproses...';
            submitButton.disabled = true;

            // Ambil data form (amount & csrf)
            var formData = new FormData(this);
            // Ubah ke JSON agar sesuai dengan BalanceController
            var data = {};
            formData.forEach((value, key) => { data[key] = value });

            fetch('/balance/topup', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify(data)
            })
            .then(response => response.json())
            .then(result => {
                if (result.success && result.snap_token) {
                    // TUTUP MODAL INPUT
                    closeTopupModal();
                    
                    // BUKA POPUP PEMBAYARAN MIDTRANS
                    window.snap.pay(result.snap_token, {
                        onSuccess: function(result){
                            if (typeof showFlashPopup === 'function') {
                                showFlashPopup("Pembayaran Berhasil! Saldo sedang diproses.", 'success');
                            } else {
                                alert("Pembayaran Berhasil!");
                            }
                            // Reload halaman agar saldo terupdate
                            setTimeout(() => { window.location.reload(); }, 2000);
                        },
                        onPending: function(result){
                            if (typeof showFlashPopup === 'function') {
                                showFlashPopup("Menunggu pembayaran...", 'info');
                            } else {
                                alert("Menunggu pembayaran Anda...");
                            }
                            setTimeout(() => { window.location.reload(); }, 2000);
                        },
                        onError: function(result){
                            if (typeof showFlashPopup === 'function') {
                                showFlashPopup("Pembayaran Gagal!", 'error');
                            } else {
                                alert("Pembayaran gagal!");
                            }
                        },
                        onClose: function(){
                            if (typeof showFlashPopup === 'function') {
                                showFlashPopup("Anda menutup halaman pembayaran.", 'error');
                            }
                        }
                    });
                } else {
                    throw new Error(result.message || 'Gagal mendapatkan token pembayaran.');
                }
            })
            .catch(error => {
                console.error('Top-up error:', error);
                if (typeof showFlashPopup === 'function') {
                    showFlashPopup(error.message || 'Terjadi kesalahan.', 'error');
                } else {
                    alert(error.message);
                }
            })
            .finally(() => {
                submitButton.textContent = originalText;
                submitButton.disabled = false;
                topupForm.reset();
            });
        });
    }

    var filterModal = document.getElementById('filter-modal');
    var openFilterBtns = document.querySelectorAll('#open-filter-modal-buyer, #open-filter-modal-guest');
    var closeFilterBtn = document.getElementById('close-filter-modal');
    var filterForm = document.getElementById('filter-form');
    var resetFilterBtn = document.getElementById('reset-filter-button');

    for (var i = 0; i < openFilterBtns.length; i++) {
        openFilterBtns[i].addEventListener('click', openFilterModal);
    }

    if (closeFilterBtn) {
        closeFilterBtn.addEventListener('click', closeFilterModal);
    }

    if (filterModal) {
        filterModal.addEventListener('click', function(e) {
            if (e.target === filterModal) {
                closeFilterModal();
            }
        });
    }

    if (resetFilterBtn && filterForm) {
        resetFilterBtn.addEventListener('click', function() {
            var checkboxes = filterForm.querySelectorAll('input[type="checkbox"]');
            for (var i = 0; i < checkboxes.length; i++) {
                checkboxes[i].checked = false;
            }
            
            var numberInputs = filterForm.querySelectorAll('input[type="number"]');
            for (var i = 0; i < numberInputs.length; i++) {
                numberInputs[i].value = '';
            }
            
            var keywordInput = document.getElementById('product-search-input');
            if (keywordInput) {
                keywordInput.value = '';
            }
            
            filterForm.submit();
        });
    }

    if (filterForm) {
        var urlParams = new URLSearchParams(window.location.search);
        
        var selectedCategories = urlParams.getAll('categories[]');
        if (selectedCategories.length > 0) {
            var categoryCheckboxes = filterForm.querySelectorAll('input[name="categories[]"]');
            for (var i = 0; i < categoryCheckboxes.length; i++) {
                for (var j = 0; j < selectedCategories.length; j++) {
                    if (categoryCheckboxes[i].value === selectedCategories[j]) {
                        categoryCheckboxes[i].checked = true;
                        break;
                    }
                }
            }
        }

        var minPrice = urlParams.get('min_price');
        if (minPrice) {
            var minPriceInput = filterForm.querySelector('input[name="min_price"]');
            if (minPriceInput) minPriceInput.value = minPrice;
        }

        var maxPrice = urlParams.get('max_price');
        if (maxPrice) {
            var maxPriceInput = filterForm.querySelector('input[name="max_price"]');
            if (maxPriceInput) maxPriceInput.value = maxPrice;
        }
    }

    document.body.addEventListener('click', function(e) {
        var wrapper = e.target.closest('.user-profile-wrapper');
        
        var allWrappers = document.querySelectorAll('.user-profile-wrapper.active');
        for (var i = 0; i < allWrappers.length; i++) {
            if (allWrappers[i] !== wrapper) {
                allWrappers[i].classList.remove('active');
                var dropdown = allWrappers[i].querySelector('.profile-dropdown');
                if (dropdown) {
                    dropdown.classList.remove('active');
                }
            }
        }

        if (wrapper && e.target.closest('.user-profile-button')) {
            wrapper.classList.toggle('active');
            var dropdown = wrapper.querySelector('.profile-dropdown');
            if (dropdown) {
                dropdown.classList.toggle('active');
            }
        }
    });

    window.updateCartBadge = function(count) {
        var badges = document.querySelectorAll('.cart-badge, .cart-badge-buyer, .cart-badge-guest, .cart-badge-mobile, .cart-badge-mobile-guest, .mobile-nav-badge');
        var validCount = Math.max(0, parseInt(count) || 0);
        
        for (var i = 0; i < badges.length; i++) {
            var badge = badges[i];
            badge.textContent = validCount > 99 ? '99+' : validCount;
            
            if (validCount > 0) {
                badge.classList.remove('hidden');
                badge.classList.add('show');
                badge.style.display = 'flex';
            } else {
                badge.classList.add('hidden');
                badge.classList.remove('show');
            }
        }
    };

    if (typeof initializeCartBadge === 'function') {
        initializeCartBadge();
    }

    setupMobileNavigation();

    <?php if (isset($_SESSION['user'])): ?>
    if (typeof window.initializePushNotifications === 'function') {
        window.initializePushNotifications();
    }
    <?php endif; ?>
});
</script>