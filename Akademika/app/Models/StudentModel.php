<?php

namespace App\Models;

use CodeIgniter\Model;

class StudentModel extends Model
{
    protected $table = 'students';
    protected $primaryKey = 'id';
    protected $allowedFields = ['user_id', 'study_program_id', 'student_number', 'full_name', 'phone', 'address', 'status'];
    protected $useTimestamps = true;
}
