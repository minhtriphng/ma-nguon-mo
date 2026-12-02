<?php
// Require SessionHelper và các file cần thiết
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/ProductModel.php';
require_once __DIR__ . '/../models/CategoryModel.php';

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
        $products = $this->productModel->getProducts();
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