<?php $pageTitle = 'Đăng ký'; $layout = 'page auth'; include __DIR__ . '/../shares/header.php'; ?>
<h1>Đăng ký tài khoản</h1>
<?php if (!empty($errors)): ?>
    <ul class="alert alert-danger pl-5" role="alert">
        <?php foreach ($errors as $message): ?><li><?= htmlspecialchars($message) ?></li><?php endforeach; ?>
    </ul>
<?php endif; ?>
<form method="post" action="/Account/save" class="col-md-6 px-0">
    <input type="hidden" name="token" value="<?= $_SESSION['cart_token'] ?>">
    <label for="username">Tên đăng nhập</label>
    <input class="form-control mb-3" id="username" name="username" required maxlength="100" autocomplete="username" value="<?= htmlspecialchars($username ?? '') ?>">
    <label for="fullname">Họ tên</label>
    <input class="form-control mb-3" id="fullname" name="fullname" required maxlength="255" autocomplete="name" value="<?= htmlspecialchars($fullname ?? '') ?>">
    <label for="password">Mật khẩu</label>
    <input class="form-control mb-3" id="password" name="password" type="password" required autocomplete="new-password">
    <label for="confirmpassword">Xác nhận mật khẩu</label>
    <input class="form-control mb-3" id="confirmpassword" name="confirmpassword" type="password" required autocomplete="new-password">
    <button class="btn btn-primary">Đăng ký</button>
    <a class="ml-2" href="/Account/login">Đã có tài khoản? Đăng nhập</a>
</form>
<?php include __DIR__ . '/../shares/footer.php'; ?>
