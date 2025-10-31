<?php
// src/Views/components/form_error.php

/**
 * Renders a prominent error box for general form-level errors.
 *
 * @var ?array $formErrors An array of error messages. If null or empty, nothing is rendered.
 */
if (!empty($formErrors)):
?>
  <div class="alert alert-danger" role="alert">
    <?php foreach ($formErrors as $error): ?>
      <p><?= htmlspecialchars($error) ?></p>
    <?php endforeach; ?>
  </div>
<?php endif; ?>
