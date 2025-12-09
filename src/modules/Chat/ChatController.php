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

        // setelah lolos auth, cukup arahkan ke React SPA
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
}