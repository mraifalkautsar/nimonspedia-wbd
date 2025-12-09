
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">    
    <title>Detail Produk - Seller Area</title>
    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="stylesheet" href="/assets/css/product-detail.css">
    <style>
        .reply-box {
            margin-top: 15px;
            padding: 15px;
            background-color: #f0fdf4;
            border-left: 4px solid #059669;
            border-radius: 4px;
        }
        .reply-header { font-weight: bold; color: #059669; font-size: 0.9em; margin-bottom: 5px; }
        .reply-date { font-size: 0.8em; color: #6b7280; }
        
        .reply-form textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            margin-top: 10px;
            font-family: inherit;
        }
        .btn-reply-toggle {
            color: #2563eb;
            background: none;
            border: none;
            cursor: pointer;
            font-size: 0.9em;
            padding: 0;
            text-decoration: underline;
            margin-top: 5px;
        }
        .back-link {
            display: inline-block;
            margin: 20px 0 0 20px;
            color: #666;
            text-decoration: none;
        }
        .seller-detail-page {
            background: var(--bg-secondary);
            min-height: 100vh;
            padding-bottom: 50px;
        }
    </style>
</head>
<body class="body">

<div class="seller-detail-page">
    
    <div style="max-width: 1200px; margin: 0 auto;">
        <a href="/seller/products" class="back-link">← Kembali ke Daftar Produk</a>
    </div>

    <div class="product-detail" style="min-height: auto; align-items: flex-start; padding-bottom: 20px;">
        
        <div class="product-image">
            <?php if (!empty($product->main_image_path)): ?>
            <img src="<?php echo str_replace("public/", "/", htmlspecialchars($product->main_image_path)); ?>"
                alt="<?php echo htmlspecialchars($product->product_name); ?>">
            <?php else: ?>
            <img src="/assets/images/no-image.png" alt="No image available">
            <?php endif; ?>
        </div>

        <div class="product-info">
            <h1 class="product-title"><?php echo htmlspecialchars($product->product_name); ?></h1>

            <div class="product-price">
            Rp<?php echo number_format($product->price ?? 0, 0, ",", "."); ?>
            </div>

            <div class="product-stock">
                Stok Tersedia: <strong><?php echo htmlspecialchars($product->stock); ?></strong>
            </div>

            <div class="product-category">
            Kategori: 
            <span style="font-weight: 500; color: var(--color-primary);">
                <?php echo htmlspecialchars($product->category_name ?? 'Umum'); ?>
            </span>
            </div>

            <div class="product-description">
                <strong>Deskripsi Produk:</strong><br>
                <?php echo nl2br(htmlspecialchars($product->description)); ?>
            </div>
        </div>
    </div>
    <div style="max-width: 900px; margin: 0 auto; padding: 0 20px;">
        
        <div class="product-reviews-container" style="background: #fff; padding: 30px; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
            
            <h2 style="font-size: 1.5rem; font-weight: bold; margin-bottom: 20px; padding-bottom: 10px; border-bottom: 1px solid #eee;">
                Ulasan & Rating Produk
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
                        echo str_repeat("★", $rating) . str_repeat("☆", 5 - $rating);
                        ?>
                    </div>
                    <div style="color: #6b7280; font-size: 0.9rem;">
                        Dari <?php echo $product->review_count ?? 0; ?> ulasan
                    </div>
                </div>
            </div>

            <div class="reviews-list" style="display: flex; flex-direction: column; gap: 20px;">
                <?php if (!empty($reviews)): ?>
                <?php foreach ($reviews as $rev): ?>
                <div class="review-item" style="border-bottom: 1px solid #f3f4f6; padding: 20px 0;">
                    
                    <div style="display: flex; justify-content: space-between; margin-bottom: 5px;">
                        <div>
                            <strong style="font-size: 1rem;"><?= htmlspecialchars($rev['user_name'] ?? 'Pembeli'); ?></strong>
                            <span style="font-size: 0.85rem; color: #9ca3af; margin-left: 10px;">
                                <?= date('d M Y, H:i', strtotime($rev['created_at'])); ?>
                            </span>
                        </div>
                    </div>

                    <div style="color: #f59e0b; margin-bottom: 10px;">
                        <?= str_repeat("★", $rev['rating']); ?><?= str_repeat("☆", 5 - $rev['rating']); ?>
                    </div>
                    <p style="color: #374151; margin: 0 0 10px 0; font-style: italic;">
                        "<?= nl2br(htmlspecialchars($rev['comment'])); ?>"
                    </p>

                    <?php if (!empty($rev['reply_text'])): ?>
                        <div class="reply-box">
                            <div class="reply-header">Respon Anda:</div>
                            <p style="margin: 0; color: #333; font-size: 0.95em;">
                                <?= nl2br(htmlspecialchars($rev['reply_text'])) ?>
                            </p>
                            <div class="reply-date">Dibalas pada: <?= date('d M Y', strtotime($rev['reply_at'])) ?></div>
                        </div>
                    <?php else: ?>
                        <button class="btn-reply-toggle" onclick="document.getElementById('reply-form-<?= $rev['review_id'] ?>').style.display = 'block'; this.style.display = 'none';">
                            ↪ Balas Ulasan Ini
                        </button>

                        <div id="reply-form-<?= $rev['review_id'] ?>" style="display: none; margin-top: 10px;">
                            <form action="/review/reply-seller" method="POST" class="reply-form">
                                <input type="hidden" name="review_id" value="<?= $rev['review_id'] ?>">
                                <input type="hidden" name="product_id" value="<?= $product->product_id ?>">
                                
                                <textarea name="reply_text" rows="3" required placeholder="Tulis ucapan terima kasih atau tanggapan Anda..."></textarea>
                                
                                <div style="margin-top: 8px; text-align: right;">
                                    <button type="button" onclick="document.getElementById('reply-form-<?= $rev['review_id'] ?>').style.display='none'; this.closest('.review-item').querySelector('.btn-reply-toggle').style.display='inline-block';" 
                                            style="background: #e5e7eb; color: #374151; border:none; padding: 6px 12px; border-radius: 4px; cursor: pointer; margin-right: 5px;">
                                        Batal
                                    </button>
                                    <button type="submit" style="background: #2563eb; color: white; border: none; padding: 6px 16px; border-radius: 4px; cursor: pointer;">
                                        Kirim Balasan
                                    </button>
                                </div>
                            </form>
                        </div>
                    <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div style="text-align: center; padding: 40px; background: #f9fafb; border-radius: 8px; color: #6b7280;">
                    Belum ada ulasan untuk produk ini.
                </div>
            <?php endif; ?>
            </div>
        </div>
    </div>

</div>
</body>
</html>