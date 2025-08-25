<?php

namespace App\Controllers;

use App\Models\ProductModel;

class ProductController extends BaseController
{
public function productList()
{
    $productModel = new \App\Models\ProductModel();
    $products = $productModel->findAll();

    return view('pages/product_list', [
        'products' => $products,
        'page_title' => 'Alle Produkte'
    ]);
}




}
