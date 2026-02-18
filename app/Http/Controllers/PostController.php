<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PostController extends Controller
{
      public function index() {
        return Post::all();
    }

    public function show($id) {
        $post = Post::find($id);
        if (!$post) return response()->json(['message'=>'Not found'],404);
        return $post;
    }

    public function store(Request $request) {
        $request->validate([
            'title'=>'required|string',
            'content'=>'required|string',
        ]);
        $post = Post::create($request->all());
        return response()->json($post,201);
    }

    public function update(Request $request, $id) {
        $post = Post::find($id);
        if (!$post) return response()->json(['message'=>'Not found'],404);
        $post->update($request->all());
        return $post;
    }

    public function destroy($id) {
        $post = Post::find($id);
        if (!$post) return response()->json(['message'=>'Not found'],404);
        $post->delete();
        return response()->json(['message'=>'Deleted successfully']);
    }
}
