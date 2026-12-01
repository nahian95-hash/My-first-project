@extends('layouts.app')

@section('title', 'Book Catalog')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-0">Library Book Catalog</h3>
        <p class="text-muted small mb-0">Search, browse, and manage library collection</p>
    </div>
    @if(auth()->user()->isAdmin() || auth()->user()->isLibrarian())
    <a href="{{ route('books.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i>Add New Book
    </a>
    @endif
</div>

<!-- Search and Filter Card -->
<div class="card shadow-sm border-0 mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('books.index') }}" class="row g-2 align-items-center">
            <div class="col-md-5">
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control border-start-0" 
                           placeholder="Search by Title, Author, or ISBN..." value="{{ request('search') }}">
                </div>
            </div>

            <div class="col-md-3">
                <select name="category_id" class="form-select">
                    <option value="">All Categories</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-2">
                <select name="availability" class="form-select">
                    <option value="">All Status</option>
                    <option value="available" {{ request('availability') == 'available' ? 'selected' : '' }}>Available Now</option>
                    <option value="unavailable" {{ request('availability') == 'unavailable' ? 'selected' : '' }}>Out of Stock</option>
                </select>
            </div>

            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-secondary w-100">
                    <i class="bi bi-funnel me-1"></i>Filter
                </button>
                @if(request()->hasAny(['search', 'category_id', 'availability']))
                <a href="{{ route('books.index') }}" class="btn btn-outline-danger" title="Clear Filters">
                    <i class="bi bi-x-lg"></i>
                </a>
                @endif
            </div>
        </form>
    </div>
</div>

<!-- Books List Table -->
<div class="card shadow-sm border-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Book Details</th>
                    <th>Category</th>
                    <th>ISBN</th>
                    <th>Rack No.</th>
                    <th>Availability</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($books as $book)
                <tr>
                    <td>
                        <a href="{{ route('books.show', $book->id) }}" class="fw-bold text-decoration-none text-primary fs-6">
                            {{ $book->title }}
                        </a>
                        <div class="text-muted small">
                            <i class="bi bi-person me-1"></i>{{ $book->author }}
                            @if($book->publish_year) &bull; {{ $book->publish_year }} @endif
                        </div>
                    </td>
                    <td>
                        <span class="badge bg-light text-dark border">{{ $book->category->name }}</span>
                    </td>
                    <td><code>{{ $book->isbn }}</code></td>
                    <td>
                        <span class="badge bg-secondary">{{ $book->rack_number ?? 'Not assigned' }}</span>
                    </td>
                    <td>
                        @if($book->available_copies > 0)
                            <span class="badge bg-success">
                                <i class="bi bi-check-circle me-1"></i>{{ $book->available_copies }} of {{ $book->total_copies }} Available
                            </span>
                        @else
                            <span class="badge bg-danger">
                                <i class="bi bi-x-circle me-1"></i>0 of {{ $book->total_copies }} Available
                            </span>
                        @endif
                    </td>
                    <td class="text-end">
                        <div class="btn-group btn-group-sm">
                            <a href="{{ route('books.show', $book->id) }}" class="btn btn-outline-primary" title="View Details">
                                <i class="bi bi-eye"></i>
                            </a>

                            @if(auth()->user()->isAdmin() || auth()->user()->isLibrarian())
                            <a href="{{ route('books.edit', $book->id) }}" class="btn btn-outline-secondary" title="Edit Book">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('books.destroy', $book->id) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Are you sure you want to delete this book?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger" title="Delete Book">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-5 text-muted">
                        <i class="bi bi-search fs-2 d-block mb-2 text-muted"></i>
                        No books found matching your criteria.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($books->hasPages())
    <div class="card-footer bg-white">
        {{ $books->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>
@endsection

