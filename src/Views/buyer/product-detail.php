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
      <img src="<?php echo str_replace('public/', '/', htmlspecialchars($product->main_image_path)); ?>" 
           alt="<?php echo htmlspecialchars($product->product_name); ?>">
    <?php else: ?>
      <img src="/assets/images/no-image.png" alt="No image available">
    <?php endif; ?>
  </div>

  <div class="product-info">
    <h1 class="product-title">
      <?php echo htmlspecialchars($product->product_name ?? 'Nama produk tidak tersedia'); ?>
    </h1>

    <div class="product-price">
      Rp<?php echo number_format($product->price ?? 0, 0, ',', '.'); ?>
    </div>

    <div class="product-stock">
      Stok: <?php echo htmlspecialchars($product->stock ?? 0); ?>
    </div>

    <div class="product-description">
      <?php echo nl2br(htmlspecialchars($product->description ?? 'Tidak ada deskripsi untuk produk ini.')); ?>
    </div>

    <?php if (is_object($store) && isset($store->store_id)): ?>
      <div class="store-info">
        <a href="/store/<?php echo htmlspecialchars($store->store_id); ?>">
          <?php if (!empty($store->store_logo_path)): ?>
            <span class="store-logo-product-detail">
              <img src="<?php echo str_replace('public/', '/', htmlspecialchars($store->store_logo_path)); ?>" 
                   alt="<?php echo htmlspecialchars($store->store_name); ?> Logo">
            </span>
          <?php else: ?>
            <span class="store-logo-placeholder"></span>
          <?php endif; ?>
          <?php echo htmlspecialchars(isset($store->store_name) ? $store->store_name : 'Toko Tidak Diketahui'); ?>
        </a>
      </div>
    <?php endif; ?>
  </div>

  <!-- Kolom 3: Form Add to Cart -->
  <div class="quantity-card<?php if (($product->stock ?? 0) <= 0) echo ' disabled'; ?>">
    <div class="quantity-title">Atur jumlah</div>

    <form action="/cart/add" method="post" id="cart-form">
      <input type="hidden" name="product_id" value="<?php echo htmlspecialchars($product->product_id ?? ''); ?>">

      <div class="quantity-control">
        <div class="quantity-btn" id="decrease">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-minus-icon lucide-minus"><path d="M5 12h14"/></svg>
        </div>
        <div class="quantity-value" id="quantity-value"><?php echo ($product->stock > 0) ? 1 : 0; ?></div>
        <div class="quantity-btn" id="increase">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-plus-icon lucide-plus"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
        </div>
        <input type="hidden" name="quantity" id="quantity-input" value="<?php echo ($product->stock > 0) ? 1 : 0; ?>">
      </div>

      <div class="subtotal">
        <div class="subtotal-label">Subtotal</div>
        <div class="subtotal-value" id="subtotal">
          Rp<?php echo number_format(($product->stock > 0) ? ($product->price ?? 0) : 0, 0, ',', '.'); ?>
        </div>
      </div>

      <div class="action-buttons">
        <button type="submit" class="btn-buy"<?php if (($product->stock ?? 0) <= 0) echo ' disabled'; ?>>Beli Langsung</button>
        <button type="submit" class="btn-cart"<?php if (($product->stock ?? 0) <= 0) echo ' disabled'; ?>>
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-plus-icon lucide-plus"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
          Keranjang
        </button>
      </div>
    </form>
  </div>
</main>

<script>
  const isLoggedIn = <?php echo isset($_SESSION['user']) ? 'true' : 'false'; ?>;
  const cartForm = document.getElementById('cart-form');

  if (!isLoggedIn) {
    cartForm.addEventListener('submit', function(event) {
      event.preventDefault();
      showLoginPopup();
    });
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

  const price = <?php echo (int)($product->price ?? 0); ?>;
  const stock = <?php echo (int)($product->stock ?? 0); ?>;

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