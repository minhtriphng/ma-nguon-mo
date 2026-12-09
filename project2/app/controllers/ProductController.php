<?php
// Require SessionHelper và các file cần thiết
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/ProductModel.php';
require_once __DIR__ . '/../models/CategoryModel.php';
require_once __DIR__ . '/../models/OrderModel.php';

class ProductController
{
    private $productModel;
    private $db;

    public function __construct()
    {
        $this->db = (new Database())->getConnection();
        $this->productModel = new ProductModel($this->db);
    }

    public function index()
    {
        $search = trim((string) filter_input(INPUT_GET, 'q'));
        $categoryId = max(0, (int) filter_input(INPUT_GET, 'category', FILTER_VALIDATE_INT));
        $categories = (new CategoryModel($this->db))->getCategories();
        $products = $this->productModel->getProducts($search, $categoryId);
        // Sử dụng __DIR__ để đảm bảo đường dẫn luôn đúng
        include __DIR__ . '/../views/products/list.php';
    }

    public function show($id)
    {
        $product = $this->productModel->getProductById($id);

        if ($product) {
            include __DIR__ . '/../views/products/show.php';
        } else {
            echo "Không thấy sản phẩm.";
        }
    }

    public function add()
    {
        $categories = (new CategoryModel($this->db))->getCategories();
        include __DIR__ . '/../views/products/add.php';
    }

    public function cart()
    {
        $cart = $_SESSION['cart'] ?? [];
        $error = $_SESSION['cart_error'] ?? '';
        unset($_SESSION['cart_error']);
        include __DIR__ . '/../views/products/cart.php';
    }

