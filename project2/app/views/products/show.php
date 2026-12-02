<?php include __DIR__ . '/../shares/header.php'; ?>

<?php if (!empty($product->image)): ?>
    <img src="<?= htmlspecialchars($product->image, ENT_QUOTES, 'UTF-8') ?>" width="160" alt="Ảnh sản phẩm">
<?php else: ?>
    <p>Chưa có ảnh</p>
<?php endif; ?>
<h1><?= htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8') ?></h1>
<p><?= htmlspecialchars($product->description ?? '', ENT_QUOTES, 'UTF-8') ?></p>
<p>Danh mục: <?= htmlspecialchars($product->category_name ?? 'Chưa có danh mục') ?></p>
<p>Giá: <?= htmlspecialchars($product->price, ENT_QUOTES, 'UTF-8') ?></p>
<a href="/Product">Quay lại danh sách sản phẩm</a>

<?php include __DIR__ . '/../shares/footer.php'; ?>
