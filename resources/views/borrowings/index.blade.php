@extends('layouts.app')

@section('title', 'Issue & Return Records')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-0">Book Issues &amp; Returns</h3>
        <p class="text-muted small mb-0">Manage library loans, track due dates, and process returns</p>
    </div>
    <a href="{{ route('borrowings.create') }}" class="btn btn-primary">
        <i class="bi bi-arrow-up-right-circle me-1"></i>Issue a Book
    </a>
</div>

<!-- Filter Pills and Search -->
<div class="card shadow-sm border-0 mb-4">
    <div class="card-body">
        <div class="row g-2 align-items-center">
            <div class="col-md-7">
                <div class="btn-group" role="group">
                    <a href="{{ route('borrowings.index') }}" 
                       class="btn btn-sm {{ !request('status') ? 'btn-primary' : 'btn-outline-primary' }}">
                        All Records
                    </a>
                    <a href="{{ route('borrowings.index', ['status' => 'issued']) }}" 
                       class="btn btn-sm {{ request('status') === 'issued' ? 'btn-warning text-dark' : 'btn-outline-warning text-dark' }}">
                        Currently Issued
                    </a>
                    <a href="{{ route('borrowings.index', ['status' => 'overdue']) }}" 
                       class="btn btn-sm {{ request('status') === 'overdue' ? 'btn-danger' : 'btn-outline-danger' }}">
                        Overdue Only
                    </a>
                    <a href="{{ route('borrowings.index', ['status' => 'returned']) }}" 
                       class="btn btn-sm {{ request('status') === 'returned' ? 'btn-success' : 'btn-outline-success' }}">
                        Returned
                    </a>
                </div>
            </div>

            <div class="col-md-5">
                <form method="GET" action="{{ route('borrowings.index') }}" class="input-group input-group-sm">
                    @if(request('status'))
                        <input type="hidden" name="status" value="{{ request('status') }}">
                    @endif
                    <input type="text" name="search" class="form-control" 
                           placeholder="Search by book title or member name..." value="{{ request('search') }}">
                    <button class="btn btn-secondary" type="submit"><i class="bi bi-search"></i></button>
                    @if(request('search'))
                        <a href="{{ route('borrowings.index', request()->only('status')) }}" class="btn btn-outline-secondary">
                            <i class="bi bi-x-lg"></i>
                        </a>
                    @endif
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Borrowings Table -->
<div class="card shadow-sm border-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Loan #</th>
                    <th>Book</th>
                    <th>Member</th>
                    <th>Issue Date</th>
                    <th>Due Date</th>
                    <th>Return Date</th>
                    <th>Status</th>
                    <th>Fine</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($borrowings as $b)
                <tr>
                    <td><code>#LN-{{ $b->id }}</code></td>
                    <td>
                        <a href="{{ route('books.show', $b->book->id) }}" class="fw-semibold text-decoration-none">
                            {{ $b->book->title }}
                        </a>
                        <div class="small text-muted">{{ $b->book->author }}</div>
                    </td>
                    <td>
                        <a href="{{ route('members.show', $b->member->id) }}" class="text-decoration-none text-dark">
                            {{ $b->member->name }}
                        </a>
                        <div class="small text-muted">{{ $b->member->student_id }}</div>
                    </td>
                    <td>{{ $b->issue_date->format('M d, Y') }}</td>
                    <td>
                        <span class="{{ $b->isOverdue() ? 'text-danger fw-bold' : '' }}">
                            {{ $b->due_date->format('M d, Y') }}
                        </span>
                    </td>
                    <td>
                        {{ $b->return_date ? $b->return_date->format('M d, Y') : '-' }}
                    </td>
                    <td>
                        @if($b->status === 'returned')
                            <span class="badge bg-success">Returned</span>
                        @elseif($b->isOverdue())
                            <span class="badge bg-danger">Overdue ({{ $b->overdueDays() }}d)</span>
                        @else
                            <span class="badge bg-warning text-dark">Issued</span>
                        @endif
                    </td>
                    <td>
                        @if($b->fine_amount > 0)
                            <span class="text-danger fw-bold">${{ number_format($b->fine_amount, 2) }}</span>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td class="text-end">
                        <div class="btn-group btn-group-sm">
                            <a href="{{ route('borrowings.show', $b->id) }}" class="btn btn-outline-secondary" title="View Loan Slip">
                                <i class="bi bi-eye"></i>
                            </a>

                            @if($b->status === 'issued')
                            <a href="{{ route('borrowings.return', $b->id) }}" class="btn btn-success" title="Process Return">
                                <i class="bi bi-box-arrow-in-left me-1"></i>Return
                            </a>
                            @endif

                            <form action="{{ route('borrowings.destroy', $b->id) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Delete this borrowing record?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger" title="Delete">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="text-center py-4 text-muted">No borrowing records found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($borrowings->hasPages())
    <div class="card-footer bg-white">
        {{ $borrowings->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>
@endsection

