class CheckoutManager {
  constructor() {
    this.checkoutData = null;
    this.currentStep = 1;
    this.isLoading = false;
    this.debounceTimeout = null;
    this.eventsBound = false;
    this.bindAttempts = 0;
    this.maxBindAttempts = 5;

    if (!document.getElementById("checkout-form")) {
      return;
    }

    this.init();
  }

  init() {
    this.clearAllErrorMessages();
    this.loadCheckoutData();
  }

  bindEvents() {
    if (this.eventsBound) return;
    this._attemptBindEvents();
  }

  _attemptBindEvents() {
    this.bindAttempts++;
    const checkoutForm = document.getElementById("checkout-form");
    if (checkoutForm) {
      this.eventsBound = true;
      checkoutForm.addEventListener("submit", (e) => {
        e.preventDefault();
        this.handleCheckout();
      });

      const shippingForm = document.getElementById("shipping-form");
      if (shippingForm) {
        shippingForm.addEventListener("submit", (e) => {
          e.preventDefault();
        });
        const inputs = shippingForm.querySelectorAll(
          ".form-input, .form-textarea",
        );
        inputs.forEach((input) => {
          input.addEventListener("input", () => {
            this.clearFieldError(input);
            this.updateCheckoutData();
            this.debounceFormValidation();
          });

          input.addEventListener("blur", () => {
            this.validateField(input);
            this.validateCheckoutForm();
          });

          input.addEventListener("focus", () => {
            if (input.value.trim()) {
              this.validateField(input);
              this.validateCheckoutForm();
            }
          });
        });
      }

      this.bindModalEvents();

      setTimeout(() => {
        const topupBtn = document.getElementById("checkout-open-topup-modal");
        if (topupBtn) {
          topupBtn.addEventListener("click", () => this.showTopupModal());
        }
      }, 100);

      const viewOrdersBtn = document.getElementById("view-orders-btn");
      if (viewOrdersBtn) {
        viewOrdersBtn.addEventListener("click", () => {
          window.location.href = "/orders";
        });
      }
    } else if (this.bindAttempts < this.maxBindAttempts) {
      setTimeout(() => this._attemptBindEvents(), 200);
    }
  }

  bindModalEvents() {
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

    const confirmBtn = document.getElementById("confirm-checkout-btn");
    if (confirmBtn) {
      confirmBtn.addEventListener("click", () => this.confirmCheckout());
    }

    const cancelBtn = document.getElementById("cancel-checkout-btn");
    if (cancelBtn) {
      cancelBtn.addEventListener("click", () =>
        this.closeModal("checkout-confirmation-modal"),
      );
    }

    const closeTopupBtn = document.getElementById("close-topup-modal");
    if (closeTopupBtn) {
      closeTopupBtn.addEventListener("click", () =>
        this.closeModal("topup-modal"),
      );
    }
  }

  debounceFormValidation() {
    clearTimeout(this.debounceTimeout);
    this.debounceTimeout = setTimeout(() => {
      this.validateCheckoutForm();
    }, 300);
  }

  loadCheckoutData() {
    this.showLoading();

    EcommerceUtils.makeRequest(
      "/api/checkout/data",
      "GET",
      null,
      (response, error) => {
        this.hideLoading();

        if (error) {
          this.showError(error);
          return;
        }

        if (response && response.error === "Authentication required.") {
          window.location.href = "/login";
          return;
        }

        if (response && response.error) {
          this.showError(response.error);
          return;
        }

        if (response && response.user && response.cart) {
          this.checkoutData = response;
          this.renderCheckoutPage();
          this.bindEvents();
        } else {
          this.showError("Invalid response format from server");
        }
      },
    );
  }

  showValidationError(message) {
    const validationError = document.getElementById("checkout-error");
    if (validationError) {
      validationError.textContent = message;
      validationError.classList.remove("hidden");
    }
    this.disableCheckoutButton();
  }

  showValidationErrors(errors) {
    const validationError = document.getElementById("checkout-error");
    if (validationError) {
      validationError.innerHTML =
        "<strong>Masalah ditemukan:</strong><ul>" +
        errors.map((error) => `<li>${error}</li>`).join("") +
        "</ul>";
      validationError.classList.remove("hidden");
    }
    this.disableCheckoutButton();
  }

  hideValidationErrors() {
    const validationError = document.getElementById("checkout-error");
    if (validationError) {
      validationError.classList.add("hidden");
    }
  }

  clearAllErrorMessages() {
    
    this.hideValidationErrors();

    
    const validationError = document.getElementById("checkout-error");
    if (validationError) {
      validationError.textContent = "";
      validationError.classList.add("hidden");
      validationError.className = "form-error hidden";
    }

    
    const formInputs = document.querySelectorAll(
      ".form-input.error, .form-textarea.error",
    );
    formInputs.forEach((input) => {
      input.classList.remove("error");
    });

    const fieldErrors = document.querySelectorAll(".field-error");
    fieldErrors.forEach((error) => {
      error.remove();
    });
  }

