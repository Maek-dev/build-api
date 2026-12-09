<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CommentsController extends Controller
{

    public function store(Request $request)
    {
        $request->validate([
            'text' => ['required'],
            'post_id' => ['required'],
        ]);
        $id = DB::table('comments')->insertGetId($request->all());
        return response()->json([
            'message' => "Comment Created",
        ],200);
    }
    public function index(){
        $comments = DB::table('comments')->get();
        return response()->json([
            'message'=>true,
            'data'=>$comments,
        ]);
    }
}
