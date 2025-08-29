<?php

namespace App\Models\Post;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $table="posts";
    protected $fillable=[
      'id',
      'title',
      'image',
      'description',
      'category',
      'user_id',
      'user_name',
    ];
}