  enableCheckoutButton() {
    const checkoutButton = document.getElementById("checkout-button");
    if (checkoutButton && !this.isLoading) {
      checkoutButton.disabled = false;
    }
  }

  disableCheckoutButton() {
    const checkoutButton = document.getElementById("checkout-button");
    if (checkoutButton) {
      checkoutButton.disabled = true;
    }
  }

  
  renderCheckoutPage() {
    if (
      !this.checkoutData ||
      !this.checkoutData.cart ||
      this.checkoutData.cart.stores.length === 0
    ) {
      this.showEmptyState();
      return;
    }

    this.hideAllStates();
    this.clearAllErrorMessages(); 
    this.populateUserData();
    this.disableCheckoutButton();
    this.renderOrderSummary();
    this.renderPaymentProducts();
    this.updateBalanceInfo();
    this.validateCheckoutForm();
  }

  populateUserData() {
    const user = this.checkoutData.user;

    const fullNameInput = document.getElementById("fullName");
    const addressInput = document.getElementById("address");
    const csrfTokenInput = document.getElementById("csrf-token");

    
    if (fullNameInput) fullNameInput.value = user.name || "";
    if (addressInput) addressInput.value = user.address || "";
    if (csrfTokenInput)
      csrfTokenInput.value = this.checkoutData.csrf_token || "";

    
    
  }

  
  updateCheckoutData() {
    if (!this.checkoutData || !this.checkoutData.user) return;

    const fullNameInput = document.getElementById("fullName");
    const addressInput = document.getElementById("address");

    if (fullNameInput && addressInput) {
      
      this.checkoutData.user.name = fullNameInput.value.trim();
      this.checkoutData.user.address = addressInput.value.trim();
    }
  }

  renderOrderSummary() {
    const container = document.getElementById("order-items-container");
    if (!container || !this.checkoutData?.cart) return;

    container.innerHTML = '<div class="loading-skeleton">Memuat items...</div>';

    setTimeout(() => {
      let html = "";

      this.checkoutData.cart.stores.forEach((store) => {
        html += this.renderStoreSection(store);
      });

      container.innerHTML = html;
      this.enableCheckoutButton();
    }, 100);
  }

  renderStoreSection(store) {
    let html = `
            <div class="store-section" data-store-id="${store.store_id}">
                <div class="store-header">
                    <div class="store-info">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/>
                            <polyline points="9 22 9 12 15 12 15 22"/>
                        </svg>
                        <div>
                            <span class="store-name">${EcommerceUtils.escapeHtml(store.store_name)}</span>
                            <div class="store-owner">oleh ${EcommerceUtils.escapeHtml(store.seller_name)}</div>
                        </div>
                    </div>
                </div>
                <div class="cart-items">
        `;

    store.items.forEach((item) => {
      html += this.renderCheckoutItem(item);
    });

    html += `
                </div>
                <div class="store-summary">
                    <div class="summary-row">
                        <span>Subtotal ${EcommerceUtils.escapeHtml(store.store_name)}</span>
                        <span class="store-subtotal-amount">Rp ${EcommerceUtils.numberFormat(store.subtotal)}</span>
                    </div>
                </div>
            </div>
        `;

    return html;
  }
  renderPaymentProducts() {
    const container = document.getElementById("payment-products-container");
    if (!container || !this.checkoutData?.cart) return;

    container.innerHTML = '<div class="loading-skeleton">Memuat produk...</div>';

    setTimeout(() => {
      let html = "";

      this.checkoutData.cart.stores.forEach((store) => {
        html += this.renderPaymentStoreSection(store);
      });

      html += this.renderPaymentGrandTotal();

      container.innerHTML = html;
    }, 100);
  }

  renderPaymentStoreSection(store) {
    let html = `
      <div class="payment-store-section" data-store-id="${store.store_id}">
        <div class="payment-store-header">
          <div class="payment-store-info">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/>
              <polyline points="9 22 9 12 15 12 15 22"/>
            </svg>
            <span class="payment-store-name">${EcommerceUtils.escapeHtml(store.store_name)}</span>
          </div>
        </div>
        <div class="payment-products-list">
    `;

    store.items.forEach((item) => {
      html += this.renderPaymentProductItem(item);
    });

    html += `
        </div>
        <div class="payment-store-total">
          <span class="store-total-label">Total ${EcommerceUtils.escapeHtml(store.store_name)}</span>
          <span class="store-total-amount">Rp ${EcommerceUtils.numberFormat(store.subtotal)}</span>
        </div>
      </div>
    `;

    return html;
  }

