<?php
declare(strict_types=1);

class AuthController {
    public function __construct(private UserModel $users, private RateLimiter $limiter) {}

    public function login(): void {
        if (Auth::check()) redirect('?page=products');
        $errors=[]; $ip=$_SERVER['REMOTE_ADDR'] ?? 'unknown';
        if ($_SERVER['REQUEST_METHOD']==='POST') verify_csrf();
        $status=$this->limiter->status($ip);
        if ($status['blocked']) {
            $errors[]='Đã đăng nhập quá nhiều lần. Vui lòng thử lại sau '.(int)ceil($status['remaining']/60).' phút.';
        } elseif ($_SERVER['REQUEST_METHOD']==='POST') {
            $login=trim($_POST['login'] ?? ''); $password=$_POST['password'] ?? '';
            $user=$this->users->findByLogin($login);
            if ($user && password_verify($password,$user['password'])) {
                $this->limiter->reset($ip);
                Auth::login($user);
                if (!empty($_POST['remember_me'])) Auth::rememberMe((int)$user['id']);
                flash('success','Đăng nhập thành công. Chào mừng bạn!');
                redirect('?page=products');
            }
            $status=$this->limiter->failed($ip);
            $errors[]=$status['blocked']
                ? 'Đã đăng nhập quá nhiều lần. Vui lòng thử lại sau 15 phút.'
                : 'Tên đăng nhập/email hoặc mật khẩu không chính xác. Còn '.(5-(int)$status['attempts']).' lần thử.';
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
