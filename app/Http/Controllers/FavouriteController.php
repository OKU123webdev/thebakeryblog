<?php

namespace App\Http\Controllers;
use App\Models\Post;

use Illuminate\Http\Request;

class FavouriteController extends Controller
{
    public function favourite(Post $post){

        $user = auth()->user();

        $user->favourites()->toggle($post->id);

        return back();
    }
}
