<?php

namespace App\Controllers;
use App\Models\HomeTitleModel;


class PageController extends BaseController
{

    public function home()
    {
        $title = new HomeTitleModel();

        $data['home_title'] = $title->find(1);
        $data['page_title'] = 'SUN MINIMEAL | Bringt die Sonne in dein Leben!';

        return view('pages/home', $data);
    }

    public function forschung()
    {
        return view('pages/forschung', ['page_title' => 'Forsching - SUN MINIMEAL | Bringt die Sonne in dein Leben!']);
    }

    public function magazin()
    {
        return view('pages/magazin', ['page_title' => 'Magazin - SUN MINIMEAL | Bringt die Sonne in dein Leben!']);
    }

    public function naturlich_alles_drin()
    {
        return view('pages/naturlich_alles_drin', ['page_title' => 'Naturlich alles drin - SUN MINIMEAL | Bringt die Sonne in dein Leben!']);
    }

    public function product()
    {
        $productImgs = new \App\Models\ProductImgModel();
        $images = $productImgs->findAll();


        return view('pages/product', [
            'page_title' => 'Product - SUN MINIMEAL | Bringt die Sonne in dein Leben!',
            'images' => $images
        ]);
    }


    public function qualitat()
    {
        return view('pages/qualitat', ['page_title' => 'Qualitat - SUN MINIMEAL | Bringt die Sonne in dein Leben!']);
    }

    public function unsere_mission()
    {
        return view('pages/unsere_mission', ['page_title' => 'Unsere Mission - SUN MINIMEAL | Bringt die Sonne in dein Leben!']);
    }

    public function unsere_store()
    {
        return view('pages/unsere_store', ['page_title' => 'Unsere Store - SUN MINIMEAL | Bringt die Sonne in dein Leben!']);
    }
    public function checkout()
    {
        $session = session();
        $user = $session->get('user');
        $userId = $user['user_id'];
        $addressModel = new \App\Models\AddressModel();
        $addressData = $addressModel->where('user_id', $userId)->first();
        return view('pages/checkout', [
            'address' => $addressData,
            'page_title' => 'Checkout (Bestellung abschließen)',
        ]);
    }


    public function cart()
    {
        $session = session();
        $cartItems = $session->get('cart') ?? [];
        $user = $session->get('user');


        $userId = $user['user_id'];

        $addressModel = new \App\Models\AddressModel();
        $addressData = $addressModel->where('user_id', $userId)->first();

        return view('pages/cart', [
            'cart' => $cartItems,
            'user' => $user,
            'address' => $addressData,
            'page_title' => 'Checkout (Bestellung abschließen)',
        ]);
    }

}
