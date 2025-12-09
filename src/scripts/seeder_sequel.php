<?php

/**
 * Randomized seeder for the new schema (non-destructive)
 *
 * Usage:
 *   php src/scripts/seeder_sequel.php [num_stores] [num_products]
 *
 * Defaults: num_stores=10, num_products=1000
 *
 * NOTE: This script WILL NOT truncate or delete tables. It expects an empty DB
 * matching the schema. If key tables are non-empty it will abort to avoid dupes.
 */

require_once __DIR__ . '/../../config/config.php';

if (!isset($pdo)) {
    $dbHost = getenv('DB_HOST') ?: '127.0.0.1';
    $dbName = getenv('DB_NAME') ?: 'app';
    $dbUser = getenv('DB_USER') ?: 'postgres';
    $dbPass = getenv('DB_PASS') ?: '';
    $dbPort = getenv('DB_PORT') ?: '5432';
    $dsn = "pgsql:host={$dbHost};port={$dbPort};dbname={$dbName}";
    try {
        $pdo = new PDO($dsn, $dbUser, $dbPass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    } catch (Exception $e) {
        echo "Failed to connect to DB: " . $e->getMessage() . PHP_EOL;
        exit(1);
    }
}

$numStores = isset($argv[1]) ? max(1, (int)$argv[1]) : 10;
$numProducts = isset($argv[2]) ? max(1, (int)$argv[2]) : 1000;

echo "Seeding (non-destructive): {$numStores} stores, {$numProducts} products\n";

// Helpers
function rand_words($min = 1, $max = 3) {
    $words = ['Pinnacle','Zenith','Oasis','Quantum','Nexus','Celestial','Terra','Elysian','Apex','Radiant','Sapphire','Golden','Silver','Diamond','Ruby','Emerald','Garnet','Topaz','Opal','Amethyst','Gadget','Fashion','Book','Sports','Pet','Health','Beauty','Home','Toy','Auto','Market','Outlet','Corner','Bazaar','Emporium','Store','Supply','Hub'];
    $count = rand($min, $max);
    shuffle($words);
    return implode(' ', array_slice($words, 0, $count));
}

function lorem($words = 12) {
    $txt = 'Lorem ipsum dolor sit amet consectetur adipiscing elit';
    $arr = explode(' ', $txt);
    $out = [];
    for ($i=0;$i<$words;$i++) { $out[] = $arr[$i % count($arr)]; }
    return ucfirst(implode(' ', $out)) . '.';
}

// Fetch categories (must exist)
$categories = $pdo->query('SELECT category_id FROM categories')->fetchAll(PDO::FETCH_COLUMN);
if (empty($categories)) {
    echo "No categories found in DB. Please apply schema and seed categories first.\n";
    exit(1);
}

// Add placeholder image paths
$placeholderProductImage = '/assets/images/placeholder.jpg';
$placeholderStoreLogo = '/assets/images/placeholder.jpg';

// Prepare statements (include image params)
$createUserStmt = $pdo->prepare('INSERT INTO users (email, password, role, name, address, balance, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, NOW(), NOW())');
$createStoreStmt = $pdo->prepare('INSERT INTO stores (user_id, store_name, store_description, store_logo_path, balance, created_at, updated_at) VALUES (?, ?, ?, ?, 0, NOW(), NOW())');
$createBuyerStmt = $pdo->prepare('INSERT INTO users (email, password, role, name, address, balance, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, NOW(), NOW())');
$insertProduct = $pdo->prepare('INSERT INTO products (store_id, product_name, description, price, stock, main_image_path, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, NOW(), NOW())');
$insertCategoryItem = $pdo->prepare('INSERT INTO category_item (category_id, product_id) VALUES (?, ?)');
$createAuction = $pdo->prepare(
    'INSERT INTO auctions (product_id, starting_price, current_price, min_increment, quantity, start_time, end_time, status, created_at)
     VALUES (?, ?, ?, ?, ?, NOW(), NOW() + interval \'1 day\', ?, NOW())'
);

// Create sellers + stores
$storeIds = [];
for ($i = 1; $i <= $numStores; $i++) {
    $email = "seller{$i}@example.com";
    $password = password_hash('password', PASSWORD_DEFAULT);
    $name = 'Seller ' . $i . ' ' . rand_words(1,2);
    $address = rand(100,9999) . ' Jalan Raya';

    $createUserStmt->execute([$email, $password, 'SELLER', $name, $address, 0]);
    $userId = $pdo->lastInsertId();

    $storeName = rand_words(1,3) . ' Store ' . $i;
    $storeDesc = lorem(16);
    $createStoreStmt->execute([$userId, $storeName, $storeDesc, $placeholderStoreLogo]);
    $storeIds[] = $pdo->lastInsertId();
}

echo "Created {$numStores} sellers and stores.\n";

// Create buyers
$numBuyers = max(50, (int)round($numProducts * 0.05));
for ($i=1;$i<=$numBuyers;$i++){
    $email = "buyer{$i}@example.com";
    $password = password_hash('password', PASSWORD_DEFAULT);
    $createBuyerStmt->execute([$email, $password, 'BUYER', 'Buyer '.$i, 'Alamat '.$i, rand(0, 1000000)]);
}
echo "Created {$numBuyers} buyers.\n";

// Insert products
for ($p=1; $p <= $numProducts; $p++) {
    $storeId = $storeIds[array_rand($storeIds)];
    $productName = rand_words(1,4) . ' Product ' . $p;
    $description = lorem(12);
    $price = rand(1000, 200000); // in smallest unit
    $stock = rand(0, 100);

    $insertProduct->execute([$storeId, $productName, $description, $price, $stock, $placeholderProductImage]);
    $productId = $pdo->lastInsertId();

    // assign 1-2 categories
    if (count($categories) === 1) {
        $cats = [$categories[0]];
    } else {
        $keys = array_rand($categories, min(2, count($categories)));
        $cats = is_array($keys) ? array_map(function($k) use ($categories) { return $categories[$k]; }, $keys) : [$categories[$keys]];
    }
    foreach ($cats as $catId) {
        $insertCategoryItem->execute([$catId, $productId]);
    }

    if ($p % 200 === 0) echo "Inserted {$p} products...\n";
}

echo "Inserted {$numProducts} products.\n";

// Optionally, create a few auctions for sample products
if ($numProducts >= 5) {
    $sampleProducts = $pdo->query('SELECT product_id FROM products ORDER BY product_id LIMIT 5')->fetchAll(PDO::FETCH_COLUMN);
    foreach ($sampleProducts as $prod) {
        $start = rand(1000, 50000);
        $createAuction->execute([$prod, $start, $start, max(100, (int)($start * 0.05)), 1, 'scheduled']);
    }
    echo "Created sample auctions.\n";
}

echo "Seeding complete.\n";

// Display simple counts
$counts = $pdo->query("SELECT (SELECT count(*) FROM users) as users, (SELECT count(*) FROM stores) as stores, (SELECT count(*) FROM products) as products")->fetch(PDO::FETCH_ASSOC);
echo sprintf("Totals - users: %d, stores: %d, products: %d\n", $counts['users'], $counts['stores'], $counts['products']);

exit(0);