function displayFormErrors(errors) {
  // Clear previous errors first
  clearFormErrors();

  for (const fieldName in errors) {
    const messages = Array.isArray(errors[fieldName]) ? errors[fieldName] : [errors[fieldName]];
    
    if (fieldName === 'form') {
      // Handle general form errors
      const container = document.createElement('div');
      container.className = 'alert alert-danger';
      container.setAttribute('role', 'alert');
      container.innerHTML = messages.map(m => '<p>' + escapeHtml(m) + '</p>').join('');
      
      const form = document.querySelector('.auth-form');
      if (form) {
        form.insertBefore(container, form.firstChild);
      }
    } else {
      // Handle field-specific errors
      const input = document.getElementById(fieldName);
      if (input) {
        input.classList.add('is-invalid');
        
        const errorDiv = document.createElement('div');
        errorDiv.className = 'invalid-feedback';
        errorDiv.innerHTML = messages.map(m => escapeHtml(m)).join('<br>');
        
        // Insert after the input or its wrapper
        const formGroup = input.closest('.form-group');
        if (formGroup) {
          formGroup.appendChild(errorDiv);
        } else {
          // Fallback if for some reason form-group is not found
          const formGroup = input.closest('.form-group');
          if (formGroup) {
            formGroup.appendChild(errorDiv);
          } else {
            // Fallback if for some reason form-group is not found
            const parent = input.closest('.password-wrapper') || input.parentElement;
            parent.appendChild(errorDiv);
          }
        }
      }
    }
  }
}

function clearFormErrors() {
  // Remove general form errors
  document.querySelectorAll('.alert-danger').forEach(el => el.remove());

  // Remove inline errors and invalid classes
  document.querySelectorAll('.invalid-feedback').forEach(el => el.remove());
  document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
}

function escapeHtml(s){
  return String(s)
    .replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;')
    .replace(/"/g,'&quot;').replace(/'/g,'&#039;');
}

class EcommerceUtils {
  static makeRequest(url, method, data, callback) {
    const xhr = new XMLHttpRequest();
    xhr.open(method || "GET", url, true);
    xhr.setRequestHeader("X-Requested-With", "XMLHttpRequest");

    xhr.onload = function () {
      if (xhr.status >= 200 && xhr.status < 300) {
        try {
          const response = JSON.parse(xhr.responseText);
          callback(response, null);
        } catch (e) {
          callback(null, "Invalid JSON response");
        }
      } else {
        callback(null, "HTTP error! status: " + xhr.status);
      }
    };

    xhr.onerror = function () {
      callback(null, "Request failed");
    };

    if (data && !(data instanceof FormData)) {
      xhr.setRequestHeader("Content-Type", "application/json");
      xhr.send(JSON.stringify(data));
    } else {
      xhr.send(data);
    }
  }

  static escapeHtml(s) {
    return String(s)
      .replace(/&/g, "&amp;")
      .replace(/</g, "&lt;")
      .replace(/>/g, "&gt;")
      .replace(/"/g, "&quot;")
      .replace(/'/g, "&#039;");
  }

  static numberFormat(num) {
    return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
  }

  static formatDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString("id-ID", {
      day: "numeric",
      month: "long",
      year: "numeric",
    });
  }

  static formatDateTime(dateString) {
    const date = new Date(dateString);
    return date.toLocaleString("id-ID", {
      day: "numeric",
      month: "long",
      year: "numeric",
      hour: "2-digit",
      minute: "2-digit",
    });
  }

  static showNotification(message, type = "success", duration = 3000) {
    let notification = document.getElementById("notification");
    if (!notification) {
      notification = document.createElement("div");
      notification.id = "notification";
      notification.className = "notification";
      document.body.appendChild(notification);
    }

    notification.textContent = message;
    notification.className = `notification ${type} show`;

    setTimeout(() => {
      notification.classList.remove("show");
    }, duration);
  }

  static showModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
      modal.classList.add("show");
      document.body.style.overflow = "hidden";
    }
  }

  static closeModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
      modal.classList.remove("show");
      document.body.style.overflow = "";
    }
  }

  static closeAllModals() {
    document.querySelectorAll(".modal.show").forEach((modal) => {
      modal.classList.remove("show");
    });
    document.body.style.overflow = "";
  }

  static getStatusClass(status) {
    const statusClasses = {
      waiting_approval: "status-waiting_approval",
      approved: "status-approved",
      on_delivery: "status-on_delivery",
      received: "status-received",
      rejected: "status-rejected",
      cancelled: "status-cancelled",
    };
    return statusClasses[status] || "status-waiting_approval";
  }

  static getStatusText(status) {
    const statusTexts = {
      waiting_approval: "Menunggu Konfirmasi",
      approved: "Diproses",
      on_delivery: "Dalam Pengiriman",
      received: "Selesai",
      rejected: "Ditolak",
      cancelled: "Dibatalkan",
    };
    return statusTexts[status] || status;
  }

  static showLoading(elementId = "loadingState") {
    const element = document.getElementById(elementId);
    if (element) {
      element.style.display = "block";
    }
  }

  static hideLoading(elementId = "loadingState") {
    const element = document.getElementById(elementId);
    if (element) {
      element.style.display = "none";
    }
  }

  static showConfirmationModal(message, onConfirm, onCancel = null) {
    const modal = document.getElementById('confirmation-modal');
    const messageElement = document.getElementById('confirmation-modal-message');
    const confirmBtn = document.getElementById('confirmation-confirm-btn');
    const cancelBtn = document.getElementById('confirmation-cancel-btn');

    if (!modal || !messageElement || !confirmBtn || !cancelBtn) {
      console.error('Confirmation modal elements not found.');
      return;
    }

    messageElement.textContent = message;

    // Clear previous event listeners
    confirmBtn.onclick = null;
    cancelBtn.onclick = null;

    confirmBtn.onclick = () => {
      EcommerceUtils.closeModal('confirmation-modal');
      if (onConfirm) onConfirm();
    };

    cancelBtn.onclick = () => {
      EcommerceUtils.closeModal('confirmation-modal');
      if (onCancel) onCancel();
    };

    EcommerceUtils.showModal('confirmation-modal');
  }

  static getCsrfToken() {
    const csrfInput = document.getElementById("csrfToken");
    if (csrfInput) return csrfInput.value;
    return null;
  }

  static debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
      const later = () => {
        clearTimeout(timeout);
        func(...args);
      };
      clearTimeout(timeout);
      timeout = setTimeout(later, wait);
    };
  }
}

try {
  if (typeof window.makeRequest === "undefined") {
    window.makeRequest = EcommerceUtils.makeRequest;
  }
  if (typeof window.showNotification === "undefined") {
    window.showNotification = EcommerceUtils.showNotification;
  }
  if (typeof window.numberFormat === "undefined") {
    window.numberFormat = EcommerceUtils.numberFormat;
  }
  if (typeof window.formatDate === "undefined") {
    window.formatDate = EcommerceUtils.formatDate;
  }
  if (typeof window.formatDateTime === "undefined") {
    window.formatDateTime = EcommerceUtils.formatDateTime;
  }
} catch (e) {
  console.warn("EcommerceUtils: Failed to assign global functions:", e);
}

window.EcommerceUtils = EcommerceUtils;
