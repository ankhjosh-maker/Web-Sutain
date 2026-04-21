<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use App\Http\Controllers\PostController;

Route::resource('posts', PostController::class)->middleware('auth');
use App\Http\Controllers\PostController;

Route::middleware('auth')->group(function () {
    Route::resource('posts', PostController::class);
});


class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posts = \App\Models\Post::latest()->get();
        return view('posts.index', compact('posts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
        'title' => 'required',
        'content' => 'required',
        'file' => 'nullable|file'
        ]);

        $filePath = null;

        if ($request->hasFile('file')) {
        $filePath = $request->file('file')->store('posts', 'public');
        }

        \App\Models\Post::create([
        'title' => $request->title,
        'content' => $request->content,
        'file' => $filePath,
        'user_id' => auth()->id()
        ]);

        return redirect()->back()->with('success', 'Амжилттай нэмэгдлээ');
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        //
    }
}