  renderPaymentProductItem(item) {
    return `
      <div class="payment-product-item">
        <div class="payment-product-info">
          <span class="payment-product-name">${EcommerceUtils.escapeHtml(item.product_name)}</span>
          <div class="payment-product-details">
            <span class="payment-product-quantity">${item.quantity}x</span>
            <span class="payment-product-price">Rp ${EcommerceUtils.numberFormat(item.price)}</span>
          </div>
        </div>
        <div class="payment-product-subtotal">
          <span>Rp ${EcommerceUtils.numberFormat(item.subtotal)}</span>
        </div>
      </div>
    `;
  }

  renderPaymentGrandTotal() {
    const grandTotal = this.checkoutData.cart.grand_total;
    return `
      <div class="payment-grand-total-section">
        <div class="divider"></div>
        <div class="payment-grand-total">
          <span class="grand-total-label">Grand Total</span>
          <span class="grand-total-amount">Rp ${EcommerceUtils.numberFormat(grandTotal)}</span>
        </div>
      </div>
    `;
  }

  renderCheckoutItem(item) {
    return `
            <div class="checkout-item">
                <div class="checkout-item-image">
                    <img src="${EcommerceUtils.escapeHtml(item.main_image_path ? item.main_image_path.replace("public/", "/") : "/assets/images/placeholder-product.jpg")}"
                         alt="${EcommerceUtils.escapeHtml(item.product_name)}">
                </div>
                <div class="checkout-item-content">
                    <h4 class="checkout-item-name">${EcommerceUtils.escapeHtml(item.product_name)}</h4>
                    <p class="checkout-item-price">Rp ${EcommerceUtils.numberFormat(item.price)}</p>
                    <div class="checkout-item-quantity">
                        <span class="quantity-value">${item.quantity}x</span>
                        <span class="stock-info">Stok: ${item.stock}</span>
                    </div>
                </div>
                <div class="checkout-item-subtotal">
                    <p class="subtotal-label">Subtotal</p>
                    <p class="subtotal-value">Rp ${EcommerceUtils.numberFormat(item.subtotal)}</p>
                </div>
            </div>
        `;
  }

  
  updateBalanceInfo() {
    if (
      !this.checkoutData ||
      !this.checkoutData.user ||
      !this.checkoutData.cart
    ) {
      return;
    }

    const currentBalance = this.checkoutData.user.balance;
    const grandTotal = this.checkoutData.cart.grand_total;
    const remainingBalance = currentBalance - grandTotal;

    this.updateBalanceDisplay("current-balance", currentBalance);
    this.updateBalanceDisplay("grand-total", grandTotal);
    this.updateBalanceDisplay("remaining-balance", remainingBalance);

    this.updateBalanceWarning(remainingBalance);

    
    this.validateBalanceWithServer();
  }

  validateBalanceWithServer() {
    
    EcommerceUtils.makeRequest(
      "/api/user/balance",
      "GET",
      null,
      (response, error) => {
        if (error) {
          console.warn("Failed to validate balance with server:", error);
          return;
        }

        if (
          response &&
          response.success === true &&
          response.balance !== undefined
        ) {
          const serverBalance = response.balance;
          const localBalance = this.checkoutData.user.balance;

          
          if (serverBalance !== localBalance) {
            this.checkoutData.user.balance = serverBalance;
            this.updateBalanceInfo();
            EcommerceUtils.showNotification("Balance Anda diperbarui", "info");
          }
        }
      },
    );
  }

  updateBalanceDisplay(elementId, amount) {
    const element = document.getElementById(elementId);
    if (element) {
      element.textContent = `Rp ${EcommerceUtils.numberFormat(amount)}`;
    }
  }

  updateBalanceWarning(remainingBalance) {
    const balanceWarning = document.getElementById("balance-warning");
    const checkoutButton = document.getElementById("checkout-button");

    if (remainingBalance < 0) {
      if (balanceWarning) {
        balanceWarning.classList.remove("hidden");

        const deficit = Math.abs(remainingBalance);
        const warningText = balanceWarning.querySelector("p");
        if (warningText) {
          warningText.innerHTML = `⚠️ Saldo Anda tidak mencukupi. Kekurangan: Rp ${EcommerceUtils.numberFormat(deficit)}`;
        }
      }

      this.disableCheckoutButton();
    } else {
      if (balanceWarning) balanceWarning.classList.add("hidden");
      
      this.validateCheckoutForm();
    }
  }

  
  validateCheckoutForm() {
    let isBalanceSufficient = true;

    if (this.checkoutData) {
      const currentBalance = this.checkoutData.user.balance;
      const grandTotal = this.checkoutData.cart.grand_total;

      if (currentBalance < grandTotal) {
        isBalanceSufficient = false;
      }
    }

    const fullNameInput = document.getElementById("fullName");
    const addressInput = document.getElementById("address");

    const isFormValid =
      fullNameInput &&
      addressInput &&
      fullNameInput.value.trim() !== "" &&
      addressInput.value.trim() !== "";

    
    const isCheckoutEnabled =
      isBalanceSufficient && isFormValid && !this.isLoading;
    this.updateCheckoutButton(isCheckoutEnabled);

    return isCheckoutEnabled;
  }

