<?php

namespace App\Models;

use CodeIgniter\Model;

class LecturerModel extends Model
{
    protected $table = 'lecturers';
    protected $primaryKey = 'id';
    protected $allowedFields = ['user_id', 'lecturer_number', 'full_name', 'phone', 'expertise', 'status'];
    protected $useTimestamps = true;
}
