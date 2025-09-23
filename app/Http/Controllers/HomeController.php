<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index() {
        $featuredPost = Post::orderBy('featured', 'DESC')->first();

        $recentPosts = Post::orderBy('created_at', 'desc')->take(3)->get();

        return view('home', ['featured' => $featuredPost, 'recentPosts' => $recentPosts ]);
    }
}
