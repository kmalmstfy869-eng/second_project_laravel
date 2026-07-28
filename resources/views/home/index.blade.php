@php
    $sliderPosts = isset($sliderPosts) ? $sliderPosts : [];
    $posts = isset($posts) ? $posts : [];
@endphp

@extends('layouts.app')




@section('content')
@if($posts->isEmpty()&&$sliderPosts->isempty())
<div class="text-center py-5">
    <h4 class="text-muted">No posts found.</h4>
</div>
@else
    <section class="slider mt-4">
        <div class="container-fluid">
            <div class="row no-gutters">
                <div class="col-lg-12 col-sm-12 col-md-12 slider-wrap">
                    @foreach ($sliderPosts as $sliderPost)
                        <div class="slider-item">
                            <div class="slider-item-content">
                                <div class="post-thumb mb-4">
                                    <a href="{{ route('blog') }}">
                                        <img src=" {{ asset('images/slider/slider1.jpg') }}" alt="" class="img-fluid">
                                    </a>
                                </div>
                                <div class="slider-post-content">
                                    <span
                                        class="cat-name text-color font-sm font-extra text-uppercase letter-spacing">{{ $sliderPost->category->name }}</span>
                                    <h3 class="post-title mt-1"><a href="{{ route('blog') }}">{{ $sliderPost->title }}</a>
                                    </h3>
                                    <span class=" text-muted  text-capitalize">
                                        {{ $sliderPost->created_at->format('F j, Y') }}</span>
                                </div>
                            </div>
                        </div>
                    @endforeach

                </div>
            </div>
        </div>
    </section>

    <section class="section-padding">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="row">

                        @foreach ($posts as $post)
                            <div class="col-lg-3 col-md-6">
                                <article class="post-grid mb-5">
                                    <a class="post-thumb mb-4 d-block" href="{{ route('blog') }}">
                                        <img src="{{ $post->image }}" alt="" class="img-fluid w-100">
                                    </a>
                                    <span
                                        class="cat-name text-color font-extra text-sm text-uppercase letter-spacing-1">{{ $post->category->name }}</span>
                                    <h3 class="post-title mt-1"><a href="{{ route('blog') }}">
                                            {{ $post->title }}
                                        </a>
                                    </h3>

                                    <span
                                        class="text-muted letter-spacing text-uppercase font-sm">{{ $post->created_at->format('F j, Y') }}</span>

                                </article>
                            </div>
                        @endforeach
                    </div>
                </div>
    </section>
@endsection

@section('extrafooter')
    <section class="footer-2 section-padding gray-bg pb-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-6">
                    <div class="subscribe-footer text-center">
                        <div class="form-group mb-0">
                            <h2 class="mb-3">Subscribe Newsletter</h2>
                            <p class="mb-4">Subscribe my Newsletter for new blog posts , tips and info.
                            <p>
                            <div class="form-group form-row align-items-center mb-0">
                                <div class="col-sm-9">
                                    <input type="email" class="form-control" placeholder="Email Address">
                                </div>
                                <div class="col-sm-3">
                                    <a href="#" class="btn btn-dark ">Subscribe</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endsection
@endif
