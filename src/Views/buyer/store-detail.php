<?php require_once __DIR__ . "/../layouts/_header.php"; ?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars(is_object($store) && property_exists($store, 'name') && $store->name ? $store->name : 'Detail Toko'); ?></title>
    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="stylesheet" href="/assets/css/store-detail.css">
    <link rel="stylesheet" href="/assets/css/catalog.css">
</head>

<body>

<main class="store-detail-container">
    <?php if (isset($store) && is_object($store)) : ?>
        <div class="store-header">
            <div class="store-info-card">
                <div class="store-avatar">
                    <img src="<?php echo htmlspecialchars(str_replace('public/', '/', (is_object($store) && property_exists($store, 'store_logo_path') && $store->store_logo_path) ? $store->store_logo_path : '/assets/images/default-store-avatar.png')); ?>" alt="Logo Toko <?php echo htmlspecialchars(is_object($store) && property_exists($store, 'store_name') ? $store->store_name : ''); ?>">
                </div>
                <div class="store-details">
                    <h1 class="store-name"><?php echo htmlspecialchars(is_object($store) && property_exists($store, 'store_name') && $store->store_name ? $store->store_name : 'Nama Toko'); ?></h1>
                    <p class="store-description"><?php echo htmlspecialchars(is_object($store) && property_exists($store, 'store_description') && $store->store_description ? $store->store_description : 'Tidak ada deskripsi untuk toko ini.'); ?></p>
                </div>
            </div>
        </div>

        <h2 class="section-title">Produk dari <?php echo htmlspecialchars(is_object($store) && property_exists($store, 'store_name') && $store->store_name ? $store->store_name : 'Toko ini'); ?></h2>

        <?php if (!empty($products)) : ?>
            <main class="catalog" id="product-grid">
                <?php foreach ($products as $product) : ?>
                    <a href="/product/<?php echo $product->product_id; ?>" class="product-card-link">
                    <div class="product-card <?php echo ($product->stock <= 0) ? 'out-of-stock' : ''; ?>">
                        <div class="product-image">
                        <img src="<?php echo str_replace('public/', '/', htmlspecialchars($product->main_image_path)); ?>" alt="<?php echo htmlspecialchars($product->product_name); ?>">
                        </div>
                        <div class="product-info">
                        <div class="product-name"><?php echo htmlspecialchars($product->product_name); ?></div>
                        <div class="product-price">Rp<?php echo number_format($product->price, 0, ',', '.'); ?></div>
                        </div>
                        <?php if ($product->stock <= 0) : ?>
                        <div class="overlay"><div class="sold-out-label">Stok Habis</div></div>
                        <?php endif; ?>
                    </div>
                    </a>
                <?php endforeach; ?>
            </main>
        <?php else : ?>
            <div class="catalog-no-results">
                <p>Toko ini belum memiliki produk untuk dijual.</p>
            </div>
        <?php endif; ?>

    <?php else : ?>
        <div class="catalog-no-results">
            <h1>Toko tidak ditemukan</h1>
            <p>Maaf, kami tidak dapat menemukan toko yang Anda cari.</p>
        </div>
    <?php endif; ?>
</main>

<?php require_once __DIR__ . "/../layouts/_footer.php"; ?>

</body>
</html>