window.confirmDelete = function (cartItemId) {
  const modal = document.getElementById("deleteModal");
  const confirmBtn = document.getElementById("confirmDeleteBtn");

  modal.classList.add("show");

  confirmBtn.onclick = function () {
    deleteItem(cartItemId);
    modal.classList.remove("show");
  };
};

const debounceQuantityUpdate =
  typeof EcommerceUtils !== "undefined" && EcommerceUtils.debounce
    ? EcommerceUtils.debounce((cartItemId, quantity, originalQuantity) => {
        const formData = new FormData();
        formData.append("cart_item_id", cartItemId);
        formData.append("quantity", quantity);

        showLoading(cartItemId, true);

        EcommerceUtils.makeRequest(
          "/api/cart/update",
          "POST",
          formData,
          function (data, error) {
            showLoading(cartItemId, false);

            if (data && data.success) {
              const cartItem = document.querySelector(
                `[data-cart-item-id="${cartItemId}"]`,
              );
              const quantitySpan = cartItem.querySelector(".quantity-value");
              quantitySpan.textContent = quantity;

              const subtotalEl = cartItem.querySelector(".subtotal-value");
              if (subtotalEl) {
                subtotalEl.textContent = `Rp ${EcommerceUtils.numberFormat(data.subtotal)}`;
              }

              const storeSection = cartItem.closest(".store-section");
              const storeSubtotalEl = storeSection.querySelector(
                ".store-subtotal-amount",
              );
              if (storeSubtotalEl) {
                storeSubtotalEl.textContent = `Rp ${EcommerceUtils.numberFormat(data.store_subtotal)}`;
              }

              updateGrandTotal(data.grand_total);
              updateTotals();
              updateCartBadge();

              EcommerceUtils.showNotification(
                "Quantity updated successfully",
                "success",
              );
            } else {
              const cartItem = document.querySelector(
                `[data-cart-item-id="${cartItemId}"]`,
              );
              const quantitySpan = cartItem.querySelector(".quantity-value");
              quantitySpan.textContent = originalQuantity;

              location.reload();

              EcommerceUtils.showNotification(
                error || (data ? data.message : "Gagal memperbarui"),
                "error",
              );
            }
          },
        );
      }, 500)
    : (cartItemId, quantity, originalQuantity) => {
        console.log("Fallback: Executing quantity update immediately");
      };

function updateQuantity(cartItemId, quantity) {
  const cartItem = document.querySelector(
    `[data-cart-item-id="${cartItemId}"]`,
  );
  const quantitySpan = cartItem.querySelector(".quantity-value");
  const originalQuantity = parseInt(quantitySpan.textContent);

  quantitySpan.textContent = quantity;

  const subtotalEl = cartItem.querySelector(".subtotal-value");
  const currentSubtotal = parseInt(
    subtotalEl.textContent.replace(/[^\d]/g, ""),
  );
  const newSubtotal = Math.round(
    (currentSubtotal / originalQuantity) * quantity,
  );
  const priceDiff = newSubtotal - currentSubtotal;
  if (subtotalEl) {
    subtotalEl.textContent = `Rp ${typeof EcommerceUtils !== "undefined" ? EcommerceUtils.numberFormat(newSubtotal) : newSubtotal.toLocaleString("id-ID")}`;
  }

  recalculateAllTotals();
  updateTotalProductsCount();

  debounceQuantityUpdate(cartItemId, quantity, originalQuantity);
}

function recalculateAllTotals() {
  let newGrandTotal = 0;
  const itemSubtotals = document.querySelectorAll(
    ".component-item .subtotal-value",
  );

  itemSubtotals.forEach((subtotalEl) => {
    const subtotal = parseInt(subtotalEl.textContent.replace(/[^\d]/g, ""));
    newGrandTotal += subtotal;
  });

  const grandTotalEl = document.querySelector(".grand-total-amount");
  if (grandTotalEl) {
    grandTotalEl.textContent = `Rp ${typeof EcommerceUtils !== "undefined" ? EcommerceUtils.numberFormat(newGrandTotal) : newGrandTotal.toLocaleString("id-ID")}`;
  }

  const storeSections = document.querySelectorAll(".store-section");
  storeSections.forEach((storeSection) => {
    let storeSubtotal = 0;
    const storeName = storeSection.querySelector(".store-name").textContent;

    const itemSubtotalsInStore = storeSection.querySelectorAll(
      ".component-item .subtotal-value",
    );
    itemSubtotalsInStore.forEach((subtotalEl) => {
      const subtotal = parseInt(subtotalEl.textContent.replace(/[^\d]/g, ""));
      storeSubtotal += subtotal;
    });

    const storeSubtotalEl = storeSection.querySelector(
      ".store-subtotal-amount",
    );
    if (storeSubtotalEl) {
      storeSubtotalEl.textContent = `Rp ${typeof EcommerceUtils !== "undefined" ? EcommerceUtils.numberFormat(storeSubtotal) : storeSubtotal.toLocaleString("id-ID")}`;
    }

    const summaryStoreSubtotalEls = document.querySelectorAll(
      ".summary-row .store-subtotal-amount",
    );
    summaryStoreSubtotalEls.forEach((el) => {
      if (el.getAttribute("data-store-name") === storeName.trim()) {
        el.textContent = `Rp ${typeof EcommerceUtils !== "undefined" ? EcommerceUtils.numberFormat(storeSubtotal) : storeSubtotal.toLocaleString("id-ID")}`;
      }
    });
  });
}

