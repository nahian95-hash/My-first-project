@extends('layouts.app')

@section('title', 'Payments & Fines')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-0">Payments &amp; Fine Records</h3>
        <p class="text-muted small mb-0">Track all library fees, late returns, and collections</p>
    </div>
    <div class="d-flex align-items-center gap-3">
        <div class="badge bg-success fs-6 p-2">
            <i class="bi bi-wallet2 me-1"></i>Total Collected: ${{ number_format($totalCollected, 2) }}
        </div>
        <a href="{{ route('payments.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>Record New Payment
        </a>
    </div>
</div>

<!-- Search & Filter Bar -->
<div class="card shadow-sm border-0 mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('payments.index') }}" class="row g-2 align-items-center">
            <div class="col-md-5">
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control border-start-0" 
                           placeholder="Search member name or student ID..." value="{{ request('search') }}">
                </div>
            </div>

            <div class="col-md-3">
                <select name="payment_type" class="form-select">
                    <option value="">All Payment Types</option>
                    <option value="late_fee" {{ request('payment_type') == 'late_fee' ? 'selected' : '' }}>Late Return Fee</option>
                    <option value="membership" {{ request('payment_type') == 'membership' ? 'selected' : '' }}>Membership Fee</option>
                    <option value="lost_book" {{ request('payment_type') == 'lost_book' ? 'selected' : '' }}>Lost Book Compensation</option>
                </select>
            </div>

            <div class="col-md-2">
                <select name="payment_method" class="form-select">
                    <option value="">All Methods</option>
                    <option value="cash" {{ request('payment_method') == 'cash' ? 'selected' : '' }}>Cash</option>
                    <option value="bkash" {{ request('payment_method') == 'bkash' ? 'selected' : '' }}>bKash</option>
                    <option value="nagad" {{ request('payment_method') == 'nagad' ? 'selected' : '' }}>Nagad</option>
                    <option value="card" {{ request('payment_method') == 'card' ? 'selected' : '' }}>Card</option>
                </select>
            </div>

            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-secondary w-100"><i class="bi bi-funnel me-1"></i>Filter</button>
                @if(request()->hasAny(['search', 'payment_type', 'payment_method']))
                <a href="{{ route('payments.index') }}" class="btn btn-outline-danger" title="Clear Filters"><i class="bi bi-x-lg"></i></a>
                @endif
            </div>
        </form>
    </div>
</div>

<!-- Payments Table -->
<div class="card shadow-sm border-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Receipt #</th>
                    <th>Member</th>
                    <th>Associated Book</th>
                    <th>Amount</th>
                    <th>Type</th>
                    <th>Method</th>
                    <th>Date</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($payments as $p)
                <tr>
                    <td><code>#REC-{{ $p->id }}</code></td>
                    <td>
                        <a href="{{ route('members.show', $p->member->id) }}" class="fw-semibold text-decoration-none">
                            {{ $p->member->name }}
                        </a>
                        <div class="small text-muted">{{ $p->member->student_id }}</div>
                    </td>
                    <td>
                        @if($p->borrowing && $p->borrowing->book)
                            <span class="text-truncate d-inline-block" style="max-width: 200px;">
                                {{ $p->borrowing->book->title }}
                            </span>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td class="fw-bold text-success fs-6">${{ number_format($p->amount, 2) }}</td>
                    <td>
                        <span class="badge bg-light text-dark border">
                            {{ ucfirst(str_replace('_', ' ', $p->payment_type)) }}
                        </span>
                    </td>
                    <td>
                        <span class="badge bg-secondary">{{ ucfirst($p->payment_method) }}</span>
                    </td>
                    <td>{{ $p->payment_date->format('M d, Y') }}</td>
                    <td class="text-end">
                        <div class="btn-group btn-group-sm">
                            <a href="{{ route('payments.show', $p->id) }}" class="btn btn-outline-primary" title="View / Print Receipt">
                                <i class="bi bi-printer"></i>
                            </a>
                            <form action="{{ route('payments.destroy', $p->id) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Are you sure you want to delete this payment record?')">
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
                    <td colspan="8" class="text-center py-4 text-muted">No payment records found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($payments->hasPages())
    <div class="card-footer bg-white">
        {{ $payments->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>
@endsection

