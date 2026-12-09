<?php $pageTitle = 'Danh mục'; $layout = 'page categories'; include __DIR__ . '/../shares/header.php'; ?>
<h1>Danh mục sản phẩm</h1>
<?php if (SessionHelper::isAdmin()): ?>
<a href="/Category/add" class="btn btn-success mb-2">Thêm danh mục</a>
<?php endif; ?>
<ul class="list-group">
<?php foreach ($categories as $category): ?>
    <li class="list-group-item">
        <h2><a href="/Product?category=<?= (int)$category->id ?>#catalog"><?= htmlspecialchars($category->name) ?></a></h2>
        <p><?= htmlspecialchars($category->description ?? '') ?></p>
        <?php if (SessionHelper::isAdmin()): ?>
        <a href="/Category/edit/<?= (int)$category->id ?>">Sửa</a>
        <form class="d-inline" method="post" action="/Category/delete/<?= (int)$category->id ?>" onsubmit="return confirm('Xóa danh mục và tất cả sản phẩm thuộc danh mục này?')">
            <input type="hidden" name="token" value="<?= $_SESSION['cart_token'] ?>">
            <button class="btn btn-danger">Xóa</button>
        </form>
        <?php endif; ?>
    </li>
<?php endforeach; ?>
</ul>
<?php include __DIR__ . '/../shares/footer.php'; ?>
