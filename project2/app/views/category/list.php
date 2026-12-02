<?php include __DIR__ . '/../shares/header.php'; ?>
<h1>Danh mục sản phẩm</h1>
<a href="/Category/add" class="btn btn-success mb-2">Thêm danh mục</a>
<ul class="list-group">
<?php foreach ($categories as $category): ?>
    <li class="list-group-item">
        <strong><?= htmlspecialchars($category->name) ?></strong>
        <p><?= htmlspecialchars($category->description ?? '') ?></p>
        <a href="/Category/edit/<?= (int)$category->id ?>">Sửa</a>
        <form class="d-inline" method="post" action="/Category/delete/<?= (int)$category->id ?>" onsubmit="return confirm('Xóa danh mục và tất cả sản phẩm thuộc danh mục này?')">
            <button class="btn btn-danger">Xóa</button>
        </form>
    </li>
<?php endforeach; ?>
</ul>
<?php include __DIR__ . '/../shares/footer.php'; ?>