function updateTotalProductsCount() {
  const quantitySpans = document.querySelectorAll(".quantity-value");
  let totalQuantity = 0;

  quantitySpans.forEach((span) => {
    totalQuantity += parseInt(span.textContent);
  });

  const totalProductsLabel = document.getElementById("total-products-label");
  if (totalProductsLabel) {
    totalProductsLabel.textContent = `Total (${totalQuantity} produk)`;
  }
}

window.closeDeleteModal = function () {
  const modal = document.getElementById("deleteModal");
  modal.classList.remove("show");
};

window.decreaseQuantity = function (cartItemId) {
  const cartItem = document.querySelector(
    `[data-cart-item-id="${cartItemId}"]`,
  );
  if (!cartItem) {
    if (typeof EcommerceUtils !== "undefined") {
      EcommerceUtils.showNotification("Item tidak ditemukan", "error");
    } else {
      alert("Item tidak ditemukan");
    }
    return;
  }

  const quantitySpan = cartItem.querySelector(".quantity-value");
  const currentValue = parseInt(quantitySpan.textContent);
  const stockInfo = parseInt(
    cartItem.querySelector(".stock-info").textContent.replace("Stok: ", ""),
  );

  if (currentValue > 1) {
    updateQuantity(cartItemId, currentValue - 1);
  } else {
    if (typeof EcommerceUtils !== "undefined") {
      EcommerceUtils.showNotification("Quantity minimum is 1", "error");
    } else {
      alert("Quantity minimum is 1");
    }
  }
};

window.increaseQuantity = function (cartItemId) {
  const cartItem = document.querySelector(
    `[data-cart-item-id="${cartItemId}"]`,
  );
  if (!cartItem) {
    if (typeof EcommerceUtils !== "undefined") {
      EcommerceUtils.showNotification("Item tidak ditemukan", "error");
    } else {
      alert("Item tidak ditemukan");
    }
    return;
  }

  const quantitySpan = cartItem.querySelector(".quantity-value");
  const currentValue = parseInt(quantitySpan.textContent);
  const stockInfo = parseInt(
    cartItem.querySelector(".stock-info").textContent.replace("Stok: ", ""),
  );

  if (currentValue < stockInfo) {
    updateQuantity(cartItemId, currentValue + 1);
  } else {
    if (typeof EcommerceUtils !== "undefined") {
      EcommerceUtils.showNotification("Stok tidak mencukupi", "error");
    } else {
      alert("Stok tidak mencukupi");
    }
  }
};

const showLoading = (cartItemId, isLoading) => {
  const itemElement = document.querySelector(
    `.cart-item[data-cart-item-id='${cartItemId}']`,
  );
  if (!itemElement) return;

  if (isLoading) {
    itemElement.classList.add("loading");
    const buttons = itemElement.querySelectorAll(".quantity-btn, .btn-delete");
    buttons.forEach((btn) => (btn.disabled = true));
  } else {
    itemElement.classList.remove("loading");
    const buttons = itemElement.querySelectorAll(".quantity-btn, .btn-delete");
    buttons.forEach((btn) => (btn.disabled = false));
  }
};

const deleteItem = (cartItemId) => {
  const formData = new FormData();
  formData.append("cart_item_id", cartItemId);

  showLoading(cartItemId, true);

  EcommerceUtils.makeRequest(
    "/api/cart/remove",
    "POST",
    formData,
    function (data, error) {
      if (data && data.success) {
        document
          .querySelector(`.cart-item[data-cart-item-id='${cartItemId}']`)
          .remove();
        updateGrandTotal(data.grand_total);
        updateCartBadge(data.cart_count);
        EcommerceUtils.showNotification("Item dihapus", "success");
        if (document.querySelectorAll(".cart-item").length === 0) {
          location.reload();
        }
      } else {
        showLoading(cartItemId, false);
        EcommerceUtils.showNotification(
          error || (data ? data.message : "Gagal menghapus"),
          "error",
        );
      }
    },
  );
};

const updateCartBadge = (count) => {
  const badge = document.querySelector(".cart-badge");
  if (!badge) return;
  if (count > 0) {
    badge.textContent = count;
    badge.style.display = "inline-block";
  } else {
    badge.style.display = "none";
  }
};

const updateGrandTotal = (total) => {
  document.querySelectorAll(".grand-total-amount").forEach((el) => {
    el.textContent = `Rp ${EcommerceUtils.numberFormat(total)}`;
  });
};

document.addEventListener("DOMContentLoaded", function () {
  updateCartBadge();

  window.onclick = function (event) {
    const modal = document.getElementById("deleteModal");
    if (event.target === modal) {
      modal.classList.remove("show");
    }
  };

  document.addEventListener("keydown", function (e) {
    if (e.key === "Escape") {
      const modal = document.getElementById("deleteModal");
      modal.classList.remove("show");
    }
  });
});