  validateField(field) {
    const value = field.value.trim();
    let isValid = true;
    let errorMessage = "";

    
    if (field.hasAttribute("required") && !value) {
      isValid = false;
      errorMessage = "Field ini wajib diisi";
    }
    
    else if (field.name === "full_name" && value && value.length < 3) {
      isValid = false;
      errorMessage = "Nama minimal 3 karakter";
    }
    
    else if (field.name === "shipping_address" && value && value.length < 10) {
      isValid = false;
      errorMessage = "Alamat minimal 10 karakter";
    }

    this.updateFieldValidation(field, isValid, errorMessage);
    return isValid;
  }

  updateFieldValidation(field, isValid, errorMessage) {
    if (!isValid) {
      field.classList.add("error");
    } else {
      field.classList.remove("error");
    }
  }

  clearFieldError(field) {
    field.classList.remove("error");
  }

  updateCheckoutButton(isValid) {
    const checkoutButton = document.getElementById("checkout-button");
    if (checkoutButton) {
      checkoutButton.disabled = !isValid || this.isLoading;
    }
  }

  
  handleCheckout() {
    if (this.isLoading) return;

    const validationResult = this.validateCheckoutData();
    if (!validationResult.isValid) {
      this.showValidationErrors(validationResult.errors);
      return;
    }

    this.showConfirmModal();
  }

  validateCheckoutData() {
    const errors = [];
    let isValid = true;

    const inputValidation = this.validateUserInput();
    if (!inputValidation.isValid) {
      errors.push(...inputValidation.errors);
      isValid = false;
    }

    const cartValidation = this.validateCartItems();
    if (!cartValidation.isValid) {
      errors.push(...cartValidation.errors);
      isValid = false;
    }

    const balanceValidation = this.validateBalance();
    if (!balanceValidation.isValid) {
      errors.push(...balanceValidation.errors);
      isValid = false;
    }

    return { isValid, errors };
  }

  validateUserInput() {
    const errors = [];

    const fullNameInput = document.getElementById("fullName");
    const addressInput = document.getElementById("address");

    if (!fullNameInput || !fullNameInput.value.trim()) {
      errors.push("Nama lengkap wajib diisi");
    } else if (fullNameInput.value.trim().length < 3) {
      errors.push("Nama lengkap minimal 3 karakter");
    } else if (fullNameInput.value.trim().length > 100) {
      errors.push("Nama lengkap maksimal 100 karakter");
    }

    if (!addressInput || !addressInput.value.trim()) {
      errors.push("Alamat pengiriman wajib diisi");
    } else if (addressInput.value.trim().length < 10) {
      errors.push("Alamat pengiriman minimal 10 karakter");
    } else if (addressInput.value.trim().length > 500) {
      errors.push("Alamat pengiriman maksimal 500 karakter");
    }

    // Validate address format (basic)
    const address = addressInput?.value.trim() || "";
    if (address && !/^(?=.*[a-zA-Z0-9\s])/.test(address)) {
      errors.push("Format alamat tidak valid");
    }

    return { isValid: errors.length === 0, errors };
  }

  validateCartItems() {
    const errors = [];

    if (!this.checkoutData?.cart?.stores || this.checkoutData.cart.stores.length === 0) {
      errors.push("Keranjang belanja kosong");
      return { isValid: false, errors };
    }

    let totalItems = 0;
    for (const store of this.checkoutData.cart.stores) {
      if (!store.items || store.items.length === 0) {
        errors.push(`Tidak ada produk di toko ${store.store_name}`);
        continue;
      }

      for (const item of store.items) {
        totalItems++;

        if (item.quantity > item.stock) {
          errors.push(`Stok tidak mencukupi untuk produk "${item.product_name}". Tersedia: ${item.stock}, Diminta: ${item.quantity}`);
        }

        if (item.quantity <= 0) {
          errors.push(`Jumlah produk "${item.product_name}" tidak valid`);
        }

        if (item.price <= 0) {
          errors.push(`Harga produk "${item.product_name}" tidak valid`);
        }
      }
    }

    if (totalItems === 0) {
      errors.push("Tidak ada produk yang dapat diproses");
    }

    return { isValid: errors.length === 0, errors };
  }

