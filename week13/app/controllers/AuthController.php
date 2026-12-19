<?php
declare(strict_types=1);

class AuthController {
    public function __construct(private UserModel $users) {}

    public function login(): void {
        if (Auth::check()) redirect('?page=products');
        $errors=[];
        if ($_SERVER['REQUEST_METHOD']==='POST') {
            verify_csrf();
            $login=trim($_POST['login'] ?? ''); $password=$_POST['password'] ?? '';
            $user=$this->users->findByLogin($login);
            if ($user && password_verify($password,$user['password'])) {
                Auth::login($user);
                if (!empty($_POST['remember_me'])) Auth::rememberMe((int)$user['id']);
                flash('success','Đăng nhập thành công. Chào mừng bạn!');
                redirect('?page=products');
            }
            $errors[]='Tên đăng nhập/email hoặc mật khẩu không chính xác.';
        }
        render('auth/login',['errors'=>$errors,'old'=>$_POST]);
    }

    public function register(): void {
        if (Auth::check()) redirect('?page=products');
        $errors=[];
        if ($_SERVER['REQUEST_METHOD']==='POST') {
            verify_csrf();
            $username=trim($_POST['username'] ?? ''); $email=trim($_POST['email'] ?? '');
            $password=$_POST['password'] ?? ''; $confirm=$_POST['confirm_password'] ?? '';
            if (!preg_match('/^[A-Za-z0-9_]{3,50}$/',$username)) $errors[]='Username phải có 3–50 ký tự, chỉ gồm chữ, số và dấu gạch dưới.';
            if (!filter_var($email,FILTER_VALIDATE_EMAIL) || mb_strlen($email)>100) $errors[]='Email không hợp lệ.';
            if (strlen($password)<8) $errors[]='Mật khẩu phải có ít nhất 8 ký tự.';
            if ($password!==$confirm) $errors[]='Mật khẩu xác nhận không khớp.';
            if ($this->users->findByUsername($username)) $errors[]='Username đã được sử dụng.';
            if ($this->users->findByEmail($email)) $errors[]='Email đã được sử dụng.';
            if (!$errors) {
                try {
                    $this->users->create($username,$email,password_hash($password,PASSWORD_DEFAULT));
                    flash('success','Đăng ký thành công. Vui lòng đăng nhập.');
                    redirect('?page=login');
                } catch (PDOException $e) { $errors[]='Không thể tạo tài khoản. Username hoặc email có thể đã tồn tại.'; }
            }
        }
        render('auth/register',['errors'=>$errors,'old'=>$_POST]);
    }

    public function logout(): void {
        verify_csrf(); Auth::logout(); session_start();
        flash('success','Bạn đã đăng xuất.');
        redirect('?page=login');
    }
}
