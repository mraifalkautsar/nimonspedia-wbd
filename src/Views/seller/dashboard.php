<?php require_once __DIR__ . "/../layouts/_header.php"; ?>

<?php

if (!function_exists('format_rupiah')) {
    function format_rupiah($number) {
        return 'Rp ' . number_format($number, 0, ',', '.');
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seller Dashboard</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            background-color: #f4f7f6;
            color: #333;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        h1, h2 {
            color: #2c3e50;
            border-bottom: 2px solid #ecf0f1;
            padding-bottom: 10px;
        }
        
        /* Stat Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background-color: #ffffff;
            border-radius: 8px;
            padding: 25px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            border: 1px solid #e0e0e0;
        }
        .stat-card h3 {
            margin-top: 0;
            font-size: 1.1em;
            color: #555;
        }
        .stat-card .value {
            font-size: 2em;
            font-weight: 600;
            color: #2980b9;
        }
        .stat-card .value.revenue {
            color: #27ae60;
        }
        .stat-card .value.pending {
            color: #e67e22;
        }

        /* Store Form */
        .store-form-container {
            background-color: #ffffff;
            border-radius: 8px;
            padding: 30px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            border: 1px solid #e0e0e0;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
        }
        .form-group input[type="text"],
        .form-group textarea,
        .form-group input[type="file"] {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 6px;
            box-sizing: border-box; 
            font-size: 1em;
        }
        .form-group textarea {
            min-height: 120px;
            resize: vertical;
        }
        .logo-preview {
            max-width: 150px;
            max-height: 150px;
            border: 1px solid #ddd;
            border-radius: 6px;
            margin-bottom: 10px;
            display: block;
        }
        .btn-submit {
            background-color: #2980b9;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 1em;
            font-weight: 600;
        }
        .btn-submit:hover {
            background-color: #3498db;
        }

        /* Form Messages */
        #form-message {
            margin-bottom: 15px;
            padding: 15px;
            border-radius: 6px;
            font-weight: 500;
            display: none; 
        }
        #form-message.success {
            background-color: #e8f5e9;
            color: #2e7d32;
            display: block;
        }
        #form-message.error {
            background-color: #ffebee;
            color: #c62828;
            display: block;
        }

    </style>
</head>
<body>

    <div class="container">
        <h1>Seller Dashboard</h1>

        <div class="stats-grid">
            <div class="stat-card">
                <h3>Total Pendapatan (Selesai)</h3>
                <div class="value revenue"><?php echo format_rupiah($stats['total_revenue']); ?></div>
            </div>
            <div class="stat-card">
                <h3>Saldo Saat Ini</h3>
                <div class="value revenue"><?php echo format_rupiah($storeInfo['balance']); ?></div>
            </div>
            <div class="stat-card">
                <h3>Total Produk Aktif</h3>
                <div class="value"><?php echo number_format($stats['total_products']); ?></div>
            </div>
            <div class="stat-card">
                <h3>Pesanan Tertunda</h3>
                <div class="value pending"><?php echo number_format($stats['pending_orders']); ?></div>
            </div>
            <div class="stat-card">
                <h3>Produk Stok Menipis</h3>
                <div class="value pending"><?php echo number_format($stats['low_stock_products']); ?></div>
            </div>
        </div>

        <h2>Informasi Toko</h2>
        <div class="store-form-container">
            <div id="form-message"></div>
            
            <form id="store-update-form" action="/api/seller/store/update" method="POST" enctype="multipart/form-data">
                
                <div class="form-group">
                    <label>Logo Toko Saat Ini</label>
                    <img src="<?php echo htmlspecialchars($storeInfo['store_logo_path'] ?? '/path/to/default-logo.png'); ?>" alt="Logo Toko" class="logo-preview" id="logo-preview-img">
                </div>

                <div class="form-group">
                    <label for="store_logo">Ganti Logo (Maks 2MB: jpg, png, webp)</label>
                    <input type="file" id="store_logo" name="store_logo" accept="image/jpeg,image/png,image/webp">
                </div>

                <div class="form-group">
                    <label for="store_name">Nama Toko</label>
                    <input type="text" id="store_name" name="store_name" value="<?php echo htmlspecialchars($storeInfo['store_name'] ?? ''); ?>" required>
                </div>

                <div class="form-group">
                    <label for="store_description">Deskripsi Toko</label>
                    <textarea id="store_description" name="store_description"><?php echo htmlspecialchars($storeInfo['store_description'] ?? ''); ?></textarea>
                </div>

                <button type="submit" class="btn-submit">Update Informasi</button>
            </form>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        
        const storeForm = document.getElementById('store-update-form');
        const messageDiv = document.getElementById('form-message');

        storeForm.addEventListener('submit', function(e) {
            e.preventDefault(); 

            const formData = new FormData(this);
            messageDiv.className = '';
            messageDiv.textContent = 'Menyimpan...';

            fetch('/api/seller/store/update', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    messageDiv.className = 'success';
                    messageDiv.textContent = data.message;
                    
                    const logoInput = document.getElementById('store_logo');
                    if (logoInput.files && logoInput.files[0]) {
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            document.getElementById('logo-preview-img').src = e.target.result;
                        }
                        reader.readAsDataURL(logoInput.files[0]);
                    }
                    
                    setTimeout(() => location.reload(), 2000);

                } else {
                    messageDiv.className = 'error';
                    messageDiv.textContent = 'Error: ' + data.message;
                }
            })
            .catch(error => {
                messageDiv.className = 'error';
                messageDiv.textContent = 'Terjadi error jaringan. Silakan coba lagi.';
                console.error('Fetch error:', error);
            });
        });

        // Tampilkan preview logo baru 
        const logoInput = document.getElementById('store_logo');
        logoInput.addEventListener('change', function() {
            if (this.files && this.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('logo-preview-img').src = e.target.result;
                }
                reader.readAsDataURL(this.files[0]);
            }
        });

    });
    </script>

</body>
</html>

<?php require_once __DIR__ . "/../layouts/_footer.php"; ?>
