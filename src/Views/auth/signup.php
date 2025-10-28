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

    <form method="POST" action="/signup" class="auth-form" novalidate enctype="multipart/form-data" id="signupForm">
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">

      <div class="form-group">
        <label>Role</label>
        <label><input type="radio" name="user_type" value="buyer" <?= $type === 'buyer' ? 'checked' : '' ?>> Buyer</label>
        <label><input type="radio" name="user_type" value="seller" <?= $type === 'seller' ? 'checked' : '' ?>> Seller</label>
      </div>

      <div id="commonFields">
        <div class="form-group">
          <label for="name">Nama</label>
          <input type="text" id="name" name="name" placeholder="Shannon" required>
        </div>

        <div class="form-group">
          <label for="email">Email</label>
          <input type="email" id="email" name="email" placeholder="shannon@gmail.com" required>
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
          <input type="text" id="address" name="address" placeholder="Jl. Ganesa..." required>
        </div>
      </div>

      <div id="sellerFields" style="display: <?= $type === 'seller' ? 'block' : 'none' ?>;">
        <div class="form-group">
          <label for="store_name">Nama Toko</label>
          <input type="text" id="store_name" name="store_name" placeholder="WBD" maxlength="100">
        </div>

        <div class="form-group">
          <label for="store_description">Deskripsi Toko</label>
          <textarea id="store_description" name="store_description" rows="3"></textarea>
        </div>

        <div class="form-group">
          <label for="logo">Logo Toko</label>
          <input type="file" id="logo" name="logo" accept="image/*">
        </div>
      </div>

      <button type="submit" class="btn btn-primary" id="signupSubmit">Daftar</button>
      <span id="signupLoading" style="display:none;margin-left:8px;">Loading…</span>
    </form>

    <div class="decorative-left"></div>
    <div class="decorative-right"></div>
  </div>
</div>

<?php require_once __DIR__ . "/../layouts/_footer.php"; ?>

<script>
const sellerFields = document.getElementById('sellerFields');
document.querySelectorAll('input[name="user_type"]').forEach(r => r.addEventListener('change', function(){
  if (this.value === 'seller') sellerFields.style.display = 'block'; else sellerFields.style.display = 'none';
}));

document.addEventListener('click', function(e){
  if (e.target.matches('.toggle-password')){
    const target = document.getElementById(e.target.dataset.target);
    if (!target) return;
    target.type = target.type === 'password' ? 'text' : 'password';
  }
});

function validatePassword(p){
  if (p.length < 8) return 'Password harus minimal 8 karakter.';
  if (!/[A-Z]/.test(p)) return 'Password harus mengandung huruf besar.';
  if (!/[a-z]/.test(p)) return 'Password harus mengandung huruf kecil.';
  if (!/[0-9]/.test(p)) return 'Password harus mengandung angka.';
  if (!/[^A-Za-z0-9]/.test(p)) return 'Password harus mengandung simbol.';
  return null;
}

const signupForm = document.getElementById('signupForm');
if (signupForm){
  signupForm.addEventListener('submit', function(e){
    const submit = document.getElementById('signupSubmit');
    const loading = document.getElementById('signupLoading');

    const pw = document.getElementById('password').value;
    const conf = document.getElementById('confirm_password').value;
    const err = validatePassword(pw);
    if (err){
      alert(err);
      e.preventDefault();
      return;
    }
    if (pw !== conf){
      alert('Password dan konfirmasi tidak cocok.');
      e.preventDefault();
      return;
    }

    submit.disabled = true;
    loading.style.display = 'inline';
  });
}
</script>