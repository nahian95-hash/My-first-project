@extends('layouts.app')

@section('title', 'Student Portal')

@section('content')
<!-- Student Profile Welcome Banner -->
<div class="card bg-primary text-white mb-4 border-0 shadow-sm">
    <div class="card-body p-4">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h3 class="fw-bold mb-1">Hello, {{ $user->name }}!</h3>
                <p class="mb-0 opacity-75">
                    Student ID: <strong>{{ $user->student_id ?? ($member->student_id ?? 'N/A') }}</strong> | 
                    Department: <strong>{{ $member->department ?? 'General' }}</strong>
                </p>
            </div>
            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                <a href="{{ route('books.index') }}" class="btn btn-light text-primary fw-semibold">
                    <i class="bi bi-search me-1"></i>Browse Book Catalog
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Student Stats -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card stat-card p-3" style="border-left-color: #ffc107;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-muted small">Currently Borrowed</span>
                    <h4 class="fw-bold mb-0 mt-1">
                        {{ $myBorrowings->where('status', 'issued')->count() }} books
                    </h4>
                </div>
                <i class="bi bi-journal-check fs-2 text-warning opacity-50"></i>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card stat-card p-3" style="border-left-color: #dc3545;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-muted small">Overdue Books</span>
                    <h4 class="fw-bold mb-0 mt-1 {{ $myOverdueCount > 0 ? 'text-danger' : '' }}">
                        {{ $myOverdueCount }} books
                    </h4>
                </div>
                <i class="bi bi-alarm fs-2 text-danger opacity-50"></i>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card stat-card p-3" style="border-left-color: #198754;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-muted small">Fines Paid</span>
                    <h4 class="fw-bold mb-0 mt-1 text-success">
                        ${{ number_format($myTotalFines, 2) }}
                    </h4>
                </div>
                <i class="bi bi-receipt fs-2 text-success opacity-50"></i>
            </div>
        </div>
    </div>
</div>

<!-- My Borrowed Books Table -->
<div class="card shadow-sm border-0 mb-4">
    <div class="card-header bg-white py-3">
        <h5 class="fw-bold mb-0"><i class="bi bi-bookshelf me-2 text-primary"></i>My Borrowing Records</h5>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Book Title</th>
                    <th>Author</th>
                    <th>Issue Date</th>
                    <th>Due Date</th>
                    <th>Return Date</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($myBorrowings as $borrowing)
                <tr>
                    <td class="fw-semibold">
                        <a href="{{ route('books.show', $borrowing->book->id) }}" class="text-decoration-none">
                            {{ $borrowing->book->title }}
                        </a>
                    </td>
                    <td>{{ $borrowing->book->author }}</td>
                    <td>{{ $borrowing->issue_date->format('M d, Y') }}</td>
                    <td>{{ $borrowing->due_date->format('M d, Y') }}</td>
                    <td>
                        {{ $borrowing->return_date ? $borrowing->return_date->format('M d, Y') : '-' }}
                    </td>
                    <td>
                        @if($borrowing->status === 'returned')
                            <span class="badge bg-success">Returned</span>
                        @elseif($borrowing->isOverdue())
                            <span class="badge bg-danger">Overdue ({{ $borrowing->overdueDays() }} days late)</span>
                        @else
                            <span class="badge bg-warning text-dark">Currently Borrowed</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-4 text-muted">
                        You have not borrowed any books yet. <a href="{{ route('books.index') }}">Browse the catalog</a> to find books!
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Featured / Available Books -->
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="fw-bold mb-0"><i class="bi bi-star me-2 text-warning"></i>Explore Available Books in Library</h5>
        <a href="{{ route('books.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
    </div>
    <div class="card-body">
        <div class="row g-3">
            @foreach($featuredBooks as $b)
            <div class="col-md-4">
                <div class="border rounded p-3 h-100 bg-light">
                    <span class="badge bg-secondary mb-2">{{ $b->category->name }}</span>
                    <h6 class="fw-bold mb-1">{{ $b->title }}</h6>
                    <p class="small text-muted mb-2">By {{ $b->author }}</p>
                    <div class="d-flex justify-content-between align-items-center mt-auto">
                        <small class="{{ $b->available_copies > 0 ? 'text-success' : 'text-danger' }}">
                            <i class="bi {{ $b->available_copies > 0 ? 'bi-check-circle' : 'bi-x-circle' }} me-1"></i>
                            {{ $b->available_copies > 0 ? $b->available_copies . ' copies available' : 'Out of stock' }}
                        </small>
                        <a href="{{ route('books.show', $b->id) }}" class="btn btn-sm btn-outline-primary">View</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection

