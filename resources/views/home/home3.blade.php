@extends('layouts.app')

@php
    $posts = isset($posts) ? $posts : collect();

    $firstPost = $posts->first();
    $middlePost = $posts->slice(1, 1)->first();
    $lastPosts = $posts->slice(2, 6);
@endphp

@if($posts->isEmpty())
<div class="text-center py-5">
    <h4 class="text-muted">No posts found.</h4>
</div>
@else
@section('content')
    <div class="header-logo py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-6 text-center">
                    <a class="navbar-brand" href="#"><img src="images/logo.png" alt="" class="img-fluid"></a>
                </div>
            </div>
        </div>
    </div>




    <section class="banner">
        <div class="container">
            <div class="banner-img">
                <a href="{{ route('blog') }}"><img src="images/fashion/bg-banner-2.jpg" alt=""
                        class="img-fluid w-100"></a>
            </div>

            <div class="row">
                <div class="col-lg-12">
                    <div class="banner-content text-center">
                        <div class="meta-cat">
                            <span
                                class="text-capitalize letter-spacing-1 cat-name font-extra text-color">{{ $firstPost->category->name }}</span>
                        </div>
                        <div class="post-title">
                            <h2><a href="{{ route('blog') }}">{{ $firstPost->title }}</a></h2>
                        </div>

                        {{-- <div class="post-meta footer-meta">
                            <ul class="list-inline">
                                <li class="post-like list-inline-item">
                                    <span class="count">197</span> Likes
                                </li>
                                <li class="post-read list-inline-item">2 mins read</li>
                                <li class="post-view list-inline-item">189 Views</li>
                            </ul>
                        </div> --}}
                        <div class="post-content">
                            <p>{{ $firstPost->content }}</p>
                            <a href="{{ route('blog') }}" class="btn btn-grey mt-3"> read more</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <section class="section-padding pt-4">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 col-md-12 col-sm-12 col-xs-12">
                    <article class="post-list mb-5 pb-4 border-bottom">
                        <a class="post-thumb mb-3 d-block" href="{{ route('blog') }}">
                            <img src="{{ $middlePost->image }}" alt="" class="img-fluid w-100">
                        </a>
                        <div class="meta-cat">
                            <span
                                class="letter-spacing cat-name font-extra text-uppercase font-sm">{{ $middlePost->category->name }}</span>
                        </div>
                        <h3 class="post-title mt-2"><a href="{{ route('blog') }}">{{ $middlePost->title }}</a></h3>

                        <div class="post-content">
                            <p>{{ $middlePost->content }}</p>
                        </div>
                    </article>

                    @foreach ($lastPosts as $post)
                        <div class="mb-4 post-list border-bottom pb-4">
                            <div class="row no-gutters">
                                <div class="col-md-5">
                                    <a class="post-thumb" href="{{ route('blog') }}">
                                        <img src="{{$post->image }}" alt="" class="img-fluid w-100">
                                    </a>
                                </div>

                                <div class="col-md-7">
                                    <div class="post-article mt-sm-3">
                                        <div class="meta-cat">
                                            <span
                                                class="letter-spacing cat-name font-extra text-uppercase font-sm">{{ $post->category->name }}</span>
                                        </div>
                                        <h3 class="post-title mt-2"><a href="{{ route('blog') }}">{{ $post->title }}</a>
                                        </h3>

                                        <div class="post-content">
                                            <p>{{$post->content}}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach


                </div>
                @include('layouts.category')
            </div>
        </div>
    </section>
@endsection




@section('extrafooter')
    <section class="footer-2 section-padding gray-bg pb-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-6">
                    <div class="widget footer-widget mb-5 mb-lg-0">
                        <h5 class="widget-title text-uppercase letter-spacing-2 mb-4">About me</h5>
                        <img src="images/about.jpg" alt="" class="img-fluid">
                        <p class="mt-4">It is the best selling Blog & Magazine html Theme of this year on Themefisher.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="widget footer-widget mb-5 mb-lg-0">
                        <h5 class="widget-title text-uppercase letter-spacing-2 mb-4">Trending</h5>

                        <div class="media pb-3 sidebar-post-item">
                            <a href="#"><img class="mr-4" src="images/news/thumb-1.jpg" alt=""></a>
                            <div class="media-body">
                                <span class="text-uppercase font-sm font-extra letter-spacing"> Travel</span>
                                <h4 class="mt-1"><a href="{{ route('blog') }}">Thoughtful living in los Angeles</a></h4>
                            </div>
                        </div>

                        <div class="media py-3 sidebar-post-item">
                            <a href="#"><img class="mr-4" src="images/news/thumb-2.jpg" alt=""></a>
                            <div class="media-body">
                                <span class="text-uppercase font-sm font-extra letter-spacing"> Travel</span>
                                <h4 class="mt-1"><a href="{{ route('blog') }}">Vivamus molestie gravida turpis.</a></h4>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="widget footer-widget">
                        <h5 class="widget-title text-uppercase letter-spacing-2 mb-4">Gallery</h5>

                        <div class="row no-gutters">
                            <div class="col-lg-4 col-md-6 col-sm-6 col-6">
                                <a href="#"><img class="img-fluid" src="images/f1.jpg" alt="" /></a>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-6  col-6">
                                <a href="#"><img class="img-fluid" src="images/f2.jpg" alt="" /></a>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-6  col-6">
                                <a href="#"><img class="img-fluid" src="images/f3.jpg" alt="" /></a>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-6  col-6">
                                <a href="#"><img class="img-fluid" src="images/f4.jpg" alt="" /></a>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-6  col-6">
                                <a href="#"><img class="img-fluid" src="images/f2.jpg" alt="" /></a>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-6  col-6">
                                <a href="#"><img class="img-fluid" src="images/f3.jpg" alt="" /></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endsection
@endif
