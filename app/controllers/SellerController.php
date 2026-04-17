<?php
class SellerController extends Controller {
    private string $L = 'dashboard';

    public function dashboard(): void {
        $this->requireAuth('seller');
        $id = $_SESSION['user_id'];
        $om = new OrderModel();
        $pm = new ProductModel();
        $pending = (int)(Database::getInstance()->fetchOne(
            "SELECT COUNT(DISTINCT o.id) as cnt FROM orders o JOIN order_items oi ON o.id=oi.order_id WHERE oi.seller_id=? AND o.status='pending'",
            [$id]
        )['cnt'] ?? 0);
        $this->view('seller/dashboard', [
            'title'          => 'Seller Dashboard',
            'total_products' => $pm->count('seller_id=?', [$id]),
            'total_orders'   => count($om->getBySeller($id)),
            'revenue'        => $om->getSellerRevenue($id),
            'pending_orders' => $pending,
            'recent_orders'  => array_slice($om->getBySeller($id), 0, 5),
            'monthly_sales'  => $om->getMonthlySales($id),
        ], $this->L);   
    }

    public function products(): void {
        $this->requireAuth('seller');
        $this->view('seller/products', [
            'title'    => 'My Products',
            'products' => (new ProductModel())->getBySeller($_SESSION['user_id']),
        ], $this->L);
    }

    public function addProduct(): void {
        $this->requireAuth('seller');
        $error = null;
        if ($this->isPost()) {
            verifyCsrf();
            $name = $this->post('name');
            $data = [
                'seller_id'   => $_SESSION['user_id'],
                'category_id' => (int)$this->post('category_id'),
                'name'        => $name,
                'slug'        => slugify($name) . '-' . substr(uniqid(), -4),
                'description' => $this->post('description'),
                'price'       => (float)$this->post('price'),
                'sale_price'  => $this->post('sale_price') ?: null,
                'stock'       => (int)$this->post('stock'),
                'unit'        => $this->post('unit', 'kg'),
                'status'      => 'pending',
            ];
            if (!empty($_FILES['image']['name'])) {
                $f = uploadImage($_FILES['image'], 'products');
                if ($f) $data['image'] = $f;
            }
            (new ProductModel())->insert($data);
            $this->flash('success', 'Product submitted for admin review.');
            $this->redirect('seller/products');
        }
        $this->view('seller/product_form', [
            'title'      => 'Add Product',
            'categories' => (new CategoryModel())->getActive(),
            'product'    => [],
        ], $this->L);
    }

    public function editProduct(string $id): void {
        $this->requireAuth('seller');
        $product = (new ProductModel())->find((int)$id);
        if (!$product || $product['seller_id'] != $_SESSION['user_id']) {
            $this->redirect('seller/products');
        }
        if ($this->isPost()) {
            verifyCsrf();
            $data = [
                'category_id' => (int)$this->post('category_id'),
                'name'        => $this->post('name'),
                'description' => $this->post('description'),
                'price'       => (float)$this->post('price'),
                'sale_price'  => $this->post('sale_price') ?: null,
                'stock'       => (int)$this->post('stock'),
                'unit'        => $this->post('unit', 'kg'),
            ];
            if (!empty($_FILES['image']['name'])) {
                $f = uploadImage($_FILES['image'], 'products');
                if ($f) $data['image'] = $f;
            }
            (new ProductModel())->update((int)$id, $data);
            $this->flash('success', 'Product updated successfully.');
            $this->redirect('seller/products');
        }
        $this->view('seller/product_form', [
            'title'      => 'Edit Product',
            'categories' => (new CategoryModel())->getActive(),
            'product'    => $product,
        ], $this->L);
    }

    public function deleteProduct(): void {
        $this->requireAuth('seller');
        verifyCsrf();
        $id      = (int)$this->post('product_id');
        $product = (new ProductModel())->find($id);
        if ($product && $product['seller_id'] == $_SESSION['user_id']) {
            (new ProductModel())->delete($id);
        }
        $this->redirect('seller/products');
    }

    public function orders(): void {
        $this->requireAuth('seller');
        $this->view('seller/orders', [
            'title'  => 'Orders',
            'orders' => (new OrderModel())->getBySeller($_SESSION['user_id']),
        ], $this->L);
    }

