@php
    $categories = isset($categories) ? $categories : [];
    $countposts = isset($countposts) ? $countposts : 0;

@endphp

@if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@extends('layouts.appadmin')
@section('namepage', 'category')
@section('content')

    <div class="col-lg-10">

        <div class="container py-5">

            <div class="d-flex justify-content-between align-items-center mb-4">

                <div>

                    <h2 class="fw-bold">

                        Categories Dashboard

                    </h2>

                    <p class="text-muted">

                        Manage all blog categories

                    </p>

                </div>

                <a href="{{ route('categories.create') }}" class="btn btn-primary btn-lg">
                    <i class="fa-solid fa-plus"></i>
                    Add Category
                </a>
            </div>

            <!-- ================= STATISTICS ================= -->
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden bg-dark text-white">

                <div class="card-body p-5">

                    <div class="row align-items-center">

                        <div class="col-lg-8">

                            <span class="badge bg-primary px-3 py-2 mb-3">
                                Dashboard
                            </span>

                            <h2 class="fw-bold mb-3">
                                Categories Management
                            </h2>

                            <p class="text-white-50 mb-4">
                                Create, edit and manage all blog categories from one place.
                            </p>

                            <div class="d-flex gap-4">

                                <div>
                                    <h1 class="fw-bold text-primary mb-0">
                                        {{ $categories->count() }}
                                    </h1>
                                    <small class="text-white-50">
                                        Categories
                                    </small>
                                </div>

                                <div>
                                    <h1 class="fw-bold text-success mb-0">
                                        {{ $countposts }}
                                    </h1>
                                    <small class="text-white-50">
                                        Posts
                                    </small>
                                </div>

                            </div>

                        </div>

                        <div class="col-lg-4 text-end">

                            <i class="fa-solid fa-folder-tree" style="font-size:180px;opacity:.15;"></i>

                        </div>

                    </div>

                </div>

            </div>





            <!-- ================= TABLE ================= -->

            <div class="card border-0 shadow-lg rounded-4 overflow-hidden mt-5">

                <div class="card-header bg-dark text-white py-4 px-4 d-flex justify-content-between align-items-center">

                    <div>
                        <h4 class="mb-1 fw-bold">Categories</h4>
                        <small class="text-white-50">
                            All blog categories
                        </small>
                    </div>

                    <span class="badge bg-primary fs-6 px-3 py-2">
                        {{ $categories->count() }} Categories
                    </span>

                </div>

                <div class="table-responsive">

                    <table class="table align-middle mb-0">

                        <thead class="bg-light">
                            @if ($categories->isEmpty())
                                <tr>
                                    <td colspan="5" class="text-center py-5">
                                        <h5 class="text-muted">No categories found.</h5>
                                    </td>
                                </tr>
                            @else
                                <tr>

                                    <th class="ps-4">Category</th>
                                    <th>Slug</th>
                                    <th>NumberPosts</th>
                                    <th>Date</th>
                                    <th class="text-center">Action</th>

                                </tr>

                        </thead>

                        <tbody>
                            @foreach ($categories as $category)
                                <tr>
                                    <th>{{ $category->name }}</th>
                                    <th>{{ $category->slug }}</th>
                                    <th>{{ $category->posts->count() }}</th>
                                    <th>{{ $category->created_at ?? '00:00' }}</th>

                                    <th class="text-center">
                                        <div class="btn-group">

                                            <a href="{{ route('categories.edit', $category->id) }}"
                                                class="btn btn-warning btn-sm">
                                                <i class="fa-solid fa-pen"></i>
                                                Edit
                                            </a>

                                            <form action="{{ route('categories.destroy', $category->id) }}" method="POST"
                                                class="d-inline">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn btn-danger btn-sm"
                                                    onclick="return confirm('Are you sure you want to delete this category?')">
                                                    <i class="fa-solid fa-trash"></i>
                                                    Delete
                                                </button>

                                            </form>

                                        </div>
                                    </th>
                                </tr>
                            @endforeach
                            @endif

                        </tbody>

                    </table>

                </div>

            </div>

            <!-- Pagination -->
            <div class="mt-4 d-flex justify-content-center">
                {{-- {{ $categories->links() }} --}}
            </div>
        </div>
    </div>
    </section>


@endsection
<!-- Footer -->
