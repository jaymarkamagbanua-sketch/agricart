<?php
class ProductController extends Controller {
    private ProductModel $pm;
    private CategoryModel $cm;
    public function __construct() { $this->pm=new ProductModel(); $this->cm=new CategoryModel(); }

    public function index(): void {
        $q=(string)$this->get('q',''); $cid=(int)$this->get('cat',0);
        if($q) {
            $total=$this->pm->count("pr.status='active' AND (pr.name LIKE ? OR pr.description LIKE ?)",["%$q%","%$q%"]);
            $pg=$this->paginate($total);
            $products=$this->pm->search($q,$pg['perPage'],$pg['offset']);
        } elseif($cid) {
            $total=$this->pm->count("pr.category_id=? AND pr.status='active'",[$cid]);
            $pg=$this->paginate($total);
            $products=$this->pm->getByCategory($cid,$pg['perPage'],$pg['offset']);
        } else {
            $total=$this->pm->count("pr.status='active'");
            $pg=$this->paginate($total);
            $products=$this->pm->getWithDetails("pr.status='active'",[],  $pg['perPage'],$pg['offset']);
        }
        $this->view('products/index',['title'=>'Products - AgriCart','products'=>$products,
            'categories'=>$this->cm->getActive(),'pg'=>$pg,'total'=>$total,'q'=>$q,'cid'=>$cid]);
    }

    public function show(string $slug): void {
        $p=$this->pm->getBySlug($slug);
        if(!$p) { $this->redirect('products'); }
        $this->pm->hit($p['id']);
        $inWish=isLoggedIn() && (new WishlistModel())->has($_SESSION['user_id'],$p['id']);
        $related=$this->pm->getRelated($p['category_id'],$p['id']);
        $this->view('products/show',['title'=>e($p['name']),'product'=>$p,'related'=>$related,'inWish'=>$inWish]);
    }

    public function byCategory(string $slug): void {
        $cat=$this->cm->findBySlug($slug);
        if(!$cat) $this->redirect('products');
        $total=$this->pm->count("pr.category_id=? AND pr.status='active'",[$cat['id']]);
        $pg=$this->paginate($total);
        $products=$this->pm->getByCategory($cat['id'],$pg['perPage'],$pg['offset']);
        $this->view('products/index',['title'=>e($cat['name']),'products'=>$products,
            'categories'=>$this->cm->getActive(),'pg'=>$pg,'total'=>$total,'q'=>'','cid'=>$cat['id'],'currentCat'=>$cat]);
    }
}
