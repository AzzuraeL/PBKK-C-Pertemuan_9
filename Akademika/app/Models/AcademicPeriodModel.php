<?php

namespace App\Models;

use CodeIgniter\Model;

class AcademicPeriodModel extends Model
{
    protected $table = 'academic_periods';
    protected $primaryKey = 'id';
    protected $allowedFields = ['code', 'name', 'start_date', 'end_date', 'status'];
    protected $useTimestamps = true;
}
