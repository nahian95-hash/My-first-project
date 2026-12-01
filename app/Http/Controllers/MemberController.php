<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    // List members with search and filter
    public function index(Request $request)
    {
        $query = Member::query();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('student_id', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('department', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $members = $query->withCount(['borrowings' => function ($q) {
            $q->where('status', '!=', 'returned');
        }])->orderBy('name')->paginate(10)->withQueryString();

        return view('members.index', compact('members'));
    }

    // Show add member form
    public function create()
    {
        return view('members.create');
    }

    // Store new member
    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|string|max:50|unique:members,student_id',
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'required|string|max:20',
            'department' => 'nullable|string|max:100',
            'address' => 'nullable|string',
            'status' => 'required|in:active,inactive,suspended',
        ]);

        Member::create($validated);

        return redirect()->route('members.index')->with('success', 'Member added successfully!');
    }

    // View member profile and borrowing history
    public function show(Member $member)
    {
        $member->load([
            'borrowings' => function ($q) {
                $q->with('book')->latest();
            },
            'payments' => function ($q) {
                $q->latest();
            }
        ]);

        return view('members.show', compact('member'));
    }

    // Show edit member form
    public function edit(Member $member)
    {
        return view('members.edit', compact('member'));
    }

    // Update member details
    public function update(Request $request, Member $member)
    {
        $validated = $request->validate([
            'student_id' => 'required|string|max:50|unique:members,student_id,' . $member->id,
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'required|string|max:20',
            'department' => 'nullable|string|max:100',
            'address' => 'nullable|string',
            'status' => 'required|in:active,inactive,suspended',
        ]);

        $member->update($validated);

        return redirect()->route('members.index')->with('success', 'Member updated successfully!');
    }

    // Delete member
    public function destroy(Member $member)
    {
        // Check if member has active borrowed books
        if ($member->activeBorrowingsCount() > 0) {
            return back()->with('error', 'Cannot delete member because they currently have unreturned books.');
        }

        $member->delete();

        return redirect()->route('members.index')->with('success', 'Member removed successfully!');
    }
}

