<?php require_once __DIR__ . "/../layouts/_header.php"; ?>

<h1>Seller Products</h1>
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
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Daftar Produk - Seller Dashboard</title>
    <link rel="stylesheet" href="/assets/css/style.css" />
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f5f5; color: #333; }
        .container { max-width: 1100px; margin: 32px auto; padding: 0 20px; }
        .header { display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; }
        .header h1 { font-size:24px; }
        .btn { padding:10px 16px; border-radius:8px; font-weight:600; text-decoration:none; display:inline-block; }
        .btn-primary { background:#3498db; color:#fff; }
        .btn-primary:hover { background:#2980b9; }
        .card { background:#fff; border-radius:12px; padding:20px; box-shadow:0 2px 8px rgba(0,0,0,0.06); }
        .grid { display:grid; grid-template-columns: repeat(auto-fill,minmax(260px,1fr)); gap:16px; }
        .product { border:1px solid #eee; border-radius:10px; overflow:hidden; background:#fff; display:flex; flex-direction:column; }
        .product img { width:100%; height:160px; object-fit:cover; background:#fafafa; }
        .product-body { padding:12px; flex:1; display:flex; flex-direction:column; gap:8px; }
        .product-title { font-weight:700; font-size:16px; color:#1a1a1a; }
        .product-meta { font-size:13px; color:#666; display:flex; gap:8px; flex-wrap:wrap; }
        .product-actions { display:flex; gap:8px; margin-top:auto; }
        .btn-sm { padding:8px 10px; border-radius:8px; font-size:13px; cursor:pointer; border:none; }
        .btn-edit { background:#f1c40f; color:#111; }
        .btn-delete { background:#e74c3c; color:#fff; }
        .alert { padding:12px; border-radius:8px; margin-bottom:12px; display:none; }
        .alert-success { background:#d4edda; color:#155724; border:1px solid #c3e6cb; }
        .alert-error { background:#f8d7da; color:#721c24; border:1px solid #f5c6cb; }
        .empty { text-align:center; padding:40px 12px; color:#666; }
        .loading { text-align:center; padding:24px; }
        .loading-spinner { border:3px solid #f3f3f3; border-top:3px solid #3498db; border-radius:50%; width:32px; height:32px; animation:spin 1s linear infinite; margin:0 auto 8px; }
        @keyframes spin { to { transform:rotate(360deg); } }
        .top-controls { display:flex; gap:8px; align-items:center; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Daftar Produk</h1>
            <div class="top-controls">
                <a href="/seller/product/add" class="btn btn-primary">Tambah Produk</a>
            </div>
        </div>

        <div id="alert" class="alert"></div>

        <div class="card">
            <div id="loading" class="loading" style="display:none;">
                <div class="loading-spinner"></div>
                <div>Memuat produk...</div>
            </div>

            <div id="productGrid" class="grid" aria-live="polite"></div>

            <div id="empty" class="empty" style="display:none;">
                Belum ada produk. <a href="/seller/product/add">Tambah produk baru</a>.
            </div>
        </div>
    </div>

    <script>
        const alertBox = document.getElementById('alert');
        const productGrid = document.getElementById('productGrid');
        const loadingEl = document.getElementById('loading');
        const emptyEl = document.getElementById('empty');

        function showAlert(message, type='error') {
            alertBox.textContent = message;
            alertBox.className = 'alert ' + (type === 'success' ? 'alert-success' : 'alert-error');
            alertBox.style.display = 'block';
            setTimeout(() => { alertBox.style.display = 'none'; }, 5000);
        }

        function formatPrice(value) {
            try {
                return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(value);
            } catch (e) {
                return 'Rp ' + (value || 0).toString();
            }
        }

        async function loadProducts() {
            productGrid.innerHTML = '';
            emptyEl.style.display = 'none';
            loadingEl.style.display = 'block';

            try {
                const res = await fetch('/api/seller/products', { method: 'GET', credentials: 'same-origin' });
                const json = await res.json();

                if (!res.ok || json.status !== 'success') {
                    throw new Error(json.message || 'Gagal memuat produk');
                }

                const items = Array.isArray(json.data) ? json.data : [];
                if (items.length === 0) {
                    emptyEl.style.display = 'block';
                    loadingEl.style.display = 'none';
                    return;
                }

                items.forEach(p => {
                    const imgSrc = p.main_image_path ? p.main_image_path : '/assets/img/no-image.png';
                    const card = document.createElement('div');
                    card.className = 'product';
                    card.innerHTML = `
                        <img src="${escapeHtml(imgSrc)}" alt="${escapeHtml(p.product_name || 'Produk')}">
                        <div class="product-body">
                            <div class="product-title">${escapeHtml(p.product_name || '')}</div>
                            <div class="product-meta">
                                <div>${formatPrice(Number(p.price || 0))}</div>
                                <div>Stok: ${Number(p.stock || 0)}</div>
                                <div>Kategori: ${p.category_id ? escapeHtml(String(p.category_id)) : '-'}</div>
                            </div>
                            <div class="product-actions">
                                <button class="btn-sm btn-edit" data-id="${p.product_id}">Edit</button>
                                <button class="btn-sm btn-delete" data-id="${p.product_id}">Hapus</button>
                            </div>
                        </div>
                    `;
                    productGrid.appendChild(card);
                });

                // attach listeners
                productGrid.querySelectorAll('.btn-edit').forEach(btn => {
                    btn.addEventListener('click', (e) => {
                        const id = e.currentTarget.getAttribute('data-id');
                        if (id) window.location.href = '/seller/product/edit/' + encodeURIComponent(id);
                    });
                });

                productGrid.querySelectorAll('.btn-delete').forEach(btn => {
                    btn.addEventListener('click', async (e) => {
                        const id = e.currentTarget.getAttribute('data-id');
                        if (!id) return;
                        if (!confirm('Yakin ingin menghapus produk ini?')) return;

                        // disable buttons while deleting
                        e.currentTarget.disabled = true;
                        try {
                            const resp = await fetch('/api/seller/product/delete/' + encodeURIComponent(id), {
                                method: 'DELETE',
                                credentials: 'same-origin'
                            });
                            const j = await resp.json();
                            if (resp.ok && j.status === 'success') {
                                showAlert(j.message || 'Produk berhasil dihapus', 'success');
                                // reload list
                                loadProducts();
                            } else {
                                throw new Error(j.message || 'Gagal menghapus produk');
                            }
                        } catch (err) {
                            showAlert(err.message || 'Terjadi kesalahan saat menghapus produk');
                        } finally {
                            e.currentTarget.disabled = false;
                        }
                    });
                });

            } catch (err) {
                showAlert(err.message || 'Gagal memuat data produk');
            } finally {
                loadingEl.style.display = 'none';
            }
        }

        function escapeHtml(str) {
            if (typeof str !== 'string') return str;
            return str.replace(/[&<>"'`=\/]/g, function (s) {
                return ({
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#39;',
                    '/': '&#x2F;',
                    '`': '&#x60;',
                    '=': '&#x3D;'
                })[s];
            });
        }

        // initial load
        loadProducts();
    </script>
</body>
</html>

<?php require_once __DIR__ . "/../layouts/_footer.php"; ?>
