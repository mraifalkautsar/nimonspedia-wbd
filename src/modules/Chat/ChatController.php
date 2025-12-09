<?php

namespace Modules\Chat;

use Core\Database;
use PDO;

class ChatController
{
    private $db;
    private Chat $chatModel;

    public function __construct()
    {
        $this->db = Database::getInstance();
        $this->chatModel = new Chat();
    }

    private function jsonResponse($data, int $statusCode = 200)
    {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    private function getCurrentUser()
    {
        if (!isset($_SESSION['user']) || !is_array($_SESSION['user'])) {
            return null;
        }
        return $_SESSION['user'];
    }

    private function requireAuth()
    {
        $user = $this->getCurrentUser();
        if (!$user) {
            $this->jsonResponse([
                'success' => false,
                'error'   => 'Unauthenticated',
            ], 401);
        }
        return $user;
    }

    public function showChatPage()
    {
        $user = $this->getCurrentUser();
        if (!$user) {
            header('Location: /login');
            exit;
        }

        $viewPath = __DIR__ . '/../../../views/chat/index.php';

        if (!file_exists($viewPath)) {
            echo "<!DOCTYPE html>
                    <html lang='id'>
                    <head>
                        <meta charset='UTF-8'>
                        <title>Chat</title>
                    </head>
                    <body>
                        <h1>Chat Page</h1>
                        <p> mount React app</p>
                    </body>
                    </html>";
            return;
        }

        $currentUser = $user;
        require $viewPath;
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

    public function markAsRead()
    {
        $user   = $this->requireAuth();
        $userId = (int) $user['user_id'];
        $role   = $user['role'] ?? 'BUYER';

        $storeId = isset($_POST['store_id']) ? (int) $_POST['store_id'] : null;
        $buyerId = isset($_POST['buyer_id']) ? (int) $_POST['buyer_id'] : null;

        if (!$storeId || !$buyerId) {
            $rawInput = file_get_contents('php://input');
            $json = json_decode($rawInput, true);
            if (is_array($json)) {
                if (!$storeId && isset($json['store_id'])) {
                    $storeId = (int) $json['store_id'];
                }
                if (!$buyerId && isset($json['buyer_id'])) {
                    $buyerId = (int) $json['buyer_id'];
                }
            }
        }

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

        $updated = $this->chatModel->markMessagesAsRead($storeId, $buyerId, $userId);

        $this->jsonResponse([
            'success' => true,
            'updated' => $updated,
        ]);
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