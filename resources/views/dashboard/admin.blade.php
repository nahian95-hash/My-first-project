@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-0">Dashboard Overview</h3>
        <p class="text-muted small mb-0">Welcome to Nahian Library Management System</p>
    </div>
    <div>
        <a href="{{ route('borrowings.create') }}" class="btn btn-primary btn-sm me-2">
            <i class="bi bi-arrow-up-right-circle me-1"></i>Issue Book
        </a>
        <a href="{{ route('books.create') }}" class="btn btn-outline-primary btn-sm me-2">
            <i class="bi bi-plus-circle me-1"></i>Add Book
        </a>
        <a href="{{ route('members.create') }}" class="btn btn-outline-success btn-sm">
            <i class="bi bi-person-plus me-1"></i>Add Member
        </a>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row g-3 mb-4">
    <div class="col-md-4 col-xl-2">
        <div class="card stat-card p-3" style="border-left-color: #0d6efd;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-muted small">Total Titles</span>
                    <h4 class="fw-bold mb-0 mt-1">{{ $totalBooks }}</h4>
                </div>
                <i class="bi bi-journal-text fs-2 text-primary opacity-50"></i>
            </div>
        </div>
    </div>

    <div class="col-md-4 col-xl-2">
        <div class="card stat-card p-3" style="border-left-color: #198754;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-muted small">Available Copies</span>
                    <h4 class="fw-bold mb-0 mt-1">{{ $availableCopies }} <small class="text-muted fs-6">/ {{ $totalCopies }}</small></h4>
                </div>
                <i class="bi bi-check2-circle fs-2 text-success opacity-50"></i>
            </div>
        </div>
    </div>

    <div class="col-md-4 col-xl-2">
        <div class="card stat-card p-3" style="border-left-color: #0dcaf0;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-muted small">Registered Members</span>
                    <h4 class="fw-bold mb-0 mt-1">{{ $totalMembers }}</h4>
                </div>
                <i class="bi bi-people fs-2 text-info opacity-50"></i>
            </div>
        </div>
    </div>

    <div class="col-md-4 col-xl-2">
        <div class="card stat-card p-3" style="border-left-color: #ffc107;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-muted small">Issued Books</span>
                    <h4 class="fw-bold mb-0 mt-1">{{ $activeBorrowings }}</h4>
                </div>
                <i class="bi bi-arrow-repeat fs-2 text-warning opacity-50"></i>
            </div>
        </div>
    </div>

    <div class="col-md-4 col-xl-2">
        <div class="card stat-card p-3" style="border-left-color: #dc3545;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-muted small">Overdue Books</span>
                    <h4 class="fw-bold mb-0 mt-1 text-danger">{{ $overdueCount }}</h4>
                </div>
                <i class="bi bi-exclamation-octagon fs-2 text-danger opacity-50"></i>
            </div>
        </div>
    </div>

    <div class="col-md-4 col-xl-2">
        <div class="card stat-card p-3" style="border-left-color: #6f42c1;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-muted small">Fines Collected</span>
                    <h4 class="fw-bold mb-0 mt-1">${{ number_format($totalFinesCollected, 2) }}</h4>
                </div>
                <i class="bi bi-cash fs-2 text-purple opacity-50" style="color: #6f42c1;"></i>
            </div>
        </div>
    </div>
</div>

<!-- Overdue Books Alert Section (if any exist) -->
@if($overdueCount > 0)
<div class="card mb-4 border-danger shadow-sm">
    <div class="card-header bg-danger text-white d-flex justify-content-between align-items-center py-2">
        <span class="fw-bold"><i class="bi bi-exclamation-triangle-fill me-2"></i>Action Needed: Overdue Borrowings ({{ $overdueCount }})</span>
        <a href="{{ route('borrowings.index', ['status' => 'overdue']) }}" class="btn btn-sm btn-light py-0">View All</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Book</th>
                    <th>Member</th>
                    <th>Due Date</th>
                    <th>Days Overdue</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($overdueBorrowings->take(5) as $b)
                <tr>
                    <td class="fw-semibold">{{ $b->book->title }}</td>
                    <td>{{ $b->member->name }} <span class="badge bg-light text-dark">({{ $b->member->student_id }})</span></td>
                    <td class="text-danger fw-semibold">{{ $b->due_date->format('M d, Y') }}</td>
                    <td>
                        <span class="badge bg-danger">{{ $b->overdueDays() }} days late</span>
                    </td>
                    <td>
                        <a href="{{ route('borrowings.return', $b->id) }}" class="btn btn-sm btn-outline-danger">
                            <i class="bi bi-box-arrow-in-left me-1"></i>Return Book
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif

<!-- Recent Borrowing Activity Table -->
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="fw-bold mb-0"><i class="bi bi-clock-history me-2 text-primary"></i>Recent Book Issues &amp; Returns</h5>
        <a href="{{ route('borrowings.index') }}" class="btn btn-sm btn-outline-primary">View Full Log</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Book</th>
                    <th>Member</th>
                    <th>Issue Date</th>
                    <th>Due Date</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentBorrowings as $borrowing)
                <tr>
                    <td>#{{ $borrowing->id }}</td>
                    <td>
                        <a href="{{ route('books.show', $borrowing->book->id) }}" class="fw-semibold text-decoration-none">
                            {{ $borrowing->book->title }}
                        </a>
                        <div class="small text-muted">{{ $borrowing->book->author }}</div>
                    </td>
                    <td>
                        <a href="{{ route('members.show', $borrowing->member->id) }}" class="text-decoration-none text-dark">
                            {{ $borrowing->member->name }}
                        </a>
                        <div class="small text-muted">{{ $borrowing->member->student_id }}</div>
                    </td>
                    <td>{{ $borrowing->issue_date->format('M d, Y') }}</td>
                    <td>{{ $borrowing->due_date->format('M d, Y') }}</td>
                    <td>
                        @if($borrowing->status === 'returned')
                            <span class="badge bg-success">Returned</span>
                        @elseif($borrowing->isOverdue())
                            <span class="badge bg-danger">Overdue</span>
                        @else
                            <span class="badge bg-warning text-dark">Issued</span>
                        @endif
                    </td>
                    <td>
                        <div class="btn-group btn-group-sm">
                            <a href="{{ route('borrowings.show', $borrowing->id) }}" class="btn btn-outline-secondary" title="View Details">
                                <i class="bi bi-eye"></i>
                            </a>
                            @if($borrowing->status === 'issued')
                            <a href="{{ route('borrowings.return', $borrowing->id) }}" class="btn btn-outline-success" title="Return Book">
                                <i class="bi bi-box-arrow-in-left"></i> Return
                            </a>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-4 text-muted">No borrowing records found yet.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

