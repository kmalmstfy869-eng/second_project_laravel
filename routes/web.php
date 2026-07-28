<?php

use Illuminate\Support\Facades\Route;
USE App\Http\Controllers\PostController;
USE App\Http\Controllers\CategoryController;




Route::get('/', [PostController::class, 'home1'])->name("home1");
Route::get('/home1', [PostController::class, 'home1'])->name("home1");
Route::get('/home2', [PostController::class, 'home2'])->name("home2");
Route::get('/home3', [PostController::class, 'home3'])->name("home3");
Route::get('/home4', [PostController::class, 'home4'])->name("home4");
Route::get('/home6', [PostController::class, 'home5'])->name("home5");




Route::view('/blog','blogs.blog-single')->name("blog");

Route::view('/blog/standard-fullwidth','blogs.standard-fullwidth')->name("blog.standard-fullwidth");
Route::view('/blog/standard-left-sidebar','blogs.standard-left-sidebar')->name("blog.standard-left-sidebar");
Route::view('/blog/standard-right-sidebar','blogs.standard-right-sidebar')->name("blog.standard-right-sidebar");

Route::view('/about','home.about')->name("about");
Route::view('/contact','home.contact')->name("contact");
Route::view('/fashion','home.fashion')->name("fashion");

Route::prefix('posts')->group(function () {

    Route::view('/video', 'posts.post-video')->name("video");
    Route::view('/image', 'posts.post-image')->name("image");
    Route::view('/audio', 'posts.post-audio')->name("audio");
    Route::view('/link', 'posts.post-link')->name("link");
    Route::view('/gallery', 'posts.post-gallery')->name("gallery");

});

Route::prefix('admin')->group(function () {

    Route::view('/dashboard', 'admin.index')->name("dashboard");
    Route::resource('categories', CategoryController::class);

});
