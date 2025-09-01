<?php
namespace App\Controllers;
use App\Core\Controller;
use App\Repositories\ProductRepository;
class ProductController extends Controller {
    public function search() {
        $q = $_GET['q'] ?? null;
        $repo = new ProductRepository();
        $products = $repo->search($q);
        $this->view('product/search', ['products' => $products, 'q' => $q]);
    }
}
