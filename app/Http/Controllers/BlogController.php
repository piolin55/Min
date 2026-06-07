<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index()
    {
        $blogs = Blog::latest()->paginate(10);

        return response()->json([
            'status' => true,
            'data' => $blogs
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'body' => 'required'
        ]);

        $blog = Blog::create([
            'title' => $request->title,
            'body' => $request->body
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Blog creado correctamente',
            'data' => $blog
        ]);
    }

    public function show(Blog $blog)
    {
        return response()->json([
            'status' => true,
            'data' => $blog
        ]);
    }

    public function update(Request $request, Blog $blog)
    {
        $request->validate([
            'title' => 'required',
            'body' => 'required'
        ]);

        $blog->update([
            'title' => $request->title,
            'body' => $request->body
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Blog actualizado correctamente',
            'data' => $blog
        ]);
    }

    public function destroy(Blog $blog)
    {
        $blog->delete();

        return response()->json([
            'status' => true,
            'message' => 'Blog eliminado correctamente'
        ]);
    }
}
