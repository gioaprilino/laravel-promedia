<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $headline = News::where('status','published')
            ->latest('published_at')
            ->take(5)
            ->get();

        $latest = News::where('status','published')
            ->latest('published_at')
            ->paginate(10);

        return view('home', compact('headline','latest'));
    }
}

