<?php
namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;

class UserController extends BaseController
{

    public function user_profile()
    {
        $user = session('user');

        if (!$user) {
            return redirect()->to('/login');
        }


        $userId = $user['user_id'];

        $userModel = new UserModel();
        $userData = $userModel->getUserById($userId);

        $addressModel = new \App\Models\AddressModel();
        $addressData = $addressModel->where('user_id', $userId)->first();

        if ($userData) {
            $data = [
                'user' => $userData,
                'address' => $addressData,
                'page_title' => 'Profile - SunMiniMeal',
            ];

            return view('User/user_profile', $data);
        } else {
            session()->setFlashdata('error', 'User not found');
            return redirect()->to('/login');
        }

    }


    public function update_user()
    {
        $userModel = new \App\Models\UserModel();
        $addressModel = new \App\Models\AddressModel();

        $user = session()->get('user');
        $userId = $user['user_id'];


        $currentUser = $userModel->find($userId);


        $oldPasswordInput = $this->request->getPost('old_password');
        $newPasswordInput = $this->request->getPost('password');


        if (!password_verify($oldPasswordInput, $currentUser['password'])) {
            session()->setFlashdata('error', 'Old password is incorrect');
            return redirect()->back()->withInput();
        }


        if (!empty($newPasswordInput)) {

            if (password_verify($newPasswordInput, $currentUser['password'])) {
                $hashedPassword = $currentUser['password'];
            } else {
                $hashedPassword = password_hash($newPasswordInput, PASSWORD_DEFAULT); // new password
            }
        } else {
            $hashedPassword = $currentUser['password'];
        }


        $userData = [
            'email' => $this->request->getPost('email'),
            'username' => $this->request->getPost('username'),
            'password' => $hashedPassword,
        ];

        $userModel->update($userId, $userData);


        $addressData = [
            'salutation' => $this->request->getPost('salutation'),
            'first_name' => $this->request->getPost('first_name'),
            'last_name' => $this->request->getPost('last_name'),
            'street' => $this->request->getPost('street'),
            'number' => $this->request->getPost('number'),
            'address_extension' => $this->request->getPost('address_extension'),
            'dhl_customer_number' => $this->request->getPost('dhl_customer_number'),
            'postal_code' => $this->request->getPost('postal_code'),
            'city' => $this->request->getPost('city'),
            'country' => $this->request->getPost('country'),
            'state' => $this->request->getPost('state'),
            'country_code' => $this->request->getPost('country_code'),
            'telephone' => $this->request->getPost('telephone'),
        ];

        $existingAddress = $addressModel->where('user_id', $userId)->first();

        if ($existingAddress) {
            $addressModel->where('user_id', $userId)->set($addressData)->update();
        } else {
            $addressData['user_id'] = $userId;
            $addressData['email'] = $userData['email'];
            $addressModel->insert($addressData);
        }

        // Update session
        $updatedUser = $userModel->find($userId);
        session()->set('user', $updatedUser);

        session()->setFlashdata('success', 'Profile updated successfully!');
        return redirect()->to('/user');
    }


    public function edit_user_form()
    {
        $user = session()->get('user');


        if (!$user || !isset($user['user_id'])) {
            session()->setFlashdata('error', 'Please login first !.');
            return redirect()->to('/login');


        }

        $userId = $user['user_id'];
        $userModel = new \App\Models\UserModel();
        $addressModel = new \App\Models\AddressModel();

        $userData = $userModel->find($userId);
        $addressData = $addressModel->where('user_id', $userId)->first();

        $data = [
            'user' => $userData,
            'address' => $addressData,
            'page_title' => 'Edit Profile - SunMiniMeal',
        ];

        return view('user/update_user', $data);
    }


}


