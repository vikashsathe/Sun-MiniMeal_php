<?php

namespace App\Models;
use CodeIgniter\Model;
class UserModel extends Model
{ 
    protected $table            = 'user';
    protected $primaryKey       = 'user_id';
    protected $allowedFields    = ['email', 'username' ,'password'];
   

    public function getUserById(int $user_id) {
        $builder = $this->db->table('user');
        $builder->select('*');
        $builder->where("user_id", $user_id);
        return $builder->get()->getRow();
    }
      public function updateUserAccount($user_id, $data)
    {
        $builder = $this->db->table('user');
        $builder->where(array("user_id" => $user_id));
        $builder->update($data);
        if ($this->db->affectedRows()) {
            return TRUE;
        } else {
            return FALSE;
        }
    }


    }




