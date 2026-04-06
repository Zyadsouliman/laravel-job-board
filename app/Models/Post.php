<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;

    use HasUuids;

    protected $primaryKey = 'id';
    protected $keyType = 'string';
    public $incrementing = false; // Disable auto-incrementing since we're using UUIDs

    protected $table = "post"; // Specify the table name if it doesn't follow Laravel's naming convention
    protected $fillable = ["title", "content", "author", "published"]; // Mass assignment protection: only these fields can be mass assigned
    protected $guarded = ["id"]; // Mass assignment protection: these fields cannot be mass assigned

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class);
    }

}

