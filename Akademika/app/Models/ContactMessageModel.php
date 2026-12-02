<?php

namespace App\Models;

use CodeIgniter\Model;

class ContactMessageModel extends Model
{
    protected $table = 'contact_messages';
    protected $primaryKey = 'id';
    protected $allowedFields = ['sender_name', 'sender_email', 'subject', 'message', 'status'];
    protected $useTimestamps = true;
}
