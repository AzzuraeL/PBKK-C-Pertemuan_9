<?php

namespace App\Models;

use CodeIgniter\Model;

class CampusProfileModel extends Model
{
    protected $table = 'campus_profiles';
    protected $primaryKey = 'id';
    protected $allowedFields = ['campus_name', 'tagline', 'address', 'email', 'phone', 'website', 'history', 'vision', 'mission'];
    protected $useTimestamps = true;
}
