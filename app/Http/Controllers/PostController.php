<?php

namespace App\Http\Controllers;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posts = Post::latest()->get();
        return view('posts.index', ['posts' => $posts, 'viewFavourites' => false, 'user' => auth()->user()]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('posts.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|min:5|max:55|unique:posts,title',
            'excerpt' => 'required|string|min:15|max:100',
            'body' => 'required|string|min:50',
            'image' => 'image|mimes:jpeg,png,svg|max:250',
        ]);

        $post = new Post;
        $post->title = $request->title;
        $post->excerpt = $request->excerpt;
        $post->body = $request->body;
        $post->image = $request->file('image')->store('uploads');
        $post->slug = Str::slug($request->title);
        $post->user_id = auth()->id();
        $post->published_at = now();
        $post->save();

        session()->flash('success', 'Post created successfully.');

        return redirect('/');
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        return view('post', ['post' => $post]);
    }

    

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
        return view('posts.edit',
            ['id'=>$post->id,
            'title'=> $post->title,
            'excerpt'=> $post->excerpt,
            'body'=> $post->body,
            'image'=> $post->image,
            ]
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post)
    {
        $validated = $request->validate([
            'title' => 'required|string|min:5|max:55',
            'excerpt' => 'required|string|min:15|max:100',
            'body' => 'required|string|min:50',
            'image' => 'required|image|mimes:jpeg,png,svg|max:250',
        ]);

        $post = Post::findOrFail($post->id);
        $post->title = $request->title;
        $post->excerpt = $request->excerpt;
        $post->body = $request->body;
        $post->slug = str()->slug($request->title);

        //delete image
        if ($request->hasFile('image')) {
            if ($post->image) {
                Storage::delete($post->image);
            }
            $post->image = $request->file('image')->store('uploads');
        }

        $post->save();
        session()->flash('success', 'Post updated successfully.');

        return redirect('/');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        $post = Post::findOrFail($post->id);
        Storage::delete($post->image);
        $post->delete();
        return back()->with('success', 'Post deleted successfully');
    }

    public function image(Post $post){
        return response()->file(storage_path('app/' . $post->image));
    }

    public function favourites(){
        $user = auth()->user();
        $posts = $user->favourites()->latest()->get();
        

        return view('posts', ['posts' => $posts, 'user' => $user, 'viewFavourites' => true]);
    }
}
