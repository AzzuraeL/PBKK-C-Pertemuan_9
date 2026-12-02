<?php

namespace App\Models;

use CodeIgniter\Model;

class KrsModel extends Model
{
    protected $table = 'krs';
    protected $primaryKey = 'id';
    protected $allowedFields = ['student_id', 'academic_period_id', 'status', 'submitted_at', 'advisor_id', 'reviewed_at', 'reviewed_by', 'rejection_reason'];
    protected $useTimestamps = true;
}
