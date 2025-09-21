<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index() {
        $featuredPost = DB::table('posts')->orderBy('featured', 'DESC')->first();

        $recentPosts = DB::table('posts')->orderBy('created_at', 'desc')->take(3)->get();

        return view('home', ['featured' => $featuredPost, 'recentPosts' => $recentPosts ]);
    }
}
