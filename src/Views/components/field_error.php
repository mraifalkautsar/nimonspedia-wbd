<?php
// src/Views/components/field_error.php

/**
 * Renders inline error messages for a specific form field.
 *
 * @var ?array  $errors    An associative array of all form errors, like ['field_name' => 'Error message'].
 * @var string  $fieldName The name of the field to display errors for.
 */
if (isset($errors[$fieldName])):
?>
  <div class="invalid-feedback">
    <?= htmlspecialchars($errors[$fieldName]) ?>
  </div>
<?php endif; ?>
