<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function index(){
        //ORM -> Get All Data
        $data = Comment::all();

        //pass data to view
        return view("comment.index",["comments" => $data], ["Pagetitle" => "Comment List"]);
    }

    public function create(){
        Comment::create([
            "author" => "New Author",
            "about" => "New Comment",
            "post_id" => 8 // Replace 1 with the actual post ID
        ]);

        return redirect("/comment");
    }
}
