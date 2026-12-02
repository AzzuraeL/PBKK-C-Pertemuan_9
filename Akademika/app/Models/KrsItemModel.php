<?php

namespace App\Models;

use CodeIgniter\Model;

class KrsItemModel extends Model
{
    protected $table = 'krs_items';
    protected $primaryKey = 'id';
    protected $allowedFields = ['krs_id', 'class_id'];
    protected $useTimestamps = true;
}
