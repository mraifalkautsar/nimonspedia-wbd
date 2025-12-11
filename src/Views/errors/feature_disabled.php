<?php
// Main layout
$pageTitle = $featureName ?? 'Feature Disabled';
$navigation = 'back';
$headerPath = __DIR__ . '/../layouts/_header.php';
$footerPath = __DIR__ . '/../layouts/_footer.php';

include($headerPath);
?>

<div class="disabled-page" style="text-align: center; padding: 50px;">
    <div class="disabled-card" style="max-width: 600px; margin: auto; border: 1px solid #ddd; border-radius: 8px; padding: 40px; background: #fff;">
        <div class="disabled-icon" aria-hidden style="font-size: 4rem; margin-bottom: 20px;">
            ⚠️
        </div>
        <h1 class="disabled-title" style="font-size: 2rem; margin-bottom: 10px;">
            <?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?>
        </h1>
        <p class="disabled-message" style="font-size: 1.1rem; color: #666; line-height: 1.6;">
            We are sorry, this feature is temporarily unavailable.
            <br>
            <?php if (isset($reason) && !empty($reason)): ?>
                <strong>Reason:</strong> <?php echo htmlspecialchars($reason, ENT_QUOTES, 'UTF-8'); ?>
            <?php endif; ?>
        </p>

        <div class="disabled-actions" style="margin-top: 30px;">
            <a href="/" class="btn btn-primary">Go to Homepage</a>
        </div>
    </div>
</div>

<?php include($footerPath); ?>
