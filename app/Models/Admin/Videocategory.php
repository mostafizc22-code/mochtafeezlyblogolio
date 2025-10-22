<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;

class Videocategory extends Model
{
    protected $fillable = [
        'title',
        'slug',
    ];
}
