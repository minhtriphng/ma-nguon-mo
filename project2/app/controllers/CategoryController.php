<?php
// Require SessionHelper và các file cần thiết
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/CategoryModel.php';

class CategoryController
{
    private $categoryModel;
    private $db;

    public function __construct()
    {
        $this->db = (new Database())->getConnection();
        $this->categoryModel = new CategoryModel($this->db);
    }

    public function index()
    {
        $this->list();
    }

    public function add()
    {
        $this->form(null);
    }

    public function edit($id)
    {
        $category = $this->categoryModel->find($id);
        if (!$category) {
            http_response_code(404);
            echo 'Không tìm thấy danh mục.';
            return;
        }
        $this->form($category);
    }

    private function form($category)
    {
        $id = $category->id ?? null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $description = trim($_POST['description'] ?? '');
            if ($name !== '' && preg_match('/^.{1,100}$/us', $name)) {
                $this->categoryModel->save($name, $description, $id);
                header('Location: /Category', true, 303);
                return;
            }
            $error = 'Tên danh mục cần có từ 1 đến 100 ký tự.';
        }
        include __DIR__ . '/../views/category/form.php';
    }

    public function delete($id)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            return;
        }
        $this->categoryModel->delete($id);
        header('Location: /Category', true, 303);
    }

    public function list()
    {
        $categories = $this->categoryModel->getCategories();
        include __DIR__ . '/../views/category/list.php';
    }
}
?>