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