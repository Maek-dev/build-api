<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PostsController extends Controller
{
    function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'max:255'],
            'body' => ['required', 'max:255'],
            'image' => [
                'required',
                'image',
                'mimes:jpeg,png,jpg,webp',
                'max:2048',
            ],
        ]);
        $path = $request->file('image')->store('posts', 'public');
        $postId = DB::table('posts')->insertGetId([
            'title' => $request->title,
            'body' => $request->body,
            'image_url' => $path
        ]);
        $post = DB::table('posts')->where('id', $postId)->get();
        return response()->json([
            'message' => true,
            'data' => $post
        ], 200);
    }

    public function index()
    {
        $posts = DB::table('posts')->get();

        return response()->json([
            'message' => true,
            'data' => $posts,
        ]);
    }

    public function update(Request $request, int $id)
    {
        $post = DB::table('posts')->where('id', $id)->first();
        if ($post != null) {
            DB::table('posts')->where('id', $id)->update($request->all());
            $post = DB::table('posts')->where('id', $id)->first();
            return response()->json([
                'message' => 'post updated',
                'data' => $post,
            ], 200);
        } else {
            return response()->json([
                'message' => 'Post not found!',
            ], 404);
        }
    }

    public function destroy(int $id)
    {
        $post = DB::table('posts')->where('id', $id)->first();
        if (!empty($post)) {
            DB::table('posts')->delete($id);
            return response()->json([
                'message' => 'post $id deleted',
            ], 200);
        }
        else{
            DB::table('posts')->delete($id);
            return response()->json([
                'message' => 'post id : ' .$id.' not found!',
            ], 404);
        }
    }
}
