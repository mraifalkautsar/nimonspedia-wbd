<?php require_once __DIR__ . "/../layouts/_header.php"; ?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="stylesheet" href="/assets/css/product-detail.css">
    <style>
        .buyer-product-page {
            background: var(--bg-secondary);
            min-height: 100vh;
            padding-bottom: 60px;
        }
        .review-section-wrapper {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        .review-card {
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            border: 1px solid var(--border-light, #e5e7eb);
        }
        .feature-disabled-alert {
            background-color: #FEF3C7;
            border: 1px solid #FCD34D;
            border-radius: 6px;
            padding: 10px 12px;
            display: flex;
            align-items: center;
            gap: 8px;
            color: #92400E;
            font-size: 0.875rem;
        }
        .feature-disabled-alert svg {
            flex-shrink: 0;
        }
    </style>
</head>

<body class="body">
<div class="buyer-product-page">

  <div class="product-detail" style="min-height: auto; align-items: flex-start; padding-bottom: 30px;">

      <div class="product-image">
        <?php if (!empty($product->main_image_path)): ?>
          <img src="<?php echo str_replace(
              "public/",
              "/",
              htmlspecialchars($product->main_image_path),
          ); ?>"
               alt="<?php echo htmlspecialchars($product->product_name); ?>">
        <?php else: ?>
          <img src="/assets/images/no-image.png" alt="No image available">
        <?php endif; ?>
      </div>

      <div class="product-info">
        <h1 class="product-title">
          <?php echo htmlspecialchars(
              $product->product_name ?? "Nama produk tidak tersedia",
          ); ?>
        </h1>

        <div class="product-price">
          Rp<?php echo number_format($product->price ?? 0, 0, ",", "."); ?>
        </div>

        <div class="product-category">
          Kategori:
          <?php if (
              !empty($product->category_name) &&
              $product->category_name !== "Tidak ada kategori"
          ): ?>
            <?php
            $categoryId = null;
            if (!empty($product->category_name)) {
                $pdo = \Core\Database::getInstance();
                $stmt = $pdo->prepare(
                    "SELECT category_id FROM categories WHERE name = ?",
                );
                $stmt->execute([$product->category_name]);
                $category = $stmt->fetch();
                if ($category) {
                    $categoryId = $category["category_id"];
                }
            }
            ?>
            <a href="/search?categories[]=<?php echo htmlspecialchars(
                $categoryId ?? "",
            ); ?>"
               class="category-link"
               title="Lihat produk lain dalam kategori <?php echo htmlspecialchars(
                   $product->category_name,
               ); ?>">
              <?php echo htmlspecialchars($product->category_name); ?>
            </a>
          <?php else: ?>
            <span class="category-text">Tidak ada kategori</span>
          <?php endif; ?>
        </div>

        <div class="product-description">
          <?php echo nl2br(
              htmlspecialchars(
                  $product->description ??
                      "Tidak ada deskripsi untuk produk ini.",
              ),
          ); ?>
        </div>

        <?php if (is_object($store) && isset($store->store_id)): ?>
          <div class="store-info">
            <a href="/store/<?php echo htmlspecialchars($store->store_id); ?>">
              <?php if (!empty($store->store_logo_path)): ?>
                <span class="store-logo-product-detail">
                  <img src="<?php echo str_replace(
                      "public/",
                      "/",
                      htmlspecialchars($store->store_logo_path),
                  ); ?>"
                       alt="<?php echo htmlspecialchars(
                           $store->store_name,
                       ); ?> Logo">
                </span>
              <?php else: ?>
                <span class="store-logo-placeholder"></span>
              <?php endif; ?>
              <?php echo htmlspecialchars(
                  isset($store->store_name)
                      ? $store->store_name
                      : "Toko Tidak Diketahui",
              ); ?>
            </a>
            <?php if (!($chatEnabled ?? true)): ?>
              <div class="feature-disabled-alert" style="margin-top: 10px;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#D97706" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                <small><?php echo htmlspecialchars(
                    $chatDisabledReason ??
                        "Chat saat ini tidak tersedia",
                ); ?></small>
              </div>
              <button type="button" style="display: inline-flex; align-items: center; gap: 6px; background-color: #9ca3af; color: white; border: none; padding: 6px 12px; border-radius: 6px; cursor: not-allowed; font-size: 0.9em; width: 100%; justify-content: center; margin-top: 10px;" disabled>
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>
                  Chat Penjual (Tidak Tersedia)
              </button>
            <?php else: ?>
            <a href="/app/chat?store_id=<?php echo htmlspecialchars($store->store_id); ?>" style="display: inline-flex; align-items: center; gap: 6px; background-color: #3b82f6; color: white; border: none; padding: 6px 12px; border-radius: 6px; cursor: pointer; font-size: 0.9em; width: 100%; justify-content: center; text-decoration: none; margin-top: 10px;">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>
                Chat Penjual
            </a>
            <?php endif; ?>
          </div>
        <?php endif; ?>
      </div>

      <div class="quantity-card<?php if (($product->stock ?? 0) <= 0) {
          echo " disabled";
      } ?>">
        <div class="quantity-title">Atur jumlah</div>

        <form action="/cart/add" method="post" id="cart-form">
          <input type="hidden" name="product_id" value="<?php echo htmlspecialchars(
              $product->product_id ?? "",
          ); ?>">

          <div class="item-controls">
            <div class="quantity-controls">
              <button type="button" class="quantity-control minus" id="decrease">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#374151" stroke-width="3" stroke-linecap="round"><line x1="5" y1="12" x2="19" y2="12"/></svg>
              </button>
              <span class="quantity-value" id="quantity-value"><?php echo $product->stock >
              0
                  ? 1
                  : 0; ?></span>
              <button type="button" class="quantity-control plus" id="increase">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#374151" stroke-width="3" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
              </button>
            </div>
            <input type="hidden" name="quantity" id="quantity-input" value="<?php echo $product->stock >
            0
                ? 1
                : 0; ?>">
            <div class="product-stock">Stok: <?php echo htmlspecialchars(
                $product->stock ?? 0,
            ); ?></div>
          </div>

          <div class="subtotal">
            <div class="subtotal-label">Subtotal</div>
            <div class="subtotal-value" id="subtotal">
              Rp<?php echo number_format(
                  $product->stock > 0 ? $product->price ?? 0 : 0,
                  0,
                  ",",
                  ".",
              ); ?>
            </div>
          </div>

          <div class="action-buttons">
            <?php if (!($checkoutEnabled ?? true)): ?>
              <div class="feature-disabled-alert" style="margin-bottom: var(--space-md);">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#D97706" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                <small><?php echo htmlspecialchars(
                    $checkoutDisabledReason ??
                        "Add to cart saat ini tidak tersedia",
                ); ?></small>
              </div>
              <button type="button" class="btn-cart" disabled style="opacity: 0.5; cursor: not-allowed;">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
                Keranjang (Tidak Tersedia)
              </button>
            <?php else: ?>
              <button type="submit" class="btn-cart"<?php if (
                  ($product->stock ?? 0) <=
                  0
              ) {
                  echo " disabled";
              } ?>>
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-plus-icon lucide-plus"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
                Keranjang
              </button>
            <?php endif; ?>
          </div>
        </form>
      </div>

  </div> <div class="review-section-wrapper">
      <div class="review-card">
          <h2 style="font-size: 1.5rem; font-weight: bold; margin-bottom: 20px; padding-bottom: 10px; border-bottom: 1px solid #eee;">
              Ulasan Pembeli
          </h2>

          <div class="review-stats" style="display: flex; align-items: center; gap: 20px; margin-bottom: 30px;">
              <div class="rating-big" style="font-size: 3rem; font-weight: bold; color: #f59e0b;">
                  <?php echo number_format($product->average_rating ?? 0, 1); ?>
                  <span style="font-size: 1rem; color: #6b7280; font-weight: normal;">/ 5.0</span>
              </div>
              <div class="rating-info">
                  <div style="color: #f59e0b; font-size: 1.2rem;">
                      <?php
                      $rating = round($product->average_rating ?? 0);
                      echo str_repeat("★", $rating) .
                          str_repeat("☆", 5 - $rating);
                      ?>
                  </div>
                  <div style="color: #6b7280; font-size: 0.9rem;">
                      Dari <?php echo $product->review_count ?? 0; ?> ulasan
                  </div>
              </div>
          </div>

          <?php if (isset($canReview) && $canReview): ?>
          <div class="write-review-box" style="background: #f9fafb; padding: 20px; border-radius: 8px; margin-bottom: 30px; border: 1px dashed #d1d5db;">
              <h3 style="margin-top: 0; margin-bottom: 15px;">Tulis Ulasan Anda</h3>
              <form action="/review/submit" method="POST" enctype="multipart/form-data">
                  <input type="hidden" name="product_id" value="<?php echo htmlspecialchars(
                      $product->product_id,
                  ); ?>">
                  <input type="hidden" name="order_id" value="<?php echo htmlspecialchars(
                      $validOrderId ?? "",
                  ); ?>">

                  <div class="star-rating-input" style="display: flex; flex-direction: row-reverse; justify-content: flex-end; gap: 5px; margin-bottom: 15px;">
                      <style>
                          .star-rating-input input { display: none; }
                          .star-rating-input label { font-size: 2rem; color: #d1d5db; cursor: pointer; transition: color 0.2s; }
                          .star-rating-input label:hover, .star-rating-input label:hover ~ label, .star-rating-input input:checked ~ label { color: #f59e0b; }
                      </style>
                      <input type="radio" id="star5" name="rating" value="5" required><label for="star5" title="Sempurna">★</label>
                      <input type="radio" id="star4" name="rating" value="4"><label for="star4" title="Bagus">★</label>
                      <input type="radio" id="star3" name="rating" value="3"><label for="star3" title="Cukup">★</label>
                      <input type="radio" id="star2" name="rating" value="2"><label for="star2" title="Buruk">★</label>
                      <input type="radio" id="star1" name="rating" value="1"><label for="star1" title="Sangat Buruk">★</label>
                  </div>

                  <div style="margin-bottom: 15px;">
                      <textarea name="comment" rows="3" maxlength="500" placeholder="Bagaimana kualitas produk ini? (Maks 500 karakter)" style="width: 100%; padding: 10px; border: 1px solid #d1d5db; border-radius: 6px; font-family: inherit;"></textarea>
                  </div>

                  <div style="margin-bottom: 15px;">
                      <label style="display: block; margin-bottom: 5px; font-size: 0.9rem;">Upload Foto (Opsional, Max 3):</label>
                      <input type="file" name="images[]" multiple accept="image/*" style="font-size: 0.9rem;">
                  </div>

                  <button type="submit" style="background: #059669; color: white; border: none; padding: 8px 20px; border-radius: 6px; cursor: pointer;">Kirim Ulasan</button>
              </form>
          </div>
          <?php endif; ?>

          <div class="reviews-list" style="display: flex; flex-direction: column; gap: 20px;">
              <?php if (!empty($reviews)): ?>
                <?php foreach ($reviews as $rev): ?>
                <div class="review-item" style="border-bottom: 1px solid #f3f4f6; padding: 20px 0; opacity: <?= isset(
                    $rev["is_hidden"],
                ) && $rev["is_hidden"]
                    ? "0.5"
                    : "1" ?>;">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 5px;">
                        <div>
                            <strong style="font-size: 1rem;"><?= htmlspecialchars(
                                $rev["user_name"] ?? "Pengguna",
                            ) ?></strong>
                            <span style="font-size: 0.85rem; color: #9ca3af; margin-left: 10px;">
                                <?= date(
                                    "d M Y",
                                    strtotime($rev["created_at"]),
                                ) ?>
                            </span>
                            <?php if (
                                isset($rev["is_hidden"]) &&
                                $rev["is_hidden"]
                            ): ?>
                                <span style="background: #ef4444; color: white; padding: 2px 6px; font-size: 10px; border-radius: 4px; margin-left: 10px;">DISEMBUNYIKAN ADMIN</span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div style="color: #f59e0b; margin-bottom: 10px;">
                        <?= str_repeat("★", $rev["rating"]) .
                            str_repeat("☆", 5 - $rev["rating"]) ?>
                    </div>
                    <p style="color: #374151; margin: 0 0 10px 0; font-style: italic;">
                        "<?= nl2br(htmlspecialchars($rev["comment"])) ?>"
                    </p>

                    <?php if (!empty($rev["reply_text"])): ?>
                        <div style="background: #f0fdf4; border-left: 3px solid #059669; padding: 10px 15px; margin-top: 10px; border-radius: 0 4px 4px 0;">
                            <strong style="color: #059669; font-size: 0.9em;">Respon Penjual:</strong>
                            <p style="margin: 5px 0 0 0; font-size: 0.95em; color: #333;">
                                <?= nl2br(
                                    htmlspecialchars($rev["reply_text"]),
                                ) ?>
                            </p>
                        </div>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div style="text-align: center; padding: 40px; color: #6b7280; font-style: italic; background: #f9fafb; border-radius: 8px;">
                    Belum ada ulasan untuk produk ini.
                </div>
            <?php endif; ?>
          </div>
      </div>
  </div>

</div>
</body>

<script>
  const isLoggedIn = <?php echo isset($_SESSION["user"]) ? "true" : "false"; ?>;
  const checkoutEnabled = <?php echo $checkoutEnabled ?? true
      ? "true"
      : "false"; ?>;
  const cartForm = document.getElementById('cart-form');

  if(cartForm) {
      cartForm.addEventListener('submit', function(event) {
        event.preventDefault();
        if (!checkoutEnabled) {
          if (typeof showFlashPopup === 'function') showFlashPopup('<?php echo htmlspecialchars(
              $checkoutDisabledReason ?? "Add to cart saat ini tidak tersedia",
          ); ?>', 'warning');
          return;
        }
        if (!isLoggedIn) {
          showLoginPopup();
          return;
        }
        addToCart();
      });
  }

  function addToCart() {
    const productId = document.querySelector('input[name="product_id"]').value;
    const quantity = document.getElementById('quantity-input').value;
    const cartButton = document.querySelector('.btn-cart');
    const originalText = cartButton.innerHTML;
    cartButton.innerHTML = 'Menambahkan...';
    cartButton.disabled = true;

    const formData = new FormData();
    formData.append('product_id', productId);
    formData.append('quantity', quantity);

    const xhr = new XMLHttpRequest();
    xhr.open('POST', '/api/cart/add', true);
    xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');

    xhr.onload = function() {
      try {
        if (xhr.status >= 200 && xhr.status < 300) {
          const response = JSON.parse(xhr.responseText);
          if (response.success) {
            if (typeof showFlashPopup === 'function') showFlashPopup('Produk berhasil ditambahkan!', 'success');
            if (typeof updateCartBadge === 'function' && response.cart_count) updateCartBadge(response.cart_count);
            document.getElementById('quantity-input').value = 1;
            document.getElementById('quantity-value').textContent = 1;
          } else {
            if (typeof showFlashPopup === 'function') showFlashPopup(response.message || 'Gagal menambahkan', 'error');
          }
        }
      } catch (error) { console.error(error); }
      cartButton.innerHTML = originalText;
      cartButton.disabled = false;
    };
    xhr.send(formData);
  }

  function showLoginPopup() {
    const popup = document.createElement('div');
    popup.className = 'login-popup-overlay';
    popup.style.cssText = `position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); display: flex; align-items: center; justify-content: center; z-index: 1000;`;
    popup.innerHTML = `
      <div class="login-popup" style="background: white; padding: 32px; border-radius: 12px; text-align: center; max-width: 400px; width: 90%;">
        <h2 style="margin-bottom: 8px; color: #dc2626;">Masuk Diperlukan</h2>
        <p style="margin-bottom: 24px; color: #6b7280;">Anda harus masuk untuk melanjutkan.</p>
        <div style="display: flex; gap: 12px; justify-content: center;">
          <button class="btn-close-popup" style="padding: 8px 16px; background: #f3f4f6; border: 1px solid #d1d5db; border-radius: 6px; cursor: pointer;">Tutup</button>
          <a href="/login" style="padding: 8px 16px; background: #059669; color: white; text-decoration: none; border-radius: 6px;">Masuk</a>
        </div>
      </div>`;
    document.body.appendChild(popup);
    popup.querySelector('.btn-close-popup').onclick = () => document.body.removeChild(popup);
    popup.onclick = (e) => { if(e.target === popup) document.body.removeChild(popup); };
  }

  const price = <?php echo (int) ($product->price ?? 0); ?>;
  const stock = <?php echo (int) ($product->stock ?? 0); ?>;
  if (stock > 0) {
    const qtyInput = document.getElementById("quantity-input");
    const qtyVal = document.getElementById("quantity-value");
    const subtotal = document.getElementById("subtotal");
    const updateQty = (q) => {
        qtyInput.value = q;
        qtyVal.textContent = q;
        subtotal.textContent = "Rp" + (q * price).toLocaleString("id-ID");
    };
    document.getElementById("increase").onclick = () => { if(parseInt(qtyInput.value) < stock) updateQty(parseInt(qtyInput.value) + 1); };
    document.getElementById("decrease").onclick = () => { if(parseInt(qtyInput.value) > 1) updateQty(parseInt(qtyInput.value) - 1); };
  }
</script>

<?php if (class_exists("\Core\FeatureFlags")): ?>
<script>
window.addEventListener('featureFlagChanged', function(e) {
    if (e.detail.flagName === 'checkout_enabled') location.reload();
});
</script>
<?php endif; ?>

<?php require_once __DIR__ . "/../layouts/_footer.php"; ?>
</html>
