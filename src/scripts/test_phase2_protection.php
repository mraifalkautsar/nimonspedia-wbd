<?php
/**
 * Test script for Feature Flags Phase 2: Backend Protection
 * 
 * This tests that checkout APIs are properly protected by feature flags
 * 
 * Usage: php test_phase2_protection.php
 */

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../core/FeatureFlags.php';
require_once __DIR__ . '/../core/Database.php';

use Core\FeatureFlags;

echo "=== Feature Flags Phase 2: Backend Protection Test ===\n\n";

// Simulate user session
$_SESSION['user_id'] = 1;
$_SESSION['user'] = [
    'user_id' => 1,
    'role' => 'BUYER'
];

echo "Test Setup:\n";
echo "  User ID: 1\n";
echo "  Role: BUYER\n\n";

// Test 1: Check current checkout flag status
echo "Test 1: Current Feature Flag Status\n";
echo "-----------------------------------\n";
try {
    $checkoutEnabled = FeatureFlags::isEnabled('checkout_enabled');
    echo "✓ checkout_enabled: " . ($checkoutEnabled ? "ENABLED" : "DISABLED") . "\n";
    if (!$checkoutEnabled) {
        $reason = FeatureFlags::getDisabledReason('checkout_enabled');
        echo "  Reason: " . ($reason ?? 'N/A') . "\n";
    }
} catch (\Exception $e) {
    echo "✗ Error checking feature flag: " . $e->getMessage() . "\n";
}
echo "\n";

// Test 2: Test requireFeature (should throw exception if disabled)
echo "Test 2: Feature Requirement Check\n";
echo "-----------------------------------\n";
try {
    FeatureFlags::requireFeature(1, 'checkout_enabled');
    echo "✓ No exception thrown - checkout is ENABLED\n";
    echo "  API endpoints will allow checkout operations\n";
} catch (\Exception $e) {
    echo "✗ Exception thrown - checkout is DISABLED\n";
    echo "  Message: " . $e->getMessage() . "\n";
    echo "  HTTP Code: " . $e->getCode() . "\n";
    echo "  API endpoints will return 403 Forbidden\n";
}
echo "\n";

// Test 3: Simulate controller behavior
echo "Test 3: Simulated Controller Protection\n";
echo "-----------------------------------\n";
echo "Simulating CartController::addItem() behavior...\n";

$addToCartAllowed = false;
$addToCartError = null;

try {
    FeatureFlags::requireFeature(1, 'checkout_enabled');
    $addToCartAllowed = true;
    echo "✓ Add to cart would succeed\n";
} catch (\Exception $e) {
    $addToCartError = $e->getMessage();
    echo "✗ Add to cart would be blocked\n";
    echo "  Error message: " . $addToCartError . "\n";
    echo "  Response would be:\n";
    echo "  {\n";
    echo "    \"success\": false,\n";
    echo "    \"message\": \"" . $addToCartError . "\",\n";
    echo "    \"feature_disabled\": true,\n";
    echo "    \"feature_name\": \"checkout_enabled\"\n";
    echo "  }\n";
}
echo "\n";

echo "Simulating OrderController::processCheckout() behavior...\n";

$checkoutAllowed = false;
$checkoutError = null;

try {
    FeatureFlags::requireFeature(1, 'checkout_enabled');
    $checkoutAllowed = true;
    echo "✓ Checkout would proceed normally\n";
} catch (\Exception $e) {
    $checkoutError = $e->getMessage();
    echo "✗ Checkout would be blocked (HTTP 403)\n";
    echo "  Error message: " . $checkoutError . "\n";
}
echo "\n";

// Test 4: Cart view behavior
echo "Test 4: Cart View Protection\n";
echo "-----------------------------------\n";
echo "Simulating CartController::show() behavior...\n";

$checkoutEnabled = true;
$checkoutDisabledReason = null;

try {
    $checkoutEnabled = FeatureFlags::isEnabled('checkout_enabled');
    if (!$checkoutEnabled) {
        $checkoutDisabledReason = FeatureFlags::getDisabledReason('checkout_enabled') 
            ?? 'Checkout is temporarily unavailable';
    }
} catch (\Exception $e) {
    error_log("Feature flag check failed: " . $e->getMessage());
    // Fail open: allow viewing cart
}

if ($checkoutEnabled) {
    echo "✓ Cart view would show:\n";
    echo "  - Checkout button: VISIBLE\n";
    echo "  - Add to cart: ENABLED\n";
    echo "  - Quantity update: ENABLED\n";
} else {
    echo "✗ Cart view would show:\n";
    echo "  - Checkout button: HIDDEN\n";
    echo "  - Warning message: " . $checkoutDisabledReason . "\n";
    echo "  - Add to cart: DISABLED\n";
    echo "  - Quantity update: DISABLED\n";
    echo "  - View mode: READ-ONLY\n";
}
echo "\n";

// Test 5: Checkout page redirect behavior
echo "Test 5: Checkout Page Access\n";
echo "-----------------------------------\n";
echo "Simulating OrderController::showCheckoutPage() behavior...\n";

$checkoutPageAllowed = false;
$redirectMessage = null;

try {
    FeatureFlags::requireFeature(1, 'checkout_enabled');
    $checkoutPageAllowed = true;
    echo "✓ Checkout page would load normally\n";
} catch (\Exception $e) {
    $redirectMessage = $e->getMessage();
    echo "✗ Checkout page access would be blocked\n";
    echo "  Redirect to: /cart\n";
    echo "  Flash message: " . $redirectMessage . "\n";
}
echo "\n";

// Summary
echo "=== Test Summary ===\n";
echo "\n";
echo "Protected Endpoints:\n";
echo "  - POST /api/cart/add: " . ($addToCartAllowed ? "ALLOWED ✓" : "BLOCKED ✗") . "\n";
echo "  - POST /api/cart/update: " . ($addToCartAllowed ? "ALLOWED ✓" : "BLOCKED ✗") . "\n";
echo "  - GET  /checkout: " . ($checkoutPageAllowed ? "ALLOWED ✓" : "BLOCKED ✗") . "\n";
echo "  - GET  /api/checkout/data: " . ($checkoutAllowed ? "ALLOWED ✓" : "BLOCKED ✗") . "\n";
echo "  - POST /checkout/process: " . ($checkoutAllowed ? "ALLOWED ✓" : "BLOCKED ✗") . "\n";
echo "  - POST /checkout/validate: " . ($checkoutAllowed ? "ALLOWED ✓" : "BLOCKED ✗") . "\n";
echo "\n";

echo "View Protection:\n";
echo "  - Cart view (GET /cart): ALWAYS ACCESSIBLE (read-only mode when disabled)\n";
echo "  - Checkout button visibility: " . ($checkoutEnabled ? "VISIBLE ✓" : "HIDDEN ✗") . "\n";
echo "\n";

echo "=== Phase 2 Backend Protection Test Complete ===\n";
