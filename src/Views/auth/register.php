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
          <div class="user-type-toggle">
            <div class="user-type-option">
              <input type="radio" name="user_type" id="buyer" value="buyer" <?= $type === 'buyer' ? 'checked' : '' ?>>
              <label for="buyer">Buyer</label>
            </div>
            <div class="user-type-option">
              <input type="radio" name="user_type" id="seller" value="seller" <?= $type === 'seller' ? 'checked' : '' ?>>
              <label for="seller">Seller</label>
            </div>
          </div>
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
              <input type="password" id="password" name="password" placeholder="••••••••••" required class="<?= isset($errors['password']) ? 'is-invalid' : '' ?>">
              <button type="button" class="toggle-password" data-target="password" aria-label="Toggle password visibility"></button>
            </div>
            <small>Password minimal 8 karakter, harus mengandung huruf besar, huruf kecil, angka, dan simbol.</small>
            <?php $fieldName = 'password'; require __DIR__ . '/../components/field_error.php'; ?>
          </div>

          <div class="form-group">
            <label for="confirm_password">Konfirmasi Password</label>
            <div class="password-wrapper">
              <input type="password" id="confirm_password" name="confirm_password" placeholder="••••••••••" required class="<?= isset($errors['confirm_password']) ? 'is-invalid' : '' ?>">
              <button type="button" class="toggle-password" data-target="confirm_password" aria-label="Toggle password visibility"></button>
            </div>
            <?php $fieldName = 'confirm_password'; require __DIR__ . '/../components/field_error.php'; ?>
          </div>

          <div class="form-group">
            <label for="address">Alamat</label>
            <textarea id="address" name="address" placeholder="Alamat lengkap Anda" required class="<?= isset($errors['address']) ? 'is-invalid' : '' ?>"><?= htmlspecialchars($address ?? '') ?></textarea>
            <?php $fieldName = 'address'; require __DIR__ . '/../components/field_error.php'; ?>
          </div>
        </div>

        <div id="sellerFields" style="display: <?= $type === 'seller' ? 'block' : 'none' ?>;">
          <button type="button" id="backButton" class="btn btn-secondary mb-3">Kembali</button>
          <div class="form-group">
            <label for="store_name">Nama Toko</label>
            <input type="text" id="store_name" name="store_name" placeholder="Nama toko Anda" value="<?= htmlspecialchars($store_name ?? '') ?>" class="<?= isset($errors['store_name']) ? 'is-invalid' : '' ?>">
            <?php $fieldName = 'store_name'; require __DIR__ . '/../components/field_error.php'; ?>
          </div>

          <div class="form-group">
            <label for="store_description">Deskripsi Toko</label>
            <textarea id="store_description" name="store_description" placeholder="Deskripsi singkat tentang toko Anda" class="<?= isset($errors['store_description']) ? 'is-invalid' : '' ?>"><?= htmlspecialchars($store_description ?? '') ?></textarea>
            <?php $fieldName = 'store_description'; require __DIR__ . '/../components/field_error.php'; ?>
          </div>

          <div class="form-group">
            <label for="store_image">Gambar Toko</label>
            <input type="file" id="store_image" name="store_image" accept="image/*" class="<?= isset($errors['store_image']) ? 'is-invalid' : '' ?>">
            <small>Format yang didukung: JPG, PNG, GIF. Maksimal 5MB.</small>
            <?php $fieldName = 'store_image'; require __DIR__ . '/../components/field_error.php'; ?>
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


