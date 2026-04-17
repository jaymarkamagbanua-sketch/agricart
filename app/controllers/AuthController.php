<?php
class AuthController extends Controller {
    private UserModel $um;
    public function __construct() { $this->um=new UserModel(); }

    public function login(): void {
        $this->requireGuest(); $err=null;
        if($this->isPost()) {
            verifyCsrf();
            $u=$this->um->findByEmail($this->post('email',''));
            if($u && $this->um->verifyPassword($this->post('password',''),$u['password'])) {
                if($u['status']!=='active') { $err='Account suspended.'; }
                else {
                    $_SESSION['user_id']=$u['id']; $_SESSION['user_name']=$u['name'];
                    $_SESSION['user_email']=$u['email']; $_SESSION['user_role']=$u['role'];
                    $_SESSION['user_avatar']=$u['avatar']??'default.png';
                    $red=$_SESSION['after_login']??null; unset($_SESSION['after_login']);
                    $this->redirect($red ? ltrim(parse_url($red,PHP_URL_PATH),'/') : dashboardPath());
                }
            } else { $err='Invalid email or password.'; }
        }
        $this->view('auth/login',['title'=>'Sign In','err'=>$err],'auth');
    }

    public function register(): void {
        $this->requireGuest(); $err=null;
        if($this->isPost()) {
            verifyCsrf();
            $pw=$this->post('password',''); $role=$this->post('role','buyer');
            if(strlen($pw)<6)                              { $err='Password must be at least 6 characters.'; }
            elseif($pw!==$this->post('confirm_password','')){ $err='Passwords do not match.'; }
            elseif($this->um->findByEmail($this->post('email',''))) { $err='Email already registered.'; }
            elseif(!in_array($role,['buyer','seller']))     { $err='Invalid role.'; }
            else {
                $this->um->create(['name'=>$this->post('name'),'email'=>$this->post('email'),'password'=>$pw,'role'=>$role,'email_verified'=>1,'status'=>'active']);
                $this->flash('success','Account created! Please sign in.');
                $this->redirect('auth/login');
            }
        }
        $this->view('auth/register',['title'=>'Create Account','err'=>$err],'auth');
    }

    public function logout(): void { session_destroy(); $this->redirect('auth/login'); }
}
