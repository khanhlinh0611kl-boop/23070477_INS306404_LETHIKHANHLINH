<?php
class ProductController {
    private string $uploadDir;
    public function __construct(private ProductModel $model, private CategoryModel $categories) {
        $this->uploadDir = __DIR__ . '/../../public/uploads/';
    }
    public function index(): void {
        $search = trim($_GET['search'] ?? ''); $categoryId = max(0, (int)($_GET['category_id'] ?? 0));
        $page = max(1, (int)($_GET['p'] ?? 1)); $perPage = 10;
        $total = $this->model->count($search, $categoryId);
        $pages = max(1, (int)ceil($total / $perPage)); $page = min($page, $pages);
        render('products/index', ['products'=>$this->model->paginate($page,$perPage,$search,$categoryId),
            'categories'=>$this->categories->all(), 'search'=>$search, 'categoryId'=>$categoryId,
            'page'=>$page, 'pages'=>$pages, 'total'=>$total]);
    }
    public function create(): void { render('products/form', ['product'=>null,'categories'=>$this->categories->all(),'errors'=>[]]); }
    private function uploadImage(?string $current = null): ?string {
        if (empty($_FILES['image']['name'])) return $current;
        $file = $_FILES['image'];
        if ($file['error'] !== UPLOAD_ERR_OK) throw new RuntimeException('Không thể tải ảnh lên. Mã lỗi: ' . $file['error']);
        if ($file['size'] > 2 * 1024 * 1024) throw new RuntimeException('Ảnh không được vượt quá 2 MB.');
        $allowed = ['image/jpeg'=>['jpg','jpeg'], 'image/png'=>['png'], 'image/gif'=>['gif']];
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($file['tmp_name']);
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $imageInfo = @getimagesize($file['tmp_name']);
        if (!isset($allowed[$mime]) || !in_array($ext, $allowed[$mime], true) || $imageInfo === false
            || !isset($imageInfo['mime']) || $imageInfo['mime'] !== $mime) {
            throw new RuntimeException('Chỉ chấp nhận ảnh JPEG, PNG hoặc GIF hợp lệ.');
        }
        if (!is_dir($this->uploadDir) && !mkdir($this->uploadDir, 0755, true)) throw new RuntimeException('Không tạo được thư mục uploads.');
        $filename = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        if (!move_uploaded_file($file['tmp_name'], $this->uploadDir . $filename)) throw new RuntimeException('Lưu ảnh thất bại.');
        if ($current && is_file($this->uploadDir . basename($current))) @unlink($this->uploadDir . basename($current));
        return $filename;
    }
    public function store(): void {
        verify_csrf();
        $d = ['name'=>trim($_POST['name'] ?? ''),'description'=>trim($_POST['description'] ?? ''),
            'price'=>$_POST['price'] ?? '', 'category_id'=>(int)($_POST['category_id'] ?? 0), 'image'=>null];
        $errors = $this->validate($d);
        try { if (!$errors) { $d['image']=$this->uploadImage(); $this->model->create($d); flash('success','Sản phẩm đã được tạo thành công.'); redirect('?page=products'); } }
        catch (RuntimeException $e) { $errors[]=$e->getMessage(); }
        render('products/form',['product'=>null,'categories'=>$this->categories->all(),'errors'=>$errors,'old'=>$_POST]);
    }
    public function edit(): void {
        $product=$this->model->find((int)($_GET['id'] ?? 0));
        if (!$product) { flash('error','Không tìm thấy sản phẩm.'); redirect('?page=products'); }
        render('products/form',['product'=>$product,'categories'=>$this->categories->all(),'errors'=>[]]);
    }
    public function update(): void {
        verify_csrf(); $id=(int)($_POST['id'] ?? 0); $product=$this->model->find($id);
        if (!$product) { flash('error','Không tìm thấy sản phẩm.'); redirect('?page=products'); }
        $d=['name'=>trim($_POST['name'] ?? ''),'description'=>trim($_POST['description'] ?? ''),
            'price'=>$_POST['price'] ?? '', 'category_id'=>(int)($_POST['category_id'] ?? 0), 'image'=>$product['image']];
        $errors=$this->validate($d);
        try {
            if (!$errors) { $d['image']=$this->uploadImage($product['image']); $this->model->update($id,$d); flash('success','Sản phẩm đã được cập nhật.'); redirect('?page=products'); }
        } catch (RuntimeException $e) { $errors[]=$e->getMessage(); }
        render('products/form',['product'=>$product,'categories'=>$this->categories->all(),'errors'=>$errors,'old'=>$_POST]);
    }
    private function validate(array $d): array {
        $errors=[];
        if ($d['name']==='' || mb_strlen($d['name'])>200) $errors[]='Tên sản phẩm là bắt buộc (tối đa 200 ký tự).';
        if (!is_numeric($d['price']) || (float)$d['price']<0 || (float)$d['price']>99999999.99) $errors[]='Giá phải là số hợp lệ, không âm.';
        if ($d['category_id']>0 && !$this->categories->find($d['category_id'])) $errors[]='Danh mục không hợp lệ.';
        return $errors;
    }
    public function delete(): void {
        verify_csrf(); $id=(int)($_POST['id'] ?? 0); $product=$this->model->find($id);
        if ($product && $product['image'] && is_file($this->uploadDir . basename($product['image']))) @unlink($this->uploadDir . basename($product['image']));
        $this->model->delete($id); flash('success','Sản phẩm đã được xóa.'); redirect('?page=products');
    }
    public function show(): void {
        $product=$this->model->find((int)($_GET['id'] ?? 0));
        if (!$product) { flash('error','Không tìm thấy sản phẩm.'); redirect('?page=products'); }
        render('products/show',['product'=>$product]);
    }
}
