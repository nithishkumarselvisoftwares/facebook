<?php

use App\Http\Controllers\PostViewsController;
use App\Http\Controllers\CommentsController;
use App\Http\Controllers\PostLikesController;
use App\Http\Controllers\PostSharesController;
use App\Http\Controllers\UsersController;
use App\Models\PostLikes;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CommentsLikeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\NavBarController;

Route::post('/signup',[UsersController::class,'signup'])->name('newuser');
Route::get('/signup', [UsersController::class, 'showSignupForm'])->name('signup.form');
Route::get('/',[UsersController::class,'showSigninForm'])->name('login');
Route::post('signin',[UsersController::class,'signin'])->name('siginvalidate');
Route::get('forget-password',[UsersController::class,'showforgetpage'])->name('forgetpage');
Route::post('forget-password/verify',[UsersController::class,'forgetpass'])->name('forgetpage.verify');
Route::get('verifyotp',[UsersController::class,'verifyotp'])->name('verifyotppage');
Route::post('/verifyotp', [UsersController::class, 'verifyotpchange'])->name('verifyotpchange');
Route::get('forgetotp',[UsersController::class,'forgetemail'])->name('forgetemailotp');
Route::get('/change-password', [UsersController::class, 'showchangepasswordform'])->name('change.password.form');
Route::post('/change-password', [UsersController::class, 'changepassword'])->name('change.password');
Route::post('verify-email', [UsersController::class, 'verifyEmail']);
Route::post('/logout',[UsersController::class,'logout'])->name('logout')->middleware('auth');
Route::delete('/post/destroy/{post_id}', [PostController::class, 'destroy'])->name('posts.destroy')->middleware('auth');
Route::get('dashboard', [UsersController::class, 'showdashboard'])
    ->middleware('auth')
    ->name('dashboard');
Route::put('update/post/{post_id}', [PostController::class, 'update'])->name('posts.update')->middleware('auth');
Route::get('/search', [NavBarController::class, 'showSearchResults'])->name('search.results');
Route::post('/search', [NavBarController::class, 'search'])->name('search');
Route::get('/profile', [ProfileController::class, 'showProfile'])
    ->middleware('auth')
    ->name('profile.show');

Route::post('/posts/store', [PostController::class, 'store'])
    ->name('posts.store')
    ->middleware('auth');

Route::get('/settings', [NavBarController::class, 'showSettings'])->name('settings.show')->middleware('auth');
Route::get('/explore', [NavBarController::class, 'Explore'])->name('explore.show')->middleware('auth');
Route::get('/reels', [NavBarController::class, 'reels'])->name('reels.show')->middleware('auth');

Route::post('/posts/{post_id}/like',[PostLikesController::class,'GetLikes'])->name('posts.like');

Route::post('share',[PostSharesController::class,'GetShare'])->name('posts.share');


Route::post('/posts/{post_id}/comment', [CommentsController::class, 'GetComment'])
    ->middleware('auth')
    ->name('posts.comment');


Route::post('/comments/{comment_id}/like', [CommentsLikeController::class, 'toggle'])
    ->middleware('auth')
    ->name('comments.like');


Route::post('/posts/{post_id}/share', [PostSharesController::class, 'GetShare'])
    ->middleware('auth')
    ->name('posts.share');

Route::get('/posts/{post_id}', [PostController::class, 'showSinglePost'])
    ->middleware('auth')
    ->name('posts.show');


Route::post('/post-view/store', [PostViewsController::class, 'store'])
    ->middleware('auth')
    ->name('post.view.store');
// Route::get('/profile/{user}', [ProfileController::class, 'show'])
//     ->middleware('auth')
//     ->name('profile.show');

// Route::get('/messages/{user}', [MessageController::class, 'show'])
//     ->middleware('auth')
//     ->name('messages.show');