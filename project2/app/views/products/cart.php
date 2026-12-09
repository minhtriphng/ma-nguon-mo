<?php $pageTitle = 'Giỏ hàng'; $layout = 'page'; include __DIR__ . '/../shares/header.php'; ?>

<h1>Giỏ hàng</h1>

<?php if ($error !== ''): ?>
    <p class="alert alert-danger" role="alert"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<?php if (!$cart): ?>
    <p class="empty">Giỏ hàng của bạn đang trống.</p>
<?php else: ?>
    <?php $total = 0; ?>
    <ul class="list-group mb-3">
        <?php foreach ($cart as $id => $item): ?>
            <?php
            $subtotal = (float) $item['price'] * $item['quantity'];
            $total += $subtotal;
            ?>
            <li class="list-group-item">
                <h2 class="h4"><?= htmlspecialchars($item['name']) ?></h2>
                <?php if (!empty($item['image'])): ?>
                    <img src="<?= htmlspecialchars($item['image']) ?>" width="100" alt="Ảnh sản phẩm">
                <?php endif; ?>
                <p class="mb-2">Đơn giá <?= storePrice($item['price']) ?></p>
                <p class="mb-2">Thành tiền <strong><?= storePrice($subtotal) ?></strong></p>
                <form method="post" action="/Product/updateCart/<?= (int) $id ?>" class="d-inline-flex flex-wrap align-items-center mb-2">
                    <input type="hidden" name="cart_token" value="<?= htmlspecialchars($_SESSION['cart_token']) ?>">
                    <label class="mr-2" for="quantity-<?= (int) $id ?>">Số lượng</label>
                    <input class="form-control form-control-sm w-auto mr-2" id="quantity-<?= (int) $id ?>"
                           name="quantity" type="number" min="1" max="999" value="<?= (int) $item['quantity'] ?>" required>
                    <button class="btn btn-sm btn-outline-primary" type="submit">Cập nhật</button>
                </form>
                <form method="post" action="/Product/removeFromCart/<?= (int) $id ?>" class="d-inline-block mb-2">
                    <input type="hidden" name="cart_token" value="<?= htmlspecialchars($_SESSION['cart_token']) ?>">
                    <button class="btn btn-sm btn-outline-danger" type="submit">Xóa khỏi giỏ</button>
                </form>
            </li>
        <?php endforeach; ?>
    </ul>
    <p class="total">Tổng cộng <strong><?= storePrice($total) ?></strong></p>
<?php endif; ?>

<a href="/Product" class="btn btn-secondary">Tiếp tục mua sắm</a>
<?php if ($cart): ?>
    <a href="/Product/checkout" class="btn btn-primary">Thanh toán</a>
<?php endif; ?>

<?php include __DIR__ . '/../shares/footer.php'; ?>
