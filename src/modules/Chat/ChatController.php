<?php

namespace Modules\Chat;

class ChatController
{
    public function showChatPage()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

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
        $this->showChatPage();
    }
}
