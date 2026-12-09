<?php $layout = 'detail-page'; $pageTitle = $product->name; include __DIR__ . '/../shares/header.php'; ?>
<a class="back" href="/Product#catalog">← Cửa hàng</a>
<article class="detail">
    <div class="photo"><?php if ($product->image): ?><img src="<?= htmlspecialchars($product->image) ?>" alt="<?= htmlspecialchars($product->name) ?>"><?php else: ?><span>Chưa có ảnh</span><?php endif; ?></div>
    <div><small><?= htmlspecialchars($product->category_name ?? 'Sản phẩm') ?></small>
        <h1><?= htmlspecialchars($product->name) ?></h1>
        <p class="price"><?= storePrice($product->price) ?></p>
        <p class="description"><?= htmlspecialchars($product->description ?? '') ?></p>
        <form method="post" action="/Product/addToCart/<?= (int)$product->id ?>">
            <input type="hidden" name="cart_token" value="<?= $_SESSION['cart_token'] ?>">
            <button class="btn btn-primary">Thêm vào giỏ hàng</button>
        </form>
    </div>
</article>
<?php include __DIR__ . '/../shares/footer.php'; ?>
