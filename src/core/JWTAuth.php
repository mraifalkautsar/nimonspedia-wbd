<?php
namespace Core;

/**
 * Minimal JWT helper (HS256) implemented in pure PHP
 * - No external libraries
 * - Reads token from Authorization header (Bearer) or cookie `admin_jwt`
 * - Validates signature and `exp` claim
 * - Provides requireAdminApi() convenience for JSON admin endpoints
 *
 * Environment variables:
 * - JWT_ACCESS_SECRET : the shared HMAC secret (same as Node)
 * - JWT_LEEWAY_SECONDS : (optional) allowed clock skew in seconds (default 60)
 */
class JWTAuth
{
    public static function base64UrlDecode(string $input)
    {
        $remainder = strlen($input) % 4;
        if ($remainder) {
            $padlen = 4 - $remainder;
            $input .= str_repeat("=", $padlen);
        }
        $input = strtr($input, "-_", "+/");
        return base64_decode($input);
    }

    public static function base64UrlEncode(string $input)
    {
        return rtrim(strtr(base64_encode($input), "+/", "-_"), "=");
    }

    public static function getBearerTokenFromHeaders(): ?string
    {
        $auth = null;
        if (!empty($_SERVER["HTTP_AUTHORIZATION"])) {
            $auth = trim($_SERVER["HTTP_AUTHORIZATION"]);
        } elseif (!empty($_SERVER["REDIRECT_HTTP_AUTHORIZATION"])) {
            $auth = trim($_SERVER["REDIRECT_HTTP_AUTHORIZATION"]);
        } else {
            // Fallback to apache_request_headers if available
            if (function_exists("apache_request_headers")) {
                $headers = apache_request_headers();
                if (!empty($headers["Authorization"])) {
                    $auth = trim($headers["Authorization"]);
                }
            }
        }

        if ($auth && preg_match('/Bearer\s+(.*)$/i', $auth, $m)) {
            return $m[1];
        }

        // Try cookie fallback
        if (!empty($_COOKIE["admin_jwt"])) {
            return $_COOKIE["admin_jwt"];
        }

        return null;
    }

    /**
     * Validate a JWT (HS256)
     * Returns associative payload on success, false on invalid, null on error
     *
     * @param string $jwt
     * @return array|false|null
     */
    public static function validateToken(string $jwt)
    {
        error_log(message: "Step 2.0");
        $secret = getenv("JWT_ACCESS_SECRET");
        if (!$secret) {
            return null;
        }
        error_log($jwt);

        $parts = explode(".", $jwt);
        if (count($parts) !== 3) {
            return false;
        }
        error_log("Step 2.2");
        [$h64, $p64, $s64] = $parts;
        error_log("Step 2.3");
        $headerJson = self::base64UrlDecode($h64);
        $payloadJson = self::base64UrlDecode($p64);
        if ($headerJson === false || $payloadJson === false) {
            return false;
        }
        error_log("Step 2.4");
        $header = json_decode($headerJson, true);
        $payload = json_decode($payloadJson, true);
        if (!is_array($header) || !is_array($payload)) {
            return false;
        }
        error_log("Step 2.5");
        // Only allow HS256 for now
        if (empty($header["alg"]) || strtoupper($header["alg"]) !== "HS256") {
            return false;
        }
        error_log("Step 2.6");
        // Recompute signature
        $sig = hash_hmac("sha256", $h64 . "." . $p64, $secret, true);
        $calc_s64 = self::base64UrlEncode($sig);
        error_log("Step 2.7");
        if (!hash_equals($calc_s64, $s64)) {
            return false;
        }
        error_log("Step 2.8");
        // Validate exp / nbf / iat
        $now = time();
        $leeway = (int) (getenv("JWT_LEEWAY_SECONDS") ?: 60);
        error_log("Step 2.9");
        if (
            isset($payload["exp"]) &&
            is_numeric($payload["exp"]) &&
            (int) $payload["exp"] < $now - $leeway
        ) {
            return false;
        }
        if (
            isset($payload["nbf"]) &&
            is_numeric($payload["nbf"]) &&
            $now + $leeway < (int) $payload["nbf"]
        ) {
            return false;
        }
        if (
            isset($payload["iat"]) &&
            is_numeric($payload["iat"]) &&
            $now + $leeway < (int) $payload["iat"]
        ) {
            return false;
        }
        error_log("Step 2.10");

        return $payload;
    }

    /**
     * Convenience for admin JSON endpoints: validate and require role ADMIN
     * Sends appropriate JSON response and exits on failure
     * Returns payload array on success.
     */
    public static function requireAdminApi(): ?array
    {
        header("Content-Type: application/json");
        error_log("Step 1");
        $token = self::getBearerTokenFromHeaders();
        if (!$token) {
            http_response_code(401);
            echo json_encode([
                "success" => false,
                "message" => "No token provided",
            ]);
            exit();
        }
        error_log("Step 2");
        $payload = self::validateToken($token);
        if ($payload === null) {
            http_response_code(500);
            echo json_encode([
                "success" => false,
                "message" => "Server token validation misconfigured",
            ]);
            exit();
        }
        error_log("Step 3");
        error_log("Payload: " . json_encode($payload));
        if ($payload === false) {
            http_response_code(401);
            echo json_encode([
                "success" => false,
                "message" => "Invalid or expired token",
            ]);
            exit();
        }
        error_log("Step 4");
        $role = $payload["role"] ?? ($payload["data"]["role"] ?? null);
        if (!$role || strtoupper($role) !== "ADMIN") {
            http_response_code(403);
            echo json_encode([
                "success" => false,
                "message" => "Access denied: admin required",
            ]);
            exit();
        }
        error_log("Step 5");
        // Attach to server globals for downstream use
        $_SERVER["jwt_payload"] = $payload;
        return $payload;
    }
}
