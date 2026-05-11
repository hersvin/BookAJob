<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CheckAccessRoles extends Model
{
    use HasFactory, SoftDeletes;

    protected $tables = 'check_access_roles';
}