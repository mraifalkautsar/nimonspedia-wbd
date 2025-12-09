<?php
if (!function_exists('format_rupiah')) {
    function format_rupiah($number) {
        return 'Rp ' . number_format($number, 0, ',', '.');
    }
}

$store_description_raw = $storeInfo['store_description'] ?? '';

$form_message = '';
$form_message_type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_store'])) {
    require_once __DIR__ . '/../../../config/config.php';
    
    $store_id = $_SESSION['store_id'] ?? null;
    $store_name = trim($_POST['store_name'] ?? '');
    $store_description = $_POST['store_description'] ?? '';
    
    if (empty($store_name)) {
        $form_message = 'Nama toko harus diisi';
        $form_message_type = 'error';
    } else {
        try {
            // Handle file upload
            $new_logo_path = null;
            if (isset($_FILES['store_logo']) && $_FILES['store_logo']['error'] === UPLOAD_ERR_OK) {
                $allowed = ['jpg', 'jpeg', 'png', 'webp'];
                $filename = $_FILES['store_logo']['name'];
                $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
                
                if (!in_array($ext, $allowed)) {
                    throw new Exception('Format file tidak didukung');
                }
                
                if ($_FILES['store_logo']['size'] > 2 * 1024 * 1024) {
                    throw new Exception('Ukuran file maksimal 2MB');
                }
                
                $upload_dir = __DIR__ . '/../../../public/uploads/stores/';
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0755, true);
                }
                
                $new_filename = uniqid('store_logo_') . '.' . $ext;
                $upload_path = $upload_dir . $new_filename;
                
                if (move_uploaded_file($_FILES['store_logo']['tmp_name'], $upload_path)) {
                    $new_logo_path = 'public/uploads/stores/' . $new_filename;
                }
            }
            
            // Update database
            if ($new_logo_path) {
                $stmt = $pdo->prepare("
                    UPDATE stores 
                    SET store_name = ?, store_description = ?, store_logo_path = ?, updated_at = NOW()
                    WHERE store_id = ?
                ");
                $stmt->execute([$store_name, $store_description, $new_logo_path, $store_id]);
                $storeInfo['store_logo_path'] = $new_logo_path;
            } else {
                $stmt = $pdo->prepare("
                    UPDATE stores 
                    SET store_name = ?, store_description = ?, updated_at = NOW()
                    WHERE store_id = ?
                ");
                $stmt->execute([$store_name, $store_description, $store_id]);
            }
            
            $form_message = 'Informasi toko berhasil diperbarui';
            $form_message_type = 'success';
            
            // Update session data
            $storeInfo['store_name'] = $store_name;
            $storeInfo['store_description'] = $store_description;
            $store_description_raw = $store_description;
            
        } catch (Exception $e) {
            $form_message = $e->getMessage();
            $form_message_type = 'error';
        }
    }
}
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
<body class="body"> 
<div class="layout-container">
        
        <div class="sidebar">
            <div class="sidebar-header">
                <div class="sidebar-logo">nimonspedia</div>
            </div>
            <nav class="sidebar-nav">
                <a href="/seller/dashboard" class="active">Dashboard</a>
                <a href="/seller/products">Products</a>
                <a href="/seller/orders">Orders</a>
                <a href="/seller/chat">Chat</a>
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
                    
                    <!-- BASIC FORM HANDLING - Show message -->
                    <?php if ($form_message): ?>
                        <div id="form-message" class="<?php echo $form_message_type === 'success' ? 'success' : 'error'; ?>">
                            <?php echo htmlspecialchars($form_message); ?>
                        </div>
                    <?php endif; ?>
                    
                    <!-- BASIC FORM HANDLING - Traditional form submit -->
                    <form id="store-update-form" action="/seller/dashboard" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="update_store" value="1">
                        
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
        const descriptionInput = document.getElementById('store_description');
        
        descriptionInput.value = quill.root.innerHTML;

        quill.on('text-change', function() {
            descriptionInput.value = quill.root.innerHTML;
        });

        storeForm.addEventListener('submit', function(e) {
            descriptionInput.value = quill.root.innerHTML;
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