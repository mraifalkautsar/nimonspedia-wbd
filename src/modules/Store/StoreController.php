<?php

namespace Modules\Store;

use Core\Controller;
use Modules\Store\Store;
use Modules\Product\Product;

class StoreController extends Controller
{
    public function show(int $storeId)
    {
        // Fetch store details
        $store = Store::findById($storeId);

        if (!$store) {
            $this->view('buyer/store-detail', ['store' => null, 'products' => []]);
            return;
        }

        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 8; // Default limit

        $productsData = Product::findByStoreId($storeId, $page, $limit);

        $this->view('buyer/store-detail', [
            'store' => $store,
            'products' => $productsData['data'],
            'totalProducts' => $productsData['total'],
            'currentPage' => $productsData['page'],
            'limit' => $productsData['limit'],
        ]);
    }
}