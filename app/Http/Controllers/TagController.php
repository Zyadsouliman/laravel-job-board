<?php

namespace App\Http\Controllers;

use App\Models\Tag;
use App\Models\post;
use Illuminate\Http\Request;

class TagController extends Controller
{
    public function index(){
        //ORM -> Get All Data
        $data = Tag::all();

        //pass data to view
        return view("tag.index",["tags" => $data], ["Pagetitle" => "Tag"]);
    }

    public function create(){
        Tag::create([
            "title" => "CSS"
        ]);

        return redirect("/tags");
    }

    public function testmanytomany(){
        // $Post8 = Post::find(8);
        // $Post9 = Post::find(9);

        // $Post8->tags()->attach([1,2]);
        // $Post9->tags()->attach([3]);

        // return response()->json([
        //     "Post8" => $Post8->tags,
        //     "Post9" => $Post9->tags
        // ]);

        $tag = Tag::find(1);
        $tag->posts()->attach([8,9]);
        return response()->json([
            "Tag" => $tag->title,
            "Posts" => $tag->posts
            ]);

    }
}