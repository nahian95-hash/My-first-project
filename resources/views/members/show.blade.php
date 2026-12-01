@extends('layouts.app')

@section('title', $member->name . ' - Profile')

@section('content')
<div class="row">
    <!-- Member Info Sidebar Card -->
    <div class="col-md-4">
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body text-center p-4">
                <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-inline-flex p-3 mb-3">
                    <i class="bi bi-person-fill fs-1"></i>
                </div>
                <h4 class="fw-bold mb-1">{{ $member->name }}</h4>
                <p class="text-muted mb-2"><code>{{ $member->student_id }}</code></p>
                <div>
                    @if($member->status === 'active')
                        <span class="badge bg-success">Active Member</span>
                    @elseif($member->status === 'inactive')
                        <span class="badge bg-secondary">Inactive</span>
                    @else
                        <span class="badge bg-danger">Suspended</span>
                    @endif
                </div>

                <hr class="my-3">

                <div class="text-start">
                    <div class="mb-2">
                        <small class="text-muted d-block">Department</small>
                        <strong>{{ $member->department ?? 'General' }}</strong>
                    </div>
                    <div class="mb-2">
                        <small class="text-muted d-block">Email</small>
                        <strong>{{ $member->email ?? 'Not provided' }}</strong>
                    </div>
                    <div class="mb-2">
                        <small class="text-muted d-block">Phone</small>
                        <strong>{{ $member->phone }}</strong>
                    </div>
                    <div class="mb-2">
                        <small class="text-muted d-block">Address</small>
                        <span>{{ $member->address ?? 'Not provided' }}</span>
                    </div>
                    <div>
                        <small class="text-muted d-block">Member Since</small>
                        <span>{{ $member->created_at->format('M d, Y') }}</span>
                    </div>
                </div>

                <div class="d-grid gap-2 mt-4">
                    <a href="{{ route('borrowings.create') }}?member_id={{ $member->id }}" class="btn btn-primary btn-sm">
                        <i class="bi bi-arrow-up-right-circle me-1"></i>Issue Book to Member
                    </a>
                    <a href="{{ route('payments.create') }}?member_id={{ $member->id }}" class="btn btn-outline-success btn-sm">
                        <i class="bi bi-cash me-1"></i>Record Payment
                    </a>
                    <a href="{{ route('members.edit', $member->id) }}" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-pencil me-1"></i>Edit Profile
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Borrowing and Payment History -->
    <div class="col-md-8">
        <!-- Borrowing History Card -->
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0"><i class="bi bi-book-half me-2 text-primary"></i>Borrowing History ({{ $member->borrowings->count() }})</h5>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Book Title</th>
                            <th>Issue Date</th>
                            <th>Due Date</th>
                            <th>Status</th>
                            <th>Fine</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($member->borrowings as $b)
                        <tr>
                            <td class="fw-semibold">{{ $b->book->title }}</td>
                            <td>{{ $b->issue_date->format('M d, Y') }}</td>
                            <td>{{ $b->due_date->format('M d, Y') }}</td>
                            <td>
                                @if($b->status === 'returned')
                                    <span class="badge bg-success">Returned</span>
                                @elseif($b->isOverdue())
                                    <span class="badge bg-danger">Overdue</span>
                                @else
                                    <span class="badge bg-warning text-dark">Issued</span>
                                @endif
                            </td>
                            <td>
                                @if($b->fine_amount > 0)
                                    <span class="text-danger fw-bold">${{ number_format($b->fine_amount, 2) }}</span>
                                @else
                                    <span class="text-muted">$0.00</span>
                                @endif
                            </td>
                            <td>
                                @if($b->status === 'issued')
                                <a href="{{ route('borrowings.return', $b->id) }}" class="btn btn-sm btn-outline-success">
                                    Return
                                </a>
                                @else
                                <a href="{{ route('borrowings.show', $b->id) }}" class="btn btn-sm btn-outline-secondary">
                                    View
                                </a>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-3 text-muted">No borrowing history for this member.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Payments History Card -->
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0"><i class="bi bi-cash-stack me-2 text-success"></i>Payment History ({{ $member->payments->count() }})</h5>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Receipt #</th>
                            <th>Date</th>
                            <th>Amount</th>
                            <th>Type</th>
                            <th>Method</th>
                            <th>Receipt</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($member->payments as $p)
                        <tr>
                            <td>#PAY-{{ $p->id }}</td>
                            <td>{{ $p->payment_date->format('M d, Y') }}</td>
                            <td class="fw-bold text-success">${{ number_format($p->amount, 2) }}</td>
                            <td><span class="badge bg-light text-dark border">{{ ucfirst(str_replace('_', ' ', $p->payment_type)) }}</span></td>
                            <td>{{ ucfirst($p->payment_method) }}</td>
                            <td>
                                <a href="{{ route('payments.show', $p->id) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-printer"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-3 text-muted">No payments recorded for this member.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

