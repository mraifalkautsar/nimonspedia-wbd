<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
if (!isset($_SESSION['user']['user_id']) || !isset($_SESSION['user']['role']) || $_SESSION['user']['role'] !== 'SELLER') {
    header('Location: /login');
    exit;
}
require_once __DIR__ . '/../../../config/config.php';

$product_id = null;
$path = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
$segments = explode('/', $path);
if (isset($segments[3])) {
    $product_id = (int)$segments[3];
}

if (empty($product_id)) {
    header('Location: /seller/products');
    exit;
}

$store_id = isset($_SESSION['store_id']) ? (int)$_SESSION['store_id'] : null;
if (empty($store_id)) {
    header('Location: /seller/products');
    exit;
}

$prod_stmt = $pdo->prepare("
    SELECT p.*, c.category_id
    FROM products p
    LEFT JOIN category_item c ON p.product_id = c.product_id
    WHERE p.product_id = ? AND p.store_id = ? AND p.deleted_at IS NULL
    LIMIT 1
");
$prod_stmt->execute([$product_id, $store_id]);
$product = $prod_stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    header('Location: /seller/products');
    exit;
}

$categories_query = $pdo->query("SELECT category_id, name FROM categories ORDER BY name ASC");
$categories = $categories_query->fetchAll(PDO::FETCH_ASSOC);

