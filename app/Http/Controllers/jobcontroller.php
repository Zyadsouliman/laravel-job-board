<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Job;

class jobcontroller extends Controller
{
    public function index(){

    $data = Job::all();
    return view("job/index", ["jobs"=> $data]);

    }
}
