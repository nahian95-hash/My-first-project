<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Models\Member;
use App\Models\Borrowing;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // If logged in as student / member
        if ($user->isMember()) {
            $member = Member::where('user_id', $user->id)
                ->orWhere('student_id', $user->student_id)
                ->first();

            $myBorrowings = collect();
            $myOverdueCount = 0;
            $myTotalFines = 0;

            if ($member) {
                $myBorrowings = Borrowing::with('book')
                    ->where('member_id', $member->id)
                    ->orderBy('created_at', 'desc')
                    ->get();

                $myOverdueCount = $myBorrowings->filter(function ($b) {
                    return $b->isOverdue();
                })->count();

                $myTotalFines = Payment::where('member_id', $member->id)->sum('amount');
            }

            $featuredBooks = Book::with('category')->latest()->take(6)->get();

            return view('dashboard.member', compact(
                'user',
                'member',
                'myBorrowings',
                'myOverdueCount',
                'myTotalFines',
                'featuredBooks'
            ));
        }

        // For Admin and Librarian
        $totalBooks = Book::count();
        $totalCopies = Book::sum('total_copies');
        $availableCopies = Book::sum('available_copies');
        $totalCategories = Category::count();
        $totalMembers = Member::count();
        $activeBorrowings = Borrowing::where('status', 'issued')->count();
        
        // Find overdue borrowings
        $overdueBorrowings = Borrowing::with(['book', 'member'])
            ->where('status', 'issued')
            ->where('due_date', '<', Carbon::today())
            ->get();
        $overdueCount = $overdueBorrowings->count();

        $totalFinesCollected = Payment::sum('amount');

        // Recent borrowing activities
        $recentBorrowings = Borrowing::with(['book', 'member'])
            ->latest()
            ->take(8)
            ->get();

        return view('dashboard.admin', compact(
            'totalBooks',
            'totalCopies',
            'availableCopies',
            'totalCategories',
            'totalMembers',
            'activeBorrowings',
            'overdueCount',
            'overdueBorrowings',
            'totalFinesCollected',
            'recentBorrowings'
        ));
    }
}

