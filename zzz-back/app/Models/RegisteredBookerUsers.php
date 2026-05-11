<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RegisteredBookerUsers extends Model
{
    use HasFactory;

    protected $table = 'registered_booker_users';

    protected $fillable = [
        'name',
        'gender',
        'email',
        'contact_number',
        'username',
        'picture',
        'password',
    ];

    protected $hidden = [
        'password',
    ];
}
