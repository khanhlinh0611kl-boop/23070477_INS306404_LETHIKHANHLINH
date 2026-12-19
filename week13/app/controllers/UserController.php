<?php
declare(strict_types=1);

class UserController {
    public function __construct(private UserModel $users) {}
    public function profile(): void {
        $user=Auth::user();
        if (!$user) redirect('?page=login');
        $errors=[];
        if ($_SERVER['REQUEST_METHOD']==='POST') {
            verify_csrf(); $email=trim($_POST['email'] ?? '');
            if (!filter_var($email,FILTER_VALIDATE_EMAIL) || mb_strlen($email)>100) $errors[]='Email không hợp lệ.';
            $existing=$this->users->findByEmail($email);
            if ($existing && (int)$existing['id']!==(int)$user['id']) $errors[]='Email đã được tài khoản khác sử dụng.';
            if (!$errors) {
                $this->users->updateEmail((int)$user['id'],$email);
                flash('success','Email đã được cập nhật.'); redirect('?page=profile');
            }
        }
        render('user/profile',['user'=>$user,'errors'=>$errors,'old'=>$_POST]);
    }
    public function changePassword(): void {
        $user=Auth::user(); if (!$user) redirect('?page=login');
        $errors=[];
        if ($_SERVER['REQUEST_METHOD']==='POST') {
            verify_csrf();
            $current=$_POST['current_password'] ?? ''; $new=$_POST['new_password'] ?? '';
            $confirm=$_POST['confirm_password'] ?? '';
            if (!password_verify($current,$user['password'])) $errors[]='Mật khẩu hiện tại không chính xác.';
            if (strlen($new)<8) $errors[]='Mật khẩu mới phải có ít nhất 8 ký tự.';
            if ($new!==$confirm) $errors[]='Mật khẩu xác nhận không khớp.';
            if (!$errors) {
                $this->users->updatePassword((int)$user['id'],password_hash($new,PASSWORD_DEFAULT));
                flash('success','Đổi mật khẩu thành công.'); redirect('?page=profile');
            }
        }
        render('user/change-password',['errors'=>$errors]);
    }
}
