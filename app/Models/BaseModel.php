<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;
#use Illuminate\Database\Eloquent\Model;

class BaseModel extends Model
{
    protected $connection = 'mongodb';
    protected $dates = ['created_at', 'updated_at'];
    public $timestamps = true;
}
