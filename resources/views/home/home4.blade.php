@props(['title1', 'title2', 'date', 'image'])

@php
    $posts = isset($posts) ? $posts : [];
    $firstposts = $posts->take(3);
    $middelposts = $posts->slice(3, 3);
    $lastposts = $posts->skip(6);
@endphp
@if ($posts->isEmpty())
    <div class="text-center py-5">
        <h4 class="text-muted">No posts found.</h4>
    </div>
@else
    @extends('layouts.app')
    @section('content')
        <div class="search-wrap">
            <div class="overlay">
                <form action="#" class="search-form">
                    <div class="container">
                        <div class="row">
                            <div class="col-md-10 col-9">
                                <input type="text" class="form-control" placeholder="Search..." />
                            </div>
                            <div class="col-md-2 col-3 text-right">
                                <div class="search_toggle toggle-wrap d-inline-block">
                                    <i class="ti-close"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <section class="section-padding">
            <div class="container">
                <div class="row">
                    @foreach ($firstposts as $post)
                        <div class="col-lg-4 col-md-4 col-sm-6">
                            <div class="category-item">
                                <div class="category-img">
                                    <a href="{{ route('blog') }}"><img src="images/cat/cat-4.jpg" alt=""
                                            class="img-fluid w-100"></a>
                                </div>
                                <div class="content">
                                    <a href="#"
                                        class="text-color text-uppercase font-sm letter-spacing font-extra">{{ $post->category->name }}</a>
                                    <h4><a href="{{ route('blog') }}">{{ $post->content }}</a></h4>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="section-padding pt-4">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="subscribe-home py-4 px-4 mb-5 bg-grey">
                            <div class="form-group row align-items-center mb-0">
                                <label for="colFormLabel" class="col-form-label col-sm-12 h4 col-lg-4">Subscribe for
                                    Newsletter</label>
                                <div class="col-sm-6 col-lg-3">
                                    <input type="email" class="form-control mb-3 mb-lg-0" id="colFormLabel"
                                        placeholder="Full Name">
                                </div>
                                <div class="col-sm-6 col-lg-3">
                                    <input type="email" class="form-control mb-3 mb-lg-0" id="colFormLabel2"
                                        placeholder="Email Address">
                                </div>
                                <div class="col-sm-2">
                                    <a href="#" class="btn btn-dark">Subscribe</a>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="col-lg-8 col-md-8 col-sm-12 col-xs-12">
                        <div class="row">
                            <div class="col-lg-6 col-md-6 col-sm-6">
                                @foreach ($middelposts as $post)
                                    <x-postcompontent title1="{{ $post->category->name }}" title2="{{ $post->title }}"
                                        date="{{ $post->created_at->format('F j, Y') }}" image="{{ $post->image }}" />
                                @endforeach
                            </div>

                            <div class="col-lg-6 col-md-6 col-sm-6">
                                @foreach ($lastposts as $post)
                                    <x-postcompontent title1="{{ $post->category->name }}" title2="{{ $post->title }}"
                                        date="{{ $post->created_at->format('F j, Y') }}" image="{{ $post->image }}" />
                                @endforeach
                            </div>

                        </div>
                    </div>

                    @include('layouts.category')

                </div>
            </div>
        </section>
    @endsection
@endif
