<?php
require_once __DIR__ . '/store.php';
$cartCount = array_sum(array_column($_SESSION['cart'] ?? [], 'quantity'));
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($pageTitle ?? 'Cửa hàng') ?> · Tần Số</title>
    <link rel="stylesheet" href="/public/css/products.css">
</head>
<body>
<a class="skip" href="#main">Đến nội dung</a>
<header class="mast"><div class="wrap mast-inner">
    <a href="/Product" class="brand"><span class="wave" aria-hidden="true"><i></i><i></i><i></i><i></i><i></i></span>Tần Số<span class="brand-dot">.</span></a>
    <nav aria-label="Điều hướng chính"><a href="/Product">Cửa hàng</a><a href="/Category">Danh mục</a></nav>
    <div class="tools">
        <form class="search" role="search" action="/Product#catalog">
            <input type="search" name="q" aria-label="Tìm sản phẩm" placeholder="Tìm sản phẩm…" value="<?= htmlspecialchars($search ?? '') ?>">
            <button aria-label="Tìm kiếm"><span class="lens"></span></button>
        </form>
        <?php if (SessionHelper::isLoggedIn()): ?>
            <details class="account"><summary><?= htmlspecialchars($_SESSION['username']) ?></summary><form method="post" action="/Account/logout">
                <input type="hidden" name="token" value="<?= htmlspecialchars($_SESSION['cart_token']) ?>"><button>Đăng xuất</button>
            </form></details>
        <?php else: ?><a href="/Account/login">Đăng nhập</a><?php endif; ?>
        <a class="bag" href="/Product/cart">Giỏ hàng <b><?= (int) $cartCount ?></b></a>
    </div>
</div></header>
<main id="main" class="wrap <?= htmlspecialchars($layout ?? 'page') ?>">
