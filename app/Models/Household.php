<?php

namespace App\Models;

# use Jenssegers\Mongodb\Eloquent\SoftDeletes;

class Household extends BaseModel
{
    # use SoftDeletes; // Bonus: soft deletes

    protected $collection = 'households';
    protected $fillable = ['owner_name', 'address', 'block', 'no'];
    protected $dates = ['deleted_at'];
}
