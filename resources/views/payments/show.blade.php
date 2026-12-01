@extends('layouts.app')

@section('title', 'Payment Receipt #REC-' . $payment->id)

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm border-0" id="receiptCard">
            <div class="card-body p-4">
                <!-- Receipt Header -->
                <div class="text-center pb-3 border-bottom mb-3">
                    <h4 class="fw-bold text-primary mb-1">Nahian Library Management System</h4>
                    <p class="text-muted small mb-0">Official Money Receipt / Payment Voucher</p>
                    <span class="badge bg-light text-dark border mt-2">Voucher #: REC-{{ str_pad($payment->id, 5, '0', STR_PAD_LEFT) }}</span>
                </div>

                <!-- Info Table -->
                <table class="table table-borderless table-sm my-3">
                    <tr>
                        <td class="text-muted" style="width: 40%;">Date:</td>
                        <td class="fw-semibold">{{ $payment->payment_date->format('F d, Y') }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Received From:</td>
                        <td class="fw-bold">{{ $payment->member->name }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Student / Member ID:</td>
                        <td><code>{{ $payment->member->student_id }}</code></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Payment Category:</td>
                        <td><span class="badge bg-secondary">{{ ucfirst(str_replace('_', ' ', $payment->payment_type)) }}</span></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Payment Mode:</td>
                        <td>{{ ucfirst($payment->payment_method) }}</td>
                    </tr>
                    @if($payment->transaction_id)
                    <tr>
                        <td class="text-muted">Transaction ID:</td>
                        <td><code>{{ $payment->transaction_id }}</code></td>
                    </tr>
                    @endif
                    @if($payment->borrowing && $payment->borrowing->book)
                    <tr>
                        <td class="text-muted">Related Book:</td>
                        <td>{{ $payment->borrowing->book->title }}</td>
                    </tr>
                    @endif
                </table>

                <div class="bg-light p-3 rounded text-center my-3 border">
                    <span class="text-muted small d-block">Total Paid Amount</span>
                    <h2 class="fw-bold text-success mb-0">${{ number_format($payment->amount, 2) }}</h2>
                    <span class="badge bg-success mt-1"><i class="bi bi-check-circle me-1"></i>PAID &amp; VERIFIED</span>
                </div>

                @if($payment->notes)
                <div class="small text-muted mb-3">
                    <strong>Note:</strong> {{ $payment->notes }}
                </div>
                @endif

                <div class="row pt-4 mt-3 border-top text-center">
                    <div class="col-6">
                        <small class="text-muted d-block border-top pt-1">Member Signature</small>
                    </div>
                    <div class="col-6">
                        <small class="text-muted d-block border-top pt-1">Authorized Librarian</small>
                    </div>
                </div>

                <div class="d-flex justify-content-between mt-4 pt-3 border-top d-print-none">
                    <a href="{{ route('payments.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1"></i>Back to Payments
                    </a>
                    <button onclick="window.print()" class="btn btn-primary">
                        <i class="bi bi-printer me-1"></i>Print Receipt
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

