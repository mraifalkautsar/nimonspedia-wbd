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

        // Fetch products for this store
        $products = Product::findByStoreId($storeId);

        $this->view('buyer/store-detail', [
            'store' => $store,
            'products' => $products
        ]);
    }
}