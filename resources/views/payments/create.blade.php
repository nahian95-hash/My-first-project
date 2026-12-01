@extends('layouts.app')

@section('title', 'Record Payment')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0"><i class="bi bi-cash-coin me-2 text-success"></i>Record New Payment / Fine</h5>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('payments.store') }}" method="POST">
                    @csrf

                    <div class="row g-3">
                        <div class="col-12">
                            <label for="member_id" class="form-label fw-semibold">Select Member *</label>
                            <select name="member_id" id="member_id" class="form-select @error('member_id') is-invalid @enderror" required>
                                <option value="">-- Choose Member --</option>
                                @foreach($members as $m)
                                    <option value="{{ $m->id }}" {{ (old('member_id', $selectedMemberId) == $m->id) ? 'selected' : '' }}>
                                        {{ $m->name }} (Student ID: {{ $m->student_id }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="amount" class="form-label fw-semibold">Amount ($) *</label>
                            <input type="number" step="0.50" min="0.01" class="form-control @error('amount') is-invalid @enderror" 
                                   id="amount" name="amount" value="{{ old('amount', $defaultAmount) }}" required>
                        </div>

                        <div class="col-md-6">
                            <label for="payment_date" class="form-label fw-semibold">Payment Date *</label>
                            <input type="date" class="form-control @error('payment_date') is-invalid @enderror" 
                                   id="payment_date" name="payment_date" value="{{ old('payment_date', $defaultDate) }}" required>
                        </div>

                        <div class="col-md-6">
                            <label for="payment_type" class="form-label fw-semibold">Payment Type *</label>
                            <select name="payment_type" id="payment_type" class="form-select @error('payment_type') is-invalid @enderror" required>
                                <option value="late_fee" {{ old('payment_type') == 'late_fee' ? 'selected' : '' }}>Late Return Fine</option>
                                <option value="membership" {{ old('payment_type') == 'membership' ? 'selected' : '' }}>Membership Fee</option>
                                <option value="lost_book" {{ old('payment_type') == 'lost_book' ? 'selected' : '' }}>Lost Book Compensation</option>
                                <option value="other" {{ old('payment_type') == 'other' ? 'selected' : '' }}>Other Fee</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="payment_method" class="form-label fw-semibold">Payment Method *</label>
                            <select name="payment_method" id="payment_method" class="form-select @error('payment_method') is-invalid @enderror" required>
                                <option value="cash" {{ old('payment_method') == 'cash' ? 'selected' : '' }}>Cash</option>
                                <option value="bkash" {{ old('payment_method') == 'bkash' ? 'selected' : '' }}>bKash</option>
                                <option value="nagad" {{ old('payment_method') == 'nagad' ? 'selected' : '' }}>Nagad</option>
                                <option value="card" {{ old('payment_method') == 'card' ? 'selected' : '' }}>Credit / Debit Card</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="transaction_id" class="form-label fw-semibold">Transaction ID (if digital)</label>
                            <input type="text" class="form-control @error('transaction_id') is-invalid @enderror" 
                                   id="transaction_id" name="transaction_id" value="{{ old('transaction_id') }}" placeholder="e.g. TRX98273612">
                        </div>

                        <div class="col-md-6">
                            <label for="borrowing_id" class="form-label fw-semibold">Linked Borrowing ID (optional)</label>
                            <input type="number" class="form-control @error('borrowing_id') is-invalid @enderror" 
                                   id="borrowing_id" name="borrowing_id" value="{{ old('borrowing_id', $selectedBorrowingId) }}" placeholder="e.g. 5">
                        </div>

                        <div class="col-12">
                            <label for="notes" class="form-label fw-semibold">Payment Notes / Description</label>
                            <textarea class="form-control @error('notes') is-invalid @enderror" 
                                      id="notes" name="notes" rows="2" placeholder="e.g. Paid in full at library counter.">{{ old('notes') }}</textarea>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('payments.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-1"></i>Cancel
                        </a>
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-check2-circle me-1"></i>Save Payment &amp; Print Receipt
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

