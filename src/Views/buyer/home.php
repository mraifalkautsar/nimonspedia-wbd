<?php require_once __DIR__ . "/../layouts/_header.php"; ?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">    
    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="stylesheet" href="/assets/css/catalog.css">
</head>

<div class="home-container">
    <h1>Home Page</h1>
    <p>Welcome to Nimonspedia!</p>
</div>

<main class="catalog">
  <?php foreach ($products as $product) : ?>
    <a href="/product/<?php echo $product->product_id; ?>" class="product-card-link">
      <div class="product-card <?php echo ($product->stock <= 0) ? 'out-of-stock' : ''; ?>">
        <div class="product-image">
          <img src="<?php echo str_replace('public/', '/', htmlspecialchars($product->main_image_path)); ?>" alt="<?php echo htmlspecialchars($product->product_name); ?>">
        </div>
        <div class="product-info">
          <div class="product-name"><?php echo htmlspecialchars($product->product_name); ?></div>
          <div class="product-price">Rp<?php echo number_format($product->price, 0, ',', '.'); ?></div>
          <div class="product-store">
            <div class="store-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-store-icon lucide-store"><path d="M15 21v-5a1 1 0 0 0-1-1h-4a1 1 0 0 0-1 1v5"/><path d="M17.774 10.31a1.12 1.12 0 0 0-1.549 0 2.5 2.5 0 0 1-3.451 0 1.12 1.12 0 0 0-1.548 0 2.5 2.5 0 0 1-3.452 0 1.12 1.12 0 0 0-1.549 0 2.5 2.5 0 0 1-3.77-3.248l2.889-4.184A2 2 0 0 1 7 2h10a2 2 0 0 1 1.653.873l2.895 4.192a2.5 2.5 0 0 1-3.774 3.244"/><path d="M4 10.95V19a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8.05"/>
                </svg>
            </div>
            <span><?php echo htmlspecialchars($product->store_name); ?></span>
          </div>
        </div>
        <?php if ($product->stock <= 0) : ?>
          <div class="overlay"><div class="sold-out-label">Stok Habis</div></div>
        <?php endif; ?>
      </div>
    </a>
  <?php endforeach; ?>
</main>


<?php require_once __DIR__ . "/../layouts/_footer.php"; ?>
