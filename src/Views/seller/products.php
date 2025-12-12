<?php
$search = $_GET['search'] ?? '';
$category_id = $_GET['category_id'] ?? '';
$sort_by = $_GET['sort_by'] ?? 'product_name';
$sort_order = $_GET['sort_order'] ?? 'ASC';

$selected_sort = $sort_by;
if ($sort_order === 'DESC') {
    $selected_sort .= '_desc';
}
?>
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
                <a href="/seller/products" class="active">Products</a>
                <a href="/seller/orders">Orders</a>
                <a href="/seller/chat">Chat</a>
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

            <form class="filter-bar" id="filterForm" method="GET" action="/seller/products">
                <div class="filter-group">
                    <label for="searchInput">Cari Produk</label>
                    <input 
                        type="search" 
                        id="searchInput" 
                        name="search"
                        class="filter-control" 
                        placeholder="Masukkan nama produk..."
                        value="<?php echo htmlspecialchars($search); ?>"
                    >
                </div>
                
                <div class="filter-group">
                    <label for="categoryFilter">Kategori</label>
                    <select id="categoryFilter" name="category_id" class="filter-control">
                        <option value="">Semua Kategori</option>
                        <?php
                        $categories_query = $pdo->query("SELECT category_id, name FROM categories ORDER BY name ASC");
                        $categories = $categories_query->fetchAll(PDO::FETCH_ASSOC);
                        foreach ($categories as $cat) {
                            $selected = ($category_id == $cat['category_id']) ? 'selected' : '';
                            echo '<option value="' . htmlspecialchars($cat['category_id']) . '" ' . $selected . '>' 
                                . htmlspecialchars($cat['name']) . '</option>';
                        }
                        ?>
                    </select>
                </div>
                
                <div class="filter-group">
                    <label for="sortBy">Urutkan</label>
                    <select id="sortBy" name="sort" class="filter-control">
                        <option value="product_name" <?php echo $selected_sort === 'product_name' ? 'selected' : ''; ?>>
                            Nama (A-Z)
                        </option>
                        <option value="product_name_desc" <?php echo $selected_sort === 'product_name_desc' ? 'selected' : ''; ?>>
                            Nama (Z-A)
                        </option>
                        <option value="price" <?php echo $selected_sort === 'price' ? 'selected' : ''; ?>>
                            Harga (Terendah)
                        </option>
                        <option value="price_desc" <?php echo $selected_sort === 'price_desc' ? 'selected' : ''; ?>>
                            Harga (Tertinggi)
                        </option>
                        <option value="stock" <?php echo $selected_sort === 'stock' ? 'selected' : ''; ?>>
                            Stok (Terendah)
                        </option>
                        <option value="stock_desc" <?php echo $selected_sort === 'stock_desc' ? 'selected' : ''; ?>>
                            Stok (Tertinggi)
                        </option>
                    </select>
                </div>
                
                <button type="submit" class="btn-filter">Cari</button>
                <?php if ($search || $category_id): ?>
                    <a href="/seller/products" class="btn-filter" style="background: #6c757d;">Reset</a>
                <?php endif; ?>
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

        const urlParams = new URLSearchParams(window.location.search);
        const currentSearch = urlParams.get('search') || '';
        const currentCategory = urlParams.get('category_id') || '';
        const currentSort = urlParams.get('sort') || 'product_name';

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

        function buildQueryString() {
            const params = new URLSearchParams();
            
            if (currentSearch) {
                params.append('search', currentSearch);
            }
            
            if (currentCategory) {
                params.append('category_id', currentCategory);
            }
            
            if (currentSort) {
                if (currentSort.endsWith('_desc')) {
                    params.append('sort_by', currentSort.replace('_desc', ''));
                    params.append('sort_order', 'DESC');
                } else {
                    params.append('sort_by', currentSort);
                    params.append('sort_order', 'ASC');
                }
            }
            
            return params.toString();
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
                        const items = Array.isArray(json.data) ? json.data : [];
                        
                        const sellerHasActiveAuction = json.meta ? json.meta.seller_has_active_auction : false;

                        if (items.length === 0) {
                            emptyEl.style.display = 'block';
                            return;
                        }

                        items.forEach(p => {
                            const imgSrc = p.main_image_path ? p.main_image_path.replace('public/', '/') : '/assets/img/no-image.png';
                            
                            let badgeHtml = '';
                            let actionButtons = '';
                            let auctionBtn = '';
                            const auctionStatus = p.auction_status; 
                            const isAuctionMode = (auctionStatus === 'active' || auctionStatus === 'scheduled');

                            if (isAuctionMode) {
                                if (auctionStatus === 'active') {
                                    badgeHtml = `<div class="badge-active">Sedang Dilelang</div>`;
                                } else {
                                    badgeHtml = `<div class="badge-scheduled">Lelang Terjadwal</div>`;
                                }
                                
                                let btnDetail = `<a href="/seller/product/${p.product_id}" class="btn-sm btn-view" style="background-color: #17a2b8; color: white; text-decoration: none;">Detail & Review</a>`;
                                
                                let btnCancel = '';
                                if (p.auction_can_cancel) {
                                    btnCancel = `<button class="btn-sm btn-delete" onclick="cancelAuction(${p.product_id})" style="background-color: #dc3545;">Batal Lelang</button>`;
                                } else {
                                    btnCancel = `<button class="btn-sm btn-disabled" disabled title="Sudah ada bidder, tidak bisa cancel" style="background:#ccc; cursor:not-allowed;">Batal Lelang</button>`;
                                }

                                actionButtons = `
                                    ${btnDetail}
                                    ${btnCancel}
                                `;
                            } else {
                                if (sellerHasActiveAuction) {
                                    auctionBtn = `<button class="btn-sm btn-disabled" disabled title="Selesaikan lelang aktif Anda terlebih dahulu">Jadikan Lelang</button>`;
                                } else {
                                    auctionBtn = `<a href="/seller/auction/add?product_id=${p.product_id}" class="btn-sm btn-auction">Jadikan Lelang</a>`;
                                }

                                actionButtons = `
                                    ${auctionBtn}
                                    <a href="/seller/product/${p.product_id}" class="btn-sm btn-view" style="background-color: #17a2b8; color: white; text-decoration: none;">Detail & Review</a>
                                    <a href="/seller/product/edit/${p.product_id}" class="btn-sm btn-edit">Edit</a>
                                    <button class="btn-sm btn-delete" data-id="${p.product_id}">Hapus</button>
                                `;
                            }

                            const card = document.createElement('div');
                            card.className = 'product';
                            card.innerHTML = `
                                <img src="${escapeHtml(imgSrc)}" alt="${escapeHtml(p.product_name || 'Produk')}" loading="lazy">
                                <div class="product-body">
                                    ${badgeHtml}
                                    <div class="product-title">${escapeHtml(p.product_name || '')}</div>
                                    <div class="product-meta">
                                        <div>${formatPrice(Number(p.price || 0))}</div>
                                        <div>Stok: ${Number(p.stock || 0)}</div>
                                    </div>
                                    <div class="product-actions" style="display: flex; gap: 5px; flex-wrap: wrap; margin-top:10px;">
                                        ${actionButtons}
                                    </div>
                                </div>
                            `;
                            productGrid.appendChild(card);
                        });

                        attachDeleteListeners();

                    } catch (err) {
                        console.error(err);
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

        function cancelAuction(productId) {
            if (!confirm("Apakah Anda yakin ingin membatalkan lelang ini?")) return;

            const formData = new FormData();
            formData.append('product_id', productId);

            const xhr = new XMLHttpRequest();
            xhr.open('POST', '/api/seller/auction/cancel', true);
            
            xhr.onload = function() {
                if (xhr.status >= 200 && xhr.status < 300) {
                    try {
                        const res = JSON.parse(xhr.responseText);
                        if (res.status === 'success') {
                            showAlert('Lelang berhasil dibatalkan', 'success');
                            loadProducts(); // Reload grid
                        } else {
                            showAlert(res.message);
                        }
                    } catch (e) { showAlert("Error parsing response"); }
                } else {
                    showAlert("Gagal membatalkan lelang. Server error.");
                }
            };
            xhr.send(formData);
        }

        function attachDeleteListeners() {
            productGrid.querySelectorAll('.btn-delete:not(.btn-disabled)').forEach(btn => {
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
                                showAlert(err.message);
                                e.currentTarget.disabled = false;
                            }
                        } else {
                            showAlert('HTTP error! status: ' + xhrDelete.status);
                        }
                    };
                    xhrDelete.send();
                });
            });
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