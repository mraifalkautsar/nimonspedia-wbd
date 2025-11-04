<?php require_once __DIR__ . "/../layouts/_header.php"; ?>
<?php require_once __DIR__ . "/../components/loading.php"; ?>

<div class="component-container">
    <?php if ($isEmpty): ?>
        <div class="component-card" style="text-align: center; padding: var(--space-2xl) var(--space-xl);">
            <div class="empty-cart-icon">
                <svg width="120" height="120" viewBox="0 0 24 24" fill="none" stroke="var(--brand-color-darker)" stroke-width="1.5">
                    <path d="M9 2L3 7v13a2 2 0 002 2h14a2 2 0 002-2V7l-6-5z"/>
                    <line x1="3" y1="7" x2="21" y2="7"/>
                    <path d="M12 22V12"/>
                    <path d="M9 12h6"/>
                </svg>
            </div>
            <h2>Keranjang Belanja Kosong</h2>
            <p>Yuk, mulai belanja dan temukan produk menarik!</p>
            <a href="/products" class="component-button primary">Mulai Belanja</a>
        </div>
    <?php else: ?>
        <div class="cart-content">
            <div class="component-header">
                <h1 class="component-title">Keranjang Belanja</h1>
                <span class="cart-count"><?php echo $cartCount; ?> item</span>
            </div>

            <div class="cart-main">
                <div class="cart-items-section">
                    <?php foreach ($cartItems as $store): ?>
                        <div class="store-section" data-store-id="<?php echo $store[
                            "store_id"
                        ]; ?>">
                            <div class="store-header">
                                <div class="store-info">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/>
                                        <polyline points="9 22 9 12 15 12 15 22"/>
                                    </svg>
                                    <div>
                                        <span class="store-name"><?php echo htmlspecialchars(
                                            $store["store_name"],
                                        ); ?></span>
                                        <div class="store-owner">oleh <?php echo htmlspecialchars(
                                            $store["seller_name"],
                                        ); ?></div>
                                    </div>
                                </div>
                            </div>

                                <div class="cart-items">
                                    <?php foreach ($store["items"] as $item): ?>
                                        <div class="component-item" data-cart-item-id="<?php echo $item[
                                            "cart_item_id"
                                        ]; ?>">
                                              <div class="component-item-image">
                                                <a href="/product/<?php echo $item[
                                                    "product_id"
                                                ]; ?>">
                                                    <img src="<?php echo htmlspecialchars(
                                                        $item["main_image_path"] ? str_replace(
                                                            "public/",
                                                            "/",
                                                            $item["main_image_path"]
                                                        ) : "/assets/images/placeholder-product.jpg",
                                                    ); ?>"
                                                         alt="<?php echo htmlspecialchars(
                                                             $item["product_name"],
                                                         ); ?>">
                                                </a>
                                            </div>

                                              <div class="component-item-content">
                                                    <div class="item-header">
                                                    <div class="component-item-name">
                                                        <a href="/product/<?php echo $item[
                                                            "product_id"
                                                        ]; ?>">
                                                            <?php echo htmlspecialchars(
                                                                $item[
                                                                    "product_name"
                                                                ],
                                                            ); ?>
                                                        </a>
                                                    </div>
                                                    <div class="subtotal-info">
                                                        <span class="subtotal-label">Subtotal</span>
                                                        <span class="subtotal-value">Rp <?php echo number_format(
                                                            $item["subtotal"],
                                                            0,
                                                            ",",
                                                            ".",
                                                        ); ?></span>
                                                    </div>
                                                </div>

                                                      <div class="item-controls">
                                                    <button class="delete-button" onclick="confirmDelete(<?php echo $item[
                                                        "cart_item_id"
                                                    ]; ?>)" data-action="delete">
                                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#374151" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                                            <polyline points="3 6 5 6 21 6"/>
                                                            <path d="M19 6v14a2 2 0 01-2 2H7a2 2 0 01-2-2V6m3 0V4a2 2 0 012-2h4a2 2 0 012 2v2"/>
                                                        </svg>
                                                        <div class="loading-spinner" style="display: none;">
                                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                                <circle cx="12" cy="12" r="10" fill="none" stroke="currentColor" stroke-dasharray="31.416" stroke-dashoffset="31.416"/>
                                                                <animateTransform attributeName="transform" attributeType="XML" type="rotate" from="0 12 12" to="360 12 12" dur="0.8s" repeatCount="indefinite"/>
                                                            </svg>
                                                        </div>
                                                    </button>
                                                    <div class="quantity-controls">
                                                        <button type="button" class="quantity-control minus" onclick="decreaseQuantity(<?php echo $item[
                                                            "cart_item_id"
                                                        ]; ?>)" data-action="decrease">
                                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#374151" stroke-width="3" stroke-linecap="round">
                                                                <line x1="5" y1="12" x2="19" y2="12"/>
                                                            </svg>
                                                            <div class="loading-spinner" style="display: none;">
                                                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                                    <circle cx="12" cy="12" r="10" fill="none" stroke="currentColor" stroke-dasharray="31.416" stroke-dashoffset="31.416"/>
                                                                    <animateTransform attributeName="transform" attributeType="XML" type="rotate" from="0 12 12" to="360 12 12" dur="0.8s" repeatCount="indefinite"/>
                                                                </svg>
                                                            </div>
                                                        </button>
                                                        <span class="quantity-value"><?php echo $item[
                                                            "quantity"
                                                        ]; ?></span>
                                                        <button type="button" class="quantity-control plus" onclick="increaseQuantity(<?php echo $item[
                                                            "cart_item_id"
                                                        ]; ?>)" data-action="increase">
                                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#374151" stroke-width="3" stroke-linecap="round">
                                                                <line x1="12" y1="5" x2="12" y2="19"/>
                                                                <line x1="5" y1="12" x2="19" y2="12"/>
                                                            </svg>
                                                            <div class="loading-spinner" style="display: none;">
                                                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                                    <circle cx="12" cy="12" r="10" fill="none" stroke="currentColor" stroke-dasharray="31.416" stroke-dashoffset="31.416"/>
                                                                    <animateTransform attributeName="transform" attributeType="XML" type="rotate" from="0 12 12" to="360 12 12" dur="0.8s" repeatCount="indefinite"/>
                                                                </svg>
                                                            </div>
                                                        </button>
                                                    </div>
                                                    <span class="stock-info">Stok: <?php echo $item[
                                                        "stock"
                                                    ]; ?></span>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>

                                <div class="store-summary">
                                    <div class="summary-row">
                                        <span>Subtotal <?php echo htmlspecialchars(
                                            $store["store_name"],
                                        ); ?></span>
                                        <span class="store-subtotal-amount">Rp <?php echo number_format(
                                            $store["subtotal"],
                                            0,
                                            ",",
                                            ".",
                                        ); ?></span>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                </div>
            </div>

            <div class="cart-summary">
                <div class="component-summary-card">
                    <h3>Ringkasan Belanja</h3>

                    <div class="summary-details">
                        <div class="summary-row">
                            <span id="total-products-label">Total (<?php
                            $totalProducts = 0;
                            foreach ($cartItems as $store) {
                                foreach ($store["items"] as $item) {
                                    $totalProducts += $item["quantity"];
                                }
                            }
                            echo $totalProducts;
                            ?> produk)</span>
                            <span></span>
                        </div>

                        <?php foreach ($cartItems as $store): ?>
                            <div class="summary-row subtotal-row">
                                <span><?php echo htmlspecialchars(
                                    $store["store_name"],
                                ); ?></span>
                                <span class="store-subtotal-amount" data-store-name="<?php echo htmlspecialchars($store["store_name"]); ?>">Rp <?php echo number_format(
                                    $store["subtotal"],
                                    0,
                                    ",",
                                    ".",
                                ); ?></span>
                            </div>
                        <?php endforeach; ?>

                        <div class="divider"></div>

                        <div class="summary-row total-row">
                            <span>Total</span>
                            <span class="grand-total-amount">Rp <?php echo number_format(
                                $grandTotal,
                                0,
                                ",",
                                ".",
                            ); ?></span>
                        </div>
                    </div>
                    <div class="flex flex-col gap-3">
                        <a href="/checkout" class="component-button primary btn-block btn-checkout">
                            Checkout
                        </a>
                        <p class="checkout-note text-center text-muted">Checkout akan membuat order terpisah untuk setiap toko</p>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- Delete Confirmation Modal -->
<div id="deleteModal" class="modal">
    <div class="modal-content">
        <h3>Hapus Item</h3>
        <p>Apakah Anda yakin ingin menghapus item ini dari keranjang?</p>
        <div class="modal-actions">
            <button class="btn btn-secondary" onclick="closeDeleteModal()">Batal</button>
            <button class="btn btn-danger" id="confirmDeleteBtn">Hapus</button>
        </div>
    </div>
</div>

<!-- Notification Toast -->
<div id="notification" class="notification"></div>


<?php require_once __DIR__ . "/../layouts/_footer.php"; ?>
