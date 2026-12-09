<?php
class SessionHelper
{
    public static function isLoggedIn(): bool
    {
        return isset($_SESSION['account_id']);
    }

    public static function hasRole(string $role): bool
    {
        return self::isLoggedIn() && ($_SESSION['role'] ?? null) === $role;
    }

    public static function isAdmin(): bool
    {
        return self::hasRole('admin');
    }

    public static function requirePost(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Allow: POST');
            http_response_code(405);
            exit('Vui lòng gửi yêu cầu qua biểu mẫu.');
        }
        $token = $_POST['token'] ?? null;
        if (!is_string($token) || !hash_equals($_SESSION['cart_token'], $token)) {
            http_response_code(403);
            exit('Yêu cầu không hợp lệ. Vui lòng tải lại trang.');
        }
    }
}
