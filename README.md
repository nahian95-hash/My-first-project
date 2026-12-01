# 📚 Nahian Library Management System (LMS)

A complete, clean, and teacher-friendly Library Management System built with **Laravel & PHP**, featuring role-based access control, book catalog management, member tracking, book issue/return workflows, and fine/payment collection.

---

## 🚀 Features

1. **Book Management (CRUD)**:
   - Add, edit, view, delete, and categorize books.
   - Live search by Title, Author, or ISBN.
   - Filter by Category and Stock Availability.
   - Shelf / Rack number tracking.
   - Prevents deletion of books currently on loan.

2. **Member / Student Management (CRUD)**:
   - Register students and members with unique Student IDs.
   - Member profile page showing complete loan history and payments.
   - Active, Inactive, and Suspended membership status.
   - Prevents deleting members who hold unreturned books.

3. **Issue & Return System**:
   - Issue available books to active members with custom lending periods (default 14 days).
   - Decrements available stock upon issue; increments upon return.
   - Automatic overdue calculation and late fine suggestion ($5.00/day).
   - Instant fine payment collection during return.
   - Printable borrowing / loan slips.

4. **Payments & Fines**:
   - Record late return fines, membership fees, and lost book charges.
   - Support for Cash, bKash, Nagad, and Card payments.
   - Printable money receipts / payment vouchers with signatures.

5. **Multi-Role Authentication & Access Control**:
   - **Administrator (Nahian)**: Full system access including user management.
   - **Librarian**: Catalog, member management, issuing/returning books, fine collection.
   - **Member (Student)**: Browse book catalog, view personal borrowing records, track return due dates and fine status.
   - Self-registration available for students.

---

## 🔑 Default Login Accounts

For quick grading and presentation, demo accounts are pre-seeded and available with one-click autofill on the login screen:

| Role | Email | Password | Permissions |
| :--- | :--- | :--- | :--- |
| **Administrator** | `admin@nahian.com` | `admin123` | Full access (Users, Books, Loans, Fines, Reports) |
| **Librarian** | `librarian@nahian.com` | `librarian123` | Manage Books, Members, Issue/Return, Fines |
| **Student / Member** | `student@nahian.com` | `student123` | Browse catalog, check borrowed books & due dates |

---

## 💻 How to Run the Project

### Option 1: Quick Start (One-Click)
Double-click `run_project.bat` located inside this project folder:
```text
C:\Users\User\.gemini\antigravity\scratch\Nahian\run_project.bat
```
Then open your browser and go to: **[http://127.0.0.1:8000](http://127.0.0.1:8000)**

### Option 2: Command Line (PowerShell / Terminal)
```powershell
cd "C:\Users\User\.gemini\antigravity\scratch\Nahian"
"C:\xampp\php\php.exe" artisan serve --port=8000
```
Open **[http://127.0.0.1:8000](http://127.0.0.1:8000)** in your browser.

---

## 📂 Project Structure Overview

```text
Nahian/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthController.php          # Login, Register, Logout
│   │   │   ├── DashboardController.php     # Role-based dashboard stats
│   │   │   ├── BookController.php          # Book CRUD & live search
│   │   │   ├── CategoryController.php      # Category management
│   │   │   ├── MemberController.php        # Member/Student CRUD
│   │   │   ├── BorrowingController.php     # Issue, return, & fine calc
│   │   │   ├── PaymentController.php       # Fee collection & receipts
│   │   │   └── UserController.php          # Admin staff account manager
│   │   └── Middleware/
│   │       └── CheckRole.php               # Role verification middleware
│   └── Models/
│       ├── User.php                        # Auth & roles
│       ├── Book.php                        # Book entity & relationships
│       ├── Category.php                    # Genre / Category
│       ├── Member.php                      # Student/Member record
│       ├── Borrowing.php                   # Loan & return record
│       └── Payment.php                     # Payment receipt record
├── database/
│   ├── migrations/                         # Database schema tables
│   └── seeders/
│       └── DatabaseSeeder.php              # Sample books, members & loans
├── resources/
│   └── views/
│       ├── layouts/app.blade.php           # Main Bootstrap 5 layout
│       ├── auth/                           # Login & Register views
│       ├── dashboard/                      # Admin & Student dashboards
│       ├── books/                          # Book CRUD & catalog views
│       ├── categories/                     # Category CRUD views
│       ├── members/                        # Member profile & management
│       ├── borrowings/                     # Issue, return & loan slips
│       ├── payments/                       # Payment list & print receipt
│       └── users/                          # User accounts manager
└── routes/
    └── web.php                             # Clean named routing
```

---

## 🎓 Teacher / Presentation Tips
1. Start with the **Login page**: Click the one-click demo button for **Admin** (`admin@nahian.com`) to demonstrate the dashboard statistics (total titles, available copies, overdue alerts, recent loans).
2. Show **Book Management**: Show how you can filter by category or search by ISBN/title, add a new book, and see stock counts.
3. Show **Issue & Return**: Show issuing a book to a student, and then show the **Return page** where the system automatically detects if a book is overdue and suggests a late fine.
4. Show the **Student View**: Log out and log in as `student@nahian.com` to demonstrate that students only see their own borrowed books and the catalog, proving role-based access control.
