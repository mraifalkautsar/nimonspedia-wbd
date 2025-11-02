/**
 * Checkout Manager - Following Cart Pattern
 * Handles checkout flow with proper error handling and UX
 */
class CheckoutManager {
  constructor() {
    this.checkoutData = null;
    this.currentStep = 1;
    this.isLoading = false;
    this.debounceTimeout = null;

    this.init();
  }

  init() {
    // Clear any existing error messages first
    this.clearAllErrorMessages();
    this.bindEvents();
    this.loadCheckoutData();
  }

  // Event Binding - Following Cart Pattern
  bindEvents() {
    // Form submission
    const checkoutForm = document.getElementById("checkout-form");
    if (checkoutForm) {
      console.log("Checkout form found, binding submit event");
      checkoutForm.addEventListener("submit", (e) => {
        console.log("Form submit event triggered");
        e.preventDefault();
        this.handleCheckout();
      });
    } else {
      console.log("Checkout form not found!");
    }

    // Shipping form - prevent default submission
    const shippingForm = document.getElementById("shipping-form");
    if (shippingForm) {
      shippingForm.addEventListener("submit", (e) => {
        e.preventDefault();
      });

      const inputs = shippingForm.querySelectorAll(
        ".form-input, .form-textarea",
      );
      inputs.forEach((input) => {
        // Otomatis update checkout data saat user mengubah form
        input.addEventListener("input", () => {
          this.clearFieldError(input);
          this.updateCheckoutData();
          // Validasi setelah user berhenti mengetik
          this.debounceFormValidation();
        });

        // Validasi saat user keluar dari field (blur)
        input.addEventListener("blur", () => {
          this.validateField(input);
          this.validateCheckoutForm();
        });

        // Validasi saat field mendapat fokus (focus) - hanya jika sudah ada isi
        input.addEventListener("focus", () => {
          if (input.value.trim()) {
            this.validateField(input);
            this.validateCheckoutForm();
          }
        });
      });
    }

    // Modal events
    this.bindModalEvents();

    // Top-up button
    const topupBtn = document.getElementById("topup-btn");
    if (topupBtn) {
      topupBtn.addEventListener("click", () => this.showTopupModal());
    }

    // View orders button
    const viewOrdersBtn = document.getElementById("view-orders-btn");
    if (viewOrdersBtn) {
      viewOrdersBtn.addEventListener("click", () => {
        window.location.href = "/orders";
      });
    }
  }

  bindModalEvents() {
    // Modal backdrop clicks
    document.querySelectorAll(".modal").forEach((modal) => {
      modal.addEventListener("click", (e) => {
        if (e.target === modal) {
          this.closeModal(modal.id);
        }
      });
    });

    // Escape key to close modals
    document.addEventListener("keydown", (e) => {
      if (e.key === "Escape") {
        this.closeAllModals();
      }
    });

    // Confirmation modal buttons
    const confirmBtn = document.getElementById("confirm-checkout-btn");
    if (confirmBtn) {
      confirmBtn.addEventListener("click", () => this.confirmCheckout());
    }

    const cancelBtn = document.getElementById("cancel-checkout-btn");
    if (cancelBtn) {
      cancelBtn.addEventListener("click", () =>
        this.closeModal("confirmation-modal"),
      );
    }

    // Top-up modal close
    const closeTopupBtn = document.getElementById("close-topup-modal");
    if (closeTopupBtn) {
      closeTopupBtn.addEventListener("click", () =>
        this.closeModal("topup-modal"),
      );
    }
  }

  // Debounced form validation
  debounceFormValidation() {
    clearTimeout(this.debounceTimeout);
    this.debounceTimeout = setTimeout(() => {
      this.validateCheckoutForm();
    }, 300);
  }

  // Data Loading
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

        // Check for authentication error
        if (response && response.error === "Authentication required.") {
          // Redirect to login instead of showing error
          window.location.href = "/login";
          return;
        }

