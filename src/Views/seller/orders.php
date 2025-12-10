<?php
$search = $_GET['search'] ?? '';
$status = $_GET['status'] ?? '';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pesanan - Seller Dashboard</title>
    
    <link rel="stylesheet" href="/assets/css/dashboard.css">
    <link rel="stylesheet" href="/assets/css/orders.css">
</head>
<body class="body"> 

    <div class="layout-container">
        
        <div class="sidebar">
            <div class="sidebar-header">
                <div class="sidebar-logo">nimonspedia</div>
            </div>
            <nav class="sidebar-nav">
                <a href="/seller/dashboard">Dashboard</a>
                <a href="/seller/products">Products</a>
                <a href="/seller/orders" class="active">Orders</a>
                <a href="/seller/chat">Chat</a>
            </nav>
            <div class="sidebar-footer">
                <a href="/logout">Logout</a>
            </div>
        </div>
        
        <div class="main-content">
            
            <header class="main-header">
                <div class="main-header-title">Daftar Pesanan</div>
            </header>
            
            <main class="main-area">
                
                <form class="filter-bar" id="filterForm" method="GET" action="/seller/orders">
                    <div class="filter-group">
                        <label for="search">Cari Pesanan</label>
                        <input 
                            type="search" 
                            id="search" 
                            name="search" 
                            class="filter-control" 
                            placeholder="Masukkan ID Pesanan..."
                            value="<?php echo htmlspecialchars($search); ?>"
                        >
                    </div>
                    <div class="filter-group">
                        <label for="status">Status</label>
                        <select id="status" name="status" class="filter-control">
                            <option value="">Semua Status</option>
                            <option value="waiting_approval" <?php echo $status === 'waiting_approval' ? 'selected' : ''; ?>>
                                Menunggu Konfirmasi
                            </option>
                            <option value="approved" <?php echo $status === 'approved' ? 'selected' : ''; ?>>
                                Disetujui
                            </option>
                            <option value="on_delivery" <?php echo $status === 'on_delivery' ? 'selected' : ''; ?>>
                                Dalam Pengiriman
                            </option>
                            <option value="received" <?php echo $status === 'received' ? 'selected' : ''; ?>>
                                Selesai
                            </option>
                            <option value="rejected" <?php echo $status === 'rejected' ? 'selected' : ''; ?>>
                                Ditolak
                            </option>
                        </select>
                    </div>
                    <button type="submit" class="btn-filter">Cari</button>
                    <?php if ($search || $status): ?>
                        <a href="/seller/orders" class="btn-filter" style="background: #6c757d;">Reset</a>
                    <?php endif; ?>
                </form>

                <div id="alert" style="display:none;" class="alert-error"></div>

                <div class="orders-table-container">
                    
                    <div id="loading" class="loading">
                        <div class="loading-spinner"></div>
                        <div>Memuat pesanan...</div>
                    </div>

                    <table class="orders-table" id="ordersTable" style="display:none;">
                        <thead>
                            <tr>
                                <th>ID Pesanan</th>
                                <th>Tanggal</th>
                                <th>Pembeli</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="ordersTableBody">
                        </tbody>
                    </table>

                    <div id="empty" class="empty" style="display:none;">
                        Tidak ada pesanan yang ditemukan.
                    </div>
                </div>

                <div class="pagination" id="pagination"></div>
                
            </main>
        </div>
    </div>

    <script>
        const alertBox = document.getElementById('alert');
        const table = document.getElementById('ordersTable');
        const tableBody = document.getElementById('ordersTableBody');
        const loadingEl = document.getElementById('loading');
        const emptyEl = document.getElementById('empty');
        const paginationEl = document.getElementById('pagination');
        
        let currentPage = <?php echo $page; ?>;
        let currentStatus = '<?php echo addslashes($status); ?>';
        let currentSearch = '<?php echo addslashes($search); ?>';

        function showAlert(message, type='error') {
            alertBox.textContent = message;
            alertBox.className = (type === 'success' ? 'alert-success' : 'alert-error');
            alertBox.style.display = 'block';
            setTimeout(() => { alertBox.style.display = 'none'; }, 5000);
        }

        function formatPrice(value) {
            const numericValue = Number(value); 
            
            if (isNaN(numericValue)) {
                return 'Rp 0';
            }
            
            try {
                return new Intl.NumberFormat('id-ID', { 
                    style: 'currency', 
                    currency: 'IDR', 
                    maximumFractionDigits: 0 
                }).format(numericValue);
            } catch (e) { 
                return 'Rp ' + numericValue; 
            }
        }

        function formatDate(dateString) {
            try {
                const date = new Date(dateString);
                return date.toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' });
            } catch (e) { return dateString; }
        }

        function formatTimestamp(dateString) {
            try {
                const date = new Date(dateString);
                return date.toLocaleDateString('id-ID', { 
                    day: '2-digit', month: 'short', year: 'numeric', 
                    hour: '2-digit', minute: '2-digit' 
                });
            } catch (e) { return dateString; }
        }

        function escapeHtml(str) {
            if (typeof str !== 'string') return str;
            return str.replace(/[&<>"'`=\/]/g, s => ({
                '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;',
                '/': '&#x2F;', '`': '&#x60;', '=': '&#x3D;'
            })[s]);
        }
        
        async function loadOrders(page = 1, status = '', search = '') {
            table.style.display = 'none';
            emptyEl.style.display = 'none';
            loadingEl.style.display = 'block';
            tableBody.innerHTML = '';
            paginationEl.innerHTML = '';
            
            currentPage = page;
            currentStatus = status;
            currentSearch = search;

            const params = new URLSearchParams();
            params.append('page', page);
            if (status) params.append('status', status);
            if (search) params.append('search', search);

            const xhr = new XMLHttpRequest();
            xhr.open('GET', `/api/seller/orders?${params.toString()}`, true);
            
            xhr.onload = function() {
                loadingEl.style.display = 'none';
                
                if (xhr.status >= 200 && xhr.status < 300) {
                    try {
                        const json = JSON.parse(xhr.responseText);
                        
                        if (json.status !== 'success') {
                            throw new Error(json.message || 'Gagal memuat pesanan');
                        }

                        const orders = json.data.orders || [];
                        const pagination = json.data.pagination || {};
                        
                        if (orders.length === 0) {
                            emptyEl.style.display = 'block';
                        } else {
                            renderOrders(orders);
                            renderPagination(pagination);
                            table.style.display = 'table';
                        }
                    } catch (e) {
                        showAlert(e.message || 'Gagal memuat data pesanan');
                    }
                } else {
                    showAlert('HTTP error! status: ' + xhr.status);
                }
            };
            
            xhr.onerror = function() {
                loadingEl.style.display = 'none';
                showAlert('Gagal memuat data pesanan');
            };
            
            xhr.send();
        }

        function renderOrders(orders) {
            orders.forEach(order => {
                const tr = document.createElement('tr');
                const statusText = order.status.replace('_', ' ');
                const actions = getActionButtons(order);
                
                tr.innerHTML = `
                    <td>#${escapeHtml(order.order_id)}</td>
                    <td>${formatDate(order.created_at)}</td>
                    <td>${escapeHtml(order.buyer_name)}</td>
                    <td>${formatPrice(order.total_price)}</td>
                    <td>
                        <span class="status-badge status-${order.status}">${escapeHtml(statusText)}</span>
                    </td>
                    <td class="action-buttons">${actions}</td>
                `;
                tableBody.appendChild(tr);
            });
            
            attachActionListeners();
        }
        
        function getActionButtons(order) {
            let buttons = `<button class="btn-sm btn-view" data-id="${order.order_id}">Detail</button>`;
            
            if (order.status === 'waiting_approval') {
                buttons += ` <button class="btn-sm btn-approve" data-id="${order.order_id}">Setujui</button>`;
                buttons += ` <button class="btn-sm btn-reject" data-id="${order.order_id}">Tolak</button>`;
            } else if (order.status === 'approved') {
                buttons += ` <button class="btn-sm btn-delivery" data-id="${order.order_id}">Kirim</button>`;
            }
            
            return buttons;
        }

        function renderPagination(pagination) {
            if (pagination.total_pages <= 1) return;

            const baseUrl = '/seller/orders?';
            const params = new URLSearchParams();
            if (currentStatus) params.append('status', currentStatus);
            if (currentSearch) params.append('search', currentSearch);
            
            if (pagination.page > 1) {
                params.set('page', pagination.page - 1);
                paginationEl.innerHTML += `<a href="${baseUrl}${params.toString()}" class="pagination-btn">&laquo;</a>`;
            } else {
                paginationEl.innerHTML += `<button disabled>&laquo;</button>`;
            }
            
            paginationEl.innerHTML += `<span class="current">${pagination.page} dari ${pagination.total_pages}</span>`;

            if (pagination.page < pagination.total_pages) {
                params.set('page', pagination.page + 1);
                paginationEl.innerHTML += `<a href="${baseUrl}${params.toString()}" class="pagination-btn">&raquo;</a>`;
            } else {
                paginationEl.innerHTML += `<button disabled>&raquo;</button>`;
            }
        }

        
        function attachActionListeners() {
            tableBody.querySelectorAll('.btn-view').forEach(btn => {
                btn.addEventListener('click', (e) => {
                    const id = e.target.dataset.id;
                    const row = e.target.closest('tr');
                    handleDetailClick(id, row);
                });
            });

            tableBody.querySelectorAll('.btn-approve').forEach(btn => {
                btn.addEventListener('click', (e) => {
                    const id = e.target.dataset.id;
                    if (confirm(`Setujui pesanan #${id}?`)) {
                        handleOrderAction(id, 'approve', {});
                    }
                });
            });

            tableBody.querySelectorAll('.btn-reject').forEach(btn => {
                btn.addEventListener('click', (e) => {
                    const id = e.target.dataset.id;
                    const reason = prompt(`Tolak pesanan #${id}?\n\nMasukkan alasan penolakan (minimal 10 karakter):`);
                    if (reason && reason.length >= 10) {
                        handleOrderAction(id, 'reject', { reject_reason: reason });
                    } else if (reason) {
                        showAlert('Alasan penolakan minimal 10 karakter.', 'error');
                    }
                });
            });

            tableBody.querySelectorAll('.btn-delivery').forEach(btn => {
                btn.addEventListener('click', (e) => {
                    const id = e.target.dataset.id;
                    const deliveryTime = prompt(`Masukkan estimasi waktu/tanggal pengiriman (YYYY-MM-DD):`, new Date().toISOString().split('T')[0]);
                    if (deliveryTime) {
                        handleOrderAction(id, 'delivery', { delivery_time: deliveryTime });
                    }
                });
            });
        }

        async function handleDetailClick(orderId, clickedRow) {
            const detailRowId = `detail-${orderId}`;
            const existingDetailRow = document.getElementById(detailRowId);

            if (existingDetailRow) {
                existingDetailRow.remove();
                clickedRow.classList.remove('is-open');
                return;
            }

            tableBody.querySelectorAll('.order-detail-row').forEach(row => row.remove());
            tableBody.querySelectorAll('tr.is-open').forEach(row => row.classList.remove('is-open'));

            clickedRow.classList.add('is-open');

            const newRow = document.createElement('tr');
            newRow.id = detailRowId;
            newRow.className = 'order-detail-row';

            const newCell = document.createElement('td');
            newCell.colSpan = 6;
            newCell.innerHTML = `<div class="order-detail-content" style="text-align: center;">Memuat detail...</div>`;
            newRow.appendChild(newCell);

            clickedRow.after(newRow);

            const xhr = new XMLHttpRequest();
            xhr.open('GET', `/api/seller/order/${orderId}`, true);
            
            xhr.onload = function() {
                if (xhr.status >= 200 && xhr.status < 300) {
                    try {
                        const json = JSON.parse(xhr.responseText);
                        
                        if (json.status !== 'success') {
                            throw new Error(json.message || 'Gagal memuat detail');
                        }

                        const detailHtml = renderDetailHtml(json.data);
                        newCell.innerHTML = detailHtml;
                    } catch (e) {
                        newCell.innerHTML = `<div class="order-detail-content" style="text-align: center; color: red;">${escapeHtml(e.message)}</div>`;
                        clickedRow.classList.remove('is-open');
                    }
                } else {
                    newCell.innerHTML = `<div class="order-detail-content" style="text-align: center; color: red;">HTTP error: ${xhr.status}</div>`;
                    clickedRow.classList.remove('is-open');
                }
            };
            
            xhr.onerror = function() {
                newCell.innerHTML = `<div class="order-detail-content" style="text-align: center; color: red;">Gagal memuat detail</div>`;
                clickedRow.classList.remove('is-open');
            };
            
            xhr.send();
        }

        function renderDetailHtml(data) {
            const { order, items } = data;
            const statusText = order.status.replace('_', ' ');

            let deliveryTimeHtml = order.delivery_time ? `
                <li>
                    <span>Waktu Pengiriman:</span>
                    <strong>${formatTimestamp(order.delivery_time)}</strong>
                </li>` : '';
                
            let rejectReasonHtml = order.reject_reason ? `
                <li class="reason-reject">
                    <span>Alasan Ditolak:</span>
                    <strong>${escapeHtml(order.reject_reason)}</strong>
                </li>` : '';

            return `
            <div class="order-detail-content">
                
                <div class="detail-grid">
                    <div class="detail-card">
                        <h3>Ringkasan Pesanan</h3>
                        <ul class="info-list">
                            <li>
                                <span>ID Pesanan:</span>
                                <strong>#${escapeHtml(order.order_id)}</strong>
                            </li>
                            <li>
                                <span>Tanggal Pesan:</span>
                                <strong>${formatTimestamp(order.created_at)}</strong>
                            </li>
                            <li>
                                <span>Status:</span>
                                <span class="status-badge status-${order.status}">${escapeHtml(statusText)}</span>
                            </li>
                            <li>
                                <span>Total Pembayaran:</span>
                                <strong>${formatPrice(order.total_price)}</strong>
                            </li>
                            ${deliveryTimeHtml}
                            ${rejectReasonHtml}
                        </ul>
                    </div>
                    
                    <div class="detail-card">
                        <h3>Informasi Pembeli</h3>
                        <ul class="info-list">
                            <li>
                                <span>Nama:</span>
                                <strong>${escapeHtml(order.buyer_name)}</strong>
                            </li>
                            <li>
                                <span>Email:</span>
                                <strong>${escapeHtml(order.buyer_email)}</strong>
                            </li>
                            <li style="align-items: flex-start;">
                                <span>Alamat:</span>
                                <strong style="text-align: right; white-space: pre-wrap;">${escapeHtml(order.shipping_address || '-')}</strong>
                            </li>
                        </ul>
                    </div>
                </div>
                
                <div class="orders-table-container" style="margin-top: 20px;">
                    <h3 class="detail-section-header">Rincian Produk</h3>
                    ${renderItemsTable(items)}
                </div>

            </div>
            `;
        }

        function renderItemsTable(items) {
            if (items.length === 0) {
                return '<p>Tidak ada item dalam pesanan ini.</p>';
            }

            let rows = items.map(item => {
                const imagePath = item.main_image_path ? item.main_image_path.replace('public/', '/') : '/assets/images/placeholder.png';
                const productUrl = `/seller/product/${item.product_id}`;
                return `
                <tr>
                    <td class="item-img">
                        <a href="${productUrl}" style="display: block;">
                            <img src="${escapeHtml(imagePath)}" alt="${escapeHtml(item.product_name)}" 
                                 style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px; border: 1px solid #eee;">
                        </a>
                    </td>
                    <td class="item-name">
                        <a href="${productUrl}" style="text-decoration: none; color: inherit;">
                            <div style="font-weight: 500; color: #2563eb; transition: color 0.2s;">
                                ${escapeHtml(item.product_name)}
                            </div>
                        </a>
                    </td>
                    <td>${formatPrice(item.price_at_order)}</td>
                    <td style="text-align: center;">${escapeHtml(item.quantity)}</td>
                    <td style="font-weight: bold; color: #333;">${formatPrice(item.subtotal)}</td>
                </tr>
            `}).join('');

            return `
            <table class="items-table">
                <thead>
                    <tr>
                        <th colspan="2">Produk</th>
                        <th>Harga Satuan</th>
                        <th>Kuantitas</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    ${rows}
                </tbody>
            </table>
            `;
        }
        
        async function handleOrderAction(id, action, data) {
            const formData = new FormData();
            for (const key in data) {
                formData.append(key, data[key]);
            }

            const xhr = new XMLHttpRequest();
            xhr.open('POST', `/api/seller/order/${id}/${action}`, true);
            
            xhr.onload = function() {
                if (xhr.status >= 200 && xhr.status < 300) {
                    try {
                        const json = JSON.parse(xhr.responseText);
                        
                        if (json.status !== 'success') {
                            throw new Error(json.message || `Gagal ${action} pesanan`);
                        }
                        
                        showAlert(json.message, 'success');
                        loadOrders(currentPage, currentStatus, currentSearch);
                    } catch (e) {
                        showAlert(e.message, 'error');
                    }
                } else {
                    showAlert('HTTP error! status: ' + xhr.status, 'error');
                }
            };
            
            xhr.onerror = function() {
                showAlert(`Gagal ${action} pesanan`, 'error');
            };
            
            xhr.send(formData);
        }

        loadOrders(currentPage, currentStatus, currentSearch);
    </script>
</body>
</html>