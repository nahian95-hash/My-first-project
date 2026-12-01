@extends('layouts.app')

@section('title', 'Process Book Return')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0"><i class="bi bi-box-arrow-in-left me-2 text-success"></i>Process Book Return</h5>
            </div>
            <div class="card-body p-4">
                <!-- Loan Summary Card -->
                <div class="bg-light p-3 rounded mb-4 border">
                    <div class="row g-2">
                        <div class="col-md-6">
                            <small class="text-muted d-block">Book Title</small>
                            <strong class="text-primary">{{ $borrowing->book->title }}</strong>
                            <div class="small text-muted">ISBN: {{ $borrowing->book->isbn }}</div>
                        </div>
                        <div class="col-md-6">
                            <small class="text-muted d-block">Borrowed By</small>
                            <strong>{{ $borrowing->member->name }}</strong>
                            <div class="small text-muted">Student ID: {{ $borrowing->member->student_id }}</div>
                        </div>
                        <div class="col-md-4 mt-2">
                            <small class="text-muted d-block">Issue Date</small>
                            <span>{{ $borrowing->issue_date->format('M d, Y') }}</span>
                        </div>
                        <div class="col-md-4 mt-2">
                            <small class="text-muted d-block">Due Date</small>
                            <span class="{{ $overdueDays > 0 ? 'text-danger fw-bold' : '' }}">
                                {{ $borrowing->due_date->format('M d, Y') }}
                            </span>
                        </div>
                        <div class="col-md-4 mt-2">
                            <small class="text-muted d-block">Status</small>
                            @if($overdueDays > 0)
                                <span class="badge bg-danger">{{ $overdueDays }} Days Overdue!</span>
                            @else
                                <span class="badge bg-success">On Schedule</span>
                            @endif
                        </div>
                    </div>
                </div>

                <form action="{{ route('borrowings.processReturn', $borrowing->id) }}" method="POST">
                    @csrf

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="return_date" class="form-label fw-semibold">Return Date *</label>
                            <input type="date" class="form-control @error('return_date') is-invalid @enderror" 
                                   id="return_date" name="return_date" value="{{ old('return_date', $today->toDateString()) }}" required>
                        </div>

                        <div class="col-md-6">
                            <label for="fine_amount" class="form-label fw-semibold">Late Fine ($)</label>
                            <input type="number" step="0.50" min="0" class="form-control @error('fine_amount') is-invalid @enderror" 
                                   id="fine_amount" name="fine_amount" value="{{ old('fine_amount', $suggestedFine) }}">
                            <small class="text-muted">Calculated fine: $5.00/day overdue.</small>
                        </div>

                        <!-- Payment Collection Option -->
                        <div class="col-12" id="paymentSection">
                            <div class="card border-warning bg-warning bg-opacity-10 p-3">
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" name="collect_payment" id="collect_payment" value="1" 
                                        {{ $suggestedFine > 0 ? 'checked' : '' }}>
                                    <label class="form-check-label fw-semibold" for="collect_payment">
                                        Collect fine payment right now and generate receipt
                                    </label>
                                </div>
                                <div class="row g-2 mt-1" id="paymentMethodBox">
                                    <div class="col-md-6">
                                        <label class="form-label small fw-semibold">Payment Method</label>
                                        <select name="payment_method" class="form-select form-select-sm">
                                            <option value="cash">Cash</option>
                                            <option value="bkash">bKash</option>
                                            <option value="nagad">Nagad</option>
                                            <option value="card">Debit/Credit Card</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <label for="notes" class="form-label fw-semibold">Return Remarks / Condition</label>
                            <textarea class="form-control" id="notes" name="notes" rows="2" 
                                      placeholder="e.g. Returned in good condition, fine paid in full."></textarea>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('borrowings.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-1"></i>Cancel
                        </a>
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-check-circle me-1"></i>Confirm Book Return
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

