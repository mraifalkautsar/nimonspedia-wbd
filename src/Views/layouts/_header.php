<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$balance = 0;
if (isset($_SESSION['user'])) {
    $pdo = \Core\Database::getInstance();
    if (strtoupper($_SESSION['user']['role']) === 'SELLER') {
        if (isset($_SESSION['store_id'])) {
            $stmt = $pdo->prepare("SELECT balance FROM stores WHERE store_id = ?");
            $stmt->execute([$_SESSION['store_id']]);
            $balance = $stmt->fetchColumn();
        }
    } else { // BUYER
        $stmt = $pdo->prepare("SELECT balance FROM users WHERE user_id = ?");
        $stmt->execute([$_SESSION['user']['user_id']]);
        $balance = $stmt->fetchColumn();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nimonspedia</title>
    <link rel="stylesheet" href="/assets/css/style.css">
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
                <a href="/profile" class="user-profile">
                    <img src="https://placehold.co/26x26" alt="Foto Profil">
                    <span class="user-name"><?= htmlspecialchars($_SESSION['user']['name']) ?></span>
                </a>
            </header>

        <?php else: // BUYER ?>

            <header class="main-header">
                <a href="/" class="logo">nimonspedia</a>
                <form class="search-bar" action="/" method="GET">
                    <svg class="search-icon" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                    <input type="text" name="keyword" id="product-search-input" placeholder="Cari di Nimonspedia" value="<?php echo isset($_GET['keyword']) ? htmlspecialchars($_GET['keyword']) : ''; ?>">
                </form>

                <div class="filter-dropdown">
                    <button type="button" class="filter-button">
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
                <button type="button" class="filter-button">
                    <span>Pilih Filter</span>
                    <!-- SVG IKON FILTER BARU -->
                    <svg class="filter-icon" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M10 20a1 1 0 0 0 .553.895l2 1A1 1 0 0 0 14 21v-7a2 2 0 0 1 .517-1.341L21.74 4.67A1 1 0 0 0 21 3H3a1 1 0 0 0-.742 1.67l7.225 7.989A2 2 0 0 1 10 14z"/>
                    </svg>
                </button>
            </div>

            <a href="/cart" class="cart-icon" aria-label="Lihat keranjang belanja">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
            </a>
            <div class="separator"></div>
            <div class="auth-buttons">
                <a href="/login" class="btn btn-outline">Masuk</a>
                <a href="/register" class="btn btn-primary">Daftar</a>
            </div>
        </header>

    <?php endif; ?>

    <div class="modal" id="topup-modal"> 
        <div class="modal-content topup-modal-content">
            <h3 class="text-center">Top-Up Balance</h3>
            
            <form action="/balance/topup" method="POST" id="topup-form">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf'] ?? '') ?>">
                
                <div class="form-group">
                    <label for="topup_amount" class="form-label topup-label">Jumlah</label>
                    <input type="number" id="topup_amount" name="amount" class="form-input topup-input" 
                           placeholder="Minimal 10000 tanpa menggunakan titik"
                           min="10000"
                           step="1000"
                           required>
                </div>

                <div class="modal-actions topup-actions">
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

    <main class="main-content">

    <?php if (isset($_SESSION['flash'])): ?>
        <div class="flash-popup <?= htmlspecialchars($_SESSION['flash']['type'] ?? 'info') ?>" id="flash-popup">
            <span class="flash-message"><?= htmlspecialchars($_SESSION['flash']['message']) ?></span>
            <button class="flash-close-btn" id="flash-close-btn">&times;</button>
        </div>
        <?php unset($_SESSION['flash']); ?>
    <?php endif; ?>

    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const modal = document.getElementById('topup-modal');
            const openBtn = document.getElementById('open-topup-modal');
            const closeBtn = document.getElementById('close-topup-modal');

            if (modal && openBtn && closeBtn) {
                openBtn.addEventListener('click', () => {
                    modal.classList.add('show');
                });
                closeBtn.addEventListener('click', () => {
                    modal.classList.remove('show');
                });

                modal.addEventListener('click', (e) => {
                    if (e.target === modal) {
                        modal.classList.remove('show');
                    }
                });
            }
        });
    </script>