<?php
$title = 'Danh sách sản phẩm';
require __DIR__ . '/header.php';
?>
<header>
    <h1><?= $title ?></h1>
    <a class="button" href="<?= escapeHtml(appUrl('Product/add')) ?>">Thêm sản phẩm mới</a>
</header>
<?php if (!$products): ?>
    <p class="card">Chưa có sản phẩm.</p>
<?php endif; ?>
<?php foreach ($products as $product): ?>
    <article class="card">
        <h2><?= escapeHtml($product->getName()) ?></h2>
        <p class="description"><?= escapeHtml($product->getDescription()) ?></p>
        <p><strong>Giá</strong> <?= escapeHtml($product->getPrice()) ?></p>
        <nav>
            <a href="<?= escapeHtml(appUrl('Product/edit/' . $product->getID())) ?>">Sửa</a>
            <a href="<?= escapeHtml(appUrl('Product/delete/' . $product->getID())) ?>" onclick="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này?')">Xóa</a>
        </nav>
    </article>
<?php endforeach; ?>
</main>
</body>
</html>
