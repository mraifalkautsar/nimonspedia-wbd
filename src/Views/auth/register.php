<?php require_once __DIR__ . "/../layouts/_header.php"; ?>
<?php require_once __DIR__ . "/../components/loading.php"; ?>
<link rel="stylesheet" href="/assets/css/forms.css">

<?php if (!empty($success)): ?><div class="success"><?= htmlspecialchars($success) ?></div><?php endif; ?>

<div class="auth-page">
  <div class="auth-container">
    <div class="logo-section">
      <h1 class="logo">nimonspedia</h1>
    </div>
    <div class="auth-card">

      <div class="auth-header">
        <a href="/login" class="back-button">← Kembali</a>
        <h2>Daftar</h2>
      </div>

      <form method="POST" action="/register" class="auth-form" novalidate enctype="multipart/form-data" id="registerForm">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">

        <?php
        // General form errors
        $formErrors = $errors['form'] ?? [];
        require __DIR__ . '/../components/form_error.php';
        ?>

        <div class="form-group">
          <label>Role</label>
          <label><input type="radio" name="user_type" value="buyer" <?= $type === 'buyer' ? 'checked' : '' ?>> Buyer</label>
          <label><input type="radio" name="user_type" value="seller" <?= $type === 'seller' ? 'checked' : '' ?>> Seller</label>
          <?php $fieldName = 'user_type'; require __DIR__ . '/../components/field_error.php'; ?>
        </div>

        <div id="commonFields">
          <div class="form-group">
            <label for="name">Nama</label>
            <input type="text" id="name" name="name" placeholder="Nama Lengkap Anda" required value="<?= htmlspecialchars($name ?? '') ?>" class="<?= isset($errors['name']) ? 'is-invalid' : '' ?>">
            <?php $fieldName = 'name'; require __DIR__ . '/../components/field_error.php'; ?>
          </div>

          <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" placeholder="emailanda@example.com" required value="<?= htmlspecialchars($email ?? '') ?>" class="<?= isset($errors['email']) ? 'is-invalid' : '' ?>">
            <?php $fieldName = 'email'; require __DIR__ . '/../components/field_error.php'; ?>
          </div>

          <div class="form-group">
            <label for="password">Password</label>
            <div class="password-wrapper">
              <input type="password" id="password" name="password" placeholder="Minimal 8 karakter" required class="<?= isset($errors['password']) ? 'is-invalid' : '' ?>">
              <button type="button" class="toggle-password" data-target="password" aria-label="Toggle password visibility"></button>
            </div>
            <small>Password minimal 8 karakter, harus mengandung huruf besar, huruf kecil, angka, dan simbol.</small>
            <?php $fieldName = 'password'; require __DIR__ . '/../components/field_error.php'; ?>
          </div>

          <div class="form-group">
            <label for="confirm_password">Confirm Password</label>
            <div class="password-wrapper">
              <input type="password" id="confirm_password" name="confirm_password" placeholder="Ulangi password Anda" required class="<?= isset($errors['confirm_password']) ? 'is-invalid' : '' ?>">
              <button type="button" class="toggle-password" data-target="confirm_password" aria-label="Toggle password visibility"></button>
            </div>
            <?php $fieldName = 'confirm_password'; require __DIR__ . '/../components/field_error.php'; ?>
          </div>

          <div class="form-group">
            <label for="address">Alamat</label>
            <input type="text" id="address" name="address" placeholder="Alamat lengkap Anda" required value="<?= htmlspecialchars($address ?? '') ?>" class="<?= isset($errors['address']) ? 'is-invalid' : '' ?>">
            <?php $fieldName = 'address'; require __DIR__ . '/../components/field_error.php'; ?>
          </div>
        </div>

        <div id="sellerFields" style="display: <?= $type === 'seller' ? 'block' : 'none' ?>;">
          <button type="button" id="backButton" class="btn btn-secondary mb-3">Kembali</button>
          <div class="form-group">
            <label for="store_name">Nama Toko</label>
            <input type="text" id="store_name" name="store_name" placeholder="Nama Toko Anda" maxlength="100" value="<?= htmlspecialchars($store_name ?? '') ?>" <?= $type === 'seller' ? 'required' : '' ?> class="<?= isset($errors['store_name']) ? 'is-invalid' : '' ?>">
            <?php $fieldName = 'store_name'; require __DIR__ . '/../components/field_error.php'; ?>
          </div>

          <div class="form-group">
            <label for="store_description">Deskripsi Toko</label>
            <textarea id="store_description" name="store_description" rows="3" placeholder="Deskripsi singkat toko Anda" <?= $type === 'seller' ? 'required' : '' ?> class="<?= isset($errors['store_description']) ? 'is-invalid' : '' ?>"><?= htmlspecialchars($store_description ?? '') ?></textarea>
            <?php $fieldName = 'store_description'; require __DIR__ . '/../components/field_error.php'; ?>
          </div>

          <div class="form-group">
            <label for="logo">Logo Toko</label>
            <input type="file" id="logo" name="logo" accept="image/jpeg,image/png,image/webp" class="<?= isset($errors['logo']) ? 'is-invalid' : '' ?>">
            <?php $fieldName = 'logo'; require __DIR__ . '/../components/field_error.php'; ?>
          </div>
        </div>

        <button type="submit" class="btn btn-primary" id="registerSubmit">Daftar</button>
      </form>

      <div class="decorative-left"></div>
      <div class="decorative-right"></div>
    </div>
  </div>
</div>

<?php require_once __DIR__ . "/../layouts/_footer.php"; ?>

<script>
const api = new XHttp();
</script>


