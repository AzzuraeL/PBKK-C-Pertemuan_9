<?php

namespace App\Models;

use CodeIgniter\Model;

class FilmModel extends Model
{
    protected $table = 'films';
    protected $primaryKey = 'id';
    protected $allowedFields = ['title', 'director', 'genre', 'release_year', 'duration_minutes', 'synopsis', 'poster_image'];
    protected $useTimestamps = true;
}
