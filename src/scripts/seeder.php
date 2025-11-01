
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
        $stmt = $pdo->prepare("INSERT INTO stores (user_id, store_name, store_description) VALUES (?, ?, ?)");
        $stmt->execute([$user_id, $store_name, $store_description]);
    }
}

function seed_categories($pdo) {
    $files = glob("/var/www/html/sql/seed/dataset/*.csv");
    foreach ($files as $file) {
        $category_name = basename($file, ".csv");
        $stmt = $pdo->prepare("INSERT INTO categories (name) VALUES (?) ON CONFLICT (name) DO NOTHING");
        $stmt->execute([$category_name]);
    }
}

function seed_products($pdo) {
    $files = glob("/var/www/html/sql/seed/dataset/*.csv");
    $stores = $pdo->query("SELECT store_id FROM stores")->fetchAll(PDO::FETCH_COLUMN);

    foreach ($files as $file) {
        $category_name = basename($file, ".csv");
        $category_id = $pdo->query("SELECT category_id FROM categories WHERE name = '$category_name'")->fetchColumn();

        if (($handle = fopen($file, "r")) !== FALSE) {
            fgetcsv($handle); // Skip header
            $count = 0;
            while (($data = fgetcsv($handle)) !== FALSE && $count < 20) {
                $product_name = $data[0];
                $price = (int) str_replace([',', '₹'], '', $data[7]);
                $image_url = $data[3];
                $image_path = download_image($image_url, $product_name);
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
        echo "Skipping image download for '" . $product_name . "': Invalid URL or empty.
";
        return null;
    }
    $image_name = preg_replace("/[^a-zA-Z0-9]/", "_", $product_name) . ".jpg";
    $image_dir = "/var/www/html/public/uploads/images/";
    if (!is_dir($image_dir)) {
        mkdir($image_dir, 0777, true);
    }
    $image_path = $image_dir . $image_name;
    
    echo "Downloading image for '" . $product_name . "' from " . $url . " to " . $image_path . "...
";
    $ch = curl_init($url);
    $fp = fopen($image_path, 'wb');
    curl_setopt($ch, CURLOPT_FILE, $fp);
    curl_setopt($ch, CURLOPT_HEADER, 0);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    $success = curl_exec($ch);
    curl_close($ch);
    fclose($fp);

    if ($success) {
        echo "Successfully downloaded '" . $product_name . "'.
";
        return "public/uploads/images/" . $image_name;
    } else {
        echo "Failed to download '" . $product_name . "'.
";
        return null;
    }
}

function truncate_tables($pdo) {
    $pdo->exec("TRUNCATE TABLE category_item RESTART IDENTITY CASCADE;");
    $pdo->exec("TRUNCATE TABLE products RESTART IDENTITY CASCADE;");
    $pdo->exec("TRUNCATE TABLE categories RESTART IDENTITY CASCADE;");
    $pdo->exec("TRUNCATE TABLE stores RESTART IDENTITY CASCADE;");
    $pdo->exec("TRUNCATE TABLE users RESTART IDENTITY CASCADE;");
}

truncate_tables($pdo);
seed_users_and_stores($pdo);
seed_categories($pdo);
seed_products($pdo);

echo "Seeding completed successfully!";