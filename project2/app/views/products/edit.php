<?php $pageTitle = 'Sửa sản phẩm'; $layout = 'page'; include __DIR__ . '/../shares/header.php'; ?>

<h1>Sửa sản phẩm</h1>
<?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form enctype="multipart/form-data" method="POST" action="/Product/update">
    <input type="hidden" name="token" value="<?= $_SESSION['cart_token'] ?>">
    <!-- Thẻ input ẩn chứa ID để Controller biết đang sửa sản phẩm nào -->
    <input type="hidden" name="id" value="<?php echo $product->id; ?>">
    
    <div class="form-group">
        <label for="name">Tên sản phẩm:</label>
        <input type="text" id="name" name="name" class="form-control" value="<?php echo htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8'); ?>" required>
    </div>
    
    <div class="form-group">
        <label for="description">Mô tả:</label>
        <textarea id="description" name="description" class="form-control" required><?php echo htmlspecialchars($product->description, ENT_QUOTES, 'UTF-8'); ?></textarea>
    </div>
    
    <div class="form-group">
        <label for="price">Giá:</label>
        <input type="number" id="price" name="price" class="form-control" step="0.01" value="<?php echo htmlspecialchars($product->price, ENT_QUOTES, 'UTF-8'); ?>" required>
    </div>
    
    <div class="form-group">
        <label for="category_id">Danh mục:</label>
        <select id="category_id" name="category_id" class="form-control" required>
            <?php foreach ($categories as $category): ?>
                <!-- Kiểm tra xem danh mục nào đang được chọn để thêm thuộc tính 'selected' -->
                <option value="<?php echo $category->id; ?>" <?php echo $category->id == $product->category_id ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($category->name, ENT_QUOTES, 'UTF-8'); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    
<?php if (!empty($product->image)): ?>
    <img src="<?= htmlspecialchars($product->image, ENT_QUOTES, 'UTF-8') ?>" width="160" alt="Ảnh sản phẩm">
<?php else: ?>
    <p>Chưa có ảnh</p>
<?php endif; ?>
    <label for="image">Hình ảnh (JPG, PNG, GIF, tối đa 2 MB)</label>
    <input class="form-control-file mb-3" type="file" id="image" name="image" accept="image/jpeg,image/png,image/gif">
    <button type="submit" class="btn btn-primary">Lưu thay đổi</button>
</form>
<a href="/Product" class="btn btn-secondary mt-2">Quay lại danh sách sản phẩm</a>

<?php include __DIR__ . '/../shares/footer.php'; ?>
