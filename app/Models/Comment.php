<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    protected $table = "comment"; // Specify the table name if it doesn't follow Laravel's naming convention
    protected $fillable = ["author", "about", "post_id"]; // Mass assignment protection: only these fields can be mass assigned
    protected $guarded = ["id"]; // Mass assignment protection: these fields cannot be mass

    public function post(){
        return $this->belongsTo(Post::class);
    }
}
