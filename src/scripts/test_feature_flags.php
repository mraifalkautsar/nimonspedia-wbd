<?php
/**
 * Test script for Feature Flags Phase 1 Foundation
 * 
 * Usage: php test_feature_flags.php
 */

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../core/Database.php';
require_once __DIR__ . '/../core/FeatureFlags.php';

use Core\FeatureFlags;

echo "=== Feature Flags Phase 1 Foundation Test ===\n\n";

// Start session
session_start();

// Test 1: Check if Node.js API is accessible
echo "Test 1: Node.js API Accessibility\n";
echo "-----------------------------------\n";
$ch = curl_init('http://node:3000/api/health');
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT => 2,
]);
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($httpCode === 200) {
    echo "✓ Node.js API is accessible\n";
    echo "Response: " . substr($response, 0, 100) . "...\n\n";
} else {
    echo "✗ Node.js API is NOT accessible (HTTP {$httpCode})\n";
    echo "This is expected if Node.js is not running\n\n";
}

// Test 2: Test feature flag check with dummy user
echo "Test 2: Feature Flag Check (User ID: 1)\n";
echo "-----------------------------------\n";
$_SESSION['user_id'] = 1;

try {
    $result = FeatureFlags::checkFeature(1, 'checkout_enabled');
    echo "✓ Feature flag check succeeded\n";
    echo "Flag: checkout_enabled\n";
    echo "Enabled: " . ($result['enabled'] ? 'YES' : 'NO') . "\n";
    echo "Reason: " . ($result['reason'] ?? 'N/A') . "\n";
    echo "Level: " . $result['level'] . "\n\n";
} catch (Exception $e) {
    echo "✗ Feature flag check failed: " . $e->getMessage() . "\n\n";
}

// Test 3: Test isEnabled helper
echo "Test 3: isEnabled() Helper\n";
echo "-----------------------------------\n";
$checkoutEnabled = FeatureFlags::isEnabled('checkout_enabled');
echo "checkout_enabled: " . ($checkoutEnabled ? 'ENABLED' : 'DISABLED') . "\n\n";

// Test 4: Test getting all flags
echo "Test 4: Get All User Flags\n";
echo "-----------------------------------\n";
try {
    $allFlags = FeatureFlags::getUserFeatureFlags(1);
    echo "✓ Retrieved " . count($allFlags) . " flags\n";
    foreach ($allFlags as $flagName => $flagData) {
        $status = $flagData['enabled'] ? '✓' : '✗';
        echo "  {$status} {$flagName}: " . ($flagData['enabled'] ? 'enabled' : 'disabled') . "\n";
    }
    echo "\n";
} catch (Exception $e) {
    echo "✗ Get all flags failed: " . $e->getMessage() . "\n\n";
}

// Test 5: Test session caching
echo "Test 5: Session Cache Test\n";
echo "-----------------------------------\n";
echo "First call (should fetch from API)...\n";
$start = microtime(true);
FeatureFlags::checkFeature(1, 'checkout_enabled');
$firstCallTime = (microtime(true) - $start) * 1000;
echo "Time: " . number_format($firstCallTime, 2) . "ms\n";

echo "Second call (should use cache)...\n";
$start = microtime(true);
FeatureFlags::checkFeature(1, 'checkout_enabled');
$secondCallTime = (microtime(true) - $start) * 1000;
echo "Time: " . number_format($secondCallTime, 2) . "ms\n";

if ($secondCallTime < $firstCallTime) {
    echo "✓ Caching is working! Second call was faster.\n";
} else {
    echo "⚠ Caching might not be working optimally.\n";
}
echo "\n";

// Test 6: Test requireFeature (should throw exception if disabled)
echo "Test 6: requireFeature() Exception Test\n";
echo "-----------------------------------\n";
try {
    FeatureFlags::requireFeature(1, 'checkout_enabled');
    echo "✓ No exception thrown (feature is enabled)\n\n";
} catch (Exception $e) {
    echo "✗ Exception thrown: " . $e->getMessage() . "\n";
    echo "  This means the feature is disabled\n\n";
}

// Test 7: Test getDisabledReason
echo "Test 7: Get Disabled Reason\n";
echo "-----------------------------------\n";
$reason = FeatureFlags::getDisabledReason('checkout_enabled');
echo "Reason: " . ($reason ?? 'N/A (feature is enabled)') . "\n\n";

// Test 8: Clear cache test
echo "Test 8: Cache Clear Test\n";
echo "-----------------------------------\n";
echo "Clearing cache...\n";
FeatureFlags::clearCache();
echo "✓ Cache cleared\n";
echo "Next call will fetch fresh data\n\n";

echo "=== Test Complete ===\n";
echo "\nSession data stored:\n";
print_r($_SESSION);
