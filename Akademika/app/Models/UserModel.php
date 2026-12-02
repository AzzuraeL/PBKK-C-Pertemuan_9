<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $allowedFields = ['role_id', 'username', 'email', 'password_hash', 'status', 'last_login_at'];
    protected $useTimestamps = true;
}
