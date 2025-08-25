<?php

namespace App\Controllers;

use App\Models\CartModel;

class CartController extends BaseController
{
    public function add()
    {
        $session = session();
        $cart = $session->get('cart') ?? [];
        $userId = $session->get('user_id');

        if (!$userId) {
            return redirect()->to('/login');
        }

        $name = $this->request->getPost('product_name');
        $price = $this->request->getPost('product_price');
        $image = $this->request->getPost('product_image');
        $key = md5($name);


        if (isset($cart[$key])) {
            $cart[$key]['qty'] += 1;
        } else {
            $cart[$key] = [
                'name' => $name,
                'price' => $price,
                'image' => $image,
                'qty' => 1
            ];
        }

        $session->set('cart', $cart);
        session()->setFlashdata('success', 'Artikel erfolgreich hinzugefügt.');

        $cartModel = new CartModel();

        $cartModel->save([
            'user_id' => $userId,
            'product_name' => $name,
            'product_price' => $price,
            'product_image' => $image,
            'quantity' => $cart[$key]['qty']
        ]);

        return redirect()->back();
    }


    public function index()
    {
        $session = session();
        $userId = $session->get('user_id');


        if (!$userId) {
            return redirect()->to('/login');
        }

        $cartModel = new CartModel();
        $cartItems = $cartModel->where('user_id', $userId)->findAll();


        $total = 0;
        $cartCount = 0;
        foreach ($cartItems as $item) {
            $total += $item['product_price'] * $item['quantity'];
            $cartCount += $item['quantity'];
        }

       return view('pages/cart', [
    'cart' => $cartItems,
    'cartCount' => $cartCount,
    'total' => $total,
]);

    }

    public function removeItem()
    {
        $request = service('request');
        $data = $request->getJSON(true);
        $id = $data['id'] ?? null;

        if ($id !== null) {
            $cart = session()->get('cart');
            $userId = session()->get('user_id');


            if (isset($cart[$id]) && $userId) {
                $productName = $cart[$id]['name'];


                unset($cart[$id]);
                session()->set('cart', $cart);



                $cartModel = new \App\Models\CartModel();
                $cartModel->where('user_id', $userId)
                    ->where('product_name', $productName)
                    ->delete();

                return $this->response->setJSON(['success' => true]);
            }
        }

        return $this->response->setJSON(['success' => false]);
    }
    public function updateCart()
    {
        $request = service('request');
        $data = $request->getJSON(true);

        $id = $data['id'] ?? null;
        $qty = $data['qty'] ?? null;

        $cart = session()->get('cart');

        if ($id !== null && isset($cart[$id])) {
            $cart[$id]['qty'] = $qty;
            session()->set('cart', $cart);

            $userId = session()->get('user_id');

            $productName = $cart[$id]['name'];
            $cartModel = new \App\Models\CartModel();
            $cartModel->where('user_id', $userId)
                ->where('product_name', $productName)
                ->set('quantity', $qty)
                ->update();

            return $this->response->setJSON(['success' => true]);
        }

        return $this->response->setJSON(['success' => false]);
    }
    public function cartCount()
    {
        $cart = session()->get('cart') ?? [];
        $count = 0;
        foreach ($cart as $item) {
            $count += $item['qty'];
        }

        return $this->response->setJSON(['count' => $count]);
    }

    public function dbCart()
    {
        $session = session();
    
        $userId = $session->get('user_id');

        if (!$userId) {
            return redirect()->to('/login');
        }

        $cartModel = new CartModel();
        $cartItems = $cartModel->where('user_id', $userId)->findAll();

    
        if (empty($cartItems)) {
            echo "No cart items found for user ID: $userId";
            return;
        }

        $total = 0;
        $cartCount = 0;
        foreach ($cartItems as $item) {
            $total += $item['product_price'] * $item['quantity'];
            $cartCount += $item['quantity'];
        }

       return view('pages/cart', [
    'cart' => $cartItems,
    'cartCount' => $cartCount,
    'total' => $total,
]);



    }







}



