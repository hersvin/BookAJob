<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FieldofWork extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'field_of_work';

    protected $fillable = ['work_category', 'work_description'];
}
