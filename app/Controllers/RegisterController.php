<?php

namespace App\Controllers;
use App\Models\UserModel;



class RegisterController extends BaseController
{

    public function register(): string
    {

        return view('layout/register', ['page_title' => 'register - SunMiniMeal']);
    }

public function do_register()
{
    $userModel = new UserModel();

    $email    = $this->request->getPost('email');
    $username = $this->request->getPost('username');
    $password = $this->request->getPost('password');

    // Check if email already exists
    $existingUser = $userModel->where('email', $email)->first();

    if ($existingUser) {
        session()->setFlashdata('error', 'Email already registered!');
        return redirect()->to('/register');
    }

    
    $password = password_hash($password, PASSWORD_BCRYPT);

    $data = [
        'email'    => $email,
        'username' => $username,
        'password' => $password,
    ];

    $info = $userModel->insert($data);

    if ($info) {
        session()->setFlashdata('success', 'User registered successfully!');
        return redirect()->to('/login');
    } else {
        session()->setFlashdata('error', 'Error during registration!');
        return redirect()->to('/register');
    }
}

}










