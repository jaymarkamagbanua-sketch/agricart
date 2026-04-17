<?php
class AdminController extends Controller {
    private string $L = 'dashboard';

    public function dashboard(): void {
        $this->requireAuth('admin');
        $um = new UserModel(); $om = new OrderModel(); $pm = new ProductModel();
        $this->view('admin/dashboard', [
            'title'            => 'Admin Dashboard',
            'total_users'      => $um->count(),
            'total_sellers'    => $um->countByRole('seller'),
            'total_buyers'     => $um->countByRole('buyer'),
            'total_products'   => $pm->count(),
            'pending_products' => $pm->count("pr.status='pending'"),
            'total_orders'     => $om->count(),
            'recent_orders'    => array_slice($om->getAll(), 0, 10),
        ], $this->L);
    }

    public function users(): void {
        $this->requireAuth('admin');
        $role  = $this->get('role', '');
        $users = $role ? (new UserModel())->getByRole($role) : (new UserModel())->getAll();
        $this->view('admin/users', [
            'title' => 'Manage Users',
            'users' => $users,
            'role'  => $role,
        ], $this->L);
    }

    public function addUser(): void {
        $this->requireAuth('admin');
        $error = null;
        if ($this->isPost()) {
            verifyCsrf();
            $email = $this->post('email');
            if ((new UserModel())->findByEmail($email)) {
                $error = 'Email already exists.';
            } else {
                (new UserModel())->create([
                    'name'           => $this->post('name'),
                    'email'          => $email,
                    'password'       => $this->post('password'),
                    'role'           => $this->post('role', 'buyer'),
                    'status'         => 'active',
                    'email_verified' => 1,
                ]);
                $this->flash('success', 'User created successfully.');
                $this->redirect('admin/users');
            }
        }
        $this->view('admin/user_form', [
            'title' => 'Add User',
            'user'  => [],
            'error' => $error,
        ], $this->L);
    }

    public function editUser(string $id): void {
        $this->requireAuth('admin');
        $user = (new UserModel())->find((int)$id);
        if (!$user) $this->redirect('admin/users');
        $error = null;
        if ($this->isPost()) {
            verifyCsrf();
            $data = [
                'name'   => $this->post('name'),
                'role'   => $this->post('role'),
                'status' => $this->post('status'),
                'phone'  => $this->post('phone'),
            ];
            if ($this->post('password')) {
                $data['password'] = password_hash($this->post('password'), PASSWORD_BCRYPT);
            }
            (new UserModel())->update((int)$id, $data);
            $this->flash('success', 'User updated.');
            $this->redirect('admin/users');
        }
        $this->view('admin/user_form', [
            'title' => 'Edit User',
            'user'  => $user,
            'error' => $error,
        ], $this->L);
    }

    public function deleteUser(): void {
        $this->requireAuth('admin');
        verifyCsrf();
        $id = (int)$this->post('user_id');
        if ($id != $_SESSION['user_id']) (new UserModel())->delete($id);
        $this->redirect('admin/users');
    }

    public function products(): void {
        $this->requireAuth('admin');
        $status   = $this->get('status', '');
        $products = $status
            ? (new ProductModel())->getAllWithDetails("p.status=?", [$status])
            : (new ProductModel())->getAllWithDetails();
        $this->view('admin/products', [
            'title'    => 'Manage Products',
            'products' => $products,
            'status'   => $status,
        ], $this->L);
    }

    public function approveProduct(): void {
        $this->requireAuth('admin');
        verifyCsrf();
        $id     = (int)$this->post('product_id');
        $status = $this->post('status', 'active');
        (new ProductModel())->update($id, ['status' => $status]);
        $this->redirect('admin/products');
    }

    public function deleteProduct(): void {
        $this->requireAuth('admin');
        verifyCsrf();
        (new ProductModel())->delete((int)$this->post('product_id'));
        $this->redirect('admin/products');
    }

    public function categories(): void {
        $this->requireAuth('admin');
        $this->view('admin/categories', [
            'title'      => 'Categories',
            'categories' => (new CategoryModel())->all(),
        ], $this->L);
    }

    public function addCategory(): void {
        $this->requireAuth('admin');
        $error = null;
        if ($this->isPost()) {
            verifyCsrf();
            $name = $this->post('name');
            (new CategoryModel())->insert([
                'name'        => $name,
                'slug'        => slugify($name),
                'icon'        => $this->post('icon', 'fa-leaf'),
                'description' => $this->post('description', ''),
                'status'      => 'active',
            ]);
            $this->flash('success', 'Category added.');
            $this->redirect('admin/categories');
        }
        $this->view('admin/category_form', [
            'title'    => 'Add Category',
            'category' => [],
            'error'    => $error,
        ], $this->L);
    }

    public function editCategory(string $id): void {
        $this->requireAuth('admin');
        $category = (new CategoryModel())->find((int)$id);
        if (!$category) $this->redirect('admin/categories');
        if ($this->isPost()) {
            verifyCsrf();
            (new CategoryModel())->update((int)$id, [
                'name'        => $this->post('name'),
                'icon'        => $this->post('icon'),
                'description' => $this->post('description'),
                'status'      => $this->post('status'),
            ]);
            $this->flash('success', 'Category updated.');
            $this->redirect('admin/categories');
        }
        $this->view('admin/category_form', [
            'title'    => 'Edit Category',
            'category' => $category,
            'error'    => null,
        ], $this->L);
    }

    public function deleteCategory(): void {
        $this->requireAuth('admin');
        verifyCsrf();
        (new CategoryModel())->delete((int)$this->post('category_id'));
        $this->redirect('admin/categories');
    }

