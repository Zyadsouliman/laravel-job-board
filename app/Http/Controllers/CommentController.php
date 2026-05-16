<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Comment::all(); // Replace 10 with the number of comments you want to display per page

        //pass data to view
        return view("comment.index",["comments" => $data], ["Pagetitle" => "Comment List"]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("comment.create", ["Pagetitle" => "Comment - Create Comment"]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // @TODO: this will be implemented in the future
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $comment = Comment::findOrFail($id);
        return view("comment.show", ["comment" => $comment], ["Pagetitle" => "Comment Detail"]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        return view("comment.edit", ["Pagetitle" => "Comment - Edit Comment"]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // @TODO: this will be implemented in the future
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // @TODO: this will be implemented in the future
    }
}
