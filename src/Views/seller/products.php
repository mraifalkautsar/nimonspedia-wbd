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
<?php
$pdo = \Core\Database::getInstance(); 
?>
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

            <form class="filter-bar" id="filterForm">
                <div class="filter-group">
                    <label for="searchInput">Cari Produk</label>
                    <input 
                        type="search" 
                        id="searchInput" 
                        name="search"
                        class="filter-control" 
                        placeholder="Masukkan nama produk..."
                    >
                </div>
                
                <div class="filter-group">
                    <label for="categoryFilter">Kategori</label>
                    <select id="categoryFilter" name="category_id" class="filter-control">
                        <option value="">Semua Kategori</option>
                        <?php
                        // Query categories untuk dropdown
                        $categories_query = $pdo->query("SELECT category_id, name FROM categories ORDER BY name ASC");
                        $categories = $categories_query->fetchAll(PDO::FETCH_ASSOC);
                        foreach ($categories as $cat) {
                            echo '<option value="' . htmlspecialchars($cat['category_id']) . '">' 
                                . htmlspecialchars($cat['name']) . '</option>';
                        }
                        ?>
                    </select>
                </div>
                
                <div class="filter-group">
                    <label for="sortBy">Urutkan</label>
                    <select id="sortBy" name="sort" class="filter-control">
                        <option value="product_name">Nama (A-Z)</option>
                        <option value="product_name_desc">Nama (Z-A)</option>
                        <option value="price">Harga (Terendah)</option>
                        <option value="price_desc">Harga (Tertinggi)</option>
                        <option value="stock">Stok (Terendah)</option>
                        <option value="stock_desc">Stok (Tertinggi)</option>
                    </select>
                </div>
                
                <button type="submit" class="btn-filter">Cari</button>
            </form>
            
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

        const searchInput = document.getElementById('searchInput');
        const categoryFilter = document.getElementById('categoryFilter');
        const sortBy = document.getElementById('sortBy');
        const filterForm = document.getElementById('filterForm');

        let debounceTimer;

        // Function untuk build query string dari filters
        function buildQueryString() {
            const params = new URLSearchParams();
            
            const search = searchInput.value.trim();
            if (search) {
                params.append('search', search);
            }
            
            const category = categoryFilter.value;
            if (category) {
                params.append('category_id', category);
            }
            
            const sort = sortBy.value;
            if (sort) {
                // Parse sort value (e.g., "price_desc" -> sort_by=price, sort_order=DESC)
                if (sort.endsWith('_desc')) {
                    params.append('sort_by', sort.replace('_desc', ''));
                    params.append('sort_order', 'DESC');
                } else {
                    params.append('sort_by', sort);
                    params.append('sort_order', 'ASC');
                }
            }
            
            return params.toString();
        }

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

            const queryString = buildQueryString();
            const url = '/api/seller/products' + (queryString ? '?' + queryString : '');

            const xhr = new XMLHttpRequest();
            xhr.open('GET', url, true);
            
            xhr.onload = function() {
                loadingEl.style.display = 'none';
                
                if (xhr.status >= 200 && xhr.status < 300) {
                    try {
                        const json = JSON.parse(xhr.responseText);
                        
                        if (json.status !== 'success') {
                            throw new Error(json.message || 'Gagal memuat produk');
                        }

                        const items = Array.isArray(json.data) ? json.data : [];
                        if (items.length === 0) {
                            emptyEl.style.display = 'block';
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
                            btn.addEventListener('click', function(e) {
                                const id = e.currentTarget.getAttribute('data-id');
                                if (!id) return;
                                if (!confirm('Yakin ingin menghapus produk ini?')) return;

                                e.currentTarget.disabled = true;
                                
                                const xhrDelete = new XMLHttpRequest();
                                xhrDelete.open('POST', '/api/seller/product/delete/' + encodeURIComponent(id), true);
                                
                                xhrDelete.onload = function() {
                                    if (xhrDelete.status >= 200 && xhrDelete.status < 300) {
                                        try {
                                            const j = JSON.parse(xhrDelete.responseText);
                                            
                                            if (j.status === 'success') {
                                                showAlert(j.message || 'Produk berhasil dihapus', 'success');
                                                loadProducts();
                                            } else {
                                                throw new Error(j.message || 'Gagal menghapus produk');
                                            }
                                        } catch (err) {
                                            showAlert(err.message || 'Terjadi kesalahan saat menghapus produk');
                                            e.currentTarget.disabled = false;
                                        }
                                    } else {
                                        showAlert('HTTP error! status: ' + xhrDelete.status);
                                        e.currentTarget.disabled = false;
                                    }
                                };
                                
                                xhrDelete.onerror = function() {
                                    showAlert('Terjadi kesalahan saat menghapus produk');
                                    e.currentTarget.disabled = false;
                                };
                                
                                xhrDelete.send();
                            });
                        });

                    } catch (err) {
                        showAlert(err.message || 'Gagal memuat data produk');
                    }
                } else {
                    showAlert('HTTP error! status: ' + xhr.status);
                }
            };
            
            xhr.onerror = function() {
                loadingEl.style.display = 'none';
                showAlert('Gagal memuat data produk');
            };
            
            xhr.send();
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

        filterForm.addEventListener('submit', function(e) {
            e.preventDefault();
            loadProducts();
        });

        searchInput.addEventListener('input', function() {
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(() => {
                loadProducts();
            }, 500);
        });

        // Category filter 
        categoryFilter.addEventListener('change', function() {
            loadProducts();
        });

        // Sort
        sortBy.addEventListener('change', function() {
            loadProducts();
        });

        loadProducts();
    </script>
</body>
</html>
