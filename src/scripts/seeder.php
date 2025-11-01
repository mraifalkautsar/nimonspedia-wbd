
<?php

require_once '/var/www/html/config/config.php';

function seed_users_and_stores($pdo) {
    $store_names = [
        "Pinnacle Emporium", "Zenith Mart", "Oasis Outlet", "Quantum Bazaar", "Nexus Retail",
        "Celestial Corner", "Terra Firma Finds", "Elysian Emporium", "Apex Market", "Radiant Retail",
        "Sapphire Store", "Golden Goose Goods", "Silver Lining Supplies", "Diamond Deals", "Ruby Retail",
        "Emerald Emporium", "Garnet Goods", "Topaz Treasures", "Opal Outlet", "Amethyst Alley",
        "The Gadget Grove", "The Fashion Frontier", "The Book Nook", "The Sports Spot", "The Pet Pad",
        "The Health Hub", "The Beauty Boutique", "The Home Haven", "The Toy Trove", "The Auto Annex"
    ];

    $colors = ['E57373', '81C784', '64B5F6', 'FFD54F', '9575CD', '4DB6AC', 'F06292'];

    for ($i = 0; $i < 30; $i++) {
        $email = "seller" . $i . "@example.com";
        $password = password_hash("password", PASSWORD_DEFAULT);
        $name = "Seller " . $i;
        $address = "Address " . $i;

        $stmt = $pdo->prepare("INSERT INTO users (email, password, role, name, address) VALUES (?, ?, 'SELLER', ?, ?)");
        $stmt->execute([$email, $password, $name, $address]);
        $user_id = $pdo->lastInsertId();

        $store_name = $store_names[$i];
        $store_description = "Welcome to " . $store_name . ", your one-stop shop for all your needs.";

        $initials = '';
        $words = explode(' ', $store_name);
        foreach ($words as $word) {
            $initials .= strtoupper($word[0]);
        }

        $color = $colors[$i % count($colors)];
        $logo_url = "https://placehold.co/300x300/{$color}/FFFFFF/png?text={$initials}";
        $logo_path = download_image($logo_url, "store_logo_" . $store_name);

        $stmt = $pdo->prepare("INSERT INTO stores (user_id, store_name, store_description, store_logo_path) VALUES (?, ?, ?, ?)");
        $stmt->execute([$user_id, $store_name, $store_description, $logo_path]);
    }
}

function seed_products($pdo) {
    $files = glob("/var/www/html/sql/seed/dataset/*.csv");
    $stores = $pdo->query("SELECT store_id FROM stores")->fetchAll(PDO::FETCH_COLUMN);

    foreach ($files as $file) {
        $category_name = basename($file, ".csv");
        
        $stmt = $pdo->prepare("SELECT category_id FROM categories WHERE name = ?");
        $stmt->execute([$category_name]);
        $category_id = $stmt->fetchColumn();

        if ($category_id === false) {
            echo "Category '{$category_name}' not found, creating it.\n";
            $insert_stmt = $pdo->prepare("INSERT INTO categories (name) VALUES (?)");
            $insert_stmt->execute([$category_name]);
            $category_id = $pdo->lastInsertId();
        }

        if (($handle = fopen($file, "r")) !== FALSE) {
            fgetcsv($handle);
            $count = 0;
            while (($data = fgetcsv($handle)) !== FALSE && $count < 20) {
                $product_name = $data[0];
                $price = (int) str_replace([',', '₹'], '', $data[7]) * 187;
                if ($price == 0) {
                    $price = rand(3000, 8000);
                }
                $image_url = $data[3];
                $image_path = download_image($image_url, $product_name);

                if ($image_path === null) {
                    continue;
                }

                $full_image_path = '/var/www/html/' . $image_path;
                if (!file_exists($full_image_path)) {
                    echo "Verification failed: Image '{$product_name}' not found at {$full_image_path}. Skipping.\n";
                    continue;
                }

                $stock = rand(5, 50);
                $description = "This is a generic description for " . $product_name . ".";

                $store_id = $stores[array_rand($stores)];

                $stmt = $pdo->prepare("INSERT INTO products (store_id, product_name, price, description, stock, main_image_path) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->execute([$store_id, $product_name, $price, $description, $stock, $image_path]);
                $product_id = $pdo->lastInsertId();

                $stmt = $pdo->prepare("INSERT INTO category_item (category_id, product_id) VALUES (?, ?)");
                $stmt->execute([$category_id, $product_id]);

                $count++;
            }
            fclose($handle);
        }
    }
}

function download_image($url, $product_name) {
    if (empty($url) || !filter_var($url, FILTER_VALIDATE_URL)) {
        echo "Skipping image download for '" . $product_name . "': Invalid URL or empty.\n";
        return null;
    }
    $image_name = preg_replace("/[^a-zA-Z0-9]/", "_", $product_name) . ".jpg";
    $image_dir = "/var/www/html/public/uploads/images/";
    if (!is_dir($image_dir)) {
        mkdir($image_dir, 0777, true);
    }
    $image_path = $image_dir . $image_name;
    
    echo "Downloading image for '" . $product_name . "' from " . $url . " to " . $image_path . "...\n";
    $ch = curl_init($url);
    $fp = fopen($image_path, 'wb');
    curl_setopt($ch, CURLOPT_FILE, $fp);
    curl_setopt($ch, CURLOPT_HEADER, 0);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    $success = curl_exec($ch);
    curl_close($ch);
    fclose($fp);

    if ($success) {
        if (filesize($image_path) < 1024) {
            echo "Image for '" . $product_name . "' is corrupt (less than 1KB). Skipping.\n";
            unlink($image_path);
            return null;
        }
        echo "Successfully downloaded '" . $product_name . "'.\n";
        return "public/uploads/images/" . $image_name;
    } else {
        echo "Failed to download '" . $product_name . "'.\n";
        return null;
    }
}

function truncate_tables($pdo) {
    $pdo->exec("TRUNCATE TABLE category_item RESTART IDENTITY CASCADE;");
    $pdo->exec("TRUNCATE TABLE products RESTART IDENTITY CASCADE;");
    $pdo->exec("TRUNCATE TABLE stores RESTART IDENTITY CASCADE;");
    $pdo->exec("TRUNCATE TABLE users RESTART IDENTITY CASCADE;");
}

function display_category_counts($pdo) {
    echo "
----------------------------------------
";
    echo "Product count per category:
";
    echo "----------------------------------------
";

    $stmt = $pdo->query("
        SELECT c.name, COUNT(ci.product_id) as product_count
        FROM categories c
        LEFT JOIN category_item ci ON c.category_id = ci.category_id
        GROUP BY c.name
        ORDER BY c.name;
    ");

    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($results as $row) {
        echo str_pad($row['name'], 30) . ": " . $row['product_count'] . " items
";
    }
    echo "----------------------------------------
";
}

function verify_product_images($pdo) {
    echo "
----------------------------------------
";
    echo "Verifying product images...
";
    echo "----------------------------------------
";

    $stmt = $pdo->query("SELECT product_name, main_image_path FROM products WHERE main_image_path IS NOT NULL");
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $missing_count = 0;
    foreach ($products as $product) {
        $full_path = '/var/www/html/' . $product['main_image_path'];
        if (!file_exists($full_path)) {
            echo "[MISSING] '" . $product['product_name'] . "' at " . $full_path . "
";
            $missing_count++;
        }
    }

    if ($missing_count == 0) {
        echo "All product images verified successfully.
";
    } else {
        echo "Found " . $missing_count . " missing images.
";
    }
    echo "----------------------------------------
";
}

truncate_tables($pdo);
seed_users_and_stores($pdo);
seed_products($pdo);

echo "Seeding completed successfully!";

display_category_counts($pdo);
verify_product_images($pdo);