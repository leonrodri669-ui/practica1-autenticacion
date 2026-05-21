<?php

namespace App\Http\Controllers\Admin;

use App\Models\Post;
use App\Models\User;
use App\Models\Audit;
use App\Models\Comment;
use App\Http\Controllers\Controller;

class AdminDashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [

            'total_posts' =>
                Post::count(),

            'total_users' =>
                User::count(),

            'total_comments' =>
                Comment::count(),

            'recent_posts' =>
                Post::latest()
                    ->take(5)
                    ->get(),

            'recent_audits' =>
                Audit::latest()
                    ->take(10)
                    ->get(),
        ]);
    }
}