    public function addToCart($id = null)
    {
        if (!$this->validCartPost()) {
            return;
        }

        $id = filter_var($id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 2147483647]]);
        $product = $id ? $this->productModel->getProductById($id) : false;
        if (!$product) {
            $_SESSION['cart_error'] = 'Không tìm thấy sản phẩm.';
        } else {
            $quantity = ($_SESSION['cart'][$id]['quantity'] ?? 0) + 1;
            if ($quantity > 999) {
                $_SESSION['cart_error'] = 'Mỗi sản phẩm được đặt tối đa 999 đơn vị.';
            } else {
                $_SESSION['cart'][$id] ??= [
                    'name' => $product->name,
                    'price' => $product->price,
                    'image' => $product->image,
                ];
                $_SESSION['cart'][$id]['quantity'] = $quantity;
            }
        }

        header('Location: /Product/cart', true, 303);
    }

    public function updateCart($id = null)
    {
        if (!$this->validCartPost()) {
            return;
        }

        $quantity = filter_input(INPUT_POST, 'quantity', FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1, 'max_range' => 999],
        ]);
        if (!isset($_SESSION['cart'][$id])) {
            $_SESSION['cart_error'] = 'Sản phẩm này không có trong giỏ hàng.';
        } elseif (!$quantity) {
            $_SESSION['cart_error'] = 'Vui lòng nhập số lượng từ 1 đến 999.';
        } else {
            $_SESSION['cart'][$id]['quantity'] = $quantity;
        }

        header('Location: /Product/cart', true, 303);
    }

    public function removeFromCart($id = null)
    {
        if (!$this->validCartPost()) {
            return;
        }

        unset($_SESSION['cart'][$id]);
        header('Location: /Product/cart', true, 303);
    }

    public function checkout()
    {
        if (empty($_SESSION['cart'])) {
            header('Location: /Product/cart');
            return;
        }

        include __DIR__ . '/../views/products/checkout.php';
    }

    public function processCheckout()
    {
        if (!$this->validCartPost()) {
            return;
        }

        $cart = $_SESSION['cart'] ?? [];
        if (!$cart) {
            header('Location: /Product/cart', true, 303);
            return;
        }

        $name = trim((string) filter_input(INPUT_POST, 'name'));
        $phone = trim((string) filter_input(INPUT_POST, 'phone'));
        $address = trim((string) filter_input(INPUT_POST, 'address'));
        $phoneDigits = strlen(preg_replace('/[^0-9]/', '', $phone));
        if (!preg_match('/^.{1,255}$/us', $name) ||
            $phoneDigits < 7 || $phoneDigits > 15 || strlen($phone) > 20 ||
            !preg_match('/^\+?[0-9() .-]+$/D', $phone) ||
            !preg_match('/^.{1,1000}$/us', $address)) {
            http_response_code(422);
            $error = 'Vui lòng nhập họ tên, số điện thoại và địa chỉ giao hàng hợp lệ.';
            include __DIR__ . '/../views/products/checkout.php';
            return;
        }

        try {
            $orderId = (new OrderModel($this->db))->create($name, $phone, $address, $cart);
        } catch (PDOException $exception) {
            error_log($exception->getMessage());
            http_response_code(500);
            $error = 'Chưa lưu được đơn hàng. Vui lòng thử lại.';
            include __DIR__ . '/../views/products/checkout.php';
            return;
        }

        unset($_SESSION['cart'], $_SESSION['cart_error']);
        $_SESSION['last_order_id'] = $orderId;
        header('Location: /Product/orderConfirmation', true, 303);
    }

    public function orderConfirmation()
    {
        $orderId = $_SESSION['last_order_id'] ?? null;
        if (!$orderId) {
            header('Location: /Product');
            return;
        }

        include __DIR__ . '/../views/products/orderConfirmation.php';
    }

    private function validCartPost()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Allow: POST');
            http_response_code(405);
            return false;
        }

        $token = filter_input(INPUT_POST, 'cart_token');
        if (!is_string($token) || !hash_equals($_SESSION['cart_token'], $token)) {
            http_response_code(403);
            echo 'Yêu cầu không hợp lệ. Vui lòng tải lại trang.';
            return false;
        }

        return true;
    }

    public function save()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $name = $_POST['name'] ?? '';
            $description = $_POST['description'] ?? '';
            $price = $_POST['price'] ?? '';
            $category_id = $_POST['category_id'] ?? null;

            $image = null;
            try {
                $image = $this->uploadImage();
                $result = $this->productModel->addProduct($name, $description, $price, $category_id, $image);
            } catch (RuntimeException $error) {
                if ($image !== null) {
                    unlink(__DIR__ . '/../..' . $image);
                }
                echo $error instanceof PDOException ? 'Không lưu được sản phẩm.' : htmlspecialchars($error->getMessage());
                return;
            }

            if (is_array($result)) {
                // Nếu có lỗi, load lại form và truyền mảng $errors
                if ($image !== null) {
                    unlink(__DIR__ . '/../..' . $image);
                }
                $errors = $result;
                $categories = (new CategoryModel($this->db))->getCategories();
                include __DIR__ . '/../views/products/add.php';
            } else {
                // Thành công thì chuyển về trang danh sách (Đã xóa chữ /webbanhang)
                header('Location: /Product');
                exit();
            }
        }
    }

    public function edit($id)
    {
        $product = $this->productModel->getProductById($id);
        $categories = (new CategoryModel($this->db))->getCategories();

        if ($product) {
            include __DIR__ . '/../views/products/edit.php';
        } else {
            echo "Không thấy sản phẩm.";
        }
    }

    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id = $_POST['id'];
            $name = $_POST['name'];
            $description = $_POST['description'];
            $price = $_POST['price'];
            $category_id = $_POST['category_id'];

            $image = null;
            try {
                $image = $this->uploadImage();
                $edit = $this->productModel->updateProduct($id, $name, $description, $price, $category_id, $image);
            } catch (RuntimeException $error) {
                if ($image !== null) {
                    unlink(__DIR__ . '/../..' . $image);
                }
                echo $error instanceof PDOException ? 'Không lưu được sản phẩm.' : htmlspecialchars($error->getMessage());
                return;
            }

            if ($edit) {
                header('Location: /Product');
                exit();
            } else {
                echo "Đã xảy ra lỗi khi lưu sản phẩm.";
            }
        }
    }

    private function uploadImage()
    {
        $file = $_FILES['image'] ?? null;
        if (!$file || $file['error'] === UPLOAD_ERR_NO_FILE) {
            return null;
        }
        if ($file['error'] !== UPLOAD_ERR_OK || $file['size'] > 2 * 1024 * 1024) {
            throw new RuntimeException('Không tải được ảnh. Dung lượng tối đa là 2 MB.');
        }
        $info = @getimagesize($file['tmp_name']);
        $extensions = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/gif' => 'gif'];
        $extension = $extensions[$info['mime'] ?? ''] ?? null;
        if (!$extension) {
            throw new RuntimeException('Vui lòng chọn ảnh JPG, PNG hoặc GIF.');
        }
        $directory = __DIR__ . '/../../public/uploads';
        if (!is_dir($directory) && !mkdir($directory, 0755, true) && !is_dir($directory)) {
            throw new RuntimeException('Không tạo được thư mục ảnh.');
        }
        $name = bin2hex(random_bytes(16)) . '.' . $extension;
        if (!move_uploaded_file($file['tmp_name'], $directory . '/' . $name)) {
            throw new RuntimeException('Không lưu được ảnh.');
        }
        return '/public/uploads/' . $name;
    }

    public function delete($id)
    {
        if ($this->productModel->deleteProduct($id)) {
            header('Location: /Product');
            exit();
        } else {
            echo "Đã xảy ra lỗi khi xóa sản phẩm.";
        }
    }
}
?>
