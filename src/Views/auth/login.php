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
      <a href="/signup" class="signup-link">Daftar</a>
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

<script>
document.addEventListener('click', function(e){
  if (e.target.matches('.toggle-password')){
    const target = document.getElementById(e.target.dataset.target);
    if (!target) return;
    if (target.type === 'password') target.type = 'text'; else target.type = 'password';
  }
});

const loginForm = document.getElementById('loginForm');
if (loginForm){
  loginForm.addEventListener('submit', function(e){
    const submit = document.getElementById('loginSubmit');
    const loading = document.getElementById('loginLoading');
    submit.disabled = true;
    loading.style.display = 'inline';
  });
}
</script>
