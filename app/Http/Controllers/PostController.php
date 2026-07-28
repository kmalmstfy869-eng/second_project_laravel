<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
class PostController extends Controller
{

public function home1()
{
$flage=true;

$sliderPosts = Post::with('category')->latest()->take(5)->get();

$posts = Post::with('category')
    ->latest()
    ->whereNotIn('id', $sliderPosts->pluck('id'))
    ->paginate(12);

    return view("home.index", compact('sliderPosts', 'posts','flage'));
}


public function home2()
{
$flage=true;

$posts = Post::with('category')
    ->latest()
    ->paginate(8);

    return view("home.home2", compact( 'posts','flage'));
}


public function home3()
{
$flage=true;

$posts = Post::with('category')
    ->latest()
    ->paginate(8);
    return view("home.home3", compact( 'posts','flage'));
}

public function home4()
{
$posts = Post::with('category')
    ->latest()
    ->paginate(10);
    return view("home.home4", compact( 'posts'));
}
public function home5()
{
$posts = Post::with('category')
    ->latest()
    ->paginate(6);
    return view("home.home5", compact( 'posts'));
}


}
