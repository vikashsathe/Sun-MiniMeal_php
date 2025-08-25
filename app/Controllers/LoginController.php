<?php

namespace App\Controllers;
use App\Models\UserModel;


class LoginController extends BaseController
{
    public function login(): string
    {
        return view('layout/login', ['page_title' => 'Login - SunMiniMeal']);
    }

    public function do_login()
    {
        $userModel = new UserModel();

        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');


        $result = $userModel->where('email', $email)->first();
        $result = $userModel->where('email', $email)->first();

        if ($result && $result['user_id'] > 0) {
            if (password_verify($password, $result['password'])) {

                $session = session();
                $session->set('user_id', $result['user_id']);
            


                
                $cartModel = new \App\Models\CartModel();
                $cartItems = $cartModel->where('user_id', $result['user_id'])->findAll();

                $sessionCart = [];
                foreach ($cartItems as $item) {
                    $key = md5($item['product_name']);
                    $sessionCart[$key] = [
                        'name' => $item['product_name'],
                        'price' => $item['product_price'],
                        'image' => $item['product_image'],
                        'qty' => $item['quantity']
                    ];
                }

                $session->set('cart', $sessionCart);


                session()->set('user', $result);


                session()->setFlashdata('success', 'Login successful !');
                return redirect()->to('/');


            } else {
                session()->setFlashdata('error', 'Invalid password. !');
                return redirect()->to('login');

            }
        } else {

            session()->setFlashdata('error', 'Email Not Found. !');
            return redirect()->to('login');
        }
    }
    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}