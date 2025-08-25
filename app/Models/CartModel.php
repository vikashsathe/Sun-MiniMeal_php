<?php
namespace App\Models;
use CodeIgniter\Model;

class CartModel extends Model
{
    protected $table = 'cart_items';
     protected $primaryKey = 'id';
    protected $allowedFields = ['user_id', 'product_name', 'product_price', 'product_image', 'quantity'];
}
