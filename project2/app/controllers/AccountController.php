<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/AccountModel.php';

class AccountController
{
    public function register()
    {
        include __DIR__ . '/../views/account/register.php';
    }

    public function login()
    {
        include __DIR__ . '/../views/account/login.php';
    }

    public function save()
    {
        SessionHelper::requirePost();
        $username = trim((string) filter_input(INPUT_POST, 'username'));
        $fullname = trim((string) filter_input(INPUT_POST, 'fullname'));
        $password = (string) filter_input(INPUT_POST, 'password');
        $confirm = filter_input(INPUT_POST, 'confirmpassword');
        $errors = [];
        if (!preg_match('/^[^\x00-\x1f]{1,100}$/uD', $username)) {
            $errors[] = 'Tên đăng nhập cần có từ 1 đến 100 ký tự.';
        }
        if (!preg_match('/^[^\x00-\x1f]{1,255}$/uD', $fullname)) {
            $errors[] = 'Họ tên cần có từ 1 đến 255 ký tự.';
        }
        if ($password === '' || strlen($password) > 72 || str_contains($password, "\0")) {
            $errors[] = 'Vui lòng nhập mật khẩu hợp lệ, tối đa 72 byte.';
        }
        if ($password !== $confirm) {
            $errors[] = 'Mật khẩu xác nhận chưa khớp.';
        }
        if (!$errors) {
            $accounts = new AccountModel((new Database())->getConnection());
            if ($accounts->save($username, $fullname, $password)) {
                $_SESSION['registered'] = true;
                header('Location: /Account/login', true, 303);
                return;
            }
            $errors[] = 'Tên đăng nhập đã được sử dụng.';
        }
        http_response_code(422);
        include __DIR__ . '/../views/account/register.php';
    }

    public function checkLogin()
    {
        SessionHelper::requirePost();
        $username = trim((string) filter_input(INPUT_POST, 'username'));
        $password = (string) filter_input(INPUT_POST, 'password');
        $accounts = new AccountModel((new Database())->getConnection());
        $account = str_contains($username, "\0") ? false : $accounts->getAccountByUsername($username);
        if (!$account || strlen($password) > 72 || str_contains($password, "\0") || !password_verify($password, $account['password'])) {
            http_response_code(401);
            $error = 'Tên đăng nhập hoặc mật khẩu không đúng.';
            include __DIR__ . '/../views/account/login.php';
            return;
        }
        session_regenerate_id(true);
        $_SESSION['account_id'] = $account['id'];
        $_SESSION['username'] = $account['username'];
        $_SESSION['role'] = $account['role'];
        $_SESSION['cart_token'] = bin2hex(random_bytes(32));
        header('Location: /Product', true, 303);
    }

    public function logout()
    {
        SessionHelper::requirePost();
        $_SESSION = [];
        session_regenerate_id(true);
        header('Location: /Product', true, 303);
    }
}
