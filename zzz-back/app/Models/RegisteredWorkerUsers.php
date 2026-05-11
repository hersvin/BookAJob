<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class RegisteredWorkerUsers extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'registered_worker_users';

    protected $fillable = [
        'username',
        'password',
        'name',
        'email',
        'contact_number',
        'date_of_birth',
        'address',
        'user_role',
    ];

    protected $hidden = [
        'password',
        'email',
        'contact_number',
        'date_of_birth',
        'address',
    ];
}
