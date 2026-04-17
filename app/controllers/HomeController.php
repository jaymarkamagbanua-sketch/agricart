<?php
class HomeController extends Controller {
    public function index(): void {
        $this->view('home',[
            'title'      => 'AgriCart - Fresh From Farm To Your Table',
            'featured'   => (new ProductModel())->getFeatured(8),
            'categories' => (new CategoryModel())->getActive(),
        ]);
    }
}
