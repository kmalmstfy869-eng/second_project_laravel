@extends('layouts.app')
@PHP($posts = isset($posts) ? $posts : [])


@section('content')
@if($posts->isEmpty())
<div class="text-center py-5">
    <h4 class="text-muted">No posts found.</h4>
</div>
@else
    <div class="header-logo py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-6 text-center">
                    <a class="navbar-brand d-none d-lg-block" href="index-3.html"><img src="images/logo.png" alt=""
                            class="img-fluid"></a>
                </div>
            </div>
        </div>
    </div>
    <section class="section-padding pt-4">
        <div class="container">

            <div class="row">
                <div class="col-lg-8 col-md-8 col-sm-12 col-xs-12">

                    @foreach ($posts->take(1) as $post)
                        <article class="post-grid mb-5">
                            <a class="post-thumb mb-4 d-block" href="{{ route('blog') }}">
                                <img {{-- src="{{$posts[0]->image}}" --}} alt="" class="img-fluid w-100">
                            </a>
                            <span
                                class="font-sm text-color letter-spacing text-uppercase post-meta font-extra">{{ $post->category->name }}</span>
                            <h2 class="mb-1 mt-2 post-title"><a href="{{ route('blog') }}">{{ $post->title }}</a></h2>

                            <div class="post-content mt-4">
                                <p> {{ $post->content }}</p>
                            </div>
                        </article>
                    @endforeach




                    <div class="row">
                        @foreach ($posts->slice(1, 4) as $post)
                            <div class="col-lg-6">
                                <article class="post-grid mb-5">
                                    <a class="post-thumb mb-4 d-block" href="{{ route('blog') }}">
                                        <img {{-- src="{{$posts[0]->image}}" --}} alt="" class="img-fluid">
                                    </a>
                                    <span
                                        class="font-sm text-color letter-spacing text-uppercase post-meta font-extra">{{ $post->category->name }}</span>
                                    <h3 class="post-title mb-1 mt-2"><a href="{{ route('blog') }}">
                                            {{ $post->title }}</a></h3>

                                    <div class="post-content mt-4">
                                        <p>{{ $post->content }}</p>
                                    </div>
                                </article>
                            </div>
                        @endforeach

                    </div>
                    @foreach ($posts->slice(5, 1) as $post)
                        <article class="post-grid mb-5">
                            <a class="post-thumb mb-4 d-block" href="{{ route('blog') }}">
                                <img {{-- src="{{$posts[0]->image}}" --}} alt="" class="img-fluid w-100">
                            </a>
                            <span
                                class="font-sm text-color letter-spacing text-uppercase post-meta font-extra">{{ $post->category->name }}</span>

                            <h3 class="mb-1 mt-2 post-title"><a href="{{ route('blog') }}">{{ $post->title }}</a>
                            </h3>

                            <div class="post-content mt-4">
                                <p>{{ $post->content }}</p>
                            </div>
                        </article>
                    @endforeach


                    <div class="row">
                        @foreach ($posts->skip(6) as $post)
                            <div class="col-lg-6">

                                <article class="post-grid mb-5">
                                    <a class="post-thumb mb-4 d-block" href="{{ route('blog') }}">
                                        <img {{-- src="{{$posts[0]->image}}" --}} alt="" class="img-fluid">
                                    </a>

                                    <span
                                        class="font-sm text-color letter-spacing text-uppercase post-meta font-extra">{{ $post->category->name }}</span>
                                    <h3 class="post-title mb-1 mt-2"><a href="{{ route('blog') }}">{{ $post->title }}</a>
                                    </h3>

                                    <div class="post-content mt-4">
                                        <p>{{ $post->content }}</p>
                                    </div>
                                </article>
                            </div>
                        @endforeach

                    </div>
                </div>

                @include('layouts.category')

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
