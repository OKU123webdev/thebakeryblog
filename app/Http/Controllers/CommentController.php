<?php

namespace App\Http\Controllers;
use App\Models\Post;
use Illuminate\Http\Request;

use App\Models\Comment;

class CommentController extends Controller
{
    public function store(Post $post){
        
        
        request()->validate([
            'userComment' => 'required'
        ]);

        $post->comments()->create([
            'user_id' => auth()->user()->id,
            'body' => request('userComment')
        ]);

        return back();
    }

    public function destroy(Comment $comment){
        if ($comment->user_id !== auth()->id()){
            return back()->with('error', 'You are not authorized to delete this comment');
        }

        $comment->delete();
            return back()->with('success', 'Comment deleted successfully.');
    }
}
