<?php

namespace App\Models;

use CodeIgniter\Model;

class StudyProgramModel extends Model
{
    protected $table = 'study_programs';
    protected $primaryKey = 'id';
    protected $allowedFields = ['department_id', 'code', 'name', 'status'];
    protected $useTimestamps = true;
}
