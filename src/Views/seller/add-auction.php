<?php
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
if (!isset($product)) {
    header('Location: /seller/products');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setup Lelang - <?= htmlspecialchars($product['product_name']) ?></title>
    
    <link rel="stylesheet" href="/assets/css/dashboard.css">
    <link rel="stylesheet" href="/assets/css/forms.css">
    
    <style>
        .product-preview {
            display: flex;
            gap: 20px;
            padding: 15px;
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 8px;
            margin-bottom: 25px;
            align-items: center;
        }
        .product-preview img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 6px;
            border: 1px solid #eee;
        }
        .product-info h3 { margin: 0 0 5px 0; font-size: 1.1rem; color: #333; }
        .product-info p { margin: 0; color: #666; font-size: 0.9rem; }
        
        .auction-form-section {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            border: 1px solid #e9ecef;
        }
    </style>
</head>
<body class="body"> 

    <div class="layout-container">
        <div class="sidebar">
            <div class="sidebar-header"><div class="sidebar-logo">nimonspedia</div></div>
            <nav class="sidebar-nav">
                <a href="/seller/dashboard">Dashboard</a>
                <a href="/seller/products" class="active">Products</a> 
                <a href="/seller/orders">Orders</a>
            </nav>
            <div class="sidebar-footer"><a href="/logout">Logout</a></div>
        </div>
        
        <div class="main-content">
            <header class="main-header">
                <div class="main-header-title">Atur Lelang</div>
            </header>
            
            <main class="main-area">
                <div class="card">
                    <div class="card-header">
                        <h1>Jadikan Lelang</h1>
                        <p>Tentukan aturan lelang untuk produk ini.</p>
                    </div>

                    <div class="product-preview">
                        <?php 
                            $rawPath = $product['main_image_path'] ?? '';
                            
                            $cleanPath = str_replace('public/', '', $rawPath);
                            $cleanPath = str_replace('//', '/', $cleanPath); 

                            if (!empty($cleanPath) && substr($cleanPath, 0, 1) !== '/') {
                                $cleanPath = '/' . $cleanPath;
                            }

                            $img = !empty($cleanPath) && $cleanPath !== '/' ? $cleanPath : '/assets/img/no-image.png';
                        ?>
                        
                        <img src="<?= htmlspecialchars($img) ?>" alt="Produk">
                        
                        <div class="product-info">
                            <h3><?= htmlspecialchars($product['product_name']) ?></h3>
                            <p>Stok Saat Ini: <strong><?= $product['stock'] ?></strong> unit</p>
                        </div>
                    </div>

                    <form action="/api/seller/auction/add" method="POST">
                        
                        <input type="hidden" name="product_id" value="<?= $product['product_id'] ?>">

                        <div class="auction-form-section">
    
                            <div class="form-group">
                                <label for="quantity">Jumlah yang Dilelang <span class="required">*</span></label>
                                <input type="number" id="quantity" name="quantity" class="form-control" min="1" max="<?= $product['stock'] ?>" value="1" required>
                                <small class="help-text">Maksimal sesuai stok tersedia (<?= $product['stock'] ?>)</small>
                            </div>

                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                                <div class="form-group">
                                    <label for="starting_price">Harga Awal (Open Bid) <span class="required">*</span></label>
                                    <input type="number" id="starting_price" name="starting_price" class="form-control" min="1000" step="1000" value="<?= $product['price'] ?>" required>
                                </div>

                                <div class="form-group">
                                    <label for="min_increment">Kelipatan Bid <span class="required">*</span></label>
                                    <input type="number" id="min_increment" name="min_increment" class="form-control" min="1000" step="1000" required placeholder="Contoh: 10000">
                                </div>
                            </div>

                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                                
                                <div class="form-group">
                                    <label for="start_time">Waktu Mulai <span class="required">*</span></label>
                                    <input type="datetime-local" id="start_time" name="start_time" class="form-control" required>
                                    <small class="help-text">Biarkan default untuk mulai sekarang.</small>
                                </div>

                                <div class="form-group">
                                    <label for="end_time">Waktu Berakhir <span class="required">*</span></label>
                                    <input type="datetime-local" id="end_time" name="end_time" class="form-control" required>
                                </div>
                            </div>

                        </div>

                        <script>
                            const now = new Date();
                            now.setMinutes(now.getMinutes() - now.getTimezoneOffset());
                            const nowString = now.toISOString().slice(0,16);

                            const startInput = document.getElementById('start_time');
                            const endInput = document.getElementById('end_time');

                            startInput.value = nowString;
                            startInput.min = nowString;

                            const tomorrow = new Date();
                            tomorrow.setDate(tomorrow.getDate() + 1);
                            tomorrow.setMinutes(tomorrow.getMinutes() - tomorrow.getTimezoneOffset());
                            endInput.value = tomorrow.toISOString().slice(0,16);

                            startInput.addEventListener('change', function() {
                                endInput.min = this.value;
                            });
                        </script>

                        <div class="btn-group" style="margin-top: 20px;">
                            <a href="/seller/products" class="btn btn-secondary">Batal</a>
                            <button type="submit" class="btn-primary">Mulai Lelang</button>
                        </div>
                    </form>
                </div>
            </main>
        </div>
    </div>

    <script>
        const now = new Date();
        now.setMinutes(now.getMinutes() - now.getTimezoneOffset());
        document.getElementById('end_time').min = now.toISOString().slice(0,16);
    </script>
</body>
</html>