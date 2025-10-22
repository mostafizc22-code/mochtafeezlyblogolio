<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    protected $fillable = [
        'title',
        'description',
        'url',
        'file_path',
        'thumbnail',
        'user_id',
        'category_id',
    ];
}
