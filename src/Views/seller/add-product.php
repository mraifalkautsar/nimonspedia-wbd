<?php require_once __DIR__ . "/../layouts/_header.php"; ?>

<h1>Add Product</h1>
<?php
// Validasi session
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'SELLER') {
    header('Location: /login');
    exit;
}

require_once __DIR__ . '/../../../config/config.php';

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk - Seller Dashboard</title>
    <link rel="stylesheet" href="/assets/css/style.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f5f5;
            color: #333;
        }

        .container {
            max-width: 800px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            padding: 32px;
        }

        .card-header {
            margin-bottom: 24px;
            padding-bottom: 16px;
            border-bottom: 2px solid #f0f0f0;
        }

        .card-header h1 {
            font-size: 24px;
            color: #1a1a1a;
            margin-bottom: 8px;
        }

        .card-header p {
            color: #666;
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 24px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
            font-size: 14px;
        }

        .form-group label .required {
            color: #e74c3c;
        }

        .form-control {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
            transition: all 0.3s;
        }

        .form-control:focus {
            outline: none;
            border-color: #3498db;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
        }

        textarea.form-control {
            resize: vertical;
            min-height: 100px;
            font-family: inherit;
        }

        .file-input-wrapper {
            position: relative;
            overflow: hidden;
            display: inline-block;
            width: 100%;
        }

        .file-input-wrapper input[type=file] {
            position: absolute;
            left: -9999px;
        }

        .file-input-label {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 48px 24px;
            border: 2px dashed #ddd;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s;
            background: #fafafa;
        }

        .file-input-label:hover {
            border-color: #3498db;
            background: #f0f8ff;
        }

        .file-input-label.has-file {
            border-color: #27ae60;
            background: #f0fff4;
        }

        .file-preview {
            display: none;
            margin-top: 16px;
            text-align: center;
        }

        .file-preview img {
            max-width: 300px;
            max-height: 300px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .file-preview-name {
            margin-top: 8px;
            font-size: 14px;
            color: #666;
        }

        .help-text {
            display: block;
            margin-top: 6px;
            font-size: 12px;
            color: #888;
        }

        .btn-group {
            display: flex;
            gap: 12px;
            margin-top: 32px;
        }

        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }

        .btn-primary {
            background: #3498db;
            color: white;
            flex: 1;
        }

        .btn-primary:hover {
            background: #2980b9;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(52, 152, 219, 0.3);
        }

        .btn-primary:disabled {
            background: #bdc3c7;
            cursor: not-allowed;
            transform: none;
        }

        .btn-secondary {
            background: #ecf0f1;
            color: #333;
        }

        .btn-secondary:hover {
            background: #d5dbdb;
        }

        .alert {
            padding: 16px;
            border-radius: 8px;
            margin-bottom: 24px;
            display: none;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .loading {
            display: none;
            text-align: center;
            margin: 16px 0;
        }

        .loading-spinner {
            border: 3px solid #f3f3f3;
            border-top: 3px solid #3498db;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: spin 1s linear infinite;
            margin: 0 auto;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
    <div class="container">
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
                    <label for="description">Deskripsi Produk</label>
                    <textarea 
                        id="description" 
                        name="description" 
                        class="form-control"
                        placeholder="Jelaskan detail produk Anda..."
                    ></textarea>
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
                    <label for="category_id">
                        Kategori <span class="required">*</span>
                    </label>
                    <select id="category_id" name="category_id" class="form-control" required>
                        <option value="">-- Pilih Kategori --</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= htmlspecialchars($cat['category_id']) ?>">
                                <?= htmlspecialchars($cat['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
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
                    <button type="submit" class="btn btn-primary" id="submitBtn">
                        Tambah Produk
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const form = document.getElementById('addProductForm');
        const fileInput = document.getElementById('main_image');
        const fileLabel = document.getElementById('fileLabel');
        const filePreview = document.getElementById('filePreview');
        const previewImage = document.getElementById('previewImage');
        const fileName = document.getElementById('fileName');
        const alert = document.getElementById('alert');
        const loading = document.getElementById('loading');
        const submitBtn = document.getElementById('submitBtn');

        // Preview gambar
        fileInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                // Validasi ukuran file
                if (file.size > 2 * 1024 * 1024) {
                    showAlert('Ukuran file maksimal 2MB', 'error');
                    fileInput.value = '';
                    return;
                }

                // Validasi tipe file
                const validTypes = ['image/jpeg', 'image/png', 'image/webp'];
                if (!validTypes.includes(file.type)) {
                    showAlert('Tipe file harus JPG, PNG, atau WEBP', 'error');
                    fileInput.value = '';
                    return;
                }

                // Tampilkan preview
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

        // Submit form
        form.addEventListener('submit', async function(e) {
            e.preventDefault();

            // Validasi form
            if (!form.checkValidity()) {
                showAlert('Mohon lengkapi semua field yang wajib diisi', 'error');
                return;
            }

            // Tampilkan loading
            loading.style.display = 'block';
            submitBtn.disabled = true;
            alert.style.display = 'none';

            // Kirim data
            const formData = new FormData(form);

            try {
                const response = await fetch('/api/seller/product/add', {
                    method: 'POST',
                    body: formData
                });

                const result = await response.json();

                if (response.ok && result.status === 'success') {
                    showAlert(result.message, 'success');
                    form.reset();
                    filePreview.style.display = 'none';
                    fileLabel.classList.remove('has-file');
                    
                    // Redirect ke halaman produk setelah 1.5 detik
                    setTimeout(() => {
                        window.location.href = '/seller/products';
                    }, 1500);
                } else {
                    showAlert(result.message || 'Terjadi kesalahan saat menambah produk', 'error');
                    submitBtn.disabled = false;
                }
            } catch (error) {
                showAlert('Terjadi kesalahan koneksi. Silakan coba lagi.', 'error');
                submitBtn.disabled = false;
            } finally {
                loading.style.display = 'none';
            }
        });

        function showAlert(message, type) {
            alert.textContent = message;
            alert.className = 'alert alert-' + type;
            alert.style.display = 'block';
            
            // Auto hide setelah 5 detik
            setTimeout(() => {
                alert.style.display = 'none';
            }, 5000);
        }

        // Format input harga dengan pemisah ribuan
        document.getElementById('price').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            e.target.value = value;
        });
    </script>
</body>
</html>
<?php require_once __DIR__ . "/../layouts/_footer.php"; ?>
