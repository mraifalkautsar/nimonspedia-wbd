<?php require_once __DIR__ . "/../layouts/_header.php"; ?>

<?php if (!empty($error)): ?><div class="error"><?= htmlspecialchars($error) ?></div><?php endif; ?>

<div class="auth-container">
  <div class="auth-card">
    <div class="logo-section">
      <h1 class="logo">nimonspedia</h1>
    </div>

    <div class="auth-header">
      <a href="/login" class="back-button">← Kembali</a>
      <h2>Daftar</h2>
    </div>

    <form method="POST" action="/register" class="auth-form" novalidate enctype="multipart/form-data" id="registerForm">
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">

      <div class="form-group">
        <label>Role</label>
        <label><input type="radio" name="user_type" value="buyer" <?= $type === 'buyer' ? 'checked' : '' ?>> Buyer</label>
        <label><input type="radio" name="user_type" value="seller" <?= $type === 'seller' ? 'checked' : '' ?>> Seller</label>
      </div>

      <div id="commonFields">
        <div class="form-group">
          <label for="name">Nama</label>
          <input type="text" id="name" name="name" placeholder="Shannon" required value="<?= htmlspecialchars($name ?? '') ?>">
        </div>

        <div class="form-group">
          <label for="email">Email</label>
          <input type="email" id="email" name="email" placeholder="shannon@gmail.com" required value="<?= htmlspecialchars($email ?? '') ?>">
        </div>

        <div class="form-group">
          <label for="password">Password</label>
          <div class="password-wrapper">
            <input type="password" id="password" name="password" placeholder="••••••••••" required>
            <button type="button" class="toggle-password" data-target="password" aria-label="Toggle password visibility"></button>
          </div>
          <small>Password minimal 8 karakter, harus mengandung huruf besar, huruf kecil, angka, dan simbol.</small>
        </div>

        <div class="form-group">
          <label for="confirm_password">Confirm Password</label>
          <div class="password-wrapper">
            <input type="password" id="confirm_password" name="confirm_password" placeholder="••••••••••" required>
            <button type="button" class="toggle-password" data-target="confirm_password" aria-label="Toggle password visibility"></button>
          </div>
        </div>

        <div class="form-group">
          <label for="address">Alamat</label>
          <input type="text" id="address" name="address" placeholder="Jl. Ganesa..." required value="<?= htmlspecialchars($address ?? '') ?>">
        </div>
      </div>

      <div id="sellerFields" style="display: <?= $type === 'seller' ? 'block' : 'none' ?>;">
        <div class="form-group">
          <label for="store_name">Nama Toko</label>
          <input type="text" id="store_name" name="store_name" placeholder="WBD" maxlength="100" value="<?= htmlspecialchars($store_name ?? '') ?>" <?= $type === 'seller' ? 'required' : '' ?>>
        </div>

        <div class="form-group">
          <label for="store_description">Deskripsi Toko</label>
          <textarea id="store_description" name="store_description" rows="3" <?= $type === 'seller' ? 'required' : '' ?>><?= htmlspecialchars($store_description ?? '') ?></textarea>
        </div>

        <div class="form-group">
          <label for="logo">Logo Toko</label>
          <input type="file" id="logo" name="logo" accept="image/*">
        </div>
      </div>

      <button type="submit" class="btn btn-primary" id="registerSubmit">Daftar</button>
      <span id="registerLoading" style="display:none;margin-left:8px;">Loading…</span>
    </form>

    <div class="decorative-left"></div>
    <div class="decorative-right"></div>
  </div>
</div>

<?php require_once __DIR__ . "/../layouts/_footer.php"; ?>

<script src="/assets/js/xhttp.js"></script>
<script src="/assets/js/utils.js"></script>
<script>
const api = new XHttp();

const registerForm = document.getElementById('registerForm');
const userTypeRadios = document.querySelectorAll('input[name="user_type"]');
const sellerFields = document.getElementById('sellerFields');
const storeNameInput = document.getElementById('store_name');
const storeDescriptionTextarea = document.getElementById('store_description');

function toggleSellerFields() {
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
  radio.addEventListener('change', toggleSellerFields);
});

// Initial call to set visibility based on pre-selected radio button (e.g., after server-side validation)
toggleSellerFields();

if (registerForm){
  registerForm.addEventListener('submit', function(e){
    e.preventDefault();
    clearError('registerErrors');

    const submit = document.getElementById('registerSubmit');
    const loading = document.getElementById('registerLoading');

    const pw = document.getElementById('password').value || '';
    const conf = document.getElementById('confirm_password').value || '';
    const err = (function(p){
      if (p.length < 8) return 'Password harus minimal 8 karakter.';
      if (!/[A-Z]/.test(p)) return 'Password harus mengandung huruf besar.';
      if (!/[a-z]/.test(p)) return 'Password harus mengandung huruf kecil.';
      if (!/[0-9]/.test(p)) return 'Password harus mengandung angka.';
      if (!/[^A-Za-z0-9]/.test(p)) return 'Password harus mengandung simbol.';
      return null;
    })(pw);
    if (err){ showError('registerErrors', [err]); return; }
    if (pw !== conf){ showError('registerErrors', ['Password dan konfirmasi tidak cocok.']); return; }

    submit.disabled = true;
    loading.style.display = 'inline';

    api.postForm('/register', registerForm, {
      timeout: 30000,
      onUploadProgress: ({percent}) => {
        // optional: show percent somewhere
        // console.log('upload', percent);
      }
    }).then(resp => {
      if (resp && resp.data && resp.data.success) {
        const redirect = resp.data.redirect || '/products';
        window.location.href = redirect;
        return;
      }
      if (resp && resp.responseURL) {
        window.location.href = resp.responseURL;
        return;
      }
      showError('registerErrors', ['Terjadi kesalahan, coba lagi.']);
    }).catch(err => {
      let msgs = ['Gagal mendaftar. Periksa input Anda.'];
      if (err && err.data && err.data.errors) msgs = err.data.errors;
      else if (err && err.message) msgs = [err.message];
      showError('registerErrors', msgs);
    }).finally(() => {
      submit.disabled = false;
      loading.style.display = 'none';
    });
  });
}
</script>
