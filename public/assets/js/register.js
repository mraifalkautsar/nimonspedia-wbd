const api = new XHttp();

const registerForm = document.getElementById('registerForm');
const userTypeRadios = document.querySelectorAll('input[name="user_type"]');
const sellerFields = document.getElementById('sellerFields');
const storeNameInput = document.getElementById('store_name');
const storeDescriptionTextarea = document.getElementById('store_description');

function toggleSellerFields() {
  console.log('toggleSellerFields called');
  const isSeller = document.querySelector('input[name="user_type"]:checked').value === 'seller';
  if (isSeller) {
    sellerFields.style.display = 'block';
    storeNameInput.setAttribute('required', 'required');
    storeDescriptionTextarea.setAttribute('required', 'required');
  } else {
    sellerFields.style.display = 'none';
    storeNameInput.removeAttribute('required');
    storeDescriptionTextarea.removeAttribute('required');
  }
}

userTypeRadios.forEach(radio => {
  console.log('Attaching event listener to radio:', radio);
  radio.addEventListener('change', toggleSellerFields);
});

toggleSellerFields(); // Initial call

if (registerForm){
  registerForm.addEventListener('submit', function(e){
    e.preventDefault();
    clearFormErrors();

    const logoInput = document.getElementById('logo');
    if (logoInput && logoInput.files.length > 0) {
      const file = logoInput.files[0];
      const allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
      if (!allowedTypes.includes(file.type)) {
        displayFormErrors({ logo: ['Format gambar tidak valid. Hanya JPEG, PNG, dan WebP yang diizinkan.'] });
        return;
      }
    }

    const submit = document.getElementById('registerSubmit');
    const loading = document.getElementById('registerLoading');
    submit.disabled = true;
    loading.style.display = 'inline';

    api.postForm('/register', registerForm, { timeout: 30000 })
      .then(resp => {
        if (resp && resp.data && resp.data.redirect && resp.success === true ) {
          window.location.href = resp.data.redirect;
          return;
        } else if (resp && resp.success === false) {
          return;
        }
        window.location.href = '/products'; // Fallback
      })
      .catch(err => {
        if (err && err.data && err.data.errors) {
          displayFormErrors(err.data.errors);
        } else {
          displayFormErrors({ form: ['An unexpected error occurred. Please try again.'] });
        }
      })
      .finally(() => {
        submit.disabled = false;
        loading.style.display = 'none';
      });
  });
}
