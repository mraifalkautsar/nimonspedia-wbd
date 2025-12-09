<?php require_once __DIR__ . "/../layouts/_header.php"; ?>

<div class="container" style="max-width: 600px; margin: 40px auto; padding: 20px;">
    <h2 style="margin-bottom: 20px;">Beri Ulasan Produk</h2>

    <div class="product-summary" style="display: flex; gap: 15px; margin-bottom: 30px; padding-bottom: 20px; border-bottom: 1px solid #eee;">
        <img src="<?= str_replace('public/', '/', $data['main_image_path'] ?? '/assets/images/no-image.png') ?>" 
             style="width: 80px; height: 80px; object-fit: cover; border-radius: 8px;">
        <div>
            <h4 style="margin: 0;"><?= htmlspecialchars($data['product_name']) ?></h4>
            <p style="color: #666; font-size: 0.9em; margin-top: 5px;">Order ID: #<?= htmlspecialchars($orderId) ?></p>
        </div>
    </div>

    <form action="/review/submit" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="product_id" value="<?= htmlspecialchars($productId) ?>">
        <input type="hidden" name="order_id" value="<?= htmlspecialchars($orderId) ?>">

        <div class="form-group" style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 10px; font-weight: bold;">Rating Kualitas</label>
            <div class="star-rating-input" style="display: flex; flex-direction: row-reverse; justify-content: flex-start; gap: 10px;">
                <style>
                    .star-rating-input input { display: none; }
                    .star-rating-input label { font-size: 2.5rem; color: #ddd; cursor: pointer; transition: 0.2s; }
                    .star-rating-input label:hover,
                    .star-rating-input label:hover ~ label,
                    .star-rating-input input:checked ~ label { color: #f59e0b; }
                </style>
                <input type="radio" id="s5" name="rating" value="5" required><label for="s5">★</label>
                <input type="radio" id="s4" name="rating" value="4"><label for="s4">★</label>
                <input type="radio" id="s3" name="rating" value="3"><label for="s3">★</label>
                <input type="radio" id="s2" name="rating" value="2"><label for="s2">★</label>
                <input type="radio" id="s1" name="rating" value="1"><label for="s1">★</label>
            </div>
        </div>

        <div class="form-group" style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 10px; font-weight: bold;">Ulasan Anda</label>
            <textarea name="comment" rows="5" maxlength="500" placeholder="Bagaimana kualitas produk ini? Ceritakan pengalaman Anda." 
                      style="width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 8px;"></textarea>
        </div>

        <div class="form-group" style="margin-bottom: 30px;">
            <label style="display: block; margin-bottom: 10px; font-weight: bold;">Foto (Opsional, Max 3)</label>
            <input type="file" name="images[]" multiple accept="image/*" class="form-control">
        </div>

        <div style="display: flex; gap: 10px;">
            <a href="/orders" style="padding: 10px 20px; background: #eee; color: #333; text-decoration: none; border-radius: 6px;">Batal</a>
            <button type="submit" style="padding: 10px 30px; background: #059669; color: white; border: none; border-radius: 6px; cursor: pointer; flex: 1;">Kirim Ulasan</button>
        </div>
    </form>
</div>

<?php require_once __DIR__ . "/../layouts/_footer.php"; ?>