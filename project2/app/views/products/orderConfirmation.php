<?php $pageTitle = 'Đặt hàng thành công'; $layout = 'page auth'; include __DIR__ . '/../shares/header.php'; ?>

<section class="panel"><span class="confirmed" aria-hidden="true">✓</span>
<h1>Đặt hàng thành công</h1>
<p>Cảm ơn bạn đã đặt hàng. Mã đơn hàng của bạn là <strong>#<?= (int) $orderId ?></strong>.</p>
<a href="/Product" class="btn btn-primary">Tiếp tục mua sắm</a>
</section>

<?php include __DIR__ . '/../shares/footer.php'; ?>
