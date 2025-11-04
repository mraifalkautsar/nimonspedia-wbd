<?php require_once __DIR__ . "/../layouts/_header.php"; ?>
 
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">    
    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="stylesheet" href="/assets/css/product-detail.css">
</head>

<main class="product-detail">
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

    <div class="product-stock">
      Stok: <?php echo htmlspecialchars($product->stock ?? 0); ?>
    </div>

    <div class="product-description">
      <?php echo nl2br(
          htmlspecialchars(
              $product->description ?? "Tidak ada deskripsi untuk produk ini.",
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
      </div>
    <?php endif; ?>
  </div>

  <!-- Kolom 3: Form Add to Cart -->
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
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#374151" stroke-width="3" stroke-linecap="round">
              <line x1="5" y1="12" x2="19" y2="12"/>
            </svg>
          </button>
          <span class="quantity-value" id="quantity-value"><?php echo $product->stock >
          0
              ? 1
              : 0; ?></span>
          <button type="button" class="quantity-control plus" id="increase">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#374151" stroke-width="3" stroke-linecap="round">
              <line x1="12" y1="5" x2="12" y2="19"/>
              <line x1="5" y1="12" x2="19" y2="12"/>
            </svg>
          </button>
        </div>
        <input type="hidden" name="quantity" id="quantity-input" value="<?php echo $product->stock >
        0
            ? 1
            : 0; ?>">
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
        <button type="submit" class="btn-cart"<?php if (
            ($product->stock ?? 0) <=
            0
        ) {
            echo " disabled";
        } ?>>
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-plus-icon lucide-plus"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
          Keranjang
        </button>
      </div>
    </form>
  </div>
</main>

<script>
  const isLoggedIn = <?php echo isset($_SESSION["user"]) ? "true" : "false"; ?>;
  const cartForm = document.getElementById('cart-form');

  cartForm.addEventListener('submit', function(event) {
    event.preventDefault();

    if (!isLoggedIn) {
      showLoginPopup();
      return;
    }

    addToCart();
  });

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
    xhr.onload = function() {
      if (xhr.status >= 200 && xhr.status < 300) {
        const response = JSON.parse(xhr.responseText);

        if (response.success) {
          showNotification('Produk berhasil ditambahkan ke keranjang!', 'success');
          updateCartBadge(response.cart_count);

          document.getElementById('quantity-input').value = 1;
          document.getElementById('quantity-value').textContent = 1;
          document.getElementById('subtotal').textContent = 'Rp' + price.toLocaleString('id-ID');
        } else {
          showNotification(response.message || 'Gagal menambahkan produk ke keranjang', 'error');
        }
      } else {
        showNotification('Terjadi kesalahan. Silakan coba lagi.', 'error');
      }

      cartButton.innerHTML = originalText;
      cartButton.disabled = false;
    };

    xhr.onerror = function() {
      showNotification('Terjadi kesalahan jaringan. Silakan coba lagi.', 'error');
      cartButton.innerHTML = originalText;
      cartButton.disabled = false;
    };

    xhr.send(formData);
  }

  function showNotification(message, type = 'success') {
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.textContent = message;
    notification.style.cssText = `
      position: fixed;
      top: 20px;
      right: 20px;
      padding: 12px 20px;
      background: ${type === 'success' ? '#22c55e' : '#ef4444'};
      color: white;
      border-radius: 8px;
      z-index: 1000;
      font-size: 14px;
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
      animation: slideIn 0.3s ease-out;
    `;

    document.body.appendChild(notification);

    setTimeout(() => {
      notification.style.animation = 'slideOut 0.3s ease-out';
      setTimeout(() => {
        document.body.removeChild(notification);
      }, 300);
    }, 3000);
  }

  function updateCartBadge(count, source = 'product-detail') {
    if (window.cartBadgeManager) {
      window.cartBadgeManager.updateAllBadges(count, source);
      return;
    }
    const cartBadge = document.querySelector('.cart-badge');
    if (cartBadge) {
      cartBadge.textContent = count;
      cartBadge.style.display = count > 0 ? 'flex' : 'none';
    }
  }

  function showLoginPopup() {
    const popup = document.createElement('div');
    popup.className = 'login-popup-overlay';
    popup.innerHTML = `
      <div class="login-popup">
        <h2>Masuk Diperlukan</h2>
        <h1>Anda harus masuk untuk melanjutkan.</h1>
        <div class="popup-buttons">
          <button class="btn-close-popup">Tutup</button>
          <a href="/login" class="btn-login-popup">Masuk</a>
        </div>
      </div>
    `;
    document.body.appendChild(popup);

    const closeButton = popup.querySelector('.btn-close-popup');
    closeButton.addEventListener('click', function() {
      document.body.removeChild(popup);
    });
  }

  const price = <?php echo (int) ($product->price ?? 0); ?>;
  const stock = <?php echo (int) ($product->stock ?? 0); ?>;

  if (stock > 0) {
    const quantityValue = document.getElementById("quantity-value");
    const quantityInput = document.getElementById("quantity-input");
    const subtotal = document.getElementById("subtotal");
    const increase = document.getElementById("increase");
    const decrease = document.getElementById("decrease");

    function updateQuantity(qty) {
      quantityInput.value = qty;
      quantityValue.textContent = qty;
      subtotal.textContent = "Rp" + (qty * price).toLocaleString("id-ID");
    }

    increase.addEventListener("click", () => {
      let qty = parseInt(quantityInput.value);
      if (qty < stock) {
        qty++;
        updateQuantity(qty);
      }
    });

    decrease.addEventListener("click", () => {
      let qty = parseInt(quantityInput.value);
      if (qty > 1) {
        qty--;
        updateQuantity(qty);
      }
    });
  }
</script>

<?php require_once __DIR__ . "/../layouts/_footer.php"; ?>