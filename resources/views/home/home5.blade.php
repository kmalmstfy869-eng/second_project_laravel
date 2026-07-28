@php
    $posts = isset($posts) ? $posts : [];
@endphp
@if ($posts->isEmpty())
    <div class="text-center py-5">
        <h4 class="text-muted">No posts found.</h4>
    </div>
@else
    @extends('layouts.app')
    @section('content')
        <div class="content">
            <div class="row">
                @foreach ($posts as $post)
                    <div class="col-lg-4 col-md-4 col-sm-6">
                        <article class="post-grid mb-5 ">
                            <a class="post-thumb mb-4 d-block" href="{{ route('blog') }}">
                                <img src="images/news/news-1.jpg" alt="" class="img-fluid w-100">
                            </a>

                            <div class="post-content-grid">
                                <div class="label-date">
                                    <span class="day">{{ $post->created_at->format('d') }}</span>
                                    <span class="month text-uppercase">{{ $post->created_at->format('M') }}</span>
                                </div>
                                <span
                                    class="cat-name text-color font-extra font-sm text-uppercase letter-spacing">{{ $post->category->name }}</span>
                                <h3 class="post-title mt-1"><a href="{{ route('blog') }}">{{ $post->title }}</a></h3>
                                <p>{{ $post->content }}</p>
                            </div>
                        </article>
                    </div>
                @endforeach

            </div>



        </div>

        </div>
    @endsection
@endif
