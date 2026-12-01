@extends('layouts.app')

@section('title', $book->title)

@section('content')
<div class="row justify-content-center">
    <div class="col-md-9">
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <span class="badge bg-primary mb-2">{{ $book->category->name }}</span>
                        <h2 class="fw-bold mb-1">{{ $book->title }}</h2>
                        <h5 class="text-muted fw-normal">By {{ $book->author }}</h5>
                    </div>
                    <div>
                        @if($book->available_copies > 0)
                            <span class="badge bg-success fs-6 p-2">
                                <i class="bi bi-check-circle me-1"></i>Available ({{ $book->available_copies }} copies)
                            </span>
                        @else
                            <span class="badge bg-danger fs-6 p-2">
                                <i class="bi bi-x-circle me-1"></i>Currently Out of Stock
                            </span>
                        @endif
                    </div>
                </div>

                <hr>

                <div class="row g-3 my-2">
                    <div class="col-md-3">
                        <span class="text-muted small d-block">ISBN</span>
                        <strong>{{ $book->isbn }}</strong>
                    </div>
                    <div class="col-md-3">
                        <span class="text-muted small d-block">Publisher</span>
                        <strong>{{ $book->publisher ?? 'N/A' }}</strong>
                    </div>
                    <div class="col-md-2">
                        <span class="text-muted small d-block">Publication Year</span>
                        <strong>{{ $book->publish_year ?? 'N/A' }}</strong>
                    </div>
                    <div class="col-md-2">
                        <span class="text-muted small d-block">Rack / Shelf</span>
                        <strong>{{ $book->rack_number ?? 'N/A' }}</strong>
                    </div>
                    <div class="col-md-2">
                        <span class="text-muted small d-block">Total Copies</span>
                        <strong>{{ $book->total_copies }}</strong>
                    </div>
                </div>

                @if($book->description)
                <div class="mt-4">
                    <h6 class="fw-bold">Description / Book Summary</h6>
                    <p class="text-muted">{{ $book->description }}</p>
                </div>
                @endif

                <div class="d-flex justify-content-between mt-4 pt-3 border-top">
                    <a href="{{ route('books.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1"></i>Back to Catalog
                    </a>
                    
                    @if(auth()->user()->isAdmin() || auth()->user()->isLibrarian())
                    <div>
                        <a href="{{ route('books.edit', $book->id) }}" class="btn btn-outline-primary me-2">
                            <i class="bi bi-pencil me-1"></i>Edit Book
                        </a>
                        @if($book->available_copies > 0)
                        <a href="{{ route('borrowings.create') }}?book_id={{ $book->id }}" class="btn btn-success">
                            <i class="bi bi-arrow-up-right-circle me-1"></i>Issue This Book
                        </a>
                        @endif
                    </div>
                    @endif
                </div>
            </div>
        </div>

        @if(auth()->user()->isAdmin() || auth()->user()->isLibrarian())
        <!-- Current Borrowers Log for this book -->
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0"><i class="bi bi-clock-history me-2 text-primary"></i>Borrowing History for this Book</h5>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Member</th>
                            <th>Issue Date</th>
                            <th>Due Date</th>
                            <th>Return Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($book->borrowings as $borrowing)
                        <tr>
                            <td class="fw-semibold">
                                <a href="{{ route('members.show', $borrowing->member->id) }}" class="text-decoration-none">
                                    {{ $borrowing->member->name }} ({{ $borrowing->member->student_id }})
                                </a>
                            </td>
                            <td>{{ $borrowing->issue_date->format('M d, Y') }}</td>
                            <td>{{ $borrowing->due_date->format('M d, Y') }}</td>
                            <td>{{ $borrowing->return_date ? $borrowing->return_date->format('M d, Y') : '-' }}</td>
                            <td>
                                @if($borrowing->status === 'returned')
                                    <span class="badge bg-success">Returned</span>
                                @elseif($borrowing->isOverdue())
                                    <span class="badge bg-danger">Overdue</span>
                                @else
                                    <span class="badge bg-warning text-dark">Issued</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-3 text-muted">No borrowing history yet for this book.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection

