<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
if (!isset($_SESSION['user']['user_id']) || !isset($_SESSION['user']['role']) || $_SESSION['user']['role'] !== 'SELLER') {
    header('Location: /login');
    exit;
}
require_once __DIR__ . '/../../../config/config.php';

$categories_query = $pdo->query("SELECT category_id, name FROM categories ORDER BY name ASC");
$categories = $categories_query->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk - Seller Dashboard</title>
    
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
                <div class="main-header-title">Tambah Produk Baru</div>
            </header>
            
            <main class="main-area">
                
                <div class="card">
                    <div class="card-header">
                        <h1>Tambah Produk Baru</h1>
                        <p>Lengkapi form di bawah untuk menambahkan produk ke toko Anda</p>
                    </div>

                    <div id="alert" class="alert"></div>
                    <div class="loading" id="loading">
                        <div class="loading-spinner"></div>
                        <p>Mengunggah produk...</p>
                    </div>

                    <form id="addProductForm" enctype="multipart/form-data">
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
                                placeholder="Contoh: Kemeja Batik Pria"
                            >
                            <small class="help-text">Maksimal 200 karakter</small>
                        </div>

                        <div class="form-group">
                            <label for="description-editor">Deskripsi Produk</label>
                            <div id="description-editor">
                                <p>Jelaskan detail produk Anda...</p>
                            </div>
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
                                placeholder="Contoh: 150000"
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
                                placeholder="Contoh: 100"
                            >
                            <small class="help-text">Jumlah stok tersedia</small>
                        </div>

                        <div class="form-group">
                            <label class="form-label">
                                Kategori <span class="required">*</span>
                            </label>
                            <div class="checkbox-group" style="max-height: 200px; overflow-y: auto; border: 1px solid #ddd; padding: 10px; border-radius: 8px;">
                                <?php if (isset($categories)): ?>
                                    <?php foreach ($categories as $cat): ?>
                                        <label style="display: block; margin-bottom: 5px;">
                                            <input type="checkbox" name="category_ids[]" value="<?= htmlspecialchars($cat['category_id']) ?>">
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
                                Foto Produk <span class="required">*</span>
                            </label>
                            <div class="file-input-wrapper">
                                <input 
                                    type="file" 
                                    id="main_image" 
                                    name="main_image" 
                                    accept="image/jpeg,image/png,image/webp"
                                    required
                                >
                                <label for="main_image" class="file-input-label" id="fileLabel">
                                    <div>
                                        <svg width="48" height="48" fill="#999" viewBox="0 0 24 24">
                                            <path d="M9 16h6v-6h4l-7-7-7 7h4zm-4 2h14v2H5z"/>
                                        </svg>
                                        <p style="margin-top: 12px; color: #666;">Klik untuk upload gambar</p>
                                        <small style="color: #999;">JPG, PNG, atau WEBP (Max: 2MB)</small>
                                    </div>
                                </label>
                            </div>
                            <div class="file-preview" id="filePreview">
                                <img id="previewImage" src="" alt="Preview">
                                <p class="file-preview-name" id="fileName"></p>
                            </div>
                        </div>

                        <div class="btn-group">
                            <a href="/seller/products" class="btn btn-secondary">Batal</a>
                            <button type="submit" class="btn-primary" id="submitBtn">
                                Tambah Produk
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
            theme: 'snow',
            placeholder: 'Jelaskan detail produk Anda...'
        });
        quill.setContents([]); 

        const form = document.getElementById('addProductForm');
        const fileInput = document.getElementById('main_image');
        const fileLabel = document.getElementById('fileLabel');
        const filePreview = document.getElementById('filePreview');
        const previewImage = document.getElementById('previewImage');
        const fileName = document.getElementById('fileName');
        const alert = document.getElementById('alert');
        const loading = document.getElementById('loading');
        const submitBtn = document.getElementById('submitBtn');
        
        const descriptionInput = document.getElementById('description');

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

        form.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            descriptionInput.value = quill.root.innerHTML;
            
            if (!form.checkValidity()) {
                showAlert('Mohon lengkapi semua field yang wajib diisi', 'error');
                return;
            }
            loading.style.display = 'block';
            submitBtn.disabled = true;
            alert.style.display = 'none';
            const formData = new FormData(form);

            const xhr = new XMLHttpRequest();

            xhr.open('POST', '/api/seller/product/add', true);

            xhr.onload = function() {
                loading.style.display = 'none';

                if (xhr.status >= 200 && xhr.status < 300) {
                    try {
                        const result = JSON.parse(xhr.responseText); 
                        
                        if (result.status === 'success') {
                            showAlert(result.message, 'success');
                            form.reset();
                            
                            quill.setContents([]);
                            
                            filePreview.style.display = 'none';
                            fileLabel.classList.remove('has-file');
                            setTimeout(() => {
                                window.location.href = '/seller/products';
                            }, 1500);
                        } else {
                            showAlert(result.message || 'Terjadi kesalahan saat menambah produk', 'error');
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
            alert.textContent = message;
            alert.className = 'alert alert-' + type;
            alert.style.display = 'block';
            setTimeout(() => {
                alert.style.display = 'none';
            }, 5000);
        }

        document.getElementById('price').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            e.target.value = value;
        });
    </script>
</body>
</html>