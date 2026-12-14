<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function home(): View
    {
        $posts = Post::latest()->get();
        return view('home', compact('posts'));
    }

    public function buttons(): View
    {
        return view('buttons');
    }
}