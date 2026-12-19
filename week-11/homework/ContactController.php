<?php

namespace App\Controllers;

use App\Models\ContactModel;

class ContactController
{
    private ContactModel $model;

    public function __construct()
    {
        $this->model = new ContactModel();
    }

    public function index(): void
    {
        $search = trim((string) (filter_input(INPUT_GET, 'q', FILTER_UNSAFE_RAW) ?? ''));
        $sort   = (string) (filter_input(INPUT_GET, 'sort', FILTER_UNSAFE_RAW) ?? 'created_at');
        $dir    = strtoupper((string) (filter_input(INPUT_GET, 'dir', FILTER_UNSAFE_RAW) ?? 'DESC'));
        $dir    = $dir === 'ASC' ? 'ASC' : 'DESC';

        $contacts = $this->model->getAll($search, $sort, $dir);

        $this->view('contacts/index', [
            'title'    => 'Danh sách liên hệ',
            'contacts' => $contacts,
            'search'   => $search,
            'sort'     => $sort,
            'dir'      => $dir,
        ]);
    }

    public function create(): void
    {
        $this->view('contacts/create', [
            'title'  => 'Thêm liên hệ mới',
            'groups' => ContactModel::GROUPS,
            'errors' => [],
            'old'    => [
                'name'       => '',
                'email'      => '',
                'phone'      => '',
                'group_name' => 'Chung',
                'notes'      => '',
            ],
        ]);
    }

    public function store(): void
    {
        $input = $this->sanitizeInput();
        $errors = $this->validateInput($input);

        if (empty($errors) && $this->model->emailExists($input['email'])) {
            $errors[] = 'Địa chỉ email đã tồn tại trong hệ thống.';
        }

        if (!empty($errors)) {
            $this->view('contacts/create', [
                'title'  => 'Thêm liên hệ mới',
                'groups' => ContactModel::GROUPS,
                'errors' => $errors,
                'old'    => $input,
            ]);
            return;
        }

        $this->model->create([
            'name'       => $input['name'],
            'email'      => $input['email'],
            'phone'      => $input['phone'] !== '' ? $input['phone'] : null,
            'group_name' => $input['group_name'],
            'notes'      => $input['notes'] !== '' ? $input['notes'] : null,
        ]);

        $this->flash('success', 'Đã thêm liên hệ thành công!');
        $this->redirect('index.php');
    }

    public function edit(): void
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        $contact = ($id && $id > 0) ? $this->model->findById((int) $id) : null;

        if (!$contact) {
            $this->renderNotFound();
            return;
        }

        $this->view('contacts/edit', [
            'title'   => 'Chỉnh sửa liên hệ',
            'groups'  => ContactModel::GROUPS,
            'contact' => $contact,
            'errors'  => [],
        ]);
    }

    public function update(): void
    {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        $contact = ($id && $id > 0) ? $this->model->findById((int) $id) : null;

        if (!$contact) {
            $this->renderNotFound();
            return;
        }

        $input = $this->sanitizeInput();
        $errors = $this->validateInput($input);

        if (empty($errors) && $this->model->emailExists($input['email'], (int) $id)) {
            $errors[] = 'Địa chỉ email đã được sử dụng bởi liên hệ khác.';
        }

        if (!empty($errors)) {
            $merged = array_merge($contact, $input);
            $this->view('contacts/edit', [
                'title'   => 'Chỉnh sửa liên hệ',
                'groups'  => ContactModel::GROUPS,
                'contact' => $merged,
                'errors'  => $errors,
            ]);
            return;
        }

        $this->model->update((int) $id, [
            'name'       => $input['name'],
            'email'      => $input['email'],
            'phone'      => $input['phone'] !== '' ? $input['phone'] : null,
            'group_name' => $input['group_name'],
            'notes'      => $input['notes'] !== '' ? $input['notes'] : null,
        ]);

        $this->flash('success', 'Đã cập nhật liên hệ thành công!');
        $this->redirect('index.php');
    }

    public function delete(): void
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT)
            ?: filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

        if (!$id || $id <= 0) {
            $this->flash('error', 'ID liên hệ không hợp lệ.');
            $this->redirect('index.php');
        }

        if (strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            $deleted = $this->model->delete((int) $id);
            $this->flash(
                $deleted ? 'success' : 'error',
                $deleted ? 'Đã xóa liên hệ thành công!' : 'Không tìm thấy liên hệ để xóa.'
            );
            $this->redirect('index.php');
        }

        $contact = $this->model->findById((int) $id);
        if (!$contact) {
            $this->renderNotFound();
            return;
        }

        $this->view('contacts/delete', [
            'title'   => 'Xác nhận xóa liên hệ',
            'contact' => $contact,
        ]);
    }

    private function sanitizeInput(): array
    {
        $group = trim((string) (filter_input(INPUT_POST, 'group_name', FILTER_UNSAFE_RAW) ?? 'Chung'));
        if (!in_array($group, ContactModel::GROUPS, true)) {
            $group = 'Chung';
        }

        return [
            'name'       => trim((string) (filter_input(INPUT_POST, 'name', FILTER_UNSAFE_RAW) ?? '')),
            'email'      => trim((string) (filter_input(INPUT_POST, 'email', FILTER_UNSAFE_RAW) ?? '')),
            'phone'      => trim((string) (filter_input(INPUT_POST, 'phone', FILTER_UNSAFE_RAW) ?? '')),
            'group_name' => $group,
            'notes'      => trim((string) (filter_input(INPUT_POST, 'notes', FILTER_UNSAFE_RAW) ?? '')),
        ];
    }

    private function validateInput(array $input): array
    {
        $errors = [];
        if ($input['name'] === '') {
            $errors[] = 'Tên không được để trống.';
        }
        if ($input['email'] === '' || !filter_var($input['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Email không hợp lệ.';
        }
        return $errors;
    }

    private function view(string $template, array $data = []): void
    {
        $flashMessage = $_SESSION['message'] ?? null;
        $flashType    = $_SESSION['message_type'] ?? 'success';
        unset($_SESSION['message'], $_SESSION['message_type']);

        extract($data, EXTR_SKIP);
        $viewPath = dirname(__DIR__) . '/views/' . $template . '.php';
        $layoutPath = dirname(__DIR__) . '/views/layout.php';

        require $layoutPath;
    }

    private function renderNotFound(): void
    {
        http_response_code(404);
        $this->view('contacts/not_found', [
            'title' => 'Không tìm thấy liên hệ',
        ]);
    }

    private function flash(string $type, string $message): void
    {
        $_SESSION['message_type'] = $type;
        $_SESSION['message']      = $message;
    }

    private function redirect(string $location): never
    {
        header('Location: ' . $location);
        exit;
    }
}
