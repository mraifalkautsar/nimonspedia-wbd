<?php
namespace Core;

class NotificationService {
    /**
     * Sends a push notification by making an internal HTTP request to the Node.js push service.
     * This is a "fire-and-forget" request.
     *
     * @param int $userId The ID of the user to notify.
     * @param array $payload The notification payload, must contain 'title', 'body', and 'url'.
     */
    public static function send(int $userId, array $payload) {
        // Ensure the Node.js service hostname is available from environment variables,
        // with a fallback for typical Docker networking.
        $nodeServiceUrl = getenv('NODE_SERVICE_URL') ?: 'http://node:3000/internal/push/notify';

        // Validate payload
        if (!isset($payload['title']) || !isset($payload['body']) || !isset($payload['url'])) {
            error_log('NotificationService Error: Payload is missing required keys (title, body, url).');
            return;
        }

        $postData = json_encode([
            'userId' => $userId,
            'payload' => $payload,
        ]);

        $ch = curl_init($nodeServiceUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Content-Length: ' . strlen($postData)
        ]);

        // Set a short timeout to make it "fire-and-forget"
        curl_setopt($ch, CURLOPT_TIMEOUT, 2);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 2);

        // Execute the request but don't wait for the response to keep the UI snappy.
        // In a production environment, this might be offloaded to a proper queueing system.
        curl_exec($ch);
        
        // Check for cURL errors (optional, for logging purposes)
        if (curl_errno($ch)) {
            error_log('cURL error in NotificationService: ' . curl_error($ch));
        }
        
        curl_close($ch);
    }
}
