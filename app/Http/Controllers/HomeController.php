<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // 1. Ambil 1 postingan terbaru sebagai berita utama (headline)
        $post = Post::with('user')
            ->where('status', 'Terbit')
            ->orderBy('created_at', 'desc')
            ->first();

        // 2. Ambil list berita sampingan (Melewati data pertama agar tidak duplikat)
        $posts = Post::with('user')
            ->where('status', 'Terbit')
            ->orderBy('created_at', 'desc')
            ->skip(1) 
            ->take(9)
            ->get();

        return view('home', compact('post', 'posts'));
    }
}