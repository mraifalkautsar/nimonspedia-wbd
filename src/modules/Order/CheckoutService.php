<?php
namespace Modules\Order;

use Core\Database;
use Modules\Cart\CartItem;
use Modules\User\User;
use Modules\Product\Product;
use Modules\Store\Store;
use PDO;
use Exception;

class CheckoutService
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getInstance();
    }
    public function process(int $userId, string $shippingAddress): array
    {
        try {
            $this->pdo->beginTransaction();
            $user = User::findById($userId);
            $cartItems = CartItem::findByBuyerId($userId);

            if ($user === null || strtoupper($user->role) !== "BUYER") {
                throw new Exception("User not found or is not a buyer.");
            }
            if (empty($cartItems)) {
                throw new Exception("Shopping cart is empty.");
            }
            if (empty($shippingAddress)) {
                throw new Exception("Shipping address cannot be empty.");
            }

            $itemsByStore = [];
            $grandTotal = 0;
            foreach ($cartItems as $item) {
                $product = Product::findById($item->product_id);
                if ($product === null) {
                    throw new Exception(
                        "Product with ID {$item->product_id} not found.",
                    );
                }
                if ($product->stock < $item->quantity) {
                    throw new Exception(
                        "Insufficient stock for product: {$product->product_name}. Available: {$product->stock}, Requested: {$item->quantity}.",
                    );
                }
                $itemsByStore[$product->store_id]["items"][] = [
                    "cart_item" => $item,
                    "product" => $product,
                ];
                if (!isset($itemsByStore[$product->store_id]["subtotal"])) {
                    $itemsByStore[$product->store_id]["subtotal"] = 0;
                }
                $itemsByStore[$product->store_id]["subtotal"] +=
                    $product->price * $item->quantity;
                $grandTotal += $product->price * $item->quantity;
            }

            if ($user->balance < $grandTotal) {
                throw new Exception(
                    "Insufficient balance. Required: {$grandTotal}, Available: {$user->balance}.",
                );
            }

            $createdOrderIds = [];

            foreach ($itemsByStore as $storeId => $storeOrderData) {
                $orderSubtotal = $storeOrderData["subtotal"];

                $order = new Order([
                    "buyer_id" => $userId,
                    "store_id" => $storeId,
                    "total_price" => $orderSubtotal,
                    "shipping_address" => $shippingAddress,
                ]);
                $isCreated = $order->save();
                if (!$isCreated || $order->order_id === null) {
                    throw new Exception(
                        "Failed to create order for store ID: {$storeId}.",
                    );
                }
                $createdOrderIds[] = $order->order_id;

                foreach ($storeOrderData["items"] as $itemData) {
                    $product = $itemData["product"];
                    $cartItem = $itemData["cart_item"];

                    $orderItem = new OrderItem([
                        "order_id" => $order->order_id,
                        "product_id" => $product->product_id,
                        "quantity" => $cartItem->quantity,
                        "price_at_order" => $product->price,
                        "subtotal" => $product->price * $cartItem->quantity,
                    ]);
                    $orderItem->save();

                    Product::updateStock(
                        $product->product_id,
                        $cartItem->quantity,
                    );
                }

                Store::updateBalance($storeId, $orderSubtotal);
            }

            User::updateBalance($userId, $user->balance - $grandTotal);

            CartItem::deleteByBuyerId($userId);

            $this->pdo->commit();

            return $createdOrderIds;
        } catch (Exception $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }
}
