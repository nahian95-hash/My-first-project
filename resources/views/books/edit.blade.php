@extends('layouts.app')

@section('title', 'Edit Book')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0"><i class="bi bi-pencil-square me-2 text-primary"></i>Edit Book: {{ $book->title }}</h5>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('books.update', $book->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">
                        <div class="col-md-8">
                            <label for="title" class="form-label fw-semibold">Book Title *</label>
                            <input type="text" class="form-control @error('title') is-invalid @enderror" 
                                   id="title" name="title" value="{{ old('title', $book->title) }}" required>
                        </div>

                        <div class="col-md-4">
                            <label for="category_id" class="form-label fw-semibold">Category *</label>
                            <select name="category_id" id="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id', $book->category_id) == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="author" class="form-label fw-semibold">Author *</label>
                            <input type="text" class="form-control @error('author') is-invalid @enderror" 
                                   id="author" name="author" value="{{ old('author', $book->author) }}" required>
                        </div>

                        <div class="col-md-6">
                            <label for="isbn" class="form-label fw-semibold">ISBN *</label>
                            <input type="text" class="form-control @error('isbn') is-invalid @enderror" 
                                   id="isbn" name="isbn" value="{{ old('isbn', $book->isbn) }}" required>
                        </div>

                        <div class="col-md-6">
                            <label for="publisher" class="form-label fw-semibold">Publisher</label>
                            <input type="text" class="form-control @error('publisher') is-invalid @enderror" 
                                   id="publisher" name="publisher" value="{{ old('publisher', $book->publisher) }}">
                        </div>

                        <div class="col-md-3">
                            <label for="publish_year" class="form-label fw-semibold">Year</label>
                            <input type="number" class="form-control @error('publish_year') is-invalid @enderror" 
                                   id="publish_year" name="publish_year" value="{{ old('publish_year', $book->publish_year) }}">
                        </div>

                        <div class="col-md-3">
                            <label for="total_copies" class="form-label fw-semibold">Total Copies *</label>
                            <input type="number" class="form-control @error('total_copies') is-invalid @enderror" 
                                   id="total_copies" name="total_copies" value="{{ old('total_copies', $book->total_copies) }}" min="1" required>
                        </div>

                        <div class="col-md-6">
                            <label for="rack_number" class="form-label fw-semibold">Shelf / Rack Number</label>
                            <input type="text" class="form-control @error('rack_number') is-invalid @enderror" 
                                   id="rack_number" name="rack_number" value="{{ old('rack_number', $book->rack_number) }}">
                        </div>

                        <div class="col-12">
                            <label for="description" class="form-label fw-semibold">Description / Summary</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" name="description" rows="3">{{ old('description', $book->description) }}</textarea>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('books.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-1"></i>Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-1"></i>Update Book
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

