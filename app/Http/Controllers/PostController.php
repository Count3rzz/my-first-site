<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PostController extends Controller
{
    // get kéréshez tartozo function

    public function show($post){
        //dd($post);
        return view('post', compact('post'));
    }
}
