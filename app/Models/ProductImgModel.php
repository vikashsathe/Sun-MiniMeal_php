<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductImgModel extends Model
{
    
    protected $table            = 'product_imgs';
    protected $primaryKey       = 'id';
    protected $allowedFields    = [ 'name' ,'path'];


}