<?php

namespace App\Models;

use CodeIgniter\Model;

class AcademicAdvisorModel extends Model
{
    protected $table = 'academic_advisors';
    protected $primaryKey = 'id';
    protected $allowedFields = ['student_id', 'lecturer_id', 'academic_period_id', 'effective_from', 'effective_to', 'status'];
    protected $useTimestamps = true;
}