$name = htmlspecialchars($product['product_name'] ?? '', ENT_QUOTES, 'UTF-8');
$description = $product['description'] ?? ''; 
$price = htmlspecialchars($product['price'] ?? '', ENT_QUOTES, 'UTF-8');
$stock = htmlspecialchars($product['stock'] ?? '', ENT_QUOTES, 'UTF-8');
$selected_category = (int)($product['category_id'] ?? 0);
$current_image = $product['main_image_path'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk - Seller Dashboard</title>
    
    <link rel="stylesheet" href="/assets/css/dashboard.css">
    <link rel="stylesheet" href="/assets/css/forms.css">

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
                <a href="/seller/dashboard">Dashboard</a>
                <a href="/seller/products" class="active">Products</a> <a href="/seller/orders">Orders</a>
                <a href="/seller/chat">Chat</a>
            </nav>
            <div class="sidebar-footer">
                <a href="/logout">Logout</a>
            </div>
        </div>
        
        <div class="main-content">
            
            <header class="main-header">
                <div class="main-header-title">Edit Produk</div>
            </header>
            
            <main class="main-area">
                
                <div class="card">
                    <div class="card-header">
                        <h1>Edit Produk</h1>
                        <p>Ubah detail produk. Biarkan foto kosong jika tidak ingin mengubah gambar.</p>
                    </div>

                    <div id="alert" class="alert"></div>
                    <div class="loading" id="loading">
                        <div class="loading-spinner"></div>
                        <p>Menyimpan perubahan...</p>
                    </div>

                    <form id="editProductForm" enctype="multipart/form-data" method="post" action="/api/seller/product/update/<?= $product_id ?>">
                        <div class="form-group">
                            <label for="product_name">
                                Nama Produk <span class="required">*</span>
                            </label>
                            <input 
                                type="text" 
                                id="product_name" 
                                name="product_name" 
                                class="form-control" 
                                maxlength="200"
                                required
                                value="<?= $name ?>"
                            >
                            <small class="help-text">Maksimal 200 karakter</small>
                        </div>

                        <div class="form-group">
                            <label for="description-editor">Deskripsi Produk</label>
                            <div id="description-editor"><?= $description ?></div>
                            <input type="hidden" id="description" name="description">
                        </div>

                        <div class="form-group">
                            <label for="price">
                                Harga <span class="required">*</span>
                            </label>
                            <input 
                                type="number" 
                                id="price" 
                                name="price" 
                                class="form-control" 
                                min="1000"
                                required
                                value="<?= $price ?>"
                            >
                            <small class="help-text">Harga minimal Rp 1.000</small>
                        </div>

                        <div class="form-group">
                            <label for="stock">
                                Stok <span class="required">*</span>
                            </label>
                            <input 
                                type="number" 
                                id="stock" 
                                name="stock" 
                                class="form-control" 
                                min="0"
                                required
                                value="<?= $stock ?>"
                            >
                            <small class="help-text">Jumlah stok tersedia</small>
                        </div>

                        <div class="form-group">
                            <label class="form-label">
                                Kategori <span class="required">*</span>
                            </label>
                            <div class="checkbox-group" style="max-height: 200px; overflow-y: auto; border: 1px solid #ddd; padding: 10px; border-radius: 8px;">
                                <?php if (isset($categories) && isset($current_category_ids)): ?>
                                    <?php foreach ($categories as $cat): ?>
                                        <?php
                                            // Cek apakah ID kategori ini ada di daftar kategori yang sudah dipilih
                                            $checked = in_array($cat['category_id'], $current_category_ids) ? 'checked' : '';
                                        ?>
                                        <label style="display: block; margin-bottom: 5px;">
                                            <input type="checkbox" name="category_ids[]" value="<?= htmlspecialchars($cat['category_id']) ?>" <?= $checked ?>>
                                            <?= htmlspecialchars($cat['name']) ?>
                                        </label>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <p>Tidak ada kategori ditemukan.</p>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="main_image">
                                Foto Produk
                            </label>
                            <div class="file-input-wrapper">
                                <input 
                                    type="file" 
                                    id="main_image" 
                                    name="main_image" 
                                    accept="image/jpeg,image/png,image/webp"
                                >
                                <label for="main_image" class="file-input-label" id="fileLabel">
                                    <div>
                                        <svg width="48" height="48" fill="#999" viewBox="0 0 24 24">
                                            <path d="M9 16h6v-6h4l-7-7-7 7h4zm-4 2h14v2H5z"/>
                                        </svg>
                                        <p style="margin-top: 12px; color: #666;">Klik untuk mengganti gambar</p>
                                        <small style="color: #999;">JPG, PNG, atau WEBP (Max: 2MB). Kosongkan jika tidak ingin mengganti.</small>
                                    </div>
                                </label>
                            </div>

                            <div class="file-preview" id="filePreview" style="<?= $current_image ? 'display:block' : 'display:none' ?>">
                                <img id="previewImage" src="<?= str_replace('public/', '/', htmlspecialchars($current_image ?: '', ENT_QUOTES, 'UTF-8')) ?>" alt="Preview">
                                <p class="file-preview-name" id="fileName"><?= $current_image ? basename($current_image) : '' ?></p>
                            </div>
                        </div>

                        <div class="btn-group">
                            <a href="/seller/products" class="btn btn-secondary">Batal</a>
                            <button type="submit" class="btn btn-primary" id="submitBtn">
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
                </main>
        </div>
    </div>

    <script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>
    <script>
        var quill = new Quill('#description-editor', {
            theme: 'snow'
        });
    
        const form = document.getElementById('editProductForm');
        const fileInput = document.getElementById('main_image');
        const fileLabel = document.getElementById('fileLabel');
        const filePreview = document.getElementById('filePreview');
        const previewImage = document.getElementById('previewImage');
        const fileName = document.getElementById('fileName');
        const alertBox = document.getElementById('alert');
        const loading = document.getElementById('loading');
        const submitBtn = document.getElementById('submitBtn');

        const descriptionInput = document.getElementById('description');
        
        descriptionInput.value = quill.root.innerHTML;

        quill.on('text-change', function() {
            descriptionInput.value = quill.root.innerHTML;
        });

        fileInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                if (file.size > 2 * 1024 * 1024) {
                    showAlert('Ukuran file maksimal 2MB', 'error');
                    fileInput.value = '';
                    return;
                }
                const validTypes = ['image/jpeg', 'image/png', 'image/webp'];
                if (!validTypes.includes(file.type)) {
                    showAlert('Tipe file harus JPG, PNG, atau WEBP', 'error');
                    fileInput.value = '';
                    return;
                }
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewImage.src = e.target.result;
                    fileName.textContent = file.name;
                    filePreview.style.display = 'block';
                    fileLabel.classList.add('has-file');
                };
                reader.readAsDataURL(file);
            }
        });

        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            descriptionInput.value = quill.root.innerHTML;
            
            if (!form.checkValidity()) {
                showAlert('Mohon lengkapi semua field yang wajib diisi', 'error');
                return;
            }
            
            loading.style.display = 'block';
            submitBtn.disabled = true;
            alertBox.style.display = 'none';
            
            const formData = new FormData(form);
            const action = form.getAttribute('action');

            const xhr = new XMLHttpRequest();
            
            xhr.open('POST', action, true);
            
            xhr.onload = function() {
                loading.style.display = 'none';
                
                if (xhr.status >= 200 && xhr.status < 300) {
                    try {
                        const result = JSON.parse(xhr.responseText);
                        
                        if (result.status === 'success') {
                            showAlert(result.message, 'success');
                            setTimeout(() => {
                                window.location.href = '/seller/products';
                            }, 1200);
                        } else {
                            showAlert(result.message || 'Terjadi kesalahan saat menyimpan perubahan', 'error');
                            submitBtn.disabled = false;
                        }
                    } catch (e) {
                        showAlert('Gagal memproses respons server.', 'error');
                        submitBtn.disabled = false;
                    }
                } else {
                    showAlert('Terjadi kesalahan server: ' + xhr.statusText, 'error');
                    submitBtn.disabled = false;
                }
            };
            
            xhr.onerror = function() {
                loading.style.display = 'none';
                showAlert('Terjadi kesalahan koneksi. Silakan coba lagi.', 'error');
                submitBtn.disabled = false;
            };
            
            xhr.send(formData);
        });

        function showAlert(message, type) {
            alertBox.textContent = message;
            alertBox.className = 'alert alert-' + type;
            alertBox.style.display = 'block';
            setTimeout(() => { alertBox.style.display = 'none'; }, 5000);
        }

        document.getElementById('price').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            e.target.value = value;
        });
    </script>
</body>
</html>