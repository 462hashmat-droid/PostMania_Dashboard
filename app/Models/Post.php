<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    /** @use HasFactory<\Database\Factories\PostFactory> */
    use HasFactory;
     protected $fillable = [
        'title',
        'description',
        'status',
        'slug',  
        'user_id',
        'image'
    ];  
    protected function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
