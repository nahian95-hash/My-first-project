<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Member;
use App\Models\Borrowing;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BorrowingController extends Controller
{
    // List all borrowings with filters
    public function index(Request $request)
    {
        $query = Borrowing::with(['book', 'member', 'issuer']);

        // Filter by status
        if ($request->filled('status')) {
            $status = $request->input('status');
            if ($status === 'overdue') {
                $query->where('status', 'issued')
                      ->where('due_date', '<', Carbon::today());
            } else {
                $query->where('status', $status);
            }
        }

        // Search by book title or member name/student ID
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->whereHas('book', function ($b) use ($search) {
                    $b->where('title', 'like', "%{$search}%")
                      ->orWhere('isbn', 'like', "%{$search}%");
                })->orWhereHas('member', function ($m) use ($search) {
                    $m->where('name', 'like', "%{$search}%")
                      ->orWhere('student_id', 'like', "%{$search}%");
                });
            });
        }

        $borrowings = $query->latest('issue_date')->paginate(10)->withQueryString();

        return view('borrowings.index', compact('borrowings'));
    }

    // Show form to issue a book
    public function create()
    {
        // Only active members and books with available copies
        $members = Member::where('status', 'active')->orderBy('name')->get();
        $books = Book::where('available_copies', '>', 0)->orderBy('title')->get();

        $defaultIssueDate = Carbon::today()->toDateString();
        $defaultDueDate = Carbon::today()->addDays(14)->toDateString();

        return view('borrowings.create', compact('members', 'books', 'defaultIssueDate', 'defaultDueDate'));
    }

    // Store new book issue record
    public function store(Request $request)
    {
        $validated = $request->validate([
            'book_id' => 'required|exists:books,id',
            'member_id' => 'required|exists:members,id',
            'issue_date' => 'required|date',
            'due_date' => 'required|date|after_or_equal:issue_date',
            'notes' => 'nullable|string',
        ]);

        $book = Book::findOrFail($validated['book_id']);
        $member = Member::findOrFail($validated['member_id']);

        // Check if member is active
        if ($member->status !== 'active') {
            return back()->with('error', 'Cannot issue book. This member account is ' . $member->status . '.');
        }

        // Check if book has available copies
        if ($book->available_copies <= 0) {
            return back()->with('error', 'No copies available for this book right now.');
        }

        // Check if member has already borrowed this same book without returning
        $alreadyBorrowed = Borrowing::where('member_id', $member->id)
            ->where('book_id', $book->id)
            ->where('status', 'issued')
            ->exists();

        if ($alreadyBorrowed) {
            return back()->with('error', 'This member has already borrowed a copy of this book.');
        }

        // Create borrowing record
        Borrowing::create([
            'book_id' => $book->id,
            'member_id' => $member->id,
            'issued_by' => Auth::id(),
            'issue_date' => $validated['issue_date'],
            'due_date' => $validated['due_date'],
            'status' => 'issued',
            'notes' => $validated['notes'],
        ]);

        // Decrement available copies
        $book->decrement('available_copies');

        return redirect()->route('borrowings.index')->with('success', 'Book issued successfully to ' . $member->name . '!');
    }

    // Show return book form
    public function returnForm($id)
    {
        $borrowing = Borrowing::with(['book', 'member'])->findOrFail($id);

        if ($borrowing->status === 'returned') {
            return redirect()->route('borrowings.index')->with('error', 'This book has already been returned.');
        }

        $today = Carbon::today();
        $dueDate = Carbon::parse($borrowing->due_date);
        
        $overdueDays = 0;
        $suggestedFine = 0.00;
        $fineRatePerDay = 5.00; // 5 units per day overdue

        if ($today->greaterThan($dueDate)) {
            $overdueDays = (int) abs($dueDate->diffInDays($today));
            $suggestedFine = $overdueDays * $fineRatePerDay;
        }

        return view('borrowings.return', compact('borrowing', 'today', 'overdueDays', 'suggestedFine'));
    }

    // Process return of the book
    public function processReturn(Request $request, $id)
    {
        $borrowing = Borrowing::with('book', 'member')->findOrFail($id);

        if ($borrowing->status === 'returned') {
            return redirect()->route('borrowings.index')->with('error', 'This book was already returned.');
        }

        $validated = $request->validate([
            'return_date' => 'required|date',
            'fine_amount' => 'nullable|numeric|min:0',
            'collect_payment' => 'nullable|boolean',
            'payment_method' => 'nullable|string|in:cash,bkash,nagad,card',
            'notes' => 'nullable|string',
        ]);

        $fineAmount = $validated['fine_amount'] ?? 0.00;

        // Update borrowing record
        $borrowing->update([
            'return_date' => $validated['return_date'],
            'status' => 'returned',
            'fine_amount' => $fineAmount,
            'notes' => $validated['notes'] ? ($borrowing->notes . "\nReturn note: " . $validated['notes']) : $borrowing->notes,
        ]);

        // Increment book's available copies
        $borrowing->book->increment('available_copies');

        // If fine is recorded and payment collection is checked, create payment record
        if ($fineAmount > 0 && $request->has('collect_payment')) {
            Payment::create([
                'borrowing_id' => $borrowing->id,
                'member_id' => $borrowing->member_id,
                'amount' => $fineAmount,
                'payment_date' => $validated['return_date'],
                'payment_type' => 'late_fee',
                'payment_method' => $validated['payment_method'] ?? 'cash',
                'notes' => 'Late return fine for book: ' . $borrowing->book->title,
            ]);
        }

        return redirect()->route('borrowings.index')->with('success', 'Book returned successfully!');
    }

    // View borrowing details
    public function show($id)
    {
        $borrowing = Borrowing::with(['book.category', 'member', 'issuer', 'payments'])->findOrFail($id);
        return view('borrowings.show', compact('borrowing'));
    }

    // Delete or cancel a borrowing record
    public function destroy($id)
    {
        $borrowing = Borrowing::findOrFail($id);

        // If the book is still issued, restore available count upon deletion
        if ($borrowing->status === 'issued') {
            $borrowing->book->increment('available_copies');
        }

        $borrowing->delete();

        return redirect()->route('borrowings.index')->with('success', 'Borrowing record deleted.');
    }
}

