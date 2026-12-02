<?php
$title = 'Thêm sản phẩm mới';
require __DIR__ . '/header.php';
?>
<a href="<?= escapeHtml(appUrl('Product/list')) ?>">← Danh sách sản phẩm</a>
<h1><?= $title ?></h1>
<?php if ($errors): ?>
    <ul role="alert">
        <?php foreach ($errors as $error): ?><li><?= escapeHtml($error) ?></li><?php endforeach; ?>
    </ul>
<?php endif; ?>
<form method="post" class="card">
    <label for="name">Tên sản phẩm (10–100 ký tự)</label>
    <input id="name" name="name" value="<?= escapeHtml($name) ?>" required>
    <label for="description">Mô tả</label>
    <textarea id="description" name="description" rows="5" required><?= escapeHtml($description) ?></textarea>
    <label for="price">Giá</label>
    <input type="number" id="price" name="price" step="0.01" value="<?= escapeHtml($price) ?>" required>
    <button>Thêm sản phẩm</button>
</form>
</main>
</body>
</html>
