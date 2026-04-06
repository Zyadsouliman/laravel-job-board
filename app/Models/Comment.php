<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Comment extends Model
{

    use HasFactory;
    use HasUuids;


    protected $primaryKey = 'id';
    protected $keyType = 'string';
    public $incrementing = false; // Disable auto-incrementing since we're using UUIDs

    protected $table = "comment"; // Specify the table name if it doesn't follow Laravel's naming convention
    protected $fillable = ["author", "about", "post_id"]; // Mass assignment protection: only these fields can be mass assigned
    protected $guarded = ["id"]; // Mass assignment protection: these fields cannot be mass

    public function post(){
        return $this->belongsTo(Post::class);
    }
}
