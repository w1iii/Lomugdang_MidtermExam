<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Feature extends Model
{
    protected $table = 'tbl_features';

    protected $fillable = [
        'name',
        'description',
    ];
}
