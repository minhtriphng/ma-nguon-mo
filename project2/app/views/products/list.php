<?php
$layout = 'storefront';
$pageTitle = 'Cửa hàng công nghệ';
include __DIR__ . '/../shares/header.php';
?>
<section class="hero">
    <h1>Cửa hàng<br>công nghệ.</h1>
    <a class="hero-link" href="#catalog">Khám phá sản phẩm <span aria-hidden="true">↘</span></a>
</section>
<section id="catalog">
    <div class="section-head"><h2>Sản phẩm <span class="count"><?= count($products) ?></span></h2>
    <?php if (SessionHelper::isAdmin()): ?><a class="btn btn-primary" href="/Product/add">+ Thêm sản phẩm</a><?php endif; ?></div>
    <nav class="filters" aria-label="Lọc sản phẩm theo danh mục">
        <a <?= $categoryId === 0 ? 'aria-current="true"' : '' ?> href="/Product?<?= htmlspecialchars(http_build_query(['q' => $search])) ?>#catalog">Tất cả</a>
        <?php foreach ($categories as $category): ?>
            <a <?= $categoryId === (int)$category->id ? 'aria-current="true"' : '' ?> href="/Product?<?= htmlspecialchars(http_build_query(['category' => $category->id, 'q' => $search])) ?>#catalog"><?= htmlspecialchars($category->name) ?></a>
        <?php endforeach; ?>
    </nav>
    <?php if ($search !== ''): ?><p>Kết quả cho “<?= htmlspecialchars($search) ?>” · <a href="/Product#catalog">Xóa bộ lọc</a></p><?php endif; ?>
    <div class="grid">
    <?php foreach ($products as $product): ?>
        <article class="tile">
            <a class="photo" href="/Product/show/<?= (int)$product->id ?>" aria-label="<?= htmlspecialchars($product->name) ?>">
                <?php if ($product->image): ?><img loading="lazy" src="<?= htmlspecialchars($product->image) ?>" alt="">
                <?php else: ?><span>Chưa có ảnh</span><?php endif; ?>
            </a>
            <div class="tile-body"><small><?= htmlspecialchars($product->category_name ?? 'Sản phẩm') ?></small>
                <h3><a href="/Product/show/<?= (int)$product->id ?>"><?= htmlspecialchars($product->name) ?></a></h3>
                <div class="buy"><strong><?= storePrice($product->price) ?></strong>
                    <form method="post" action="/Product/addToCart/<?= (int)$product->id ?>">
                        <input type="hidden" name="cart_token" value="<?= $_SESSION['cart_token'] ?>">
                        <button class="add-cart" aria-label="Thêm <?= htmlspecialchars($product->name) ?> vào giỏ" title="Thêm vào giỏ">+</button>
                    </form>
                </div>
                <?php if (SessionHelper::isAdmin()): ?><div class="actions">
                    <a href="/Product/edit/<?= (int)$product->id ?>">Sửa</a>
                    <form method="post" action="/Product/delete/<?= (int)$product->id ?>" onsubmit="return confirm('Xóa sản phẩm này?')">
                        <input type="hidden" name="token" value="<?= $_SESSION['cart_token'] ?>"><button class="text-danger">Xóa</button>
                    </form>
                </div><?php endif; ?>
            </div>
        </article>
    <?php endforeach; ?>
    </div>
    <?php if (!$products): ?><div class="empty"><?= $search !== '' || $categoryId ? 'Không tìm thấy sản phẩm phù hợp.' : 'Cửa hàng chưa có sản phẩm.' ?>
        <?php if ($search !== '' || $categoryId): ?><a href="/Product#catalog">Xem tất cả sản phẩm</a><?php endif; ?></div><?php endif; ?>
</section>
<?php include __DIR__ . '/../shares/footer.php'; ?>
