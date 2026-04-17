<?php
function url(string $p=''): string { return '/agricart/public/'.ltrim($p,'/'); }
function asset(string $p): string { return BASE_URL.'/assets/'.ltrim($p,'/'); }
function uploadUrl(string $f, string $dir='products'): string { return BASE_URL.'/uploads/'.$dir.'/'.$f; }
function dashboardPath(): string {
    return match($_SESSION['user_role']??'') { 'admin'=>'admin/dashboard','seller'=>'seller/dashboard',default=>'buyer/dashboard' };
}
function isLoggedIn(): bool { return isset($_SESSION['user_id']); }
function currentUser(): ?array {
    if(!isLoggedIn()) return null;
    return ['id'=>$_SESSION['user_id'],'name'=>$_SESSION['user_name'],'role'=>$_SESSION['user_role'],'email'=>$_SESSION['user_email'],'avatar'=>$_SESSION['user_avatar']??'default.png'];
}
function hasRole(string $r): bool { return ($_SESSION['user_role']??'') === $r; }
function e(string $s): string { return htmlspecialchars($s,ENT_QUOTES,'UTF-8'); }
function money(float $a): string { return '&#8369;'.number_format($a,2); }
function timeAgo(string $dt): string {
    $d=time()-strtotime($dt);
    if($d<60) return $d.'s ago';
    if($d<3600) return floor($d/60).'m ago';
    if($d<86400) return floor($d/3600).'h ago';
    return date('M j, Y',strtotime($dt));
}
function slugify(string $t): string { return trim(preg_replace('/[^a-z0-9-]+/','-',strtolower(trim($t))),'-'); }
function generateOrderNumber(): string { return 'AC-'.strtoupper(substr(uniqid(),-6)).'-'.date('Ymd'); }
function csrf(): string {
    if(empty($_SESSION['csrf_token'])) $_SESSION['csrf_token']=bin2hex(random_bytes(32));
    return '<input type="hidden" name="csrf_token" value="'.e($_SESSION['csrf_token']).'">';
}
function verifyCsrf(): void {
    if(($_POST['csrf_token']??'')!==($_SESSION['csrf_token']??'')) { http_response_code(403); die('Invalid CSRF token.'); }
}
function uploadImage(array $file, string $dir='products'): ?string {
    if($file['error']!==UPLOAD_ERR_OK||$file['size']>MAX_FILE_SIZE) return null;
    if(!in_array($file['type'],ALLOWED_IMAGE_TYPES)) return null;
    $ext=strtolower(pathinfo($file['name'],PATHINFO_EXTENSION));
    $fn=uniqid('img_').'.'.$ext;
    $dest=UPLOAD_PATH.$dir.'/'.$fn;
    if(!is_dir(UPLOAD_PATH.$dir)) mkdir(UPLOAD_PATH.$dir,0755,true);
    return move_uploaded_file($file['tmp_name'],$dest)?$fn:null;
}
function statusBadge(string $s): string {
    $m=['active'=>'success','inactive'=>'secondary','pending'=>'warning','confirmed'=>'info',
        'processing'=>'primary','shipped'=>'info','delivered'=>'success','cancelled'=>'danger',
        'refunded'=>'warning','paid'=>'success','unpaid'=>'danger','banned'=>'danger',
        'approved'=>'success','rejected'=>'danger','completed'=>'success'];
    $c=$m[$s]??'secondary';
    return "<span class='badge badge-$c'>".ucfirst($s).'</span>';
}
function paginationHtml(int $total, int $page, int $perPage, string $base): string {
    $pages=max(1,(int)ceil($total/$perPage));
    if($pages<=1) return '';
    $sep=str_contains($base,'?')?'&':'?';
    $h='<nav class="pagination"><ul>';
    for($i=1;$i<=$pages;$i++) {
        $a=$i===$page?' active':'';
        $h.="<li class='page-item$a'><a class='page-link' href='{$base}{$sep}page={$i}'>$i</a></li>";
    }
    return $h.'</ul></nav>';
}
