
document.addEventListener('DOMContentLoaded', function () {
  const urlParams = new URLSearchParams(window.location.search);
  const error = urlParams.get('error');
  const success = urlParams.get('success');

  if (error) {
    showPopup(error, 'error');
  } else if (success) {
    showPopup(success, 'success');
  }
});

function showPopup(message, type = 'error') {
  // Remove any existing popup
  const existingPopup = document.querySelector('.popup-container');
  if (existingPopup) {
    existingPopup.remove();
  }

  // Create the popup element
  const popup = document.createElement('div');
  popup.className = `popup-container popup-${type}`;

  const icon = document.createElement('span');
  icon.className = 'popup-icon';
  icon.textContent = type === 'error' ? '!' : '✓'; // Simple icons

  const messageSpan = document.createElement('span');
  messageSpan.className = 'popup-message';
  messageSpan.textContent = message.replace(/_/g, ' '); // Replace underscores with spaces for readability

  const closeButton = document.createElement('button');
  closeButton.className = 'popup-close';
  closeButton.innerHTML = '&times;';
  closeButton.onclick = () => {
    popup.classList.remove('show');
    // Remove the element after the transition ends
    setTimeout(() => popup.remove(), 500);
  };

  popup.appendChild(icon);
  popup.appendChild(messageSpan);
  popup.appendChild(closeButton);

  document.body.appendChild(popup);

  // Animate it in
  setTimeout(() => popup.classList.add('show'), 100);

  // Auto-dismiss after 5 seconds
  setTimeout(() => {
    if (document.body.contains(popup)) {
      closeButton.onclick();
    }
  }, 5000);
}
