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
                <a href="/seller/orders" class="active">Orders</a> </nav>
        </div>
        
        <div class="main-content">
            
            <header class="main-header">
                <div class="main-header-title">Daftar Pesanan</div>
            </header>
            
            <main class="main-area">
                
                <form class="filter-bar" id="filterForm">
                    <div class="filter-group">
                        <label for="search">Cari (ID Pesanan / Nama Pembeli)</label>
                        <input type="search" id="search" name="search" class="filter-control" placeholder="Cari...">
                    </div>
                    <div class="filter-group">
                        <label for="status">Status</label>
                        <select id="status" name="status" class="filter-control">
                            <option value="">Semua Status</option>
                            <option value="waiting_approval">Menunggu Konfirmasi</option>
                            <option value="approved">Disetujui</option>
                            <option value="on_delivery">Dalam Pengiriman</option>
                            <option value="received">Selesai</section>
                            <option value="rejected">Ditolak</option>
                        </select>
                    </div>
                    <button type="submit" class="btn-filter">Cari</button>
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
        const filterForm = document.getElementById('filterForm');
        
        let currentPage = 1;
        let currentStatus = '';
        let currentSearch = '';

        // --- Helpers ---
        function showAlert(message, type='error') {
            alertBox.textContent = message;
            alertBox.className = (type === 'success' ? 'alert-success' : 'alert-error');
            alertBox.style.display = 'block';
            setTimeout(() => { alertBox.style.display = 'none'; }, 5000);
        }

        function formatPrice(value) {
            try {
                return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(value);
            } catch (e) { return 'Rp ' + (value || 0).toString(); }
        }

        function formatDate(dateString) {
            try {
                const date = new Date(dateString);
                return date.toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' });
            } catch (e) { return dateString; }
        }

        function escapeHtml(str) {
            if (typeof str !== 'string') return str;
            return str.replace(/[&<>"'`=\/]/g, s => ({
                '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;',
                '/': '&#x2F;', '`': '&#x60;', '=': '&#x3D;'
            })[s]);
        }
        
        // --- Fungsi Utama ---

        async function loadOrders(page = 1, status = '', search = '') {
            table.style.display = 'none';
            emptyEl.style.display = 'none';
            loadingEl.style.display = 'block';
            tableBody.innerHTML = '';
            paginationEl.innerHTML = '';
            
            currentPage = page;
            currentStatus = status;
            currentSearch = search;

            try {
                const params = new URLSearchParams();
                params.append('page', page);
                if (status) params.append('status', status);
                if (search) params.append('search', search);

                const res = await fetch(`/api/seller/orders?${params.toString()}`, { 
                    method: 'GET', 
                    credentials: 'same-origin' 
                });
                
                const json = await res.json();

                if (!res.ok || json.status !== 'success') {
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

            } catch (err) {
                showAlert(err.message || 'Gagal memuat data pesanan');
            } finally {
                loadingEl.style.display = 'none';
            }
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

            paginationEl.innerHTML += `
                <button id="prevPage" ${pagination.page === 1 ? 'disabled' : ''}>
                    &laquo;
                </button>`;
            
            paginationEl.innerHTML += `
                <span class="current">${pagination.page} dari ${pagination.total_pages}</span>`;

            paginationEl.innerHTML += `
                <button id="nextPage" ${pagination.page >= pagination.total_pages ? 'disabled' : ''}>
                    &raquo;
                </button>`;
        }
        

        filterForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const search = document.getElementById('search').value;
            const status = document.getElementById('status').value;
            loadOrders(1, status, search);
        });

        paginationEl.addEventListener('click', (e) => {
            if (e.target.id === 'prevPage' && currentPage > 1) {
                loadOrders(currentPage - 1, currentStatus, currentSearch);
            }
            if (e.target.id === 'nextPage') {
                loadOrders(currentPage + 1, currentStatus, currentSearch);
            }
        });
        
        function attachActionListeners() {
            tableBody.querySelectorAll('.btn-view').forEach(btn => {
                btn.addEventListener('click', (e) => {
                    const id = e.target.dataset.id;
                    showAlert(`Menampilkan detail untuk order #${id} (fitur belum dibuat)`, 'success');
                    // window.location.href = `/seller/order/detail/${id}`;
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
        
        async function handleOrderAction(id, action, data) {
            try {
                const formData = new FormData();
                for (const key in data) {
                    formData.append(key, data[key]);
                }

                const res = await fetch(`/api/seller/order/${id}/${action}`, {
                    method: 'POST',
                    body: formData,
                    credentials: 'same-origin'
                });
                
                const json = await res.json();
                
                if (!res.ok || json.status !== 'success') {
                    throw new Error(json.message || `Gagal ${action} pesanan`);
                }
                
                showAlert(json.message, 'success');
                loadOrders(currentPage, currentStatus, currentSearch); // Muat ulang daftar
                
            } catch (err) {
                showAlert(err.message, 'error');
            }
        }

        loadOrders();
    </script>
</body>
</html>

<?php require_once __DIR__ . "/../layouts/_footer.php"; ?>
