<?php
class Controller {
    public function view(string $view, array $data=[], string $layout='main'): void {
        extract($data);
        $vf = BASE_PATH.'/app/views/'.str_replace('.','/','.$view').'.php';
        // strip leading dot from str_replace artifact
        $vf = BASE_PATH.'/app/views/'.str_replace('.','/',$view).'.php';
        $lf = BASE_PATH.'/app/views/layouts/'.$layout.'.php';
        if (!file_exists($vf)) die("View not found: $view");
        ob_start(); require $vf; $content = ob_get_clean();
        if ($layout && file_exists($lf)) require $lf;
        else echo $content;
    }
    protected function redirect(string $p): void { 
        if (filter_var($p, FILTER_VALIDATE_URL)) {
            header('Location:' . $p);
        } else {
            header('Location:' . BASE_URL . '/' . ltrim($p, '/'));
        }
        exit; 
    }
    protected function json(array $d, int $c=200): void { http_response_code($c); header('Content-Type:application/json'); echo json_encode($d); exit; }
    protected function isPost(): bool { return $_SERVER['REQUEST_METHOD']==='POST'; }
    protected function post(string $k, $def=null) { return isset($_POST[$k])?trim($_POST[$k]):$def; }
    protected function get(string $k, $def=null) { return isset($_GET[$k])?trim($_GET[$k]):$def; }
    protected function requireAuth(?string $role=null): void {
        if (!isset($_SESSION['user_id'])) { $_SESSION['after_login']=$_SERVER['REQUEST_URI']; $this->redirect('auth/login'); }
        if ($role && $_SESSION['user_role']!==$role) $this->redirect('');
    }
    protected function requireGuest(): void { if (isset($_SESSION['user_id'])) $this->redirect(dashboardPath()); }
    protected function flash(string $t, string $m): void { $_SESSION['flash']=compact('t','m'); }
    public function getFlash(): ?array { if(isset($_SESSION['flash'])){$f=$_SESSION['flash'];unset($_SESSION['flash']);return $f;}return null; }
    protected function paginate(int $total): array {
        $pp=ITEMS_PER_PAGE; $page=max(1,(int)($this->get('page',1)));
        $pages=(int)ceil($total/$pp); $offset=($page-1)*$pp;
        return ['page'=>$page,'pages'=>$pages,'offset'=>$offset,'perPage'=>$pp];
    }
}
