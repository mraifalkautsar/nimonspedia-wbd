<?php

namespace Modules\Chat;

class ChatController
{
    public function showChatPage()
    {
        $user = $_SESSION['user'] ?? null;
        if (!$user) {
            header('Location: /login');
            exit;
        }

        header('Location: /app/chat');
        exit;
    }

    public function showSellerChatPage()
    {
        $user = $_SESSION['user'] ?? null;
        if (!$user) {
            header('Location: /login');
            exit;
        }

        // kalau mau seller pakai SPA yang sama:
        header('Location: /app/chat');
        exit;
    }
    public function getChatRooms()
    {
        $user   = $this->requireAuth();
        $userId = (int) $user['user_id'];
        $role   = $user['role'] ?? 'BUYER';

        if ($role === 'BUYER') {
            $rows = $this->chatModel->getRoomsForBuyer($userId);
        } else {
            $rows = $this->chatModel->getRoomsForSeller($userId);
        }

        $rooms = array_map(function ($row) {
            $preview = $row['last_message_content'] ?? '';
            if (mb_strlen($preview) > 50) {
                $preview = mb_substr($preview, 0, 50) . '...';
            }

            return [
                'store_id'             => (int) $row['store_id'],
                'buyer_id'             => (int) $row['buyer_id'],
                'last_message_at'      => $row['last_message_at'],
                'last_message_preview' => $preview,
                'last_message_type'    => $row['last_message_type'] ?? null,
                'unread_count'         => (int) ($row['unread_count'] ?? 0),
                'store_name'           => $row['store_name']    ?? null,
                'store_logo_path'      => $row['store_logo_path'] ?? null,
                'buyer_name'           => $row['buyer_name']    ?? null,
            ];
        }, $rows);

        $this->jsonResponse([
            'success' => true,
            'data'    => $rooms,
        ]);
    }

    public function getMessages()
    {
        $user   = $this->requireAuth();
        $userId = (int) $user['user_id'];
        $role   = $user['role'] ?? 'BUYER';

        $storeId = isset($_GET['store_id']) ? (int) $_GET['store_id'] : null;
        $buyerId = isset($_GET['buyer_id']) ? (int) $_GET['buyer_id'] : null;
        $limit   = isset($_GET['limit']) ? (int) $_GET['limit'] : 50;
        $before  = $_GET['before'] ?? null;

        if (!$storeId || !$buyerId) {
            $this->jsonResponse([
                'success' => false,
                'error'   => 'store_id and buyer_id are required',
            ], 400);
        }

        if ($role === 'BUYER') {
            if ($buyerId !== $userId) {
                $this->jsonResponse([
                    'success' => false,
                    'error'   => 'Forbidden',
                ], 403);
            }
        } else {
            $ownerId = $this->chatModel->getStoreOwnerId($storeId);
            if ($ownerId === null || $ownerId !== $userId) {
                $this->jsonResponse([
                    'success' => false,
                    'error'   => 'Forbidden',
                ], 403);
            }
        }

        $rows = $this->chatModel->getMessages($storeId, $buyerId, $limit, $before);

        $this->jsonResponse([
            'success' => true,
            'data'    => $rows,
        ]);
    }

    public function showSellerChatPage()
    {
        $user = $_SESSION['user'] ?? null;
        if (!$user) {
            header('Location: /login');
            exit;
        }

        // kalau mau seller pakai SPA yang sama:
        header('Location: /app/chat');
        exit;
    }

    /**
     * Tombol "Chat Penjual" dari halaman produk
     * Route: POST /chat/start
     */
    public function startChat()
    {
        $user = $this->requireAuth();
        $buyerId = (int) $user['user_id'];
        
        $storeId = $_POST['store_id'] ?? null;

        if (!$storeId) {
            header('Location: /products');
            exit;
        }
        header("Location: /chat?store_id=" . $storeId);
        exit;
    }
}