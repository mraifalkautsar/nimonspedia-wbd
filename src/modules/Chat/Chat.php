<?php

namespace Modules\Chat;

use Core\Database;
use PDO;

class Chat
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function getRoomsForBuyer(int $buyerId): array
    {
        $sql = "
            SELECT
                cr.store_id,
                cr.buyer_id,
                cr.last_message_at,
                s.store_name,
                s.store_logo_path,
                lm.content AS last_message_content,
                lm.message_type AS last_message_type,
                (
                    SELECT COUNT(*)
                    FROM chat_messages cm2
                    WHERE cm2.store_id = cr.store_id
                      AND cm2.buyer_id = cr.buyer_id
                      AND cm2.sender_id != :buyer_id
                      AND cm2.is_read = false
                ) AS unread_count
            FROM chat_rooms cr
            JOIN stores s ON s.store_id = cr.store_id
            LEFT JOIN LATERAL (
                SELECT content, message_type, created_at
                FROM chat_messages
                WHERE store_id = cr.store_id
                  AND buyer_id = cr.buyer_id
                ORDER BY created_at DESC
                LIMIT 1
            ) lm ON TRUE
            WHERE cr.buyer_id = :buyer_id
            ORDER BY cr.last_message_at DESC NULLS LAST
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['buyer_id' => $buyerId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getRoomsForSeller(int $sellerId): array
    {
        $sql = "
            SELECT
                cr.store_id,
                cr.buyer_id,
                cr.last_message_at,
                u.name AS buyer_name,
                lm.content AS last_message_content,
                lm.message_type AS last_message_type,
                (
                    SELECT COUNT(*)
                    FROM chat_messages cm2
                    WHERE cm2.store_id = cr.store_id
                      AND cm2.buyer_id = cr.buyer_id
                      AND cm2.sender_id != :seller_id
                      AND cm2.is_read = false
                ) AS unread_count
            FROM chat_rooms cr
            JOIN stores s ON s.store_id = cr.store_id
            JOIN users u ON u.user_id = cr.buyer_id
            LEFT JOIN LATERAL (
                SELECT content, message_type, created_at
                FROM chat_messages
                WHERE store_id = cr.store_id
                  AND buyer_id = cr.buyer_id
                ORDER BY created_at DESC
                LIMIT 1
            ) lm ON TRUE
            WHERE s.owner_id = :seller_id
            ORDER BY cr.last_message_at DESC NULLS LAST
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['seller_id' => $sellerId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getMessages(
        int $storeId,
        int $buyerId,
        int $limit = 50,
        ?string $before = null
    ): array {
        if ($limit <= 0 || $limit > 100) {
            $limit = 50;
        }

        $sql = "
            SELECT
                message_id,
                store_id,
                buyer_id,
                sender_id,
                message_type,
                content,
                product_id,
                is_read,
                created_at
            FROM chat_messages
            WHERE store_id = :store_id
              AND buyer_id = :buyer_id
        ";

        if ($before) {
            $sql .= " AND created_at < :before ";
        }

        $sql .= " ORDER BY created_at DESC LIMIT :limit";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':store_id', $storeId, PDO::PARAM_INT);
        $stmt->bindValue(':buyer_id', $buyerId, PDO::PARAM_INT);
        if ($before) {
            $stmt->bindValue(':before', $before, PDO::PARAM_STR);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);

        $stmt->execute();
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return array_reverse($rows);
    }

    public function markMessagesAsRead(
        int $storeId,
        int $buyerId,
        int $readerId
    ): int {
        $stmt = $this->db->prepare("
            UPDATE chat_messages
            SET is_read = true
            WHERE store_id = :store_id
              AND buyer_id = :buyer_id
              AND sender_id != :user_id
              AND is_read = false
        ");
        $stmt->execute([
            'store_id' => $storeId,
            'buyer_id' => $buyerId,
            'user_id'  => $readerId,
        ]);

        return $stmt->rowCount();
    }

    public function getStoreOwnerId(int $storeId): ?int
    {
        $stmt = $this->db->prepare("
            SELECT owner_id
            FROM stores
            WHERE store_id = :store_id
        ");
        $stmt->execute(['store_id' => $storeId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            return null;
        }

        return (int) $row['owner_id'];
    }
}