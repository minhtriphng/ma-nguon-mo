<?php $pageTitle = 'Thanh toán'; $layout = 'page'; include __DIR__ . '/../shares/header.php'; ?>

<h1>Thanh toán</h1>

<?php if (isset($error)): ?>
    <p class="alert alert-danger" role="alert"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<div class="checkout">
<form class="panel" method="post" action="/Product/processCheckout">
    <h2>Thông tin giao hàng</h2>
    <input type="hidden" name="cart_token" value="<?= htmlspecialchars($_SESSION['cart_token']) ?>">
    <div class="form-group">
        <label for="name">Họ tên</label>
        <input class="form-control" id="name" name="name" autocomplete="name" maxlength="255"
               value="<?= htmlspecialchars($name ?? '') ?>" required>
    </div>
    <div class="form-group">
        <label for="phone">Số điện thoại</label>
        <input class="form-control" id="phone" name="phone" type="tel" autocomplete="tel" maxlength="20"
               value="<?= htmlspecialchars($phone ?? '') ?>" required>
    </div>
    <div class="form-group">
        <label for="address">Địa chỉ giao hàng</label>
        <textarea class="form-control" id="address" name="address" autocomplete="street-address"
                  rows="3" maxlength="1000" required><?= htmlspecialchars($address ?? '') ?></textarea>
    </div>
    <button class="btn btn-primary" type="submit">Đặt hàng</button>
    <a href="/Product/cart" class="btn btn-secondary">Quay lại giỏ hàng</a>
</form>
<aside class="panel">
    <h2>Đơn hàng của bạn</h2>
    <?php $total = 0; foreach ($_SESSION['cart'] ?? [] as $item):
        $subtotal = (float)$item['price'] * $item['quantity'];
        $total += $subtotal; ?>
        <p class="summary-line"><span><?= htmlspecialchars($item['name']) ?> × <?= (int)$item['quantity'] ?></span><strong><?= storePrice($subtotal) ?></strong></p>
    <?php endforeach; ?>
    <p class="total">Tổng cộng <strong><?= storePrice($total) ?></strong></p>
</aside>
</div>

<?php include __DIR__ . '/../shares/footer.php'; ?>
