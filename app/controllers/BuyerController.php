<?php
class BuyerController extends Controller {
    private string $L = 'dashboard';

    public function dashboard(): void {
        $this->requireAuth('buyer');
        $id = $_SESSION['user_id'];
        $om = new OrderModel();
        $this->view('buyer/dashboard', [
            'title'          => 'My Dashboard',
            'total_orders'   => $om->count('buyer_id=?', [$id]),
            'pending_orders' => $om->count("buyer_id=? AND status='pending'", [$id]),
            'completed'      => $om->count("buyer_id=? AND status='delivered'", [$id]),
            'recent_orders'  => $om->getByBuyer($id),
            'wishlist_count' => (new WishlistModel())->count('buyer_id=?', [$id]),
        ], $this->L);
    }

    public function orders(): void {
        $this->requireAuth('buyer');
        $this->view('buyer/orders', [
            'title'  => 'My Orders',
            'orders' => (new OrderModel())->getByBuyer($_SESSION['user_id']),
        ], $this->L);
    }

    public function orderDetail(string $id): void {
        $this->requireAuth('buyer');
        $order = (new OrderModel())->find((int)$id);
        if (!$order || $order['buyer_id'] != $_SESSION['user_id']) {
            $this->redirect('buyer/orders');
        }
        $this->view('buyer/order_detail', [
            'title' => 'Order #' . $order['order_number'],
            'order' => $order,
        ], $this->L);
    }

    public function wishlist(): void {
        $this->requireAuth('buyer');
        $this->view('buyer/wishlist', [
            'title' => 'My Wishlist',
            'items' => (new WishlistModel())->getByBuyer($_SESSION['user_id']),
        ], $this->L);
    }

    public function toggleWishlist(): void {
        $this->requireAuth('buyer');
        $productId = (int)$this->post('product_id');
        $added     = (new WishlistModel())->toggle($_SESSION['user_id'], $productId);
        $this->json(['added' => $added]);
    }

    public function profile(): void {
        $this->requireAuth('buyer');
        $error = $success = null;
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
            if ($this->post('new_password')) {
                $um   = new UserModel();
                $user = $um->find($_SESSION['user_id']);
                if (!$um->verifyPassword($this->post('current_password', ''), $user['password'])) {
                    $error = 'Current password is incorrect.';
                } else {
                    $um->updatePassword($_SESSION['user_id'], $this->post('new_password'));
                }
            }
            if (!$error) {
                (new UserModel())->update($_SESSION['user_id'], $data);
                $_SESSION['user_name'] = $data['name'];
                if (isset($data['avatar'])) $_SESSION['user_avatar'] = $data['avatar'];
                $success = 'Profile updated successfully.';
            }
        }
        $this->view('buyer/profile', [
            'title'   => 'My Profile',
            'user'    => (new UserModel())->find($_SESSION['user_id']),
            'error'   => $error,
            'success' => $success,
        ], $this->L);
    }

    public function notifications(): void {
        $this->requireAuth('buyer');
        $nm = new NotificationModel();
        $nm->markAllRead($_SESSION['user_id']);
        $this->view('buyer/notifications', [
            'title'  => 'Notifications',
            'notifs' => $nm->getForUser($_SESSION['user_id']),
        ], $this->L);
    }

    public function support(): void {
        $this->requireAuth('buyer');
        $success = null;
        if ($this->isPost()) {
            $success = 'Support ticket submitted. We will contact you shortly.';
        }
        $this->view('buyer/support', [
            'title'   => 'Support',
            'success' => $success,
        ], $this->L);
    }

    public function messages(): void {
        $this->requireAuth('buyer');
        $mm           = new MessageModel();
        $withId       = (int)$this->get('with', 0);
        $contacts     = $mm->getContacts($_SESSION['user_id']);
        $conversation = $withId ? $mm->getConversation($_SESSION['user_id'], $withId) : [];
        if ($withId) $mm->markRead($withId, $_SESSION['user_id']);
        $this->view('buyer/messages', [
            'title'        => 'Messages',
            'contacts'     => $contacts,
            'conversation' => $conversation,
            'withId'       => $withId,
        ], $this->L);
    }

    public function sendMessage(): void {
        $this->requireAuth('buyer');
        $receiverId = (int)$this->post('receiver_id');
        $message    = trim($this->post('message', ''));
        if ($message && $receiverId) {
            (new MessageModel())->insert([
                'sender_id'   => $_SESSION['user_id'],
                'receiver_id' => $receiverId,
                'message'     => $message,
            ]);
        }
        $this->redirect('buyer/messages?with=' . $receiverId);
    }
}
