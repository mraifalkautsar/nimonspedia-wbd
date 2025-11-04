<?php require_once __DIR__ . "/../layouts/_header.php"; ?>



<div class="auth-page">
  <div class="auth-container">
    <div class="auth-card">
      <div class="auth-header">
        <h2>Profil Saya</h2>
      </div>

      <form method="POST" action="/profile/update" id="profileForm" class="auth-form">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
        <div class="form-group">
          <label for="name">Nama</label>
          <input type="text" id="name" name="name" value="<?= htmlspecialchars($user['name'] ?? '') ?>" required>
        </div>
        <div class="form-group">
          <label for="email">Email (tidak dapat diubah)</label>
          <input type="email" id="email" name="email" value="<?= htmlspecialchars($user['email'] ?? '') ?>" readonly>
        </div>
        <div class="form-group">
          <label for="address">Alamat</label>
          <input type="text" id="address" name="address" value="<?= htmlspecialchars($user['address'] ?? '') ?>" placeholder="<?= htmlspecialchars($user['address'] ?? 'Alamat Anda') ?>" required>
        </div>

        <button type="button" id="profileSave" class="btn btn-primary">Simpan Perubahan</button>
        <span id="profileSaving" style="display:none">Menyimpan…</span>
      </form>
      <hr>

      <form method="POST" action="/profile/change-password" id="changePwdForm" class="auth-form">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
        <div class="form-group">
          <label for="old_password">Password Lama</label>
          <div class="password-wrapper">
            <input type="password" id="old_password" name="old_password" required>
            <button type="button" class="toggle-password" data-target="old_password" aria-label="Toggle password visibility"></button>
          </div>
        </div>
        <div class="form-group">
          <label for="new_password">Password Baru</label>
          <div class="password-wrapper">
            <input type="password" id="new_password" name="new_password" required>
            <button type="button" class="toggle-password" data-target="new_password" aria-label="Toggle password visibility"></button>
          </div>
          <small>Minimal 8 karakter, huruf besar, huruf kecil, angka, simbol.</small>
        </div>
        <div class="form-group">
          <label for="confirm_password">Konfirmasi Password Baru</label>
          <div class="password-wrapper">
            <input type="password" id="confirm_password" name="confirm_password" required>
            <button type="button" class="toggle-password" data-target="confirm_password" aria-label="Toggle password visibility"></button>
          </div>
        </div>

        <button type="button" id="changePwdBtn" class="btn btn-primary">Ubah Password</button>
        <span id="changePwdLoading" style="display:none">Mengubah…</span>
      </form>
    </div>
  </div>
</div>

<?php require_once __DIR__ . "/../layouts/_footer.php"; ?>

<?php if (!empty($flash)): ?>
<script>
  document.addEventListener('DOMContentLoaded', function() {
    if (typeof showFlashPopup === 'function') {
      showFlashPopup(<?= json_encode($flash['message']) ?>, <?= json_encode($flash['success'] ? 'success' : 'error') ?>);
    }
  });
</script>
<?php endif; ?>

<script>
document.getElementById('profileSave').addEventListener('click', function(){
  EcommerceUtils.showConfirmationModal(
    'Simpan perubahan profil?',
    () => {
      const submitBtn = this;
      const saving = document.getElementById('profileSaving');
      submitBtn.disabled = true;
      saving.style.display = 'inline';
      document.getElementById('profileForm').submit();
    }
  );
});

document.getElementById('changePwdBtn').addEventListener('click', function(){
  const oldp = document.getElementById('old_password').value;
  const newp = document.getElementById('new_password').value;
  const conf = document.getElementById('confirm_password').value;
  if (!oldp || !newp || !conf){ alert('Semua field wajib diisi.'); return; }
  if (newp !== conf){ alert('Password baru dan konfirmasi tidak cocok.'); return; }
  function validatePassword(p){
    if (p.length < 8) return 'Password harus minimal 8 karakter.';
    if (!/[A-Z]/.test(p)) return 'Password harus mengandung huruf besar.';
    if (!/[a-z]/.test(p)) return 'Password harus mengandung huruf kecil.';
    if (!/[0-9]/.test(p)) return 'Password harus mengandung angka.';
    if (!/[^A-Za-z0-9]/.test(p)) return 'Password harus mengandung simbol.';
    return null;
  }
  const err = validatePassword(newp);
  if (err){ alert(err); return; }

  EcommerceUtils.showConfirmationModal(
    'Yakin ingin mengubah password?',
    () => {
      const btn = this;
      const loading = document.getElementById('changePwdLoading');
      btn.disabled = true;
      loading.style.display = 'inline';
      document.getElementById('changePwdForm').submit();
    }
  );
});

document.addEventListener('click', function(e){
  if (e.target.matches('.toggle-password')){
    const target = document.getElementById(e.target.dataset.target);
    if (!target) return;
    target.type = target.type === 'password' ? 'text' : 'password';
  }
});
</script>

<?php require_once __DIR__ . "/../layouts/_footer.php"; ?>
