<?php

namespace App\Models;

use CodeIgniter\Model;

class CourseModel extends Model
{
    protected $table = 'courses';
    protected $primaryKey = 'id';
    protected $allowedFields = ['study_program_id', 'course_code', 'name', 'credit', 'semester', 'description', 'status'];
    protected $useTimestamps = true;
}
