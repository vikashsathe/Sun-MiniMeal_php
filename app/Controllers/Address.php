<?php
namespace App\Controllers;
use App\Models\AddressModel;

class Address extends BaseController
{
   
    public function save()
{

    $user = session()->get('user');

    if (!$user || !isset($user['user_id'])) {
        session()->setFlashdata('error', 'Session expired. Please login again.');
        return redirect()->to('/login');
    }

    $userId = $user['user_id'];
    $email = $user['email'];

    $model = new AddressModel();

    $data = [
        'user_id' => $userId,
        'email' => $email,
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

    
    $existing = $model->where('user_id', $userId)->first();

    if ($existing) {
        
        $model->where('user_id', $userId)->set($data)->update();
        // session()->setFlashdata('success', 'Address updated!');
       
    } else {
        
        session()->setFlashdata('success', 'Address saved!');
        $model->insert($data);
    }

    return redirect()->to('/cart');
}



}









