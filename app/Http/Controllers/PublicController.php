<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class PublicController extends Controller
{
    public function home(): View
    {
        return view('home');
    }

    public function buttons(): View
    {
        return view('buttons');
    }
}