        // Check for other error responses from API
        if (response && response.error) {
          this.showError(response.error);
          return;
        }

        // Check for successful response with expected data structure
        if (response && response.user && response.cart) {
          this.checkoutData = response;
          this.renderCheckoutPage();
          // Skip server validation for now - just show the page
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
      validationError.style.display = "block";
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
      validationError.style.display = "block";
    }
    this.disableCheckoutButton();
  }

  hideValidationErrors() {
    const validationError = document.getElementById("checkout-error");
    if (validationError) {
      validationError.style.display = "none";
    }
  }

  clearAllErrorMessages() {
    // Hide validation error
    this.hideValidationErrors();

    // Remove any error content from checkout-error element
    const validationError = document.getElementById("checkout-error");
    if (validationError) {
      validationError.textContent = "";
      validationError.style.display = "none";
      validationError.className = "form-error"; // Reset to default class
    }

    // Also clear any form field errors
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

  // Page Rendering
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
    this.clearAllErrorMessages(); // Clear ALL error messages including validation errors
    this.populateUserData();
    this.renderOrderSummary();
    this.updateBalanceInfo();
    this.validateCheckoutForm();
  }

  populateUserData() {
    const user = this.checkoutData.user;

    const fullNameInput = document.getElementById("fullName");
    const addressInput = document.getElementById("address");
    const csrfTokenInput = document.getElementById("csrf-token");

    // Isi form dengan data dari profil user
    if (fullNameInput) fullNameInput.value = user.name || "";
    if (addressInput) addressInput.value = user.address || "";
    if (csrfTokenInput)
      csrfTokenInput.value = this.checkoutData.csrf_token || "";

    // Jangan validate form saat pertama load, biarkan user mengisi dulu
    // this.validateCheckoutForm();
  }

  // Otomatis update checkout data saat form berubah
  updateCheckoutData() {
    if (!this.checkoutData || !this.checkoutData.user) return;

    const fullNameInput = document.getElementById("fullName");
    const addressInput = document.getElementById("address");

    if (fullNameInput && addressInput) {
      // Update checkoutData dengan nilai terbaru dari form
      this.checkoutData.user.name = fullNameInput.value.trim();
      this.checkoutData.user.address = addressInput.value.trim();
    }
  }

  renderOrderSummary() {
    const container = document.getElementById("order-items-container");
    if (!container || !this.checkoutData?.cart) return;

    let html = "";

    this.checkoutData.cart.stores.forEach((store) => {
      html += this.renderStoreSection(store);
    });

    container.innerHTML = html;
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

  // Balance Management with AJAX validation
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

    // Real-time balance validation via AJAX
    this.validateBalanceWithServer();
  }

  validateBalanceWithServer() {
    // Check current balance with server using UserController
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

          // Update if server balance is different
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
        balanceWarning.style.display = "flex";
        // Update warning message with actual deficit
        const deficit = Math.abs(remainingBalance);
        const warningText = balanceWarning.querySelector("p");
        if (warningText) {
          warningText.innerHTML = `⚠️ Saldo Anda tidak mencukupi. Kekurangan: Rp ${EcommerceUtils.numberFormat(deficit)}`;
        }
      }
      // Disable button hanya karena balance tidak cukup
      this.disableCheckoutButton();
    } else {
      if (balanceWarning) balanceWarning.style.display = "none";
      // Enable button kembali, tapi tetap harus cek form validation
      this.validateCheckoutForm();
    }
  }

  // Form Validation - Following Cart Pattern
  validateCheckoutForm() {
    // Validasi balance cukup
    let isBalanceSufficient = true;

    if (this.checkoutData) {
      const currentBalance = this.checkoutData.user.balance;
      const grandTotal = this.checkoutData.cart.grand_total;

      if (currentBalance < grandTotal) {
        isBalanceSufficient = false;
      }
    }

    // Validasi form tidak kosong
    const fullNameInput = document.getElementById("fullName");
    const addressInput = document.getElementById("address");

    console.log("Validation check:");
    console.log("- fullNameInput:", fullNameInput ? "found" : "not found");
    console.log("- addressInput:", addressInput ? "found" : "not found");
    console.log(
      "- fullName value:",
      fullNameInput ? fullNameInput.value.trim() : "N/A",
    );
    console.log(
      "- address value:",
      addressInput ? addressInput.value.trim() : "N/A",
    );
    console.log("- checkoutData:", this.checkoutData ? "loaded" : "not loaded");
    console.log("- isLoading:", this.isLoading);
    console.log("- isBalanceSufficient:", isBalanceSufficient);

    const isFormValid =
      fullNameInput &&
      addressInput &&
      fullNameInput.value.trim() !== "" &&
      addressInput.value.trim() !== "";

    // Tombol checkout enabled jika balance cukup dan form terisi
    const isCheckoutEnabled =
      isBalanceSufficient && isFormValid && !this.isLoading;
    this.updateCheckoutButton(isCheckoutEnabled);

    console.log("- isFormValid:", isFormValid);
    console.log("- isCheckoutEnabled:", isCheckoutEnabled);
    console.log("Final validation result:", isCheckoutEnabled);

    return isCheckoutEnabled;
  }

  validateField(field) {
    const value = field.value.trim();
    let isValid = true;
    let errorMessage = "";

    // Required field validation
    if (field.hasAttribute("required") && !value) {
      isValid = false;
      errorMessage = "Field ini wajib diisi";
    }
    // Name validation
    else if (field.name === "full_name" && value && value.length < 3) {
      isValid = false;
      errorMessage = "Nama minimal 3 karakter";
    }
    // Address validation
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

  // Checkout Process
  handleCheckout() {
    console.log("Checkout button clicked!");

    if (!this.validateCheckoutForm()) {
      console.log("Form validation failed");
      EcommerceUtils.showNotification(
        "Mohon lengkapi semua field yang diperlukan",
        "error",
      );
      return;
    }

    console.log("Form validation passed, showing confirmation modal");
    this.showConfirmModal();
  }

  confirmCheckout() {
    if (this.isLoading) return;

    const confirmBtn = document.getElementById("confirm-checkout-btn");
    const buttonText = confirmBtn?.querySelector(".btn-text");
    const spinner = confirmBtn?.querySelector(".spinner");

    this.setLoadingState(true, confirmBtn, buttonText, spinner);

    const shippingAddress = this.getShippingAddress();
    const formData = this.createCheckoutFormData(shippingAddress);

    EcommerceUtils.makeRequest(
      "/checkout/process",
      "POST",
      formData,
      (response, error) => {
        this.setLoadingState(false, confirmBtn, buttonText, spinner);
        this.closeModal("confirmation-modal");

        if (error) {
          EcommerceUtils.showNotification(error, "error");
          return;
        }

        // Check for successful checkout
        if (response && response.success === true) {
          this.showSuccessModal(response.order_ids);
        } else {
          // Handle error response from API
          const errorMessage =
            (response && response.message) || "Checkout gagal";
          EcommerceUtils.showNotification(errorMessage, "error");
        }
      },
    );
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
      spinner.style.display = isLoading ? "inline-block" : "none";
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

    const csrfToken = document.getElementById("csrf-token")?.value;
    if (csrfToken) {
      formData.append("csrf_token", csrfToken);
    }

    return formData;
  }

  // State Management - Following Cart Pattern
  showLoading() {
    this.hideAllStates();
    const loadingState = document.getElementById("loadingState");
    if (loadingState) loadingState.style.display = "flex";
  }

  hideLoading() {
    const loadingState = document.getElementById("loadingState");
    if (loadingState) loadingState.style.display = "none";
  }

  hideAllStates() {
    const states = ["loadingState", "errorState", "emptyState"];
    states.forEach((stateId) => {
      const element = document.getElementById(stateId);
      if (element) element.style.display = "none";
    });
  }

  showError(message) {
    this.hideAllStates();
    const errorMessage = document.getElementById("errorMessage");
    const errorState = document.getElementById("errorState");

    if (errorMessage) errorMessage.textContent = message;
    if (errorState) errorState.style.display = "flex";

    // Also show notification for better visibility
    EcommerceUtils.showNotification(message, "error", 5000);
  }

  showSuccess(message) {
    // Show notification for success messages
    EcommerceUtils.showNotification(message, "success", 3000);
  }

  showEmptyState() {
    this.hideAllStates();
    const emptyState = document.getElementById("emptyState");
    if (emptyState) emptyState.style.display = "flex";
  }

  // Modal Management - Following Cart Pattern
  showModal(modalId) {
    console.log(`=== DEBUG: showModal(${modalId}) ===`);
    const modal = document.getElementById(modalId);
    console.log("Modal element found:", !!modal);

    if (modal) {
      console.log("Modal classes before:", modal.className);
      console.log(
        "Modal style display before:",
        window.getComputedStyle(modal).display,
      );
      console.log(
        "Modal style visibility before:",
        window.getComputedStyle(modal).visibility,
      );
      console.log(
        "Modal style z-index before:",
        window.getComputedStyle(modal).zIndex,
      );

      modal.classList.add("show");
      document.body.style.overflow = "hidden";

      console.log("Modal classes after:", modal.className);
      console.log(
        "Modal style display after:",
        window.getComputedStyle(modal).display,
      );
      console.log(
        "Modal style visibility after:",
        window.getComputedStyle(modal).visibility,
      );
      console.log(
        "Modal style z-index after:",
        window.getComputedStyle(modal).zIndex,
      );
      console.log("Modal offsetWidth:", modal.offsetWidth);
      console.log("Modal offsetHeight:", modal.offsetHeight);
      console.log(
        "Modal.getBoundingClientRect():",
        modal.getBoundingClientRect(),
      );
    } else {
      console.error(`Modal with ID '${modalId}' not found in DOM!`);
    }
    console.log("=== END DEBUG ===");
  }

  closeModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
      modal.classList.remove("show");
      document.body.style.overflow = "";
    }
  }

  closeAllModals() {
    document.querySelectorAll(".modal.show").forEach((modal) => {
      modal.classList.remove("show");
    });
    document.body.style.overflow = "";
  }

  showConfirmModal() {
    console.log("showConfirmModal() called");

    // Check if modal exists in DOM before trying to show it
    const modalExists = !!document.getElementById("confirmation-modal");
    console.log("Confirmation modal exists in DOM:", modalExists);

    if (!modalExists) {
      console.error("CRITICAL ERROR: confirmation-modal not found in DOM!");
      return;
    }

    this.populateConfirmationModal();
    console.log("populateConfirmationModal() completed");
    this.showModal("confirmation-modal");
    console.log("showModal() completed");
  }

  populateConfirmationModal() {
    if (!this.checkoutData) return;

    // Populate order details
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

    // Populate shipping address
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

    // Populate payment details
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

  showSuccessModal(orderIds) {
    const successSummary = document.getElementById("orderSummarySuccess");
    if (successSummary && orderIds) {
      successSummary.innerHTML = this.generateSuccessSummary(orderIds);
    }
    this.showModal("success-modal");

    // Direct redirect using PHP router (like cart to checkout)
    setTimeout(() => {
      window.location.href = "/orders";
    }, 1500); // Short delay to show success modal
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
    this.showModal("topup-modal");
  }
}

// Global Functions (Legacy Support)
window.closeConfirmModal = function () {
  if (window.checkoutManager) {
    window.checkoutManager.closeModal("confirmation-modal");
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

// Initialize Checkout Manager
document.addEventListener("DOMContentLoaded", function () {
  window.checkoutManager = new CheckoutManager();
});
