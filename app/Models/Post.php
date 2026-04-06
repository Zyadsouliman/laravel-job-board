<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{

    protected $table = "post"; // Specify the table name if it doesn't follow Laravel's naming convention
    protected $fillable = ["title", "content", "author", "published"]; // Mass assignment protection: only these fields can be mass assigned
    protected $guarded = ["id"]; // Mass assignment protection: these fields cannot be mass assigned

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

}

