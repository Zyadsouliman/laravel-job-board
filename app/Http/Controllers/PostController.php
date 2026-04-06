<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class Postcontroller extends Controller
{
    public function index(){
        //ORM -> Get All Data
        $data = Post::paginate(10); // Replace 5 with the number of posts you want to display per page

        //pass data to view
        return view("post.index",["posts" => $data], ["Pagetitle" => "Blog"]);
    }

    public function show($id){
        $post = Post::findOrFail($id);
        return view("post.show", ["post" => $post], ["Pagetitle" => "blog detail"]);
    }

    public function create(){
        // Post::create([
        //     // "title" => "New Post",
        //     // "content" => "This is the content forienid key.",
        //     // "author" => "Elzero Web School",
        //     // "published" => true

        // ]);

        Post::factory(100)->create();

        return redirect("/blog");
    }

    public function delete(){
        Post::destroy(6); // Replace 1 with the actual post ID you want to delete
    } 
    
}
