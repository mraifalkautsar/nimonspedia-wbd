<?php require_once __DIR__ . "/../layouts/_header.php"; ?>

<?php if (!empty($error)): ?><div class="error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<?php if (!empty($success)): ?><div class="success"><?= htmlspecialchars($success) ?></div><?php endif; ?>

<div class="auth-container">
  <div class="auth-card">
    <div class="logo-section">
      <h1 class="logo">nimonspedia</h1>
    </div>

    <div class="auth-header">
      <h2>Masuk ke nimonspedia</h2>
      <a href="/register" class="register-link">Daftar</a>
    </div>

    <form method="POST" action="/login" class="auth-form" novalidate id="loginForm">
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">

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
      </div>

      <a href="#" class="forgot-password">Lupa Password?</a>
      <button type="submit" class="btn btn-primary" id="loginSubmit">Masuk</button>
      <span id="loginLoading" style="display:none;margin-left:8px;">Loading…</span>
    </form>

    <div class="decorative-left"></div>
    <div class="decorative-right"></div>
  </div>
</div>

<?php require_once __DIR__ . "/../layouts/_footer.php"; ?>

<script src="/assets/js/xhttp.js"></script>
<script src="/assets/js/utils.js"></script>
<script>
// pastikan XHttp class sudah didefinisikan (include xhttp.js)
const api = new XHttp();

const loginForm = document.getElementById('loginForm');
if (loginForm){
  loginForm.addEventListener('submit', function(e){
    e.preventDefault();
    clearError('loginErrors');

    const submit = document.getElementById('loginSubmit');
    const loading = document.getElementById('loginLoading');
    submit.disabled = true;
    loading.style.display = 'inline';

    // client-side validation
    const email = (document.getElementById('email').value || '').trim();
    const password = document.getElementById('password').value || '';

    if (!email || !password) {
      showError('loginErrors', ['Email dan password wajib diisi.']);
      submit.disabled = false;
      loading.style.display = 'none';
      return;
    }
    const emailOk = /^[^@]+@[^@]+\.[^@]+$/.test(email);
    if (!emailOk) {
      showError('loginErrors', ['Format email tidak valid.']);
      submit.disabled = false;
      loading.style.display = 'none';
      return;
    }

    // optional: enforce same password policy as server (gives consistent UX)
    const pwErr = (function(p){
      if (p.length < 8) return 'Password harus minimal 8 karakter.';
      if (!/[A-Z]/.test(p)) return 'Password harus mengandung huruf besar.';
      if (!/[a-z]/.test(p)) return 'Password harus mengandung huruf kecil.';
      if (!/[0-9]/.test(p)) return 'Password harus mengandung angka.';
      if (!/[^A-Za-z0-9]/.test(p)) return 'Password harus mengandung simbol.';
      return null;
    })(password);
    if (pwErr) {
      showError('loginErrors', [pwErr]);
      submit.disabled = false;
      loading.style.display = 'none';
      return;
    }

    // send as FormData so server still receives as normal POST
    api.postForm('/login', loginForm, { timeout: 15000 })
      .then(resp => {
        if (resp && resp.data && resp.data.success) {
          // redirect
          const redirect = resp.data.redirect || '/products';
          window.location.href = redirect;
          return;
        }
        // server may have redirected (responseURL)
        if (resp && resp.responseURL) {
          window.location.href = resp.responseURL;
          return;
        }
        showError('loginErrors', ['Terjadi kesalahan, coba lagi.']);
      })
      .catch(err => {
        let msgs = ['Terjadi kesalahan. Silakan coba lagi.'];
        if (err && err.data && err.data.errors) msgs = err.data.errors;
        else if (err && err.message) msgs = [err.message];
        showError('loginErrors', msgs);
      })
      .finally(() => {
        submit.disabled = false;
        loading.style.display = 'none';
      });
  });
}
</script>
