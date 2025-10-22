<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Admin\Category;


class Post extends Model
{
        protected $fillable = ['title', 'slug', 'content', 'user_id', 'category_id', 'thumbnail'];
    // Define relationship with User model
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    // Define relationship with Category model
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
