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

<?php
    $itemsPerPage = isset($_GET['limit']) ? (int)$_GET['limit'] : 5;
    if (!in_array($itemsPerPage, [5, 10, 15, 20])) {
        $itemsPerPage = 10;
    }
    $currentPage = isset($_GET['page']) ? (int)$_GET['page'] : 1;

    $totalProducts = $totalProducts ?? 0;
    $totalPages = ($totalProducts > 0) ? ceil($totalProducts / $itemsPerPage) : 1;
    $currentPage = max(1, min($currentPage, $totalPages));

    $queryParams = $_GET;
    $queryParams['limit'] = $itemsPerPage;

    $queryParams['page'] = $currentPage - 1;
    $prevPageLink = '?' . http_build_query($queryParams);

    $queryParams['page'] = $currentPage + 1;
    $nextPageLink = '?' . http_build_query($queryParams);
?>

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

            <?php if (property_exists($store, 'store_id')) : ?>
                <a
                    href="/app/chat?store_id=<?= $store->store_id ?>&role=buyer"
                    class="store-chat-button"
                >
                    <span class="store-chat-button__icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-message-square-text-icon lucide-message-square-text"><path d="M22 17a2 2 0 0 1-2 2H6.828a2 2 0 0 0-1.414.586l-2.202 2.202A.71.71 0 0 1 2 21.286V5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2z"/><path d="M7 11h10"/><path d="M7 15h6"/><path d="M7 7h8"/></svg>                    </span>
                    <span class="store-chat-button__text">Chat</span>
                </a>
            <?php endif; ?>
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

            <div class="pagination-controls">
                <div class="items-per-page">
                    <span>Jumlah produk per halaman</span>
                    <div class="items-per-page-buttons">
                        <?php
                        $limits = [5, 10, 15, 20];
                        foreach ($limits as $limitOption) {
                            $tempQueryParams = $_GET; 
                            $tempQueryParams['limit'] = $limitOption;
                            $tempQueryParams['page'] = 1;
                            $limitLink = '?' . http_build_query($tempQueryParams);
                            $activeClass = ($itemsPerPage == $limitOption) ? 'active' : '';
                            echo "<a href=\"{$limitLink}\" class=\"{$activeClass}\">{$limitOption}</a>";
                        }
                        ?>
                    </div>
                </div>
                <div class="pagination-buttons">
                    <a href="<?php echo $prevPageLink; ?>" class="<?php echo ($currentPage <= 1) ? 'disabled' : ''; ?>">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-left-icon lucide-chevron-left"><path d="m15 18-6-6 6-6"/></svg>
                    </a>
                    <span>Halaman <?php echo $currentPage; ?> dari <?php echo $totalPages; ?></span>
                    <a href="<?php echo $nextPageLink; ?>" class="<?php echo ($currentPage >= $totalPages) ? 'disabled' : ''; ?>">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-right-icon lucide-chevron-right"><path d="m9 18 6-6-6-6"/></svg>
                    </a>
                </div>
            </div>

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