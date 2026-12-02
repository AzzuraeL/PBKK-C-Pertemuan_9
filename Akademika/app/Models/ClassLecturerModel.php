<?php

namespace App\Models;

use CodeIgniter\Model;

class ClassLecturerModel extends Model
{
    protected $table = 'class_lecturers';
    protected $primaryKey = 'id';
    protected $allowedFields = ['class_id', 'lecturer_id', 'effective_from', 'effective_to', 'status'];
    protected $useTimestamps = true;
}
