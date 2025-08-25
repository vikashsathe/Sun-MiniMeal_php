<?php 

namespace App\Models;
use CodeIgniter\Model;

class HomeTitleModel extends Model
{
    protected $table         = 'home_title';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['title'];

}