  validateBalance() {
    const errors = [];

    if (!this.checkoutData?.user) {
      errors.push("Data pengguna tidak ditemukan");
      return { isValid: false, errors };
    }

    const currentBalance = this.checkoutData.user.balance;
    const grandTotal = this.checkoutData.cart?.grand_total || 0;

    if (typeof currentBalance !== 'number' || currentBalance < 0) {
      errors.push("Data saldo tidak valid");
    }

    if (typeof grandTotal !== 'number' || grandTotal <= 0) {
      errors.push("Total pembelian tidak valid");
    }

    if (currentBalance < grandTotal) {
      const deficit = grandTotal - currentBalance;
      errors.push(`Saldo tidak mencukupi. Kekurangan: Rp ${EcommerceUtils.numberFormat(deficit)}`);
    }

    return { isValid: errors.length === 0, errors };
  }

  confirmCheckout() {
    if (this.isLoading) return;

    const confirmBtn = document.getElementById("confirm-checkout-btn");
    const buttonText = confirmBtn?.querySelector(".btn-text");
    const spinner = confirmBtn?.querySelector(".spinner");

    this.setLoadingState(true, confirmBtn, buttonText, spinner);

    const validationResult = this.validateCheckoutData();
    if (!validationResult.isValid) {
      this.showValidationErrors(validationResult.errors);
      this.setLoadingState(false, confirmBtn, buttonText, spinner);
      return;
    }

    this.holdBalanceWithRetry((balanceResult) => {
      if (!balanceResult.success) {
        EcommerceUtils.showNotification(balanceResult.error, "error");
        this.setLoadingState(false, confirmBtn, buttonText, spinner);
        return;
      }

      this.processCheckoutWithRetry((checkoutResult) => {
        this.setLoadingState(false, confirmBtn, buttonText, spinner);

        if (checkoutResult.success) {
          this.closeModal("checkout-confirmation-modal");
          this.showLocalizedSuccess(checkoutResult.data.order_ids);
        } else {
          this.releaseBalance(balanceResult.data.hold_id);

          const errorMessage = this.getLocalizedErrorMessage(checkoutResult.error);
          EcommerceUtils.showNotification(errorMessage, "error");
          this.closeModal("checkout-confirmation-modal");
        }
      });
    });
  }

  holdBalanceWithRetry(callback, maxRetries = 3, currentAttempt = 1) {
    const grandTotal = this.checkoutData.cart.grand_total;
    const formData = new FormData();
    formData.append("amount", grandTotal);
    formData.append("csrf_token", this.checkoutData.csrf_token);

    EcommerceUtils.makeRequest(
      "/api/balance/hold",
      "POST",
      formData,
      (response, error) => {
        if (error) {
          if (currentAttempt < maxRetries) {
            setTimeout(() => {
              this.showRetryNotification(currentAttempt, maxRetries);
              this.holdBalanceWithRetry(callback, maxRetries, currentAttempt + 1);
            }, currentAttempt * 1000);
          } else {
            callback({ success: false, error: `Gagal menahan saldo: ${error}` });
          }
          return;
        }

        if (response && response.success) {
          callback({
            success: true,
            data: {
              hold_id: response.hold_id,
              held_amount: response.amount
            }
          });
        } else {
          if (currentAttempt < maxRetries) {
            setTimeout(() => {
              this.showRetryNotification(currentAttempt, maxRetries);
              this.holdBalanceWithRetry(callback, maxRetries, currentAttempt + 1);
            }, currentAttempt * 1000);
          } else {
            callback({
              success: false,
              error: response?.message || "Gagal menahan saldo"
            });
          }
        }
      }
    );
  }

  processCheckoutWithRetry(callback, maxRetries = 3, currentAttempt = 1) {
    const shippingAddress = this.getShippingAddress();
    const formData = this.createCheckoutFormData(shippingAddress);

    EcommerceUtils.makeRequest(
      "/checkout/process",
      "POST",
      formData,
      (response, error) => {
        if (error) {
          if (currentAttempt < maxRetries) {
            setTimeout(() => {
              this.showRetryNotification(currentAttempt, maxRetries);
              this.processCheckoutWithRetry(callback, maxRetries, currentAttempt + 1);
            }, currentAttempt * 1000);
          } else {
            callback({ success: false, error: error });
          }
          return;
        }

        if (response && response.success) {
          callback({
            success: true,
            data: {
              order_ids: response.order_ids,
              total_orders: response.total_orders || response.order_ids?.length || 0
            }
          });
        } else {
          if (currentAttempt < maxRetries) {
            setTimeout(() => {
              this.showRetryNotification(currentAttempt, maxRetries);
              this.processCheckoutWithRetry(callback, maxRetries, currentAttempt + 1);
            }, currentAttempt * 1000);
          } else {
            callback({
              success: false,
              error: response?.message || "Checkout gagal"
            });
          }
        }
      }
    );
  }

