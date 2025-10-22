<?php

namespace Modules\Gallery\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Modules\Gallery\Database\Factories\GalleryFactory;

class Gallery extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $table = 'galleries';
    protected $fillable = ['title', 'desc', 'filename', 'path', 'type', 'user_id'];

    // protected static function newFactory(): GalleryFactory
    // {
    //     // return GalleryFactory::new();
    // }
}
