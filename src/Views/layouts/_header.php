<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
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
                    <span>Rp 5.000.000</span>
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
                <form class="search-bar" action="/search" method="GET">
                    <svg class="search-icon" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                    <input type="text" name="q" placeholder="Cari di Nimonspedia">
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

                <div class="balance-display-buyer">
                    <span>Balance:</span>
                    <span>Rp 5.000.000</span>
                </div>
                <a href="/cart" class="cart-icon" aria-label="Lihat keranjang belanja">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
                </a>
                <div class="separator"></div>
                <a href="/profile" class="user-profile">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-circle-user-round-icon lucide-circle-user-round"><path d="M18 20a6 6 0 0 0-12 0"/><circle cx="12" cy="10" r="4"/><circle cx="12" cy="12" r="10"/></svg>
                    <span class="user-name"><?= htmlspecialchars($_SESSION['user']['name']) ?></span>
                </a>
            </header>
            
        <?php endif; ?>
    <?php else: // Jika tidak ada sesi (guest) ?>

        <header class="main-header">
            <a href="/" class="logo">nimonspedia</a>
            <form class="search-bar" action="/search" method="GET">
                <svg class="search-icon" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                <input type="text" name="q" placeholder="Cari di Nimonspedia">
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
    
    <main class="main-content">