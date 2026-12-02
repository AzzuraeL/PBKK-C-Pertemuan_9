<?php

namespace App\Models;

use CodeIgniter\Model;

class GradeModel extends Model
{
    protected $table = 'grades';
    protected $primaryKey = 'id';
    protected $allowedFields = ['krs_item_id', 'entered_by', 'finalized_by', 'final_grade', 'numeric_score', 'status', 'submitted_at', 'finalized_at'];
    protected $useTimestamps = true;
}