  releaseBalance(holdId) {
    if (!holdId) return;

    const formData = new FormData();
    formData.append("hold_id", holdId);
    formData.append("csrf_token", this.checkoutData.csrf_token);

    EcommerceUtils.makeRequest(
      "/api/balance/release",
      "POST",
      formData,
      (response, error) => {
        if (error) {
          console.warn("Failed to release balance:", error);
          return;
        }
      }
    );
  }

  showRetryNotification(currentAttempt, maxRetries) {
    EcommerceUtils.showNotification(
      `Percobaan ulang (${currentAttempt}/${maxRetries})...`,
      "warning",
      2000
    );
  }

  getLocalizedErrorMessage(error) {
    const errorMap = {
      "insufficient_balance": "Saldo tidak mencukupi untuk menyelesaikan pembayaran.",
      "stock_unavailable": "Stok produk tidak mencukupi. Silakan perbarui keranjang Anda.",
      "database_error": "Terjadi kesalahan pada database. Silakan coba lagi.",
      "network_error": "Terjadi masalah koneksi. Silakan periksa internet Anda.",
      "authentication_failed": "Sesi Anda telah berakhir. Silakan login kembali.",
      "invalid_cart": "Keranjang belanja tidak valid. Silakan periksa kembali.",
      "payment_failed": "Pembayaran gagal diproses. Silakan coba lagi.",
      "order_creation_failed": "Gagal membuat pesanan. Silakan coba lagi."
    };

    // Check if error matches any known error codes
    for (const [code, message] of Object.entries(errorMap)) {
      if (error && typeof error === 'string' && error.toLowerCase().includes(code)) {
        return message;
      }
      if (error && error.message && error.message.toLowerCase().includes(code)) {
        return message;
      }
    }

    return typeof error === 'string' ? error : (error?.message || "Terjadi kesalahan yang tidak diketahui");
  }

  setLoadingState(isLoading, button, buttonText, spinner) {
    this.isLoading = isLoading;

    if (button) {
      button.disabled = isLoading;
    }

    if (buttonText) {
      buttonText.textContent = isLoading ? "Memproses..." : "Ya, Lanjutkan";
    }

    if (spinner) {
      if (isLoading) {
        spinner.classList.remove("hidden");
      } else {
        spinner.classList.add("hidden");
      }
    }

    const mainCheckoutButton = document.getElementById("checkout-button");
    if (mainCheckoutButton) {
      mainCheckoutButton.disabled = isLoading;
    }
  }

  getShippingAddress() {
    const fullName = document.getElementById("fullName")?.value.trim() || "";
    const address = document.getElementById("address")?.value.trim() || "";

    if (!fullName || !address) {
      return "";
    }

    return `${fullName}\n${address}`;
  }

  createCheckoutFormData(shippingAddress) {
    const formData = new FormData();
    formData.append("shipping_address", shippingAddress);
    const fullNameInput = document.getElementById("fullName");
    if (fullNameInput) {
      formData.append("full_name", fullNameInput.value.trim());
    }

    const csrfToken = document.getElementById("csrf-token")?.value;
    if (csrfToken) {
      formData.append("csrf_token", csrfToken);
    }

    return formData;
  }

  
  showLoading() {
    this.hideAllStates();
    this.disableCheckoutButton();
    const loadingOverlay = document.getElementById("loading-overlay");
    const loadingState = document.getElementById("loadingState");
    if (loadingOverlay) loadingOverlay.classList.add("show");
    if (loadingState) loadingState.classList.remove("hidden");
  }

  hideLoading() {
    const loadingOverlay = document.getElementById("loading-overlay");
    const loadingState = document.getElementById("loadingState");
    if (loadingOverlay) loadingOverlay.classList.remove("show");
    if (loadingState) loadingState.classList.add("hidden");
  }

  hideAllStates() {
    const states = ["loadingState", "errorState", "emptyState"];
    states.forEach((stateId) => {
      const element = document.getElementById(stateId);
      if (element) element.classList.add("hidden");
    });
  }

  showError(message) {
    this.hideAllStates();
    const errorMessage = document.getElementById("errorMessage");
    const errorState = document.getElementById("errorState");

    if (errorMessage) errorMessage.textContent = message;
    if (errorState) errorState.classList.remove("hidden");

    EcommerceUtils.showNotification(message, "error", 5000);
  }

  showSuccess(message) {
    
    EcommerceUtils.showNotification(message, "success", 3000);
  }

  showEmptyState() {
    this.hideAllStates();
    const emptyState = document.getElementById("emptyState");
    if (emptyState) emptyState.classList.remove("hidden");
  }

  
  showModal(modalId) {
    const modal = document.getElementById(modalId);

    if (modal) {
      modal.classList.add("show");
      document.body.classList.add("modal-open");
    } else {
      console.error(`Modal with ID '${modalId}' not found in DOM!`);
    }
  }

  closeModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
      modal.classList.remove("show");
      document.body.classList.remove("modal-open");
    }
  }

  closeAllModals() {
    document.querySelectorAll(".modal.show").forEach((modal) => {
      modal.classList.remove("show");
    });
    document.body.classList.remove("modal-open");
  }

  showConfirmModal() {
    const modalExists = !!document.getElementById("checkout-confirmation-modal");

    if (!modalExists) {
      console.error("CRITICAL ERROR: checkout-confirmation-modal not found in DOM!");
      return;
    }

    this.populateConfirmationModal();
    this.showModal("checkout-confirmation-modal");
  }

  populateConfirmationModal() {
    if (!this.checkoutData) return;

    
    const orderDetails = document.getElementById("confirmation-order-details");
    if (orderDetails) {
      let html = "";
      this.checkoutData.cart.stores.forEach((store) => {
        html += `
                    <div class="confirmation-store">
                        <h5>${EcommerceUtils.escapeHtml(store.store_name)}</h5>
                        <div class="confirmation-items">
                `;

        store.items.forEach((item) => {
          html += `
                        <div class="confirmation-item">
                            <span>${EcommerceUtils.escapeHtml(item.product_name)} x ${item.quantity}</span>
                            <span>Rp ${EcommerceUtils.numberFormat(item.subtotal)}</span>
                        </div>
                    `;
        });

        html += `
                        </div>
                        <div class="confirmation-store-total">
                            <span>Subtotal ${EcommerceUtils.escapeHtml(store.store_name)}:</span>
                            <span>Rp ${EcommerceUtils.numberFormat(store.subtotal)}</span>
                        </div>
                    </div>
                `;
      });
      orderDetails.innerHTML = html;
    }

    
    const shippingAddress = document.getElementById(
      "confirmation-shipping-address",
    );
    if (shippingAddress) {
      const fullName = document.getElementById("fullName")?.value || "";
      const address = document.getElementById("address")?.value || "";
      shippingAddress.innerHTML = `
                <p><strong>${EcommerceUtils.escapeHtml(fullName)}</strong></p>
                <p>${EcommerceUtils.escapeHtml(address).replace(/\n/g, "<br>")}</p>
            `;
    }

    
    const currentBalance = this.checkoutData.user.balance;
    const grandTotal = this.checkoutData.cart.grand_total;
    const remainingBalance = currentBalance - grandTotal;

    const totalElement = document.getElementById("confirmation-total");
    const balanceElement = document.getElementById("confirmation-balance");
    const remainingElement = document.getElementById("confirmation-remaining");

    if (totalElement)
      totalElement.textContent = `Rp ${EcommerceUtils.numberFormat(grandTotal)}`;
    if (balanceElement)
      balanceElement.textContent = `Rp ${EcommerceUtils.numberFormat(currentBalance)}`;
    if (remainingElement)
      remainingElement.textContent = `Rp ${EcommerceUtils.numberFormat(remainingBalance)}`;
  }

  showLocalizedSuccess(orderIds) {
    EcommerceUtils.showNotification(
      "✅ Sukses! Pesanan Anda telah berhasil dibuat.",
      "success",
      3000
    );

    this.showEnhancedSuccessModal(orderIds);

    this.redirectWithTransition("/orders", 4000);
  }

  showEnhancedSuccessModal(orderIds) {
    const successSummary = document.getElementById("orderSummarySuccess");
    if (successSummary && orderIds) {
      successSummary.innerHTML = this.generateEnhancedSuccessSummary(orderIds);
    }

    const modal = document.getElementById("success-modal");
    if (modal) {
      modal.classList.add("success-animation");
      this.showModal("success-modal");

      setTimeout(function() {
        modal.classList.remove("success-animation");
      }, 1000);
    }
  }

  generateEnhancedSuccessSummary(orderIds) {
    const orderCount = orderIds ? orderIds.length : 0;
    const isMultiple = orderCount > 1;

    let html = `
      <div class="success-content">
        <div class="success-icon-large">
          <svg width="60" height="60" viewBox="0 0 24 24" fill="none" stroke="#10b981" stroke-width="2">
            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
            <polyline points="22 4 12 14.01 9 11.01"></polyline>
          </svg>
        </div>

        <h3 class="success-title">Pesanan Berhasil Dibuat!</h3>

        <div class="success-details">
          <p class="success-message">
            ${isMultiple
              ? orderCount + " pesanan telah berhasil dibuat dan menunggu konfirmasi dari seller."
              : "Pesanan Anda telah berhasil dibuat dan menunggu konfirmasi dari seller."
            }
          </p>

          <div class="order-details-section">
            <h4>Detail Pesanan:</h4>
            <div class="order-list">
    `;

    for (let i = 0; i < orderIds.length; i++) {
      const orderId = orderIds[i];
      html += `
        <div class="order-item">
          <span class="order-label">Order #${i + 1}:</span>
          <span class="order-id">${orderId}</span>
          <button class="copy-order-btn" onclick="window.checkoutManager.copyOrderId('${orderId}')" title="Salin Order ID">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect>
              <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path>
            </svg>
          </button>
        </div>
      `;
    }

    html += `
            </div>
          </div>

          <div class="next-steps">
            <h4>Langkah Selanjutnya:</h4>
            <ul>
              <li>Menunggu konfirmasi dari seller (maksimal 2x24 jam)</li>
              <li>Periksa status pesanan di halaman Riwayat Pesanan</li>
              <li>Siapkan pembayaran jika diperlukan</li>
            </ul>
          </div>
        </div>
      </div>
    `;

    return html;
  }

  copyOrderId(orderId) {
    const self = this;

    if (navigator.clipboard) {
      navigator.clipboard.writeText(orderId).then(function() {
        EcommerceUtils.showNotification("Order ID " + orderId + " berhasil disalin!", "success", 2000);
      }).catch(function() {
        self.fallbackCopyToClipboard(orderId);
      });
    } else {
      this.fallbackCopyToClipboard(orderId);
    }
  }

  fallbackCopyToClipboard(text) {
    const textArea = document.createElement("textarea");
    textArea.value = text;
    textArea.style.position = "fixed";
    textArea.style.left = "-999999px";
    textArea.style.top = "-999999px";
    document.body.appendChild(textArea);
    textArea.focus();
    textArea.select();

    try {
      document.execCommand('copy');
      EcommerceUtils.showNotification("Order ID " + text + " berhasil disalin!", "success", 2000);
    } catch (err) {
      EcommerceUtils.showNotification("Gagal menyalin Order ID", "error", 2000);
    }

    document.body.removeChild(textArea);
  }

  redirectWithTransition(url, delay) {
    delay = delay || 3000;
    const self = this;

    const viewOrdersBtn = document.getElementById("view-orders-btn");
    if (viewOrdersBtn) {
      let countdown = Math.floor(delay / 1000);
      const originalText = "Lihat Pesanan Sekarang";

      const updateCountdown = function() {
        if (countdown > 0) {
          viewOrdersBtn.textContent = "Lihat Pesanan (" + countdown + "s)";
          countdown--;
          setTimeout(updateCountdown, 1000);
        } else {
          viewOrdersBtn.textContent = originalText;
        }
      };

      updateCountdown();

      // Add click handler to redirect immediately
      viewOrdersBtn.onclick = function() {
        self.performRedirect(url);
      };
    }

    // Auto-redirect after delay
    setTimeout(function() {
      self.performRedirect(url);
    }, delay);
  }

  performRedirect(url) {
    document.body.style.transition = 'opacity 0.3s ease-out';
    document.body.style.opacity = '0';

    setTimeout(function() {
      window.location.href = url;
    }, 300);
  }

  showSuccessModal(orderIds) {
    const successSummary = document.getElementById("orderSummarySuccess");
    if (successSummary && orderIds) {
      successSummary.innerHTML = this.generateSuccessSummary(orderIds);
    }
    this.showModal("success-modal");

    
    setTimeout(() => {
      window.location.href = "/orders";
    }, 1500);
  }

  generateSuccessSummary(orderIds) {
    let html = '<h4 class="text-dark mb-3">Detail Pesanan:</h4>';
    html += '<ul class="text-muted">';
    orderIds.forEach((orderId) => {
      html += `<li>Order ID: ${orderId}</li>`;
    });
    html += "</ul>";
    html +=
      '<p class="text-muted text-sm mt-3">Pesanan Anda menunggu konfirmasi dari seller.</p>';
    return html;
  }

  showTopupModal() {
    const modal = document.getElementById("topup-modal");
    if (modal) {
      modal.classList.add("show");
      document.body.classList.add("modal-open");
    } else {
      console.error("Topup modal not found");
    }
  }
}


window.closeConfirmModal = function () {
  if (window.checkoutManager) {
    window.checkoutManager.closeModal("checkout-confirmation-modal");
  }
};

window.closeTopupModal = function () {
  if (window.checkoutManager) {
    window.checkoutManager.closeModal("topup-modal");
  }
};

window.showTopupModal = function () {
  if (window.checkoutManager) {
    window.checkoutManager.showTopupModal();
  }
};

document.addEventListener("DOMContentLoaded", function () {
  if (window.checkoutManager) return;
  window.checkoutManager = new CheckoutManager();
});
