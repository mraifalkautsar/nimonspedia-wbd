<?php
if (!function_exists('format_rupiah')) {
    function format_rupiah($number) {
        return 'Rp ' . number_format($number, 0, ',', '.');
    }
}

$store_description_raw = $storeInfo['store_description'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seller Dashboard</title>
    
    <link rel="stylesheet" href="/assets/css/dashboard.css">
    
    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
    <style>
        .ql-container {
            height: 150px;
            font-size: 1rem;
        }
    </style>
</head>
<body class="body"> <div class="layout-container">
        
        <div class="sidebar">
            <div class="sidebar-header">
                <div class="sidebar-logo">nimonspedia</div>
            </div>
            <nav class="sidebar-nav">
                <a href="/seller/dashboard" class="active">Dashboard</a>
                <a href="/seller/products">Products</a>
                <a href="/seller/orders">Orders</a>
            </nav>
            <div class="sidebar-footer">
                <a href="/logout">Logout</a>
            </div>
        </div>
        
        <div class="main-content">
            
            <header class="main-header">
                <div class="main-header-title">Seller Dashboard</div>
                <a href="/seller/dashboard/export" class="btn-export">Export to CSV</a>
            </header>
            
            <main class="main-area">
                
                <div class="stats-grid">
                    
                    <div class="stat-card">
                        <h3>Total Pendapatan (Selesai)</h3>
                        <div class="value value-revenue"><?php echo format_rupiah($stats['total_revenue']); ?></div>
                    </div>
                    
                    <div class="stat-card">
                        <h3>Saldo Saat Ini</h3>
                        <div class="value value-revenue"><?php echo format_rupiah($storeInfo['balance']); ?></div>
                    </div>
                    
                    <div class="stat-card">
                        <h3>Total Produk Aktif</h3>
                        <div class="value value-products"><?php echo number_format($stats['total_products']); ?></div>
                    </div>
                    
                    <div class="stat-card">
                        <h3>Pesanan Tertunda</h3>
                        <div class="value value-pending"><?php echo number_format($stats['pending_orders']); ?></div>
                    </div>
                    
                    <div class="stat-card">
                        <h3>Produk Stok Menipis</h3>
                        <div class="value value-low-stock"><?php echo number_format($stats['low_stock_products']); ?></div>
                    </div>
                </div>

                <h2 class="content-title">Informasi Toko</h2>
                
                <div class="content-block">
                    
                    <div id="form-message"></div>
                    
                    <form id="store-update-form" action="/api/seller/store/update" method="POST" enctype="multipart/form-data">
                        
                        <div class="form-group">
                            <label class="form-label">Logo Toko Saat Ini</label>
                            <img src="<?php echo str_replace('public/', '/', htmlspecialchars($storeInfo['store_logo_path'] ?? '/path/to/default-logo.png')); ?>" alt="Logo Toko" class="logo-preview" id="logo-preview-img">
                        </div>

                        <div class="form-group">
                            <label for="store_logo" class="form-label">Ganti Logo (Maks 2MB: jpg, png, webp)</label>
                            <input type="file" id="store_logo" name="store_logo" accept="image/jpeg,image/png,image/webp" class="form-file-input">
                        </div>

                        <div class="form-group">
                            <label for="store_name" class="form-label">Nama Toko</label>
                            <input type="text" id="store_name" name="store_name" value="<?php echo htmlspecialchars($storeInfo['store_name'] ?? ''); ?>" required class="form-input">
                        </div>

                        <div class="form-group">
                            <label for="store_description_editor" class="form-label">Deskripsi Toko</label>
                            <div id="store_description_editor" class="form-textarea"><?= $store_description_raw ?></div>
                            <input type="hidden" id="store_description" name="store_description">
                        </div>

                        <button type="submit" class="btn-submit">
                            Update Informasi
                        </button>
                    </form>
                </div>

            </main>
        </div>
    </div>
    
    <script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        
        var quill = new Quill('#store_description_editor', {
            theme: 'snow'
        });

        const storeForm = document.getElementById('store-update-form');
        const messageDiv = document.getElementById('form-message');
        
        const descriptionInput = document.getElementById('store_description');
        
        descriptionInput.value = quill.root.innerHTML;

        quill.on('text-change', function() {
            descriptionInput.value = quill.root.innerHTML;
        });

        storeForm.addEventListener('submit', function(e) {
            e.preventDefault(); 

            descriptionInput.value = quill.root.innerHTML;

            const formData = new FormData(this);
            messageDiv.className = ''; 
            messageDiv.textContent = 'Menyimpan...';

            const xhr = new XMLHttpRequest();
            
            xhr.open('POST', '/api/seller/store/update', true);
            
            xhr.onload = function() {
                if (xhr.status >= 200 && xhr.status < 300) {
                    try {
                        const data = JSON.parse(xhr.responseText);
                        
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
                        } else {
                            messageDiv.className = 'error'; 
                            messageDiv.textContent = 'Error: ' + data.message;
                        }
                    } catch (e) {
                        console.error('Response is not JSON. Got:', xhr.responseText.substring(0, 500));
                        messageDiv.className = 'error';
                        messageDiv.textContent = 'Server returned invalid response';
                    }
                } else {
                    messageDiv.className = 'error';
                    messageDiv.textContent = 'HTTP error! status: ' + xhr.status;
                }
            };
            
            xhr.onerror = function() {
                messageDiv.className = 'error';
                messageDiv.textContent = 'Terjadi error jaringan. Silakan coba lagi.';
                console.error('XHR error');
            };
            
            xhr.send(formData);
        });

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