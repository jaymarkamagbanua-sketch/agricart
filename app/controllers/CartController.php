<?php
class CartController extends Controller {
    private CartModel $cm;
    public function __construct() { $this->cm=new CartModel(); }

    public function index(): void {
        $this->requireAuth('buyer');
        $bid=$_SESSION['user_id'];
        $items=$this->cm->getByBuyer($bid);
        $sub=$this->cm->getTotal($bid);
        $sm=new SettingModel();
        $sfee=(float)$sm->get('shipping_fee',50);
        $fmin=(float)$sm->get('free_shipping_min',500);
        $ship=$sub>=$fmin?0:$sfee;
        $this->view('buyer/cart',['title'=>'My Cart','items'=>$items,'sub'=>$sub,'ship'=>$ship,'fmin'=>$fmin]);
    }

    public function add(): void {
        $this->requireAuth('buyer');
        $pid=(int)$this->post('product_id',0);
        $qty=max(1,(int)$this->post('quantity',1));
        $this->cm->add($_SESSION['user_id'],$pid,$qty);
        if($this->post('ajax')) $this->json(['count'=>$this->cm->itemCount($_SESSION['user_id'])]);
        $this->flash('success','Added to cart!');
        $ref=$_SERVER['HTTP_REFERER']??'';
        $path=$ref?parse_url($ref,PHP_URL_PATH):'/agricart/public/cart';
        $path=str_replace('/agricart/public/','',$path);
        $this->redirect($path?:'/agricart/public/cart');
    }

    public function update(): void {
        $this->requireAuth('buyer'); verifyCsrf();
        $this->cm->updateQty($_SESSION['user_id'],(int)$this->post('product_id'),max(1,(int)$this->post('quantity',1)));
        $this->redirect('cart');
    }

    public function remove(): void {
        $this->requireAuth('buyer');
        $this->cm->remove($_SESSION['user_id'],(int)$this->post('product_id'));
        $this->redirect('cart');
    }

    public function checkout(): void {
        $this->requireAuth('buyer');
        $bid=$_SESSION['user_id'];
        $items=$this->cm->getByBuyer($bid);
        if(!$items) { $this->redirect('cart'); }
        $sm=new SettingModel();
        $sfee=(float)$sm->get('shipping_fee',50);
        $fmin=(float)$sm->get('free_shipping_min',500);
        $sub=$this->cm->getTotal($bid);
        $ship=$sub>=$fmin?0:$sfee;

        if($this->isPost()) {
            verifyCsrf();
            $discount=0; $code=$this->post('coupon_code','');
            if($code) {
                $promo=(new PromotionModel())->findByCode($code);
                if($promo && $sub>=$promo['min_order']) {
                    $discount=$promo['type']==='percentage'?$sub*($promo['value']/100):$promo['value'];
                    (new PromotionModel())->use($promo['id']);
                }
            }
            $total=$sub+$ship-$discount;
            $on=generateOrderNumber();
            $oid=(new OrderModel())->createOrder([
                'order_number'=>$on,'buyer_id'=>$bid,'total_amount'=>$total,
                'shipping_fee'=>$ship,'discount_amount'=>$discount,
                'payment_method'=>$this->post('payment_method','cod'),
                'shipping_address'=>$this->post('shipping_address'),
                'notes'=>$this->post('notes',''),
            ], array_map(fn($i)=>[
                'product_id'=>$i['product_id'],'seller_id'=>$i['seller_id'],
                'quantity'=>$i['quantity'],'price'=>$i['sale_price']??$i['price'],
                'subtotal'=>($i['sale_price']??$i['price'])*$i['quantity'],
            ],$items));
            $this->cm->clear($bid);
            (new NotificationModel())->send($bid,'Order Placed!',
                "Order $on placed successfully.",'order','buyer/orders/'.$oid);
            $this->flash('success','Order placed successfully!');
            $this->redirect('buyer/orders/'.$oid);
        }

        $user=(new UserModel())->find($bid);
        $this->view('buyer/checkout',['title'=>'Checkout','items'=>$items,'sub'=>$sub,'ship'=>$ship,'user'=>$user]);
    }

    public function applyCoupon(): void {
        $this->requireAuth('buyer');
        $code=$this->post('code','');
        $promo=(new PromotionModel())->findByCode($code);
        if(!$promo) { $this->json(['error'=>'Invalid coupon code.']); }
        $sub=$this->cm->getTotal($_SESSION['user_id']);
        if($sub<$promo['min_order']) { $this->json(['error'=>'Min order: '.money($promo['min_order'])]); }
        $disc=$promo['type']==='percentage'?$sub*($promo['value']/100):$promo['value'];
        $this->json(['discount'=>$disc,'message'=>'Coupon applied! Save '.money($disc)]);
    }
}
