<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table      = 'users';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'first_name',
        'last_name',
        'email',
        'password',
        'photo'
    ];

    protected $useTimestamps = true; // created_at, updated_at
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}
