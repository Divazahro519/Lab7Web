<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'user';
    protected $primaryKey       = 'id'; 
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    
    // SESUAIKAN DENGAN IMAGE_AF7AFC.JPG
    protected $allowedFields    = ['username', 'useremail', 'userpassword'];

    protected $useTimestamps = false; 
}