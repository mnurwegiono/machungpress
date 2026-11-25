<?php
class Controller {
    public function view($view, $data = []) {
        if (!empty($data)) {
            extract($data);
        }
        
        $viewFile = __DIR__ . '/../views/' . $view . '.php';
        if (file_exists($viewFile)) {
            require_once $viewFile;
        } else {
            die("View $view does not exist.");
        }
    }

    public function model($model) {
        $modelFile = __DIR__ . '/../models/' . $model . '.php';
        if (file_exists($modelFile)) {
            require_once $modelFile;
            return new $model();
        } else {
            die("Model $model does not exist.");
        }
    }
    public function __construct() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Csrf::validatePost();
        }
    }
}
