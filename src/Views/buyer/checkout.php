<?php require_once __DIR__ . "/../layouts/_header.php"; ?>
<?php require_once __DIR__ . "/../components/loading.php"; ?>


<div class="component-container">
    <div class="checkout-content">
        <div class="component-header">
            <h1 class="component-title">Checkout</h1>
        </div>

        <div class="checkout-main">
            <!-- Order Summary Section -->
            <div class="component-section" id="order-items-container">
                <div class="loading-skeleton"></div>
            </div>

            <!-- Shipping Address Section -->
            <div class="store-section" id="shipping-address-section">
                <div class="store-header">
                    <div class="store-info">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                            <circle cx="12" cy="10" r="3"/>
                        </svg>
                        <div>
                            <span class="store-name">Alamat Pengiriman</span>
                            <div class="store-owner">Masukkan alamat pengiriman yang lengkap</div>
                        </div>
                    </div>
                </div>

                <div class="cart-items">
                    <form id="shipping-form" class="checkout-form" method="post" action="">
                        <div class="form-group">
                            <label for="fullName" class="form-label">Nama Lengkap</label>
                            <input type="text" id="fullName" name="full_name" class="form-input" required>
                        </div>
                        <div class="form-group">
                            <label for="address" class="form-label">Alamat Lengkap</label>
                            <textarea id="address" name="shipping_address" rows="3" class="form-textarea" required></textarea>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="checkout-summary">
            <div class="component-summary-card">
                <h3>Ringkasan Pembayaran</h3>

                <!-- Daftar Produk Section -->
                <div class="payment-products-section">
                    <h4 class="section-title">Daftar Produk</h4>
                    <div id="payment-products-container">
                        <div class="loading-skeleton">Memuat produk...</div>
                    </div>
                </div>

                <div class="divider"></div>

                <!-- Payment Details Section -->
                <div class="summary-details">
                    <div class="summary-row">
                        <span>Saldo Anda</span>
                        <span id="current-balance">Memuat...</span>
                    </div>
                    <div class="summary-row">
                        <span>Total Belanja</span>
                        <span id="grand-total">Memuat...</span>
                    </div>
                    <div class="divider"></div>
                    <div class="summary-row total-row">
                        <span>Sisa Saldo</span>
                        <span id="remaining-balance" class="grand-total-amount">Memuat...</span>
                    </div>
                </div>
                <div id="checkout-error" class="form-error hidden"></div>
                <div id="balance-warning" class="balance-warning hidden">
                    <p> Saldo Anda tidak mencukupi untuk menyelesaikan pembayaran ini.</p>
                    <button type="button" id="checkout-open-topup-modal" class="component-button">Top-up Saldo</button>
                </div>
                <div class="checkout-buttons">
                    <a href="/cart" class="btn btn-secondary">Kembali</a>
                    <form id="checkout-form" method="post" action="">
                        <input type="hidden" id="csrf-token" name="csrf_token" value="">
                        <button type="submit" id="checkout-button" class="btn btn-primary" disabled>
                            <span class="btn-text">Bayar Sekarang</span>
                            <div class="spinner"></div>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Loading State -->
<div id="loadingState" class="loading-skeleton hidden">
    <div class="loading-spinner"></div>
    <p>Memuat data checkout...</p>
</div>

<!-- Error State -->
<div id="errorState" class="form-error hidden">
    <div class="error-icon"></div>
    <h2>Gagal Memuat Data</h2>
    <p id="errorMessage">Terjadi kesalahan saat memuat data checkout.</p>
    <button class="btn-primary" onclick="location.reload()">Coba Lagi</button>
</div>

<!-- Empty State -->
<div id="emptyState" class="empty-cart hidden">
    <div class="empty-cart-icon">
        <svg width="120" height="120" viewBox="0 0 24 24" fill="none" stroke="var(--color-primary)" stroke-width="1.5">
            <path d="M9 2L3 7v13a2 2 0 002 2h14a2 2 0 002-2V7l-6-5z"/>
            <line x1="3" y1="7" x2="21" y2="7"/>
            <path d="M12 22V12"/>
            <path d="M9 12h6"/>
        </svg>
    </div>
    <h2>Keranjang Belanja Kosong</h2>
    <p>Yuk, mulai belanja dan temukan produk menarik!</p>
    <a href="/products" class="btn-primary">Mulai Belanja</a>
</div>

<!-- Modals -->
<div id="checkout-confirmation-modal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Konfirmasi Checkout</h3>
            <button class="modal-close" onclick="if(window.checkoutManager) window.checkoutManager.closeModal('checkout-confirmation-modal')">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="18" y1="6" x2="6" y2="18"/>
                    <line x1="6" y1="6" x2="18" y2="18"/>
                </svg>
            </button>
        </div>
        <div class="modal-body">
            <h4 class="confirmation-section-title">Ringkasan Pesanan</h4>
            <div id="confirmation-order-details" class="confirmation-section">
                <!-- Order details will be populated by JavaScript -->
            </div>

            <h4 class="confirmation-section-title">Alamat Pengiriman</h4>
            <div id="confirmation-shipping-address" class="confirmation-section">
                <!-- Shipping address will be populated by JavaScript -->
            </div>

            <h4 class="confirmation-section-title">Detail Pembayaran</h4>
            <div class="payment-summary">
                <div class="payment-row">
                    <span class="payment-label">Total Belanja:</span>
                    <span id="confirmation-total" class="payment-value">Rp 0</span>
                </div>
                <div class="payment-row">
                    <span class="payment-label">Balance Saat Ini:</span>
                    <span id="confirmation-balance" class="payment-value">Rp 0</span>
                </div>
                <div class="payment-row payment-row-total">
                    <span class="payment-label payment-label-total">Sisa Balance:</span>
                    <span id="confirmation-remaining" class="payment-value payment-value-positive">Rp 0</span>
                </div>
            </div>

            <div class="warning-box">
                <p class="warning-title"> Perhatian:</p>
                <ul class="warning-list">
                    <li>Balance Anda akan langsung <strong>ditahan (hold)</strong></li>
                    <li>Stok produk akan <strong>berkurang</strong> secara otomatis</li>
                    <li>Pesanan akan terpisah per toko</li>
                    <li>Menunggu konfirmasi dari seller</li>
                </ul>
            </div>
        </div>
        <div class="modal-footer">
            <button id="cancel-checkout-btn" class="btn btn-outline">Batal</button>
            <button id="confirm-checkout-btn" class="btn btn-primary">
                <span class="btn-text">Ya, Lanjutkan Pembayaran</span>
                <div class="spinner"></div>
            </button>
        </div>
    </div>
</div>



<div id="success-modal" class="modal">
    <div class="modal-content modal-content-centered">
        <div class="success-icon">
            ✓
        </div>
        <h3 class="modal-title">Checkout Berhasil!</h3>
        <p class="modal-description">Pesanan Anda telah berhasil dibuat.</p>
        <div id="orderSummarySuccess" class="order-summary"></div>
        <div class="modal-footer">
            <button id="view-orders-btn" class="btn btn-primary">Lihat Pesanan Sekarang</button>
        </div>
    </div>
</div>

<?php require_once __DIR__ . "/../layouts/_footer.php"; ?>
