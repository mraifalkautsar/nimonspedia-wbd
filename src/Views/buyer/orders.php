<?php include_once __DIR__ . "/../layouts/_header.php"; ?>
<?php if (
    !isset($_SESSION["user"]) ||
    strtoupper($_SESSION["user"]["role"]) !== "BUYER"
) {
    header("Location: /login");
    exit();
} ?>
<body>


    <div class="component-container">
        <div class="component-header">
            <h1 class="component-title">Riwayat Pesanan</h1>
            <span class="cart-count" id="totalOrdersCount">0 pesanan</span>
        </div>

        <div class="component-section">
            <div class="section-header">
                <div class="store-info">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M3 3h18v18H3zM12 8v8m-4-4h8"/>
                    </svg>
                    <div>
                        <span class="store-name">Filter Pesanan</span>
                        <div class="store-owner">Temukan pesanan yang Anda cari</div>
                    </div>
                </div>
            </div>

            <div class="cart-items">
                <div class="filter-tabs">
                    <button class="filter-tab active" data-status="all">
                        Semua Pesanan
                        <span class="filter-count" id="count-all">0</span>
                    </button>
                    <button class="filter-tab" data-status="waiting_approval">
                        Menunggu Konfirmasi
                        <span class="filter-count" id="count-waiting_approval">0</span>
                    </button>
                    <button class="filter-tab" data-status="approved">
                        Diproses
                        <span class="filter-count" id="count-approved">0</span>
                    </button>
                    <button class="filter-tab" data-status="on_delivery">
                        Dalam Pengiriman
                        <span class="filter-count" id="count-on_delivery">0</span>
                    </button>
                    <button class="filter-tab" data-status="received">
                        Selesai
                        <span class="filter-count" id="count-received">0</span>
                    </button>
                    <button class="filter-tab" data-status="rejected">
                        Ditolak
                        <span class="filter-count" id="count-rejected">0</span>
                    </button>
                </div>

            </div>
        </div>

        <div class="cart-items-section" id="ordersList">
            <div id="loadingState" class="loading-skeleton">
                <div class="loading-spinner"></div>
                <p>Memuat data pesanan...</p>
            </div>

            <div id="emptyState" class="component-card" style="text-align: center; padding: var(--space-2xl) var(--space-xl); display: none;">
                <div class="empty-cart-icon">
                    <svg width="120" height="120" viewBox="0 0 24 24" fill="none" stroke="var(--color-primary)" stroke-width="1.5">
                        <path d="M9 2L3 7v13a2 2 0 002 2h14a2 2 0 002-2V7l-6-5z"/>
                        <line x1="3" y1="7" x2="21" y2="7"/>
                        <path d="M12 22V12"/>
                        <path d="M9 12h6"/>
                    </svg>
                </div>
                <h2>Belum Ada Pesanan</h2>
                <p>Anda belum memiliki pesanan. Mulai berbelanja sekarang!</p>
                <a href="/products" class="component-button primary">Mulai Belanja</a>
            </div>

            <div id="errorState" class="component-card" style="text-align: center; padding: var(--space-2xl) var(--space-xl); display: none;">

                <h2>Gagal Memuat Data</h2>
                <p id="errorMessage">Terjadi kesalahan saat memuat data pesanan.</p>
                <button class="component-button primary" onclick="loadOrdersData()">Coba Lagi</button>
            </div>

        </div>

        <div id="pagination" class="pagination-container" style="display: none;">
            <button class="component-button" id="prevBtn" disabled>
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <polyline points="15 18 9 12 15 6"/>
                </svg>
                Sebelumnya
            </button>
            <span class="page-info">Halaman <span id="currentPage">1</span> dari <span id="totalPages">1</span></span>
            <button class="component-button" id="nextBtn" disabled>
                Selanjutnya
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <polyline points="9 18 15 12 9 6"/>
                </svg>
            </button>
        </div>
    </div>

    <div id="orderDetailModal" class="modal">
        <div class="modal-content modal-large">
            <div class="modal-header">
                <h3>Detail Pesanan</h3>
                <button class="modal-close" onclick="closeModal('orderDetailModal')">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="18" y1="6" x2="6" y2="18"/>
                        <line x1="6" y1="6" x2="18" y2="18"/>
                    </svg>
                </button>
            </div>
            <div class="modal-body">
                <div id="orderDetailContent">
                </div>
            </div>
        </div>
    </div>

    <div id="confirmModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Konfirmasi Penerimaan</h3>
                <button class="modal-close" onclick="closeModal('confirmModal')">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="18" y1="6" x2="6" y2="18"/>
                        <line x1="6" y1="6" x2="18" y2="18"/>
                    </svg>
                </button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin telah menerima pesanan ini?</p>
                <p class="text-muted">Tindakan ini tidak dapat dibatalkan.</p>
            </div>
            <div class="modal-footer">
                <button class="component-button" onclick="closeModal('confirmModal')">Batal</button>
                <button class="component-button primary" id="confirmReceivedBtn">
                    <span id="confirmSpinner" class="spinner" style="display: none;"></span>
                    Ya, Saya Menerima
                </button>
            </div>
        </div>
    </div>

    <?php require_once __DIR__ . "/../layouts/_footer.php"; ?>
    <div id="notification" class="notification"></div>
    <script src="/assets/js/utils.js"></script>
    <script src="/assets/js/orders.js"></script>
</body>
