@extends('layouts.appadmin')
@section('namepage', 'category')
@section('content')


    <section class="py-5 bg-light">
        <div class="container">

            <div class="row justify-content-center">

                <div class="col-lg-8">

                    <div class="card shadow border-0">

                        <div class="card-header bg-success text-white py-3">
                            <h3 class="mb-0">
                                <i class="fa-solid fa-folder-plus me-2"></i>
                                Update Category
                            </h3>
                        </div>

                        <div class="card-body p-5">

                            <form action="{{ route('categories.update', $category) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="mb-4">
                                    <label class="form-label fw-bold">
                                        Category Name
                                    </label>

                                    <input type="text" name="name"
                                        class="form-control @error('name') is-invalid @enderror"
                                        value="{{ old('name', $category->name) }}" placeholder="Category Name">

                                    @error('name')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div class="text-end">

                                    <button class="btn btn-success btn-lg px-5">

                                        <i class="fa-solid fa-check me-2"></i>

                                        Update Category

                                    </button>

                                </div>

                            </form>

                        </div>

                    </div>

                </div>

            </div>

        </div>
    </section>
    </main>
@endsection
