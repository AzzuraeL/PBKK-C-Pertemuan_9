<?php

namespace App\Models;

use CodeIgniter\Model;

class CampusPostModel extends Model
{
    protected $table = 'campus_posts';
    protected $primaryKey = 'id';
    protected $allowedFields = ['title', 'category', 'content', 'published_at', 'status'];
    protected $useTimestamps = true;
}
