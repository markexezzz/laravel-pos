<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class PageController extends Controller
{
    /** Landing page (/). */
    public function home(): View
    {
        return view('pages.home', ['title' => 'Home']);
    }

    /** About page (/about). */
    public function about(): View
    {
        return view('pages.about', ['title' => 'About']);
    }
}
