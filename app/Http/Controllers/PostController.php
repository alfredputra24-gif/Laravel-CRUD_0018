<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post; // Memastikan Model Post terhubung

class PostController extends Controller
{
    public function index()
    {
        // 1. Ambil semua data berita, urutkan dari yang terbaru
        $posts = Post::latest()->get();

        // 2. Kirim data ke view 'home' (dashboard)
        return view('home', compact('posts'));
    }
}