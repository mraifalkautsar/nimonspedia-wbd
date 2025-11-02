<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Produk - Seller Dashboard</title>
    
    <link rel="stylesheet" href="/assets/css/dashboard.css">
    
    <link rel="stylesheet" href="/assets/css/products.css">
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
            </nav>
            <div class="sidebar-footer">
                <a href="/logout">Logout</a>
            </div>
        </div>
        
        <div class="main-content">
            
            <header class="main-header">
                <div class="main-header-title">Daftar Produk</div>
                <a href="/seller/product/add" class="btn-submit">Tambah Produk</a>
            </header>
            
            <main class="main-area">
                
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
                </main>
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
                    const imgSrc = p.main_image_path ? p.main_image_path.replace('public/', '/') : '/assets/img/no-image.png';
                    const card = document.createElement('div');
                    card.className = 'product';
                    card.innerHTML = `
                        <img src="${escapeHtml(imgSrc)}" alt="${escapeHtml(p.product_name || 'Produk')}">
                        <div class="product-body">
                            <div class="product-title">${escapeHtml(p.product_name || '')}</div>
                            <div class="product-meta">
                                <div>${formatPrice(Number(p.price || 0))}</div>
                                <div>Stok: ${Number(p.stock || 0)}</div>
                                <div>Kategori: ${p.category_names ? escapeHtml(p.category_names) : '-'}</div>
                            </div>
                            <div class="product-actions">
                                <a href="/seller/product/edit/${p.product_id}" class="btn-sm btn-edit">Edit</a>
                                <button class="btn-sm btn-delete" data-id="${p.product_id}">Hapus</button>
                            </div>
                        </div>
                    `;
                    productGrid.appendChild(card);
                });

                
                productGrid.querySelectorAll('.btn-delete').forEach(btn => {
                    btn.addEventListener('click', async (e) => {
                        const id = e.currentTarget.getAttribute('data-id');
                        if (!id) return;
                        if (!confirm('Yakin ingin menghapus produk ini?')) return;

                        e.currentTarget.disabled = true;
                        try {
                            const resp = await fetch('/api/seller/product/delete/' + encodeURIComponent(id), {
                                method: 'POST', 
                                credentials: 'same-origin'
                            });
                            const j = await resp.json();
                            if (resp.ok && j.status === 'success') {
                                showAlert(j.message || 'Produk berhasil dihapus', 'success');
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

        loadProducts();
    </script>
</body>
</html>
