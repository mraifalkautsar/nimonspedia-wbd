class OrdersManager {
  constructor() {
    this.ordersData = null;
    this.currentStatus = "all";
    this.currentPage = 1;
    this.totalPages = 1;
    this.isLoading = false;
    this.orderCounts = {};

    this.init();
  }

  init() {
    this.bindEvents();
    this.loadOrdersData();
    this.startStatusPolling();
    document.addEventListener("visibilitychange", () => {
      if (document.visibilityState === "visible") {
        this.checkOrderStatusUpdates();
      }
    });
  }

  bindEvents() {
    document.querySelectorAll(".filter-tab").forEach((tab) => {
      tab.addEventListener("click", (e) => {
        const status = e.target.dataset.status;
        this.filterByStatus(status);
      });
    });
    document
      .getElementById("applyDateFilter")
      ?.addEventListener("click", () => {
        this.applyDateFilter();
      });

    

    document.getElementById("prevBtn")?.addEventListener("click", () => {
      if (this.currentPage > 1) {
        this.goToPage(this.currentPage - 1);
      }
    });

    document.getElementById("nextBtn")?.addEventListener("click", () => {
      if (this.currentPage < this.totalPages) {
        this.goToPage(this.currentPage + 1);
      }
    });

    document.querySelectorAll(".modal").forEach((modal) => {
      modal.addEventListener("click", (e) => {
        if (e.target === modal) {
          this.closeModal(modal.id);
        }
      });
    });

    document.addEventListener("keydown", (e) => {
      if (e.key === "Escape") {
        this.closeAllModals();
      }
    });

    document
      .getElementById("confirmReceivedBtn")
      ?.addEventListener("click", () => {
        this.confirmOrderReceived();
      });
  }

  loadOrdersData() {
    EcommerceUtils.showLoading();

    let params =
      "status=" +
      encodeURIComponent(this.currentStatus) +
      "&page=" +
      encodeURIComponent(this.currentPage) +
      "&sort=date_desc"; 

    const url = "/api/orders?" + params;

    EcommerceUtils.makeRequest(url, "GET", null, (response, error) => {
      EcommerceUtils.hideLoading();

      if (error) {
        this.showError(error);
      } else if (response && response.success !== false) {
        this.ordersData = response.data;
        this.orderCounts = response.counts || {};
        this.currentPage = response.data.pagination
          ? response.data.pagination.current_page
          : 1;
        this.totalPages = response.data.pagination
          ? response.data.pagination.total_pages
          : 1;

        this.renderOrdersPage();
      } else {
        this.showError(
          error || (response ? response.message : "Failed to load orders data"),
        );
      }
    });
  }

  renderOrdersPage() {
    if (
      !this.ordersData ||
      !this.ordersData.orders ||
      this.ordersData.orders.length === 0
    ) {
      this.showEmptyState();
      return;
    }

    document.getElementById("ordersList").style.display = "block";
    document.getElementById("loadingState").style.display = "none";
    document.getElementById("errorState").style.display = "none";
    document.getElementById("emptyState").style.display = "none";

    this.updateFilterCounts();
    this.updateTotalOrdersCount();

    this.renderOrdersList();

    this.updatePagination();
  }

  updateFilterCounts() {
    Object.keys(this.orderCounts).forEach((status) => {
      const countElement = document.getElementById(`count-${status}`);
      if (countElement) {
        countElement.textContent = this.orderCounts[status];
      }
    });
  }

  updateTotalOrdersCount() {
    const totalCountElement = document.getElementById("totalOrdersCount");
    if (totalCountElement && this.orderCounts && this.orderCounts.all !== undefined) {
      totalCountElement.textContent = `${this.orderCounts.all} pesanan`;
    }
  }

  renderOrdersList() {
    const container = document.getElementById("ordersList");

    if (!container || !this.ordersData.orders) return;

    let html = "";

    this.ordersData.orders.forEach((order) => {
      html += this.renderOrderCard(order);
    });

    container.innerHTML = html;
  }

  renderOrderCard(order) {
    const itemsHtml = this.renderOrderItems(order.items || []);
    const statusClass = EcommerceUtils.getStatusClass(order.status);
    const statusText = EcommerceUtils.getStatusText(order.status);
    const refundInfo = this.renderRefundInfo(order);
    let actionButton = '';
    if (order.status === 'on_delivery') {
        actionButton = `
            <div class="cart-actions" style="display: flex; justify-content: right; align-items: center; margin-bottom: 8px; padding: 0 20px;">
                <button class="component-button primary" 
                        onclick="ordersManager.showConfirmModal(${order.order_id})"
                        style="background-color: #059669; border-color: #059669;">
                    Pesanan Diterima
                </button>
            </div>
        `;
    }
    let reviewSection = '';
    
    // Muncul jika status received dan ada items
    if (order.status === 'received' && order.items && order.items.length > 0) {
        reviewSection = '<div class="review-section" style="margin-top: 10px; padding-top: 10px; border-top: 1px dashed #e5e7eb;">';
        
        order.items.forEach(item => {
            let buttonHtml = '';
            if (item.is_reviewed) {
                buttonHtml = `
                    <button class="component-button" disabled
                       style="background-color: #e5e7eb; color: #9ca3af; padding: 4px 12px; font-size: 12px; border: none; cursor: not-allowed;">
                      Ulasan Terkirim
                    </button>
                `;
            } else {
                buttonHtml = `
                    <a href="/review/write?order_id=${order.order_id}&product_id=${item.product_id}" 
                       class="component-button"
                       style="background-color: #f59e0b; color: white; padding: 4px 12px; font-size: 12px; text-decoration: none; border: none;">
                       Nilai Produk
                    </a>
                `;
            }

            reviewSection += `
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px; padding: 0 20px;">
                    <span style="font-size: 13px; color: #4b5563; max-width: 60%; text-overflow: ellipsis; overflow: hidden; white-space: nowrap;">
                        ${EcommerceUtils.escapeHtml(item.product_name)}
                    </span>
                    ${buttonHtml}
                </div>
            `;
        });
        
        reviewSection += '</div>';
    }

    return `
            <div class="component-container">
                <div class="store-header">
                    <div class="store-info">
                        <div>
                            <span class="store-name">${EcommerceUtils.escapeHtml(order.store_name || "Unknown Store")}</span>
                            <div class="store-owner">
                                <span>Order #${order.order_id} • ${EcommerceUtils.formatDate(order.created_at)}</span>
                            </div>
                        </div>
                    </div>
                    <div class="order-status-container">
                        <span class="order-status ${statusClass}">${statusText}</span>
                    </div>
                </div>
                <div class="cart-items">
                    ${itemsHtml}
                </div>

                ${actionButton}
                
                ${reviewSection}

                <div class="cart-footer">
                    <div class="store-summary">
                        <div class="summary-row">
                            <span>Total Pesanan</span>
                            <span class="store-subtotal-amount">Rp ${EcommerceUtils.numberFormat(order.total_price)}</span>
                        </div>
                    </div>
                    <div class="cart-actions">
                        <button class="component-button primary" onclick="ordersManager.viewOrderDetail(${order.order_id})">
                            Lihat Detail
                        </button>
                    </div>
                </div>
                ${refundInfo}
            </div>
        `;
  }

  renderOrderItems(items) {
    if (!items || items.length === 0) {
      return '<div class="empty-cart"><p>Tidak ada item dalam pesanan ini</p></div>';
    }

    let html = "";
    items.forEach((item) => {
      
      const imageUrl = item.main_image_path ?
        (item.main_image_path.startsWith('http') ? item.main_image_path : item.main_image_path.replace("public/", "/")) :
        "data:image/svg+xml,%3Csvg width='100' height='100' viewBox='0 0 100 100' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Crect width='100' height='100' fill='%23f3f4f6'/%3E%3Crect x='12' y='12' width='76' height='76' rx='8' fill='none' stroke='%23d1d5db' stroke-width='2'/%3E%3Ccircle cx='30' cy='30' r='3' fill='%23d1d5db'/%3E%3Cpath d='M70 70L55 55L45 65L30 50' stroke='%23d1d5db' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E";

      
      const productName = EcommerceUtils.escapeHtml(item.product_name);
      const truncatedName = productName.length > 60 ? productName.substring(0, 60) + "..." : productName;

      
      const productId = parseInt(item.product_id);
      const productLink = productId && !isNaN(productId) ? `/product/${productId}` : '#';

      html += `
                <div class="component-item">
                    <!-- Kiri: Gambar -->
                    <div class="component-item-image">
                        <a href="${productLink}">
                            <img src="${imageUrl}"
                                 alt="${truncatedName}"
                                 loading="lazy">
                        </a>
                    </div>

                    <!-- Kanan: Konten -->
                    <div class="component-item-content">
                        <!-- Atas: Nama item + Subtotal -->
                        <div class="item-header">
                            <div class="component-item-name">
                                <a href="${productLink}">${truncatedName}</a>
                            </div>
                            <div class="subtotal-info">
                                <span class="subtotal-label">Subtotal</span>
                                <span class="subtotal-value">Rp ${EcommerceUtils.numberFormat(item.subtotal)}</span>
                            </div>
                        </div>

                        <!-- Bawah: Kontrol quantity dengan info stok -->
                        <div class="item-controls">
                            <!-- Delete button placeholder (non-functional untuk orders) -->
                            <button class="delete-button" style="opacity: 0.5; cursor: default;" disabled>
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#374151" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="3 6 5 6 21 6"/>
                                    <path d="M19 6v14a2 2 0 01-2 2H7a2 2 0 01-2-2V6m3 0V4a2 2 0 012-2h4a2 2 0 012 2v2"/>
                                </svg>
                            </button>

                            <!-- Quantity controls (read-only untuk orders) -->
                            <div class="quantity-controls">
                                <button type="button" class="quantity-control minus" disabled style="opacity: 0.5;">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#374151" stroke-width="3" stroke-linecap="round">
                                        <line x1="5" y1="12" x2="19" y2="12"/>
                                    </svg>
                                </button>
                                <span class="quantity-value">${item.quantity}</span>
                                <button type="button" class="quantity-control plus" disabled style="opacity: 0.5;">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#374151" stroke-width="3" stroke-linecap="round">
                                        <line x1="12" y1="5" x2="12" y2="19"/>
                                        <line x1="5" y1="12" x2="19" y2="12"/>
                                    </svg>
                                </button>
                            </div>

                            <span class="stock-info">Rp ${EcommerceUtils.numberFormat(item.price_at_order)}/item</span>
                        </div>
                    </div>
                </div>
            `;
    });

    return html;
  }

  renderRefundInfo(order) {
    if (order.status !== "rejected") {
      return "";
    }

    return `
            <div class="order-refund-info">
                <div class="refund-header">
                    <div class="refund-title">💰 Refund Diproses</div>
                    <div class="refund-status">Dana telah dikembalikan ke saldo Anda</div>
                </div>
                <div class="refund-amount">Rp ${EcommerceUtils.numberFormat(order.total_price)}</div>
                ${
                  order.reject_reason
                    ? `
                    <div class="refund-reason">
                        <strong>Alasan Penolakan:</strong> ${EcommerceUtils.escapeHtml(order.reject_reason)}
                    </div>
                `
                    : ""
                }
                <div class="refund-note">
                    <small>Refund otomatis diproses saat penjual menolak pesanan</small>
                </div>
            </div>
        `;
  }

  filterByStatus(status) {
    if (this.currentStatus === status) return;

    this.currentStatus = status;
    this.currentPage = 1;

    document.querySelectorAll(".filter-tab").forEach((tab) => {
      tab.classList.remove("active");
    });
    document.querySelector(`[data-status="${status}"]`).classList.add("active");

    this.loadOrdersData();
  }

  goToPage(page) {
    if (this.currentPage === page) return;

    this.currentPage = page;
    this.loadOrdersData();
  }

  viewOrderDetail(orderId) {
    EcommerceUtils.showLoading();

    const url = "/api/orders/details?order_id=" + encodeURIComponent(orderId);

    EcommerceUtils.makeRequest(url, "GET", null, (response, error) => {
      EcommerceUtils.hideLoading();

      if (response && response.success !== false) {
        this.showOrderDetailModal(response.data.order, response.data.items);
      } else {
        EcommerceUtils.showNotification(
          error ||
            (response ? response.message : "Failed to load order details"),
          "error",
        );
      }
    });
  }

  
  showOrderDetailModal(order, items) {
    const content = document.getElementById("orderDetailContent");
    if (!content) return;

    const itemsHtml = this.renderOrderItemsReceipt(items);
    
    const statusText = order.status.replace(/_/g, ' ').replace(/\b\w/g, l => l.toUpperCase());

    
    const modalElement = document.getElementById('orderDetailModal');
    if (modalElement) {
      const modalContent = modalElement.querySelector('.modal-content');
      modalContent.style.cssText = `
        max-width: 600px;
        max-height: 90vh;
        overflow-y: auto;
        background: white;
      `;
    }

    content.innerHTML = `
        <style>
            body {
                font-family: Arial, sans-serif;
                margin: 0;
                padding: 20px;
                background: #f5f5f5;
            }
            .receipt {
                max-width: 600px;
                margin: 0 auto;
                background: white;
                padding: 30px;
                border-radius: 8px;
                box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            }
            .header {
                text-align: center;
                border-bottom: 2px solid #333;
                padding-bottom: 20px;
                margin-bottom: 20px;
            }
            .header h1 {
                color: #333;
                margin: 0;
            }
            .header p {
                color: #666;
                margin: 5px 0;
            }
            .order-info {
                background: #f9f9f9;
                padding: 15px;
                border-radius: 5px;
                margin-bottom: 20px;
            }
            .order-info h3 {
                margin: 0 0 10px 0;
                color: #333;
            }
            .order-info p {
                margin: 5px 0;
                color: #666;
            }
            .items {
                margin-bottom: 20px;
            }
            .item {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: 10px 0;
                border-bottom: 1px solid #eee;
            }
            .item:last-child {
                border-bottom: none;
            }
            .item-info {
                flex: 1;
            }
            .item-name {
                font-weight: bold;
                color: #333;
            }
            .item-quantity {
                color: #666;
                font-size: 14px;
            }
            .item-price {
                text-align: right;
            }
            .item-price .price {
                font-weight: bold;
                color: #333;
            }
            .item-price .subtotal {
                color: #666;
                font-size: 14px;
            }
            .total {
                text-align: right;
                margin-top: 20px;
                padding-top: 20px;
                border-top: 2px solid #333;
            }
            .total .label {
                font-size: 18px;
                color: #333;
            }
            .total .amount {
                font-size: 24px;
                font-weight: bold;
                color: #333;
            }
            .footer {
                text-align: center;
                margin-top: 30px;
                padding-top: 20px;
                border-top: 1px solid #eee;
                color: #666;
                font-size: 14px;
            }
            .status {
                text-align: center;
                padding: 10px;
                border-radius: 5px;
                margin-bottom: 20px;
                font-weight: bold;
            }
            .status.waiting_approval { background: #fff3cd; color: #856404; }
            .status.approved { background: #d1ecf1; color: #0c5460; }
            .status.on_delivery { background: #cce5ff; color: #004085; }
            .status.received { background: #d4edda; color: #155724; }
            .status.rejected { background: #f8d7da; color: #721c24; }
            .status.cancelled { background: #e2e3e5; color: #383d41; }
        </style>

        <div class="receipt">
            <div class="header">
                <h1>Nimonspedia</h1>
                <p>Bukti Pesanan</p>
            </div>

            <div class="status ${order.status}">
                Status: ${statusText}
            </div>

            <div class="order-info">
                <h3>Informasi Pesanan</h3>
                <p><strong>Order ID:</strong> #${order.order_id}</p>
                <p><strong>Tanggal:</strong> ${EcommerceUtils.formatDateTime(order.created_at)}</p>
                <p><strong>Toko:</strong> ${EcommerceUtils.escapeHtml(order.store_name)}</p>
                <p><strong>Penjual:</strong> ${EcommerceUtils.escapeHtml(order.seller_name)}</p>
                ${
                  order.confirmed_at
                    ? `<p><strong>Dikonfirmasi:</strong> ${EcommerceUtils.formatDateTime(order.confirmed_at)}</p>`
                    : ""
                }
                ${
                  order.delivery_time
                    ? `<p><strong>Estimasi Pengiriman:</strong> ${EcommerceUtils.formatDateTime(order.delivery_time)}</p>`
                    : ""
                }
                ${
                  order.received_at
                    ? `<p><strong>Diterima:</strong> ${EcommerceUtils.formatDateTime(order.received_at)}</p>`
                    : ""
                }
                <p><strong>Alamat Pengiriman:</strong> ${EcommerceUtils.escapeHtml(order.shipping_address).replace(/\n/g, "<br>")}</p>
                ${
                  order.reject_reason
                    ? `<p><strong>Alasan Penolakan:</strong> ${EcommerceUtils.escapeHtml(order.reject_reason)}</p>`
                    : ""
                }
            </div>

            <div class="items">
                <h3>Detail Pesanan</h3>
                ${itemsHtml}
            </div>

            <div class="total">
                <div class="label">Total Pembayaran:</div>
                <div class="amount">Rp ${EcommerceUtils.numberFormat(order.total_price)}</div>
            </div>

            <div class="footer">
                <p>Terima kasih telah berbelanja di Nimonspedia</p>
                <p>Ini adalah bukti pesanan digital yang sah</p>
            </div>
        </div>
        `;

  
    
    const existingFooter = document.querySelector('#orderDetailModal .modal-footer');
    if (existingFooter) {
      existingFooter.remove();
    }

    
    const modalFooter = document.createElement('div');
    modalFooter.className = 'modal-footer';
    modalFooter.innerHTML = `
      <button class="component-button" onclick="ordersManager.closeModal('orderDetailModal')">
        Tutup
      </button>
      <button class="component-button primary" onclick="ordersManager.downloadReceipt(${order.order_id})">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-right: 8px;">
          <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
          <polyline points="7,10 12,15 17,10"/>
          <line x1="12" y1="15" x2="12" y2="3"/>
        </svg>
        Download Receipt
      </button>
    `;
    modalElement.querySelector('.modal-content').appendChild(modalFooter);

    this.showModal("orderDetailModal");
  }

  renderOrderItemsReceipt(items) {
    if (!items || items.length === 0) {
      return '<p>Tidak ada item dalam pesanan ini.</p>';
    }

    let html = "";
    items.forEach((item) => {
      
      const imageUrl = item.main_image_path ?
        (item.main_image_path.startsWith('http') ? item.main_image_path : item.main_image_path.replace("public/", "/")) :
        "/assets/images/placeholder-product.jpg";

      
      const productName = EcommerceUtils.escapeHtml(item.product_name);

      html += `
                <div class="item">
                    <div class="item-info">
                        <div class="item-name">${productName}</div>
                        <div class="item-quantity">${item.quantity} x Rp ${EcommerceUtils.numberFormat(item.price_at_order)}</div>
                    </div>
                    <div class="item-price">
                        <div class="subtotal">Rp ${EcommerceUtils.numberFormat(item.subtotal)}</div>
                    </div>
                </div>
            `;
    });

    return html;
  }

  renderOrderItemsDetail(items) {
    if (!items || items.length === 0) {
      return "<p>Tidak ada item dalam pesanan ini.</p>";
    }

    let html = "";
    items.forEach((item) => {
      const imageUrl = item.main_image_path ?
        item.main_image_path.replace("public/", "/") : "/assets/images/placeholder-product.jpg";
        
      const productId = parseInt(item.product_id);
      const productLink = productId && !isNaN(productId) ? `/product/${productId}` : '#';

      html += `
                <div class="order-item-detail">
                    <div class="order-item-image">
                        <a href="${productLink}">
                            <img src="${EcommerceUtils.escapeHtml(imageUrl)}" alt="${EcommerceUtils.escapeHtml(item.product_name)}">
                        </a>
                    </div>
                    <div class="order-item-info">
                        <div class="order-item-name">
                            <a href="${productLink}" class="product-link">${EcommerceUtils.escapeHtml(item.product_name)}</a>
                        </div>
                        <div class="order-item-quantity">Quantity: ${item.quantity}</div>
                        <div class="order-item-price">Rp ${EcommerceUtils.numberFormat(item.price_at_order)} per item</div>
                    </div>
                    <div class="order-item-subtotal">
                        <div class="order-item-subtotal-amount">Rp ${EcommerceUtils.numberFormat(item.subtotal)}</div>
                    </div>
                </div>
            `;
    });

    return html;
  }

  showConfirmModal(orderId, fromDetailModal = false) {
    this.currentOrderId = orderId;

    if (fromDetailModal) {
      this.closeModal("orderDetailModal");
    }

    this.showModal("confirmModal");
  }

  confirmOrderReceived() {
    if (!this.currentOrderId || this.isLoading) return;

    const confirmBtn = document.getElementById("confirmReceivedBtn");
    const confirmSpinner = document.getElementById("confirmSpinner");

    const formData = new FormData();
    formData.append("order_id", this.currentOrderId);

    this.isLoading = true;
    confirmBtn.disabled = true;
    confirmSpinner.style.display = "inline-block";

    EcommerceUtils.makeRequest(
      "/api/orders/confirm-received",
      "POST",
      formData,
      (response, error) => {
        this.isLoading = false;
        confirmBtn.disabled = false;
        confirmSpinner.style.display = "none";
        this.currentOrderId = null;

        if (response && response.success !== false) {
          EcommerceUtils.showNotification(
            response.message || "Pesanan telah dikonfirmasi",
            "success",
          );
          this.closeModal("confirmModal");
          this.loadOrdersData();
          window.location.reload();
        } else {
          EcommerceUtils.showNotification(
            error ||
              (response ? response.message : "Gagal mengkonfirmasi pesanan"),
            "error",
          );
        }
      },
    );
  }

  downloadReceipt(orderId) {
    
    this.generateReceiptDownload(orderId);
  }

  generateReceiptDownload(orderId) {
    
    EcommerceUtils.showLoading();

    
    const url = "/api/orders/details?order_id=" + encodeURIComponent(orderId);

    EcommerceUtils.makeRequest(url, "GET", null, (response, error) => {
      EcommerceUtils.hideLoading();

      if (error) {
        EcommerceUtils.showNotification("Gagal mengunduh receipt: " + error, "error");
        return;
      }

      if (response && response.success !== false) {
        this.createReceiptFile(response.data.order, response.data.items);
      } else {
        EcommerceUtils.showNotification("Gagal mengunduh receipt", "error");
      }
    });
  }

  createReceiptFile(order, items) {
    const statusText = order.status.replace(/_/g, ' ').replace(/\b\w/g, l => l.toUpperCase());
    const itemsHtml = this.renderOrderItemsReceipt(items);

    const receiptHtml = `
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Receipt - Order #${order.order_id}</title>
    <style>
        body {
            font-family: 'Nunito Sans', sans-serif;
            margin: 0;
            padding: 20px;
            background: #f5f5f5;
            color: #333;
        }
        .receipt {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #f9ad46;
            padding-bottom: 20px;
            margin-bottom: 20px;
        }
        .header h1 {
            color: #f9ad46;
            margin: 0;
            font-size: 28px;
        }
        .header p {
            color: #666;
            margin: 5px 0;
            font-size: 14px;
        }
        .order-info {
            background: #fff8f0;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            border-left: 4px solid #f9ad46;
        }
        .order-info h3 {
            margin: 0 0 10px 0;
            color: #333;
            font-size: 16px;
        }
        .order-info p {
            margin: 5px 0;
            color: #666;
            font-size: 14px;
        }
        .status {
            text-align: center;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
            font-weight: bold;
            font-size: 14px;
        }
        .status.waiting_approval { background: #fff3cd; color: #856404; }
        .status.approved { background: #d1ecf1; color: #0c5460; }
        .status.on_delivery { background: #cce5ff; color: #004085; }
        .status.received { background: #d4edda; color: #155724; }
        .status.rejected { background: #f8d7da; color: #721c24; }
        .status.cancelled { background: #e2e3e5; color: #383d41; }
        .items {
            margin-bottom: 20px;
        }
        .items h3 {
            margin-bottom: 15px;
            color: #333;
            font-size: 16px;
        }
        .item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }
        .item:last-child {
            border-bottom: none;
        }
        .item-info {
            flex: 1;
        }
        .item-name {
            font-weight: bold;
            color: #333;
            font-size: 14px;
        }
        .item-quantity {
            color: #666;
            font-size: 12px;
            margin-top: 2px;
        }
        .item-price {
            text-align: right;
        }
        .item-price .subtotal {
            font-weight: bold;
            color: #333;
            font-size: 14px;
        }
        .total {
            text-align: right;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 2px solid #333;
        }
        .total .label {
            font-size: 16px;
            color: #333;
        }
        .total .amount {
            font-size: 20px;
            font-weight: bold;
            color: #333;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #eee;
            color: #666;
            font-size: 12px;
        }
        @media print {
            body { padding: 0; }
            .receipt { box-shadow: none; }
        }
    </style>
</head>
<body>
    <div class="receipt">
        <div class="header">
            <h1>Nimonspedia</h1>
            <p>Bukti Pesanan</p>
        </div>

        <div class="status ${order.status}">
            Status: ${statusText}
        </div>

        <div class="order-info">
            <h3>Informasi Pesanan</h3>
            <p><strong>Order ID:</strong> #${order.order_id}</p>
            <p><strong>Tanggal:</strong> ${EcommerceUtils.formatDateTime(order.created_at)}</p>
            <p><strong>Toko:</strong> ${EcommerceUtils.escapeHtml(order.store_name || '')}</p>
            <p><strong>Penjual:</strong> ${EcommerceUtils.escapeHtml(order.seller_name || '')}</p>
            ${order.confirmed_at ? `<p><strong>Dikonfirmasi:</strong> ${EcommerceUtils.formatDateTime(order.confirmed_at)}</p>` : ''}
            ${order.delivery_time ? `<p><strong>Estimasi Pengiriman:</strong> ${EcommerceUtils.formatDateTime(order.delivery_time)}</p>` : ''}
            ${order.received_at ? `<p><strong>Diterima:</strong> ${EcommerceUtils.formatDateTime(order.received_at)}</p>` : ''}
            <p><strong>Alamat Pengiriman:</strong> ${EcommerceUtils.escapeHtml(order.shipping_address || '').replace(/\n/g, "<br>")}</p>
            ${order.reject_reason ? `<p><strong>Alasan Penolakan:</strong> ${EcommerceUtils.escapeHtml(order.reject_reason)}</p>` : ''}
        </div>

        <div class="items">
            <h3>Detail Pesanan</h3>
            ${itemsHtml}
        </div>

        <div class="total">
            <div class="label">Total Pembayaran:</div>
            <div class="amount">Rp ${EcommerceUtils.numberFormat(order.total_price)}</div>
        </div>

        <div class="footer">
            <p>Terima kasih telah berbelanja di Nimonspedia</p>
            <p>Ini adalah bukti pesanan digital yang sah</p>
            <p>Generated on ${new Date().toLocaleString('id-ID')}</p>
        </div>
    </div>
</body>
</html>`;

    
    const blob = new Blob([receiptHtml], { type: 'text/html;charset=utf-8' });
    const url = URL.createObjectURL(blob);
    const link = document.createElement('a');
    link.href = url;
    link.download = `receipt_order_${order.order_id}.html`;
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
    URL.revokeObjectURL(url);

    EcommerceUtils.showNotification("Receipt berhasil diunduh", "success");
  }

  updatePagination() {
    const prevBtn = document.getElementById("prevBtn");
    const nextBtn = document.getElementById("nextBtn");
    const currentPageSpan = document.getElementById("currentPage");
    const totalPagesSpan = document.getElementById("totalPages");

    if (prevBtn) {
      prevBtn.disabled = this.currentPage <= 1;
    }
    if (nextBtn) {
      nextBtn.disabled = this.currentPage >= this.totalPages;
    }
    if (currentPageSpan) {
      currentPageSpan.textContent = this.currentPage;
    }
    if (totalPagesSpan) {
      totalPagesSpan.textContent = this.totalPages;
    }

    const paginationContainer = document.getElementById("pagination");
    if (paginationContainer) {
      paginationContainer.style.display = this.totalPages > 1 ? "flex" : "none";
    }
  }

  showLoading() {
    document.getElementById("loadingState").style.display = "block";
    document.getElementById("ordersList").style.display = "none";
    document.getElementById("errorState").style.display = "none";
    document.getElementById("emptyState").style.display = "none";
  }

  hideLoading() {
    document.getElementById("loadingState").style.display = "none";
  }

  showError(message) {
    document.getElementById("errorMessage").textContent = message;
    document.getElementById("errorState").style.display = "block";
    document.getElementById("loadingState").style.display = "none";
    document.getElementById("ordersList").style.display = "none";
    document.getElementById("emptyState").style.display = "none";
  }

  showEmptyState() {
    document.getElementById("emptyState").style.display = "block";
    document.getElementById("loadingState").style.display = "none";
    document.getElementById("ordersList").style.display = "none";
    document.getElementById("errorState").style.display = "none";
  }

  showModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
      modal.classList.add("show");
    }
  }

  closeModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
      modal.classList.remove("show");
    }
  }

  closeAllModals() {
    document.querySelectorAll(".modal.show").forEach((modal) => {
      modal.classList.remove("show");
    });
  }

  startStatusPolling() {
    this.pollingInterval = setInterval(() => {
      this.checkOrderStatusUpdates();
    }, 30000);
  }

  stopStatusPolling() {
    if (this.pollingInterval) {
      clearInterval(this.pollingInterval);
      this.pollingInterval = null;
    }
  }

  checkOrderStatusUpdates() {
    if (document.visibilityState === "hidden") return;

    const params =
      "status=" +
      encodeURIComponent(this.currentStatus) +
      "&page=" +
      encodeURIComponent(this.currentPage) +
      "&sort=date_desc";
    const url = "/api/orders?" + params;

    EcommerceUtils.makeRequest(url, "GET", null, (response, error) => {
      if (response && response.success !== false && response.data && response.data.orders) {
        this.checkForStatusChanges(response.data.orders);

        if (response.counts) {
          this.orderCounts = response.counts;
          this.updateFilterCounts();
        }
      }
    });
  }

  checkForStatusChanges(newOrders) {
    if (!this.ordersData || !this.ordersData.orders) return;

    const oldOrdersMap = new Map(
      this.ordersData.orders.map((order) => [order.order_id, order.status]),
    );
    const newOrdersMap = new Map(
      newOrders.map((order) => [order.order_id, order.status]),
    );

    let hasChanges = false;
    let statusChanges = [];

    newOrders.forEach((newOrder) => {
      const oldStatus = oldOrdersMap.get(newOrder.order_id);
      if (oldStatus && oldStatus !== newOrder.status) {
        hasChanges = true;
        statusChanges.push({
          order_id: newOrder.order_id,
          old_status: oldStatus,
          new_status: newOrder.status,
          store_name: newOrder.store_name,
        });
      }
    });

    if (hasChanges) {
      this.ordersData = { orders: newOrders };
      this.renderOrdersPage();
      this.showStatusChangeNotifications(statusChanges);
    }
  }

  showStatusChangeNotifications(changes) {
    changes.forEach((change) => {
      const statusText = EcommerceUtils.getStatusText(change.new_status);
      const message = `Pesanan #${change.order_id} dari ${change.store_name} sekarang: ${statusText}`;

      EcommerceUtils.showNotification(message, "info", 5000);
    });
  }

  
}

window.closeModal = function (modalId) {
  EcommerceUtils.closeModal(modalId);
};

window.loadOrdersData = function () {
  ordersManager.loadOrdersData();
};

// let ordersManager;
document.addEventListener("DOMContentLoaded", function () {
  window.ordersManager = new OrdersManager();
});
