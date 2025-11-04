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
    `.component-item[data-cart-item-id='${cartItemId}']`,
  );
  if (!itemElement) return;

  if (isLoading) {
    itemElement.classList.add("loading");
    const buttons = itemElement.querySelectorAll(".quantity-control, .delete-button");
    buttons.forEach((btn) => (btn.disabled = true));
  } else {
    itemElement.classList.remove("loading");
    const buttons = itemElement.querySelectorAll(".quantity-control, .delete-button");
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
          .querySelector(`.component-item[data-cart-item-id='${cartItemId}']`)
          .remove();
        updateGrandTotal(data.grand_total);
        updateCartBadge(data.cart_count);
        EcommerceUtils.showNotification("Item dihapus", "success");
        if (document.querySelectorAll(".component-item").length === 0) {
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

const updateCartBadge = (count, source = 'cart-js') => {
  if (window.cartBadgeManager) {
    window.cartBadgeManager.updateAllBadges(count, source);
    return;
  }

  const badges = document.querySelectorAll(".cart-badge");
  if (badges.length === 0) {
    return;
  }

  if (count !== undefined) {
    badges.forEach(badge => setBadgeCount(badge, count));
  } else {
    fetchCartCount().then(serverCount => {
      badges.forEach(badge => setBadgeCount(badge, serverCount));
    }).catch(error => {
      console.error('Failed to fetch cart count:', error);
    });
  }
};

const setBadgeCount = (badge, count) => {
  if (count > 0) {
    badge.textContent = count > 99 ? '99+' : count;
    badge.classList.remove('hidden');
    badge.classList.add('show');

    if (!badge.classList.contains('show')) {
      badge.classList.add('show');
    } else {
      badge.classList.add('update');
      setTimeout(() => badge.classList.remove('update'), 400);
    }
  } else {
    badge.classList.add('hidden');
    badge.classList.remove('show');
  }
};

const fetchCartCount = () => {
  return new Promise((resolve, reject) => {
    const xhr = new XMLHttpRequest();
    xhr.open("GET", "/api/cart/count", true);
    xhr.onreadystatechange = function() {
      if (xhr.readyState === 4) {
        if (xhr.status === 200) {
          try {
            const response = JSON.parse(xhr.responseText);
            if (response.success) {
              resolve(response.cart_count);
            } else {
              reject(response.message);
            }
          } catch (e) {
            reject('Invalid response format');
          }
        } else {
          reject(`HTTP ${xhr.status}`);
        }
      }
    };
    xhr.onerror = () => {
      reject('Network error');
    };
    xhr.send();
  });
};

const updateGrandTotal = (total) => {
  document.querySelectorAll(".grand-total-amount").forEach((el) => {
    el.textContent = `Rp ${EcommerceUtils.numberFormat(total)}`;
  });
};

window.initializeCartBadge = function() {
  updateCartBadge();
};

document.addEventListener("DOMContentLoaded", function () {
  initializeCartBadge();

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
setTimeout(function() {
  const badges = document.querySelectorAll(".cart-badge");
  if (badges.length > 0) {
    let needsUpdate = false;
    badges.forEach(badge => {
      if (badge.textContent.trim() === '0') {
        needsUpdate = true;
      }
    });

    if (needsUpdate) {
      
      initializeCartBadge();
    }
  }
}, 500);
