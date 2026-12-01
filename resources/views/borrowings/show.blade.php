@extends('layouts.app')

@section('title', 'Loan Slip #LN-' . $borrowing->id)

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card shadow-sm border-0" id="printableSlip">
            <div class="card-body p-4">
                <!-- Header -->
                <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-3">
                    <div>
                        <h4 class="fw-bold mb-0 text-primary">Nahian Library System</h4>
                        <span class="text-muted small">Book Circulation &amp; Loan Slip</span>
                    </div>
                    <div class="text-end">
                        <span class="badge bg-light text-dark border fs-6">#LN-{{ $borrowing->id }}</span>
                        <div class="small text-muted">{{ $borrowing->created_at->format('M d, Y h:i A') }}</div>
                    </div>
                </div>

                <!-- Status Banner -->
                <div class="alert {{ $borrowing->status === 'returned' ? 'alert-success' : ($borrowing->isOverdue() ? 'alert-danger' : 'alert-warning') }} py-2 text-center fw-semibold">
                    Current Status: {{ strtoupper($borrowing->status) }}
                    @if($borrowing->isOverdue() && $borrowing->status !== 'returned')
                        ({{ $borrowing->overdueDays() }} days overdue)
                    @endif
                </div>

                <!-- Details Grid -->
                <div class="row g-3 my-2">
                    <div class="col-md-6">
                        <h6 class="fw-bold text-muted small text-uppercase">Book Information</h6>
                        <p class="mb-1 fw-bold fs-6">{{ $borrowing->book->title }}</p>
                        <p class="mb-1 text-muted small">Author: {{ $borrowing->book->author }}</p>
                        <p class="mb-1 text-muted small">ISBN: {{ $borrowing->book->isbn }}</p>
                        <p class="mb-0 text-muted small">Category: {{ $borrowing->book->category->name }}</p>
                    </div>

                    <div class="col-md-6">
                        <h6 class="fw-bold text-muted small text-uppercase">Borrower Details</h6>
                        <p class="mb-1 fw-bold fs-6">{{ $borrowing->member->name }}</p>
                        <p class="mb-1 text-muted small">Student ID: {{ $borrowing->member->student_id }}</p>
                        <p class="mb-1 text-muted small">Dept: {{ $borrowing->member->department ?? 'General' }}</p>
                        <p class="mb-0 text-muted small">Phone: {{ $borrowing->member->phone }}</p>
                    </div>
                </div>

                <hr>

                <div class="row g-3 text-center my-2">
                    <div class="col-4">
                        <small class="text-muted d-block">Issue Date</small>
                        <strong>{{ $borrowing->issue_date->format('M d, Y') }}</strong>
                    </div>
                    <div class="col-4">
                        <small class="text-muted d-block">Due Date</small>
                        <strong class="{{ $borrowing->isOverdue() ? 'text-danger' : '' }}">{{ $borrowing->due_date->format('M d, Y') }}</strong>
                    </div>
                    <div class="col-4">
                        <small class="text-muted d-block">Return Date</small>
                        <strong>{{ $borrowing->return_date ? $borrowing->return_date->format('M d, Y') : 'Not returned yet' }}</strong>
                    </div>
                </div>

                @if($borrowing->fine_amount > 0)
                <div class="bg-light p-3 rounded my-3 border text-center">
                    <span class="text-muted">Late Fine Amount: </span>
                    <strong class="text-danger fs-5">${{ number_format($borrowing->fine_amount, 2) }}</strong>
                </div>
                @endif

                @if($borrowing->notes)
                <div class="mt-3">
                    <small class="text-muted d-block">Remarks / Notes:</small>
                    <p class="small text-muted">{{ $borrowing->notes }}</p>
                </div>
                @endif

                <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top d-print-none">
                    <a href="{{ route('borrowings.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1"></i>Back to List
                    </a>
                    <div>
                        <button onclick="window.print()" class="btn btn-outline-primary me-2">
                            <i class="bi bi-printer me-1"></i>Print Slip
                        </button>
                        @if($borrowing->status === 'issued')
                        <a href="{{ route('borrowings.return', $borrowing->id) }}" class="btn btn-success">
                            <i class="bi bi-box-arrow-in-left me-1"></i>Return Book
                        </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

