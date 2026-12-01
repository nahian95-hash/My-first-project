<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Book;
use App\Models\Member;
use App\Models\Borrowing;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database with realistic library data.
     */
    public function run(): void
    {
        // Safe to run on every deploy/boot: skip if data already exists
        if (User::query()->exists()) {
            return;
        }

        // 1. Create Default Users (Admin, Librarian, Student Member)
        $admin = User::create([
            'name' => 'Nahian (Administrator)',
            'email' => 'admin@nahian.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'phone' => '01711000001',
        ]);

        $librarian = User::create([
            'name' => 'Rafiq Ahmed',
            'email' => 'librarian@nahian.com',
            'password' => Hash::make('librarian123'),
            'role' => 'librarian',
            'phone' => '01711000002',
        ]);

        $studentUser = User::create([
            'name' => 'Tanvir Hasan',
            'email' => 'student@nahian.com',
            'password' => Hash::make('student123'),
            'role' => 'member',
            'student_id' => 'STU-2024-001',
            'phone' => '01711000003',
        ]);

        // 2. Create Book Categories
        $catCS = Category::create([
            'name' => 'Computer Science & IT',
            'description' => 'Programming, algorithms, systems, software engineering, and AI.',
        ]);

        $catBusiness = Category::create([
            'name' => 'Business & Management',
            'description' => 'Accounting, finance, organizational management, and marketing.',
        ]);

        $catEEE = Category::create([
            'name' => 'Electrical Engineering',
            'description' => 'Circuits, electronics, robotics, and communication systems.',
        ]);

        $catMath = Category::create([
            'name' => 'Mathematics & Statistics',
            'description' => 'Calculus, discrete mathematics, linear algebra, and data science.',
        ]);

        $catLiterature = Category::create([
            'name' => 'Literature & Fiction',
            'description' => 'Classic novels, modern fiction, poetry, and world drama.',
        ]);

        // 3. Create Books
        $book1 = Book::create([
            'category_id' => $catCS->id,
            'title' => 'Clean Code: A Handbook of Agile Software Craftsmanship',
            'author' => 'Robert C. Martin',
            'isbn' => '978-0132350884',
            'publisher' => 'Prentice Hall',
            'publish_year' => 2008,
            'total_copies' => 5,
            'available_copies' => 4, // 1 borrowed
            'rack_number' => 'CS-01',
            'description' => 'Even bad code can function. But if code isn\'t clean, it can bring a development organization to its knees.',
        ]);

        $book2 = Book::create([
            'category_id' => $catCS->id,
            'title' => 'Database System Concepts (7th Edition)',
            'author' => 'Abraham Silberschatz & Henry F. Korth',
            'isbn' => '978-0073523323',
            'publisher' => 'McGraw-Hill',
            'publish_year' => 2019,
            'total_copies' => 4,
            'available_copies' => 4,
            'rack_number' => 'CS-02',
            'description' => 'Database System Concepts presents the fundamental concepts of database management in an intuitive manner.',
        ]);

        $book3 = Book::create([
            'category_id' => $catCS->id,
            'title' => 'Introduction to Algorithms (CLRS)',
            'author' => 'Thomas H. Cormen, Charles E. Leiserson',
            'isbn' => '978-0262033848',
            'publisher' => 'MIT Press',
            'publish_year' => 2009,
            'total_copies' => 3,
            'available_copies' => 3,
            'rack_number' => 'CS-03',
            'description' => 'A comprehensive update of the leading algorithms text, with new material on matchings in bipartite graphs, online algorithms, and machine learning.',
        ]);

        $book4 = Book::create([
            'category_id' => $catCS->id,
            'title' => 'Artificial Intelligence: A Modern Approach',
            'author' => 'Stuart Russell & Peter Norvig',
            'isbn' => '978-0136042594',
            'publisher' => 'Pearson',
            'publish_year' => 2020,
            'total_copies' => 4,
            'available_copies' => 4,
            'rack_number' => 'CS-04',
            'description' => 'The leading textbook in Artificial Intelligence used in over 1400 universities around the globe.',
        ]);

        $book5 = Book::create([
            'category_id' => $catBusiness->id,
            'title' => 'Essentials of Management',
            'author' => 'Harold Koontz & Heinz Weihrich',
            'isbn' => '978-0070356078',
            'publisher' => 'McGraw-Hill',
            'publish_year' => 2015,
            'total_copies' => 6,
            'available_copies' => 5, // 1 borrowed
            'rack_number' => 'BUS-01',
            'description' => 'Classic textbook explaining core management functions: planning, organizing, staffing, leading, and controlling.',
        ]);

        $book6 = Book::create([
            'category_id' => $catMath->id,
            'title' => 'Calculus: Early Transcendentals',
            'author' => 'James Stewart',
            'isbn' => '978-1285741550',
            'publisher' => 'Cengage Learning',
            'publish_year' => 2015,
            'total_copies' => 5,
            'available_copies' => 5,
            'rack_number' => 'MATH-01',
            'description' => 'Widely recognized as the standard calculus textbook for science and engineering students.',
        ]);

        $book7 = Book::create([
            'category_id' => $catEEE->id,
            'title' => 'Microelectronic Circuits',
            'author' => 'Adel S. Sedra & Kenneth C. Smith',
            'isbn' => '978-0199339136',
            'publisher' => 'Oxford University Press',
            'publish_year' => 2014,
            'total_copies' => 3,
            'available_copies' => 3,
            'rack_number' => 'EEE-01',
            'description' => 'Standard reference for modern analog and digital circuit design and fabrication techniques.',
        ]);

        $book8 = Book::create([
            'category_id' => $catLiterature->id,
            'title' => 'To Kill a Mockingbird',
            'author' => 'Harper Lee',
            'isbn' => '978-0061120084',
            'publisher' => 'Harper Perennial',
            'publish_year' => 1960,
            'total_copies' => 4,
            'available_copies' => 4,
            'rack_number' => 'LIT-01',
            'description' => 'Pulitzer Prize-winning masterpiece exploring themes of morality, empathy, and justice.',
        ]);

        // 4. Create Members
        $member1 = Member::create([
            'user_id' => $studentUser->id,
            'student_id' => 'STU-2024-001',
            'name' => 'Tanvir Hasan',
            'email' => 'student@nahian.com',
            'phone' => '01711000003',
            'department' => 'Computer Science & Engineering',
            'address' => 'Mirpur-10, Dhaka',
            'status' => 'active',
        ]);

        $member2 = Member::create([
            'user_id' => null,
            'student_id' => 'STU-2024-002',
            'name' => 'Ayesha Siddiqua',
            'email' => 'ayesha@example.com',
            'phone' => '01811223344',
            'department' => 'Business Administration',
            'address' => 'Dhanmondi, Dhaka',
            'status' => 'active',
        ]);

        $member3 = Member::create([
            'user_id' => null,
            'student_id' => 'STU-2024-003',
            'name' => 'Fahim Chowdhury',
            'email' => 'fahim@example.com',
            'phone' => '01911334455',
            'department' => 'Electrical & Electronic Engineering',
            'address' => 'Uttara, Dhaka',
            'status' => 'active',
        ]);

        $member4 = Member::create([
            'user_id' => null,
            'student_id' => 'STU-2024-004',
            'name' => 'Sadia Islam',
            'email' => 'sadia@example.com',
            'phone' => '01611445566',
            'department' => 'Mathematics',
            'address' => 'Banani, Dhaka',
            'status' => 'active',
        ]);

        // 5. Create Borrowing Records
        // Case A: Currently active on-time borrowing
        Borrowing::create([
            'book_id' => $book1->id,
            'member_id' => $member1->id,
            'issued_by' => $librarian->id,
            'issue_date' => Carbon::today()->subDays(5),
            'due_date' => Carbon::today()->addDays(9),
            'return_date' => null,
            'status' => 'issued',
            'notes' => 'First issue of semester.',
        ]);

        // Case B: Overdue borrowing (due 6 days ago!)
        Borrowing::create([
            'book_id' => $book5->id,
            'member_id' => $member2->id,
            'issued_by' => $librarian->id,
            'issue_date' => Carbon::today()->subDays(20),
            'due_date' => Carbon::today()->subDays(6),
            'return_date' => null,
            'status' => 'issued',
            'notes' => 'Reminder SMS sent to student.',
        ]);

        // Case C: Returned on time
        Borrowing::create([
            'book_id' => $book2->id,
            'member_id' => $member3->id,
            'issued_by' => $librarian->id,
            'issue_date' => Carbon::today()->subDays(30),
            'due_date' => Carbon::today()->subDays(16),
            'return_date' => Carbon::today()->subDays(17),
            'status' => 'returned',
            'fine_amount' => 0.00,
            'notes' => 'Returned on time in pristine condition.',
        ]);

        // Case D: Returned late with fine
        $returnedLateLoan = Borrowing::create([
            'book_id' => $book6->id,
            'member_id' => $member4->id,
            'issued_by' => $librarian->id,
            'issue_date' => Carbon::today()->subDays(35),
            'due_date' => Carbon::today()->subDays(21),
            'return_date' => Carbon::today()->subDays(17), // 4 days late
            'status' => 'returned',
            'fine_amount' => 20.00, // 4 days * $5
            'notes' => 'Returned 4 days late. Fine paid via bKash.',
        ]);

        // 6. Create Payments
        // Late fee payment for Case D
        Payment::create([
            'borrowing_id' => $returnedLateLoan->id,
            'member_id' => $member4->id,
            'amount' => 20.00,
            'payment_date' => Carbon::today()->subDays(17),
            'payment_type' => 'late_fee',
            'payment_method' => 'bkash',
            'transaction_id' => 'BK98372619',
            'notes' => 'Late return fine for Calculus book.',
        ]);

        // Annual membership fee payment
        Payment::create([
            'borrowing_id' => null,
            'member_id' => $member3->id,
            'amount' => 15.00,
            'payment_date' => Carbon::today()->subDays(30),
            'payment_type' => 'membership',
            'payment_method' => 'cash',
            'transaction_id' => null,
            'notes' => 'Annual library member registration fee.',
        ]);
    }
}
