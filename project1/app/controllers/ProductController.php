<?php
// Sử dụng __DIR__ để lấy đường dẫn tuyệt đối, đảm bảo không bao giờ sai đường dẫn
require_once __DIR__ . '/../models/ProductModel.php';

class ProductController
{
    private $products = [];

    public function __construct()
    {
        // Bật session nếu chưa được bật (tránh lỗi header)
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (!isset($_SESSION['products'])) {
            $_SESSION['products'] = [new ProductModel(1, "Sản phẩm mẫu test", "Mô tả sản phẩm mẫu", 150000)];
        }
        $this->products = $_SESSION['products'];
    }

    public function index()
    {
        $this->list();
    }

    public function list()
    {
        $products = $this->products;
        // Sửa đường dẫn include dùng __DIR__
        include __DIR__ . '/../views/product/list.php';
    }

    public function add()
    {
        $this->form();
    }

    public function edit($id = null)
    {
        foreach ($this->products as $product) {
            if ((string) $product->getID() === $id) {
                $this->form($product);
                return;
            }
        }
        http_response_code(404);
        echo 'Không tìm thấy sản phẩm để sửa.';
    }

    private function form($product = null)
    {
        $editing = $product !== null;
        $name = $editing ? $product->getName() : '';
        $description = $editing ? $product->getDescription() : '';
        $price = $editing ? $product->getPrice() : '';
        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $field = static function ($key) {
                return is_string($_POST[$key] ?? null) ? trim($_POST[$key]) : '';
            };
            $name = $field('name');
            $description = $field('description');
            $price = $field('price');
            if (!preg_match('/^.{10,100}$/usD', $name)) {
                $errors[] = 'Tên sản phẩm phải có từ 10 đến 100 ký tự.';
            }
            if ($description === '') {
                $errors[] = 'Vui lòng nhập mô tả sản phẩm.';
            }
            if (!is_numeric($price) || !is_finite((float) $price) || $price <= 0) {
                $errors[] = 'Giá phải là một số lớn hơn 0.';
            }
            if (!$errors) {
                if ($editing) {
                    $product->setName($name);
                    $product->setDescription($description);
                    $product->setPrice($price);
                } else {
                    $id = 1;
                    foreach ($this->products as $item) {
                        $id = max($id, $item->getID() + 1);
                    }
                    $this->products[] = new ProductModel($id, $name, $description, $price);
                }
                $_SESSION['products'] = $this->products;
                header('Location: ' . appUrl('Product/list'), true, 303);
                exit;
            }
        }
        $view = $editing ? 'edit.php' : 'add.php';
        include __DIR__ . '/../views/product/' . $view;
    }

    public function delete($id = null)
    {
        foreach ($this->products as $key => $product) {
            if ($product->getID() == $id) {
                unset($this->products[$key]);
                break;
            }
        }

        $this->products = array_values($this->products);
        $_SESSION['products'] = $this->products;

        header('Location: ' . appUrl('Product/list'), true, 303);
        exit();
    }
}