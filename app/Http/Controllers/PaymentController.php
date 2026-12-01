<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Member;
use App\Models\Borrowing;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    // List all payments
    public function index(Request $request)
    {
        $query = Payment::with(['member', 'borrowing.book']);

        if ($request->filled('payment_type')) {
            $query->where('payment_type', $request->input('payment_type'));
        }

        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->input('payment_method'));
        }

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->whereHas('member', function ($m) use ($search) {
                $m->where('name', 'like', "%{$search}%")
                  ->orWhere('student_id', 'like', "%{$search}%");
            });
        }

        $totalCollected = (clone $query)->sum('amount');
        $payments = $query->latest('payment_date')->paginate(10)->withQueryString();

        return view('payments.index', compact('payments', 'totalCollected'));
    }

    // Show record payment form
    public function create(Request $request)
    {
        $members = Member::orderBy('name')->get();
        $selectedMemberId = $request->input('member_id');
        $selectedBorrowingId = $request->input('borrowing_id');
        $defaultAmount = $request->input('amount', '0.00');

        $pendingBorrowings = [];
        if ($selectedMemberId) {
            $pendingBorrowings = Borrowing::with('book')
                ->where('member_id', $selectedMemberId)
                ->where('status', '!=', 'returned')
                ->get();
        }

        $defaultDate = Carbon::today()->toDateString();

        return view('payments.create', compact('members', 'selectedMemberId', 'selectedBorrowingId', 'defaultAmount', 'pendingBorrowings', 'defaultDate'));
    }

    // Store new payment
    public function store(Request $request)
    {
        $validated = $request->validate([
            'member_id' => 'required|exists:members,id',
            'borrowing_id' => 'nullable|exists:borrowings,id',
            'amount' => 'required|numeric|min:0.01',
            'payment_date' => 'required|date',
            'payment_type' => 'required|string|in:late_fee,membership,lost_book,other',
            'payment_method' => 'required|string|in:cash,bkash,nagad,card',
            'transaction_id' => 'nullable|string|max:100',
            'notes' => 'nullable|string',
        ]);

        $payment = Payment::create($validated);

        return redirect()->route('payments.show', $payment->id)
            ->with('success', 'Payment recorded successfully! Receipt generated.');
    }

    // Show printable payment receipt
    public function show($id)
    {
        $payment = Payment::with(['member', 'borrowing.book'])->findOrFail($id);
        return view('payments.show', compact('payment'));
    }

    // Delete payment
    public function destroy($id)
    {
        $payment = Payment::findOrFail($id);
        $payment->delete();

        return redirect()->route('payments.index')->with('success', 'Payment record deleted.');
    }
}

