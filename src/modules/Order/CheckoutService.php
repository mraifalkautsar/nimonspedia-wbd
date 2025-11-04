<?php
namespace Modules\Order;

use Core\Database;
use Modules\Cart\CartItem;
use Modules\User\User;
use Modules\Product\Product;
use PDO;
use Exception;

class CheckoutService
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getInstance();
    }

    public function processCheckout(
        int $buyerId,
        string $shippingAddress
    ): array {
        $user = User::findById($buyerId);
        if ($user === null || strtoupper($user->role) !== "BUYER") {
            throw new Exception("User not found or is not a buyer.");
        }

        if (empty($shippingAddress)) {
            throw new Exception("Shipping address cannot be empty.");
        }

        $cartItemsByStore = CartItem::getByBuyerIdGroupedByStore($buyerId);
        if (empty($cartItemsByStore)) {
            throw new Exception("Shopping cart is empty.");
        }

        $grandTotal = 0;
        $productIdsToClear = [];
        foreach ($cartItemsByStore as $storeData) {
            foreach ($storeData["items"] as $item) {
                $product = Product::findById($item["product_id"]);
                if ($product === null) {
                    throw new Exception(
                        "Product '{$item["product_name"]}' is no longer available.",
                    );
                }
                if ($product->stock < $item["quantity"]) {
                    throw new Exception(
                        "Insufficient stock for product: {$product->product_name}. Available: {$product->stock}, Requested: {$item["quantity"]}.",
                    );
                }
                $grandTotal += $item["subtotal"];
                $productIdsToClear[] = $item["product_id"];
            }
        }
        try {
            $this->pdo->beginTransaction();

            
            if ($user->balance < $grandTotal) {
                throw new Exception(
                    "Insufficient balance. Required: {$grandTotal}, Available: {$user->balance}.",
                );
            }

            
            $stmt = $this->pdo->prepare("UPDATE users SET balance = balance - :amount WHERE user_id = :user_id AND balance >= :amount");
            $stmt->execute([
                "amount" => $grandTotal,
                "user_id" => $buyerId
            ]);

            if ($stmt->rowCount() === 0) {
                throw new Exception("Balance changed during checkout. Please try again.");
            }

            $createdOrderIds = [];

            foreach ($cartItemsByStore as $storeData) {
                $orderData = [
                    "buyer_id" => $buyerId,
                    "store_id" => $storeData["store_id"],
                    "total_price" => $storeData["subtotal"],
                    "shipping_address" => $shippingAddress,
                    "status" => "waiting_approval",
                ];
                $order = new Order($orderData);
                $order->save();
                $orderId = $order->order_id;
                if ($orderId === null) {
                    throw new Exception(
                        "Failed to create order for store ID: {$storeData["store_id"]}.",
                    );
                }
                $createdOrderIds[] = $orderId;

                foreach ($storeData["items"] as $item) {
                    $orderItemData = [
                        "order_id" => $orderId,
                        "product_id" => $item["product_id"],
                        "quantity" => $item["quantity"],
                        "price_at_order" => $item["price"],
                        "subtotal" => $item["subtotal"],
                    ];
                    $orderItem = new OrderItem($orderItemData);
                    $orderItem->save();

                    Product::updateStock(
                        $item["product_id"],
                        $item["quantity"],
                    );
                }
            }

            CartItem::deleteByBuyerId($buyerId);

            $this->pdo->commit();

            return $createdOrderIds;
        } catch (Exception $e) {
            $this->pdo->rollBack();
            throw new Exception("Checkout failed: " . $e->getMessage());
        }
    }
}
