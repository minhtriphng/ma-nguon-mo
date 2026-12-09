<?php $pageTitle = 'Đăng nhập'; $layout = 'page auth'; include __DIR__ . '/../shares/header.php'; ?>
<h1>Đăng nhập</h1>
<?php if (!empty($_SESSION['registered'])): unset($_SESSION['registered']); ?>
    <p class="alert alert-success">Đăng ký thành công. Bạn có thể đăng nhập ngay.</p>
<?php endif; ?>
<?php if (isset($error)): ?><p class="alert alert-danger" role="alert"><?= htmlspecialchars($error) ?></p><?php endif; ?>
<form method="post" action="/Account/checkLogin" class="col-md-6 px-0">
    <input type="hidden" name="token" value="<?= $_SESSION['cart_token'] ?>">
    <label for="username">Tên đăng nhập</label>
    <input class="form-control mb-3" id="username" name="username" required maxlength="100" autocomplete="username" value="<?= htmlspecialchars($username ?? '') ?>">
    <label for="password">Mật khẩu</label>
    <input class="form-control mb-3" id="password" name="password" type="password" required autocomplete="current-password">
    <button class="btn btn-primary">Đăng nhập</button>
    <a class="ml-2" href="/Account/register">Tạo tài khoản</a>
</form>
<?php include __DIR__ . '/../shares/footer.php'; ?>
