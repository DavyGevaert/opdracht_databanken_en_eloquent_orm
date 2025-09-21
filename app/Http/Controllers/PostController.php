<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PostController extends Controller
{
    public function index(){
        $posts = Post::paginate(9);

        return view('posts.index', [ 'posts' => $posts ]);
    }

    public function details($id){
        $post = DB::table('posts')->where('rowid', $id)->first();


        return view('posts.show', [ 'post' => $post ]);
        
    }
}