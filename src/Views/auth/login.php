<?php require_once __DIR__ . "/../layouts/_header.php"; ?>

  <?php if (!empty($error)): ?><div class="error"><?= htmlspecialchars(
    $error,
) ?></div><?php endif; ?>

  <form method="POST" action="/login" novalidate>
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(
        $csrf,
    ) ?>">
    <label>Email <input name="email" type="email" required></label>
    <label>Password <input name="password" type="password" required></label>
    <button type="submit">Login</button>
  </form>

<?php require_once __DIR__ . "/../layouts/_footer.php"; ?>
