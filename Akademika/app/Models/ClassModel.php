<?php

namespace App\Models;

use CodeIgniter\Model;

class ClassModel extends Model
{
    protected $table = 'classes';
    protected $primaryKey = 'id';
    protected $allowedFields = ['course_id', 'academic_period_id', 'class_code', 'capacity', 'status'];
    protected $useTimestamps = true;
}
