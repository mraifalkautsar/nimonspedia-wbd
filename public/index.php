<?php
// Initialize Redis-based session handler
require_once __DIR__ . '/../config/session.php';

// Start session (using Redis handler configured in session.php)
session_start();

spl_autoload_register(function ($class) {
    $base = __DIR__ . '/../src/';
    $class = ltrim($class, '\\');
    $parts = explode('\\', $class);
    $candidates = [];
    $candidates[] = $base . str_replace('\\', '/', $class) . '.php';

    if (count($parts) > 0) {
        $p = $parts;
        $p[0] = lcfirst($p[0]);
        $candidates[] = $base . implode('/', $p) . '.php';
    }

    $candidates[] = $base . strtolower(str_replace('\\', '/', $class) . '.php');

    foreach ($candidates as $file) {
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

require_once __DIR__ . '/../config/config.php';

if (!class_exists(\Core\Database::class)) {
    require_once __DIR__ . '/../src/core/Database.php';
}

$pdo = \Core\Database::getInstance();

if (!class_exists(\Core\Router::class)) {
    require_once __DIR__ . '/../src/core/Router.php';
}

$router = new \Core\Router();


// Auth routes
$router->get('/', ['Modules\Product\ProductController', 'index']);
$router->get('/login', ['modules\\User\\UserController', 'showLogin']);
$router->post('/login', ['modules\\User\\UserController', 'login']);
$router->get('/register', ['modules\\User\\UserController', 'showRegister']);
$router->post('/register', ['modules\\User\\UserController', 'register']);
$router->get('/logout', ['modules\\User\\UserController', 'logout']);


// Profile routes (Buyer)
$router->get('/profile', ['modules\\User\\UserController', 'showProfile']);
$router->post('/profile/update', ['modules\\User\\UserController', 'updateProfile']);
$router->post('/profile/change-password', ['modules\\User\\UserController', 'changePassword']);
$router->post('/api/profile/push-prefs', ['modules\\User\\UserController', 'updatePushPreferences']);
$router->post('/balance/topup', ['modules\\User\\BalanceController', 'topup']);


// Dashboard / product discover
$router->get('/api/products', ['modules\Product\ProductController', 'search']);
$router->get('/dashboard', ['modules\\User\\UserController', 'dashboard']);
$router->get('/search', ['modules\Product\ProductController', 'index']);
$router->get('/products', ['modules\Product\ProductController', 'index']);
$router->get('/product/{id}', ['modules\Product\ProductController', 'show']);

$router->get('/seller/products', ['modules\\Seller\\ProductController', 'showProductsPage']);
$router->get('/seller/product/add', ['modules\\Seller\\ProductController', 'showAddPage']);
$router->get('/seller/product/edit/{id}', ['modules\\Seller\\ProductController', 'showEditPage']);
$router->get('/api/seller/products', ['modules\\Seller\\ProductController', 'handleGetProducts']);
$router->post('/api/seller/product/add', ['modules\\Seller\\ProductController', 'handleCreateProduct']);
$router->post('/api/seller/product/update/{id}', ['modules\\Seller\\ProductController', 'handleUpdateProduct']);
$router->post('/api/seller/store/update', ['Modules\\Seller\\DashboardController', 'handleUpdateStore']);
$router->put('/api/seller/product/update/{id}', ['modules\\Seller\\ProductController', 'handleUpdateProduct']);
$router->delete('/api/seller/product/delete/{id}', ['modules\\Seller\\ProductController', 'handleDeleteProduct']);
$router->post('/api/seller/product/delete/{id}', ['modules\\Seller\\ProductController', 'handleDeleteProduct']); 
$router->get('/seller/product/{id}', ['modules\\Seller\\ProductController', 'showProductDetail']);
$router->get('/seller/orders', ['modules\\Seller\\OrderController', 'showOrdersPage']);
$router->get('/api/seller/orders', ['modules\\Seller\\OrderController', 'handleGetOrders']);
$router->get('/api/seller/order/{id}', ['modules\\Seller\\OrderController', 'handleGetOrderDetail']);
$router->post('/api/seller/order/{id}/approve', ['modules\\Seller\\OrderController', 'handleApproveOrder']);
$router->post('/api/seller/order/{id}/reject', ['modules\\Seller\\OrderController', 'handleRejectOrder']);
$router->post('/api/seller/order/{id}/delivery', ['modules\\Seller\\OrderController', 'handleSetDelivery']);
$router->get('/seller/dashboard', ['modules\\Seller\\DashboardController', 'showDashboardPage']);
$router->get('/seller/dashboard/export', ['modules\\Seller\\DashboardController', 'exportPerformanceData']);
$router->get('/seller/auction/add', ['modules\\Seller\\ProductController', 'showAddAuctionPage']);
$router->post('/api/seller/auction/add', ['modules\\Seller\\ProductController', 'handleCreateAuction']);
$router->post('/api/seller/auction/cancel', ['modules\\Seller\\ProductController', 'handleCancelAuction']);

$router->get(path: '/seller/chat', callback: ['modules\\Chat\\ChatController', 'showSellerChatPage']);

// cart CCCCC nguli bet dahhh mana tekan ctrl shift malah ke linting
$router->get("/cart", ["modules\\Cart\\CartController", "show"]);
$router->get("/api/cart/count", [
    "modules\\Cart\\CartController",
    "getCartCount",
]);
$router->post("/api/cart/add", ["modules\\Cart\\CartController", "addItem"]);
$router->post("/api/cart/update", [
    "modules\\Cart\\CartController",
    "updateQuantity",
]);
$router->post("/api/cart/remove", [
    "modules\\Cart\\CartController",
    "removeItem",
]);

// cekout
$router->get("/checkout", ["modules\\Order\\OrderController", "showCheckoutPage"]);
$router->get("/api/checkout/data", ["modules\\Order\\OrderController", "getCheckoutData"]);
$router->post("/checkout/process", [
    "modules\\Order\\OrderController",
    "processCheckout",
]);
$router->post("/checkout/validate", [
    "modules\\Order\\OrderController",
    "validateCheckoutData",
]);


// user balance 
$router->get("/api/user/balance", ["modules\\Order\\OrderController", "getUserBalance"]);
$router->post("/api/balance/hold", ["modules\\Order\\OrderController", "holdBalance"]);

// payment webhook
$router->post('/api/payment/notification', ['modules\\Payment\\PaymentController', 'handleNotification']);

// order
$router->get("/orders", ["modules\\Order\\OrderController", "showOrdersPage"]);
$router->get("/api/orders", ["modules\\Order\\OrderController", "getOrders"]);
$router->get("/api/orders/details", ["modules\\Order\\OrderController", "getOrderDetails"]);
$router->post("/api/orders/confirm-received", ["modules\\Order\\OrderController", "confirmReceived"]);
$router->get("/api/orders/rejected", ["modules\\Order\\OrderController", "getRejectedOrders"]);
$router->get("/api/orders/refund", ["modules\\Order\\OrderController", "getRefundAmount"]);
$router->get('/api/orders/receipt', ['modules\\Order\\OrderController', 'downloadReceipt']);

// Store routes
$router->get('/store/{id}', ['modules\\Store\\StoreController', 'show']);

// Auction routes
$router->get('/api/auctions', ['modules\\Auction\\AuctionController', 'list']);
$router->get('/api/auctions/{id}', ['modules\\Auction\\AuctionController', 'getAuctionDetail']);

// Chat routes
$router->get('/chat', ['modules\\Chat\\ChatController', 'showChatPage']);

// Auth info (current logged-in user)
$router->get('/api/me', ['modules\\User\\UserController', 'getCurrentUser_new']);
$router->post('/chat/start', ['Modules\\Chat\\ChatController', 'startChat']);

// Review Routes
$router->get('/review/write', ['Modules\Review\ReviewController', 'showReviewPage']); 
$router->post('/review/submit', ['Modules\Review\ReviewController', 'submitReview']); 
$router->post('/review/reply-seller', ['Modules\Review\ReviewController', 'replyReviewSeller']); // Khusus Seller di Product Detail
$router->get('/api/admin/reviews', ['Modules\Review\ReviewController', 'getAllReviewsAPI']);
$router->post('/api/admin/review/toggle-hide', ['Modules\Review\ReviewController', 'toggleHideReviewAPI']);
$router->post('/api/admin/review/reply', ['Modules\Review\ReviewController', 'replyReviewAPI']);

$router->get('/soap/payment', function() {
    require_once __DIR__ . '/../src/modules/Payment/PaymentSOAPServer.php';
});

$router->post('/soap/payment', function() {
    require_once __DIR__ . '/../src/modules/Payment/PaymentSOAPServer.php';
});
$router->resolve();