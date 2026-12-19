<?php
class CategoryController {
    public function __construct(private CategoryModel $model) {}
    public function index(): void { render('categories/index', ['categories' => $this->model->all()]); }
    public function create(): void { render('categories/form', ['category' => null, 'errors' => []]); }
    public function store(): void {
        verify_csrf();
        $name = trim($_POST['name'] ?? ''); $description = trim($_POST['description'] ?? '');
        $errors = [];
        if ($name === '' || mb_strlen($name) > 100) $errors[] = 'Tên danh mục là bắt buộc và không quá 100 ký tự.';
        if ($errors) { render('categories/form', compact('errors') + ['category' => null, 'old' => $_POST]); return; }
        $this->model->create($name, $description);
        flash('success', 'Danh mục đã được tạo thành công.'); redirect('?page=categories');
    }
    public function edit(): void {
        $category = $this->model->find((int)($_GET['id'] ?? 0));
        if (!$category) { flash('error', 'Không tìm thấy danh mục.'); redirect('?page=categories'); }
        render('categories/form', ['category' => $category, 'errors' => []]);
    }
    public function update(): void {
        verify_csrf(); $id = (int)($_POST['id'] ?? 0);
        $name = trim($_POST['name'] ?? ''); $description = trim($_POST['description'] ?? '');
        $errors = [];
        if ($name === '' || mb_strlen($name) > 100) $errors[] = 'Tên danh mục là bắt buộc và không quá 100 ký tự.';
        $category = $this->model->find($id);
        if (!$category) { flash('error', 'Không tìm thấy danh mục.'); redirect('?page=categories'); }
        if ($errors) { render('categories/form', compact('category','errors') + ['old' => $_POST]); return; }
        $this->model->update($id, $name, $description);
        flash('success', 'Danh mục đã được cập nhật.'); redirect('?page=categories');
    }
    public function delete(): void {
        verify_csrf(); $this->model->delete((int)($_POST['id'] ?? 0));
        flash('success', 'Danh mục đã được xóa. Sản phẩm liên quan được chuyển về chưa phân loại.');
        redirect('?page=categories');
    }
}
