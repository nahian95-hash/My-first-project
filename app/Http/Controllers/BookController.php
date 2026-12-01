<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;

class BookController extends Controller
{
    // List and search books
    public function index(Request $request)
    {
        $query = Book::with('category');

        // Search by keyword (title, author, ISBN)
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('author', 'like', "%{$search}%")
                  ->orWhere('isbn', 'like', "%{$search}%");
            });
        }

        // Filter by category
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->input('category_id'));
        }

        // Filter by availability
        if ($request->filled('availability')) {
            if ($request->input('availability') === 'available') {
                $query->where('available_copies', '>', 0);
            } elseif ($request->input('availability') === 'unavailable') {
                $query->where('available_copies', '<=', 0);
            }
        }

        $books = $query->orderBy('title')->paginate(10)->withQueryString();
        $categories = Category::orderBy('name')->get();

        return view('books.index', compact('books', 'categories'));
    }

    // Show create book form
    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('books.create', compact('categories'));
    }

    // Store new book
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'isbn' => 'required|string|max:50|unique:books,isbn',
            'publisher' => 'nullable|string|max:255',
            'publish_year' => 'nullable|integer|min:1800|max:' . (date('Y') + 1),
            'total_copies' => 'required|integer|min:1',
            'rack_number' => 'nullable|string|max:50',
            'description' => 'nullable|string',
        ]);

        // When a book is added, available copies equals total copies
        $validated['available_copies'] = $validated['total_copies'];

        Book::create($validated);

        return redirect()->route('books.index')->with('success', 'Book added successfully!');
    }

    // Show single book details
    public function show(Book $book)
    {
        $book->load('category', 'borrowings.member');
        return view('books.show', compact('book'));
    }

    // Show edit book form
    public function edit(Book $book)
    {
        $categories = Category::orderBy('name')->get();
        return view('books.edit', compact('book', 'categories'));
    }

    // Update book details
    public function update(Request $request, Book $book)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'isbn' => 'required|string|max:50|unique:books,isbn,' . $book->id,
            'publisher' => 'nullable|string|max:255',
            'publish_year' => 'nullable|integer|min:1800|max:' . (date('Y') + 1),
            'total_copies' => 'required|integer|min:1',
            'rack_number' => 'nullable|string|max:50',
            'description' => 'nullable|string',
        ]);

        // Adjust available copies if total copies changed
        $difference = $validated['total_copies'] - $book->total_copies;
        $newAvailable = $book->available_copies + $difference;

        if ($newAvailable < 0) {
            return back()->with('error', 'Cannot reduce total copies below currently borrowed copies.');
        }

        $validated['available_copies'] = $newAvailable;
        $book->update($validated);

        return redirect()->route('books.index')->with('success', 'Book updated successfully!');
    }

    // Delete a book
    public function destroy(Book $book)
    {
        // Check if currently issued
        $activeBorrowings = $book->borrowings()->where('status', '!=', 'returned')->count();
        if ($activeBorrowings > 0) {
            return back()->with('error', 'Cannot delete this book because it is currently issued to members.');
        }

        $book->delete();

        return redirect()->route('books.index')->with('success', 'Book deleted successfully!');
    }
}

