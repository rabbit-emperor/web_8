<?php
require_once __DIR__ . '/../models/ProductModel.php';
require_once __DIR__ . '/../models/FormHandler.php';

class ProductController {
    private $model;
    private $validator;

    public function __construct() {
        $this->model = new ProductModel();
        $this->validator = new FormHandler();
    }

    public function index() {
        // Отримуємо параметр сортування (Лаб 7)
        $sort = $_GET['sort'] ?? 'created_at';
        $products = $this->model->getAll($sort);
        
        include __DIR__ . '/../views/header.php';
        include __DIR__ . '/../views/list.php';
        include __DIR__ . '/../views/footer.php';
    }

    public function form($id = null) {
        $errors = [];
        $product = [];

        if ($id) {
            $product = $this->model->getById($id);
            if (!$product) die("Товар не знайдено");
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Мапинг полів форми (email -> contact_email)
            $data = $_POST;
            if (isset($data['email'])) { // Якщо в формі name="email"
                $data['contact_email'] = $data['email'];
            }

            // Валідація (Лаб 8 + правила Лаб 7)
            $errors = $this->validator->validate($data);

            if (empty($errors)) {
                $this->model->save($data);
                header("Location: index.php");
                exit;
            }
            $product = $data; // Зберегти введене
        }

        include __DIR__ . '/../views/header.php';
        include __DIR__ . '/../views/form.php';
        include __DIR__ . '/../views/footer.php';
    }

    public function delete() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
            $this->model->delete($_POST['id']);
        }
        header("Location: index.php");
    }
}