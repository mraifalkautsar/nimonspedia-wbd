function showError(containerId, messages) {
  let container = document.getElementById(containerId);
  if (!container) {
    container = document.createElement('div');
    container.id = containerId;
    container.className = 'error';
    const card = document.querySelector('.auth-card');
    card.insertBefore(container, card.firstChild);
  }
  container.innerHTML = messages.map(m => '<div>' + escapeHtml(m) + '</div>').join('');
}

function clearError(containerId) {
  const el = document.getElementById(containerId);
  if (el) el.remove();
}

function escapeHtml(s){
  return String(s)
    .replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;')
    .replace(/"/g,'&quot;').replace(/'/g,'&#039;');
}