    public function orderDetail(string $id): void {
        $this->requireAuth('seller');
        $order = (new OrderModel())->getWithDetails((int)$id);
        if (!$order) $this->redirect('seller/orders');
        $this->view('seller/order_detail', [
            'title' => 'Order #' . $order['order_number'],
            'order' => $order,
        ], $this->L);
    }

    public function reports(): void {
        $this->requireAuth('seller');
        $om = new OrderModel();
        $this->view('seller/reports', [
            'title'   => 'Sales Reports',
            'monthly' => $om->getMonthlySales($_SESSION['user_id']),
            'revenue' => $om->getSellerRevenue($_SESSION['user_id']),
        ], $this->L);
    }

    public function payouts(): void {
        $this->requireAuth('seller');
        if ($this->isPost()) {
            verifyCsrf();
            (new PayoutModel())->insert([
                'seller_id'       => $_SESSION['user_id'],
                'amount'          => (float)$this->post('amount'),
                'method'          => $this->post('method'),
                'account_details' => $this->post('account_details'),
            ]);
            $this->flash('success', 'Payout request submitted.');
            $this->redirect('seller/payouts');
        }
        $revenue = (new OrderModel())->getSellerRevenue($_SESSION['user_id']);
        $requested = (new PayoutModel())->getTotalBySeller($_SESSION['user_id']);
        $this->view('seller/payouts', [
            'title'      => 'Payouts',
            'payouts'    => (new PayoutModel())->getBySeller($_SESSION['user_id']),
            'revenue'    => $revenue,
            'available'  => max(0, $revenue - $requested),
        ], $this->L);
    }

    public function promotions(): void {
        $this->requireAuth('seller');
        $this->view('seller/promotions', [
            'title'      => 'Promotions',
            'promotions' => (new PromotionModel())->getActive(),
        ], $this->L);
    }

    public function messages(): void {
        $this->requireAuth('seller');
        $mm           = new MessageModel();
        $withId       = (int)$this->get('with', 0);
        $contacts     = $mm->getContacts($_SESSION['user_id']);
        $conversation = $withId ? $mm->getConversation($_SESSION['user_id'], $withId) : [];
        if ($withId) $mm->markRead($withId, $_SESSION['user_id']);
        $this->view('seller/messages', [
            'title'        => 'Messages',
            'contacts'     => $contacts,
            'conversation' => $conversation,
            'withId'       => $withId,
        ], $this->L);
    }

    public function sendMessage(): void {
        $this->requireAuth('seller');
        $receiverId = (int)$this->post('receiver_id');
        $message    = trim($this->post('message', ''));
        if ($message && $receiverId) {
            (new MessageModel())->insert([
                'sender_id'   => $_SESSION['user_id'],
                'receiver_id' => $receiverId,
                'message'     => $message,
            ]);
        }
        $this->redirect('seller/messages?with=' . $receiverId);
    }

    public function profile(): void {
        $this->requireAuth('seller');
        $success = null;
        if ($this->isPost()) {
            verifyCsrf();
            $data = [
                'name'    => $this->post('name'),
                'phone'   => $this->post('phone'),
                'address' => $this->post('address'),
            ];
            if (!empty($_FILES['avatar']['name'])) {
                $f = uploadImage($_FILES['avatar'], 'avatars');
                if ($f) $data['avatar'] = $f;
            }
            (new UserModel())->update($_SESSION['user_id'], $data);
            $_SESSION['user_name'] = $data['name'];
            if (isset($data['avatar'])) $_SESSION['user_avatar'] = $data['avatar'];
            $success = 'Profile updated successfully.';
        }
        $this->view('seller/profile', [
            'title'   => 'My Profile',
            'user'    => (new UserModel())->find($_SESSION['user_id']),
            'success' => $success,
        ], $this->L);
    }

    public function notifications(): void {
        $this->requireAuth('seller');
        $nm = new NotificationModel();
        $nm->markAllRead($_SESSION['user_id']);
        $this->view('seller/notifications', [
            'title'         => 'Notifications',
            'notifications' => $nm->getForUser($_SESSION['user_id']),
        ], $this->L);
    }
}
