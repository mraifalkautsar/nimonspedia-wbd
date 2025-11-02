<?php require_once __DIR__ . "/../layouts/_header.php"; ?>

<link rel="stylesheet" href="/assets/css/ecommerce.css">
<link rel="stylesheet" href="/assets/css/checkout.css">

<div class="component-container">
    <div class="checkout-content">
        <div class="component-header">
            <h1 class="component-title large">Checkout</h1>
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
                <div id="checkout-error" class="form-error" style="display: none;"></div>
                <div id="balance-warning" class="balance-warning" style="display: none;">
                    <p>⚠️ Saldo Anda tidak mencukupi untuk menyelesaikan pembayaran ini.</p>
                    <button type="button" id="topup-btn" class="component-button">Top-up Saldo</button>
                </div>
                <div class="checkout-buttons">
                    <a href="/cart" class="component-button">← Kembali</a>
                    <form id="checkout-form" method="post" action="">
                        <input type="hidden" id="csrf-token" name="csrf_token" value="">
                        <button type="submit" id="checkout-button" class="component-button primary" disabled>
                            <span class="btn-text">Bayar Sekarang</span>
                            <div class="spinner" style="display: none;"></div>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Loading State -->
<div id="loadingState" class="loading-skeleton" style="display: none;">
    <div class="loading-spinner"></div>
    <p>Memuat data checkout...</p>
</div>

<!-- Error State -->
<div id="errorState" class="form-error" style="display: none;">
    <div class="error-icon">⚠️</div>
    <h2>Gagal Memuat Data</h2>
    <p id="errorMessage">Terjadi kesalahan saat memuat data checkout.</p>
    <button class="btn-primary" onclick="location.reload()">Coba Lagi</button>
</div>

<!-- Empty State -->
<div id="emptyState" class="empty-cart" style="display: none;">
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
<div id="confirmation-modal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Konfirmasi Checkout</h3>
            <button class="modal-close" onclick="if(window.checkoutManager) window.checkoutManager.closeModal('confirmation-modal')">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="18" y1="6" x2="6" y2="18"/>
                    <line x1="6" y1="6" x2="18" y2="18"/>
                </svg>
            </button>
        </div>
        <div class="modal-body">
            <h4 style="margin: 0 0 16px 0; color: #1f2937; font-size: 16px; font-weight: 600;">Ringkasan Pesanan</h4>
            <div id="confirmation-order-details" style="margin-bottom: 20px;">
                <!-- Order details will be populated by JavaScript -->
            </div>

            <h4 style="margin: 0 0 12px 0; color: #1f2937; font-size: 16px; font-weight: 600;">Alamat Pengiriman</h4>
            <div id="confirmation-shipping-address" style="margin-bottom: 20px;">
                <!-- Shipping address will be populated by JavaScript -->
            </div>

            <h4 style="margin: 0 0 12px 0; color: #1f2937; font-size: 16px; font-weight: 600;">Detail Pembayaran</h4>
            <div style="background: #f9fafb; padding: 16px; border-radius: 8px; margin-bottom: 20px;">
                <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                    <span style="color: #6b7280;">Total Belanja:</span>
                    <span id="confirmation-total" style="font-weight: 600;">Rp 0</span>
                </div>
                <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                    <span style="color: #6b7280;">Balance Saat Ini:</span>
                    <span id="confirmation-balance" style="font-weight: 600;">Rp 0</span>
                </div>
                <div style="display: flex; justify-content: space-between; padding-top: 8px; border-top: 1px solid #e5e7eb;">
                    <span style="font-weight: 600; color: #1f2937;">Sisa Balance:</span>
                    <span id="confirmation-remaining" style="font-weight: 600; color: #059669;">Rp 0</span>
                </div>
            </div>

            <div style="background: #fef3c7; border: 1px solid #fbbf24; border-radius: 8px; padding: 16px;">
                <p style="margin: 0 0 8px 0; color: #92400e; font-weight: 600;">⚠️ Perhatian:</p>
                <ul style="margin: 0; padding-left: 20px; color: #92400e; font-size: 14px;">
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
                <div class="spinner" style="display: none;"></div>
            </button>
        </div>
    </div>
</div>

<div id="topup-modal" class="modal">
     <div class="modal-content">
        <h3>Top-up Saldo</h3>
        <p>Fitur top-up akan segera hadir!</p>
        <div class="modal-actions">
            <button id="close-topup-modal" class="btn btn-secondary">Tutup</button>
        </div>
    </div>
</div>

<div id="success-modal" class="modal">
    <div class="modal-content" style="text-align: center;">
        <div style="width: 64px; height: 64px; background: #10b981; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 32px; margin: 0 auto 20px auto;">
            ✓
        </div>
        <h3 style="margin: 0 0 16px 0; color: #1f2937; font-size: 20px; font-weight: 600;">Checkout Berhasil!</h3>
        <p style="margin: 0 0 20px 0; color: #6b7280; line-height: 1.6;">Pesanan Anda telah berhasil dibuat.</p>
        <div id="orderSummarySuccess" style="margin-bottom: 20px;"></div>
        <div class="modal-footer" style="justify-content: center;">
            <button id="view-orders-btn" class="btn btn-primary">Lihat Pesanan Sekarang</button>
        </div>
    </div>
</div>

<?php require_once __DIR__ . "/../layouts/_footer.php"; ?>
