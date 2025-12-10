<?php require_once __DIR__ . "/../layouts/_header.php"; ?>
<?php require_once __DIR__ . "/../components/loading.php"; ?>

<?php if (!empty($success)): ?><div class="success"><?= htmlspecialchars($success) ?></div><?php endif; ?>
<div class="auth-page">
  <div class="auth-container">
    <div class="logo-section">
      <h1 class="logo">nimonspedia</h1>
    </div>
    <div class="auth-card">
      <div class="auth-header">
        <h2>Masuk ke nimonspedia</h2>
        <a href="/register" class="register-link">Daftar</a>
      </div>

      <form method="POST" action="/login" class="auth-form" novalidate id="loginForm">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">

        <?php
        $formErrors = $errors['form'] ?? [];
        require __DIR__ . '/../components/form_error.php';
        ?>

        <div class="form-group">
          <label for="email">Email</label>
          <input type="email" id="email" name="email" placeholder="emailanda@example.com" required class="<?= isset($errors['email']) ? 'is-invalid' : '' ?>">
          <?php $fieldName = 'email'; require __DIR__ . '/../components/field_error.php'; ?>
        </div>

        <div class="form-group">
          <label for="password">Password</label>
          <div class="password-wrapper">
            <input type="password" id="password" name="password" placeholder="••••••••••" required class="<?= isset($errors['password']) ? 'is-invalid' : '' ?>">
            <button type="button" class="toggle-password" data-target="password" aria-label="Toggle password visibility"></button>
          </div>
          <?php $fieldName = 'password'; require __DIR__ . '/../components/field_error.php'; ?>
        </div>

        <a href="#" class="forgot-password">Lupa Password?</a>
        <button type="submit" class="btn btn-primary" id="loginSubmit">Masuk</button>
      </form>

      <div class="decorative-left"></div>
      <div class="decorative-right"></div>
    </div>
  </div>
</div>

<?php require_once __DIR__ . "/../layouts/_footer.php"; ?>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const api = new XHttp();
  
  const loginForm = document.getElementById('loginForm');
  if (loginForm){
    loginForm.addEventListener('submit', function(e){
      e.preventDefault();
      clearFormErrors();

      const submit = document.getElementById('loginSubmit');
      if (submit) {
          submit.disabled = true;
      }
      
      showLoadingSpinner();

      // Use api.post() with FormData like in register.js
      const formData = new FormData(loginForm);
      
      api.post('/login', formData, { timeout: 15000 })
        .then(resp => {
          console.log('Login success response:', resp);
          const targetUrl = resp.redirect || (resp.data && resp.data.redirect);
          if (targetUrl) {
            window.location.href = targetUrl;
          } else {
            window.location.href = '/products';
          }
        })
        .catch(err => {
          console.log('Login error response:', err);
          
          // Use same error handling pattern as register.js
          let errors = null;
          
          if (err && err.data && err.data.errors) {
            errors = err.data.errors;
          } else if (err && err.errors) {
            errors = err.errors;
          } else if (err && typeof err === 'object' && Object.keys(err).length > 0) {
            errors = err;
          }
          
          if (errors) {
            displayFormErrors(errors);
          } else {
            displayFormErrors({ form: ['An unexpected error occurred. Please try again.'] });
          }
        })
        .finally(() => {
          if (submit) {
              submit.disabled = false;
          }
          hideLoadingSpinner();
        });
    });
  }
});
</script>