    public function orders(): void {
        $this->requireAuth('admin');
        $this->view('admin/orders', [
            'title'  => 'All Orders',
            'orders' => (new OrderModel())->getAll(),
        ], $this->L);
    }

    public function orderDetail(string $id): void {
        $this->requireAuth('admin');
        $order = (new OrderModel())->getWithDetails((int)$id);
        if (!$order) $this->redirect('admin/orders');
        if ($this->isPost()) {
            verifyCsrf();
            $status = $this->post('status');
            $update = ['status' => $status];
            if ($status === 'shipped' && $this->post('tracking_number')) {
                $update['tracking_number'] = $this->post('tracking_number');
            }
            if (in_array($status, ['delivered', 'confirmed'])) {
                $update['payment_status'] = 'paid';
            }
            (new OrderModel())->update((int)$id, $update);
            // Notify buyer
            (new NotificationModel())->insert([
                'user_id' => $order['buyer_id'],
                'title'   => 'Order Updated',
                'message' => 'Your order ' . $order['order_number'] . ' is now ' . $status . '.',
                'type'    => 'order',
                'link'    => 'buyer/orders/' . $id,
            ]);
            $this->flash('success', 'Order status updated.');
            $this->redirect('admin/orders/' . $id);
        }
        $this->view('admin/order_detail', [
            'title' => 'Order #' . $order['order_number'],
            'order' => $order,
        ], $this->L);
    }

    public function promotions(): void {
        $this->requireAuth('admin');
        $this->view('admin/promotions', [
            'title'      => 'Promotions',
            'promotions' => (new PromotionModel())->getAll(),
        ], $this->L);
    }

    public function addPromotion(): void {
        $this->requireAuth('admin');
        if ($this->isPost()) {
            verifyCsrf();
            (new PromotionModel())->insert([
                'code'        => strtoupper($this->post('code')),
                'description' => $this->post('description'),
                'type'        => $this->post('type'),
                'value'       => (float)$this->post('value'),
                'min_order'   => (float)$this->post('min_order', 0),
                'max_uses'    => (int)$this->post('max_uses', 100),
                'expires_at'  => $this->post('expires_at') ?: null,
                'created_by'  => $_SESSION['user_id'],
                'status'      => 'active',
            ]);
            $this->flash('success', 'Promotion created.');
            $this->redirect('admin/promotions');
        }
        $this->view('admin/promotion_form', ['title' => 'Add Promotion'], $this->L);
    }

    public function deletePromotion(): void {
        $this->requireAuth('admin');
        verifyCsrf();
        (new PromotionModel())->delete((int)$this->post('promotion_id'));
        $this->redirect('admin/promotions');
    }

    public function payouts(): void {
        $this->requireAuth('admin');
        $this->view('admin/payouts', [
            'title'   => 'Payout Requests',
            'payouts' => (new PayoutModel())->getAll(),
        ], $this->L);
    }

    public function processPayout(): void {
        $this->requireAuth('admin');
        verifyCsrf();
        $id     = (int)$this->post('payout_id');
        $status = $this->post('status');
        $notes  = $this->post('notes', '');
        (new PayoutModel())->process($id, $status, $notes);
        $this->flash('success', 'Payout ' . $status . '.');
        $this->redirect('admin/payouts');
    }

    public function settings(): void {
        $this->requireAuth('admin');
        $sm      = new SettingModel();
        $success = null;
        if ($this->isPost()) {
            verifyCsrf();
            $sm->setMany([
                'site_name'        => $this->post('site_name'),
                'site_tagline'     => $this->post('site_tagline'),
                'currency_symbol'  => $this->post('currency_symbol'),
                'shipping_fee'     => $this->post('shipping_fee'),
                'free_shipping_min'=> $this->post('free_shipping_min'),
                'contact_email'    => $this->post('contact_email'),
                'contact_phone'    => $this->post('contact_phone'),
                'address'          => $this->post('address'),
            ]);
            $success = 'Settings saved successfully.';
        }
        $this->view('admin/settings', [
            'title'    => 'System Settings',
            'settings' => $sm->getAll(),
            'success'  => $success,
        ], $this->L);
    }

    public function reports(): void {
        $this->requireAuth('admin');
        $db            = Database::getInstance();
        $monthlyOrders = $db->fetchAll(
            "SELECT DATE_FORMAT(created_at,'%Y-%m') as month, COUNT(*) as orders, SUM(total_amount) as revenue
             FROM orders WHERE payment_status='paid' GROUP BY month ORDER BY month DESC LIMIT 12"
        );
        $topProducts = $db->fetchAll(
            "SELECT p.name, SUM(oi.quantity) as sold
             FROM order_items oi JOIN products p ON oi.product_id=p.id
             GROUP BY p.id ORDER BY sold DESC LIMIT 10"
        );
        $this->view('admin/reports', [
            'title'       => 'Reports',
            'monthly'     => $monthlyOrders,
            'topProducts' => $topProducts,
        ], $this->L);
    }

    public function reportsPdf(): void {
        $this->requireAuth('admin');
        $db            = Database::getInstance();
        $monthlyOrders = $db->fetchAll(
            "SELECT DATE_FORMAT(created_at,'%Y-%m') as month, COUNT(*) as orders, SUM(total_amount) as revenue
             FROM orders WHERE payment_status='paid' GROUP BY month ORDER BY month DESC LIMIT 12"
        );
        $topProducts = $db->fetchAll(
            "SELECT p.name, SUM(oi.quantity) as sold
             FROM order_items oi JOIN products p ON oi.product_id=p.id
             GROUP BY p.id ORDER BY sold DESC LIMIT 10"
        );
        $this->view('admin/reports_pdf', [
            'title'       => 'Reports PDF',
            'monthly'     => $monthlyOrders,
            'topProducts' => $topProducts,
        ], '');
    }
}
