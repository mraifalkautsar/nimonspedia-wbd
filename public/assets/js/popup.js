function showFlashPopup(message, type = 'error') {
  // Remove any existing popup
  const existingPopup = document.getElementById('flash-popup');
  if (existingPopup) {
    existingPopup.remove();
  }

  // Create the popup element
  const popup = document.createElement('div');
  popup.id = 'flash-popup';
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