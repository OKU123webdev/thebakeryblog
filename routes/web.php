<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\FavouriteController;
use Illuminate\Support\Facades\Auth;
use App\Models\Post;
use App\Models\User;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    if (Auth::check() && !Auth::user()->hasVerifiedEmail()){
        return redirect()->route('verification.notice');
    }

    return view('posts', [
        'posts' => Post::orderBy('updated_at', 'desc')->with('author')->get(),
        'viewFavourites' => false,
        'user' => auth()->user(),
    ]);
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ADMIN ONLY
Route::middleware(['auth', 'verified'])->group(function () {
    // create
    Route::get('/posts/create', [PostController::class, 'create'])->middleware('can:create,App\Models\Post');
    // store
    Route::post('/posts', [PostController::class, 'store'])->middleware('can:create,App\Models\Post');
    // edit
    Route::get('/posts/{post}/edit/', [PostController::class, 'edit'])->middleware('can:update,post');
    
    // destroy
    Route::delete('/posts/{post}', [PostController::class, 'destroy'])->middleware('can:delete,post');
    // update
    Route::put('/posts/{post}', [PostController::class, 'update'])->middleware('can:update,post');

});

// show
Route::get('/posts/favourites', [PostController::class, 'favourites'])->middleware('auth');
Route::get('/posts/{post:slug}', [PostController::class, 'show']);
// store image
Route::get('/posts/images/{post}', [PostController::class, 'image']);
// author
Route::get('authors/{author}', function (User $author) {
    return view('posts', [
        'posts' => $author->posts()->latest()->get(),
        'viewFavourites' => false,
        'user' => auth()->user(),
        'viewAuthor' => $author,
    ]);
});

// favourites
Route::post('/posts/{post}/favourite', [FavouriteController::class, 'favourite'])->middleware('auth');

//comments - store
Route::post('posts/{post:slug}/comments', [CommentController::class, 'store'])->middleware('auth');
// comments - delete
Route::post('comments/{comment}/delete', [CommentController::class, 'destroy'])->middleware('auth');
require __DIR__.'/auth.php';
