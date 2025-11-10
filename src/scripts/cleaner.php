<?php
// filepath: /var/www/html/src/scripts/cleanup_missing_images.php

require_once '/var/www/html/config/config.php';

function cleanup_products_with_missing_images($pdo) {
    echo "========================================\n";
    echo "Starting cleanup of products with missing images...\n";
    echo "========================================\n\n";

    // Fetch all products with image paths
    $stmt = $pdo->query("
        SELECT product_id, product_name, main_image_path 
        FROM products 
        WHERE main_image_path IS NOT NULL 
        AND deleted_at IS NULL
    ");
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $total_products = count($products);
    $missing_count = 0;
    $deleted_count = 0;
    $missing_products = [];

    echo "Found {$total_products} products with images to verify.\n\n";

    // Check each product's image
    foreach ($products as $product) {
        $full_path = '/var/www/html/' . $product['main_image_path'];
        
        if (!file_exists($full_path)) {
            $missing_count++;
            $missing_products[] = $product;
            echo "[{$missing_count}] MISSING: '{$product['product_name']}'\n";
            echo "    Path: {$full_path}\n";
        }
    }

    if ($missing_count === 0) {
        echo "\n✓ All product images verified successfully!\n";
        echo "No cleanup needed.\n";
        return;
    }

    echo "\n========================================\n";
    echo "Found {$missing_count} products with missing images.\n";
    echo "========================================\n\n";

    // Ask for confirmation
    echo "Do you want to delete these products? (yes/no): ";
    $handle = fopen("php://stdin", "r");
    $confirmation = trim(fgets($handle));
    fclose($handle);

    if (strtolower($confirmation) !== 'yes') {
        echo "\nCleanup cancelled.\n";
        return;
    }

    // Delete products with missing images
    echo "\nDeleting products...\n";
    $delete_stmt = $pdo->prepare("DELETE FROM products WHERE product_id = ?");

    foreach ($missing_products as $product) {
        $delete_stmt->execute([$product['product_id']]);
        $deleted_count++;
        echo "[{$deleted_count}] Deleted: '{$product['product_name']}' (ID: {$product['product_id']})\n";
    }

    echo "\n========================================\n";
    echo "Cleanup completed!\n";
    echo "Total products checked: {$total_products}\n";
    echo "Products deleted: {$deleted_count}\n";
    echo "Remaining products: " . ($total_products - $deleted_count) . "\n";
    echo "========================================\n";
}

// Run the cleanup
cleanup_products_with_missing_images($pdo);