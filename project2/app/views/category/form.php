<?php $pageTitle = 'Thông tin danh mục'; $layout = 'page'; include __DIR__ . '/../shares/header.php'; ?>
<h1><?= $id === null ? 'Thêm danh mục' : 'Sửa danh mục' ?></h1>
<?php if (isset($error)): ?><p class="alert alert-danger"><?= htmlspecialchars($error) ?></p><?php endif; ?>
<form method="post">
    <input type="hidden" name="token" value="<?= $_SESSION['cart_token'] ?>">
    <label for="name">Tên danh mục</label>
    <input class="form-control" id="name" name="name" required maxlength="100" value="<?= htmlspecialchars($name ?? $category->name ?? '') ?>">
    <label for="description">Mô tả</label>
    <textarea class="form-control" id="description" name="description"><?= htmlspecialchars($description ?? $category->description ?? '') ?></textarea>
    <button class="btn btn-primary mt-2">Lưu danh mục</button>
    <a href="/Category">Quay lại danh sách</a>
</form>
<?php include __DIR__ . '/../shares/footer.php'; ?>
