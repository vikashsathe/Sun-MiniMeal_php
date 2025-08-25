<?php

namespace App\Models;

use CodeIgniter\Model;

class AddressModel extends Model
{
    protected $table = 'addresses';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'user_id',
        'salutation',
        'first_name',
        'last_name',
        'street',
        'number',
        'address_extension',
        'dhl_customer_number',
        'postal_code',
        'city',
        'country',
        'state',
        'country_code',
        'telephone',
        'email'
    ];
}



