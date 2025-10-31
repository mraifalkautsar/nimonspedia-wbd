<?php require_once __DIR__ . "/../layouts/_header.php"; ?>

<div class="product-detail-container">
    <h1><?php echo htmlspecialchars($product->product_name); ?></h1>
    <div class="product-detail-image">
        <img src="<?php echo str_replace('public/', '/', htmlspecialchars($product->main_image_path)); ?>" alt="<?php echo htmlspecialchars($product->product_name); ?>">
    </div>
    <div class="product-detail-info">
        <div class="product-price">Rp<?php echo number_format($product->price, 0, ',', '.'); ?></div>
        <div class="product-stock">Stock: <?php echo htmlspecialchars($product->stock); ?></div>
        <div class="product-description">
            <?php echo nl2br(htmlspecialchars($product->description)); ?>
        </div>
        <div class="product-store">
            <a href="/store/<?php echo htmlspecialchars($store->store_id); ?>">
                <?php echo htmlspecialchars($store->name); ?>
            </a>
        </div>
        <form action="/cart/add" method="post">
            <input type="hidden" name="product_id" value="<?php echo $product->product_id; ?>">
            <input type="number" name="quantity" value="1" min="1" max="<?php echo $product->stock; ?>">
            <button type="submit">Add to Cart</button>
        </form>
    </div>
</div>

<?php require_once __DIR__ . "/../layouts/_footer.php"; ?>