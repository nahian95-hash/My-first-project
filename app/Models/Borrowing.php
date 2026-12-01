<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Borrowing extends Model
{
    use HasFactory;

    protected $fillable = [
        'book_id',
        'member_id',
        'issued_by',
        'issue_date',
        'due_date',
        'return_date',
        'status',
        'fine_amount',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'issue_date' => 'date',
            'due_date' => 'date',
            'return_date' => 'date',
        ];
    }

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function issuer()
    {
        return $this->belongsTo(User::class, 'issued_by');
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    // Check if borrowing is overdue
    public function isOverdue(): bool
    {
        if ($this->status === 'returned') {
            return false;
        }
        return Carbon::today()->greaterThan(Carbon::parse($this->due_date));
    }

    // Calculate overdue days
    public function overdueDays(): int
    {
        $dueDate = Carbon::parse($this->due_date);
        $endDate = $this->return_date ? Carbon::parse($this->return_date) : Carbon::today();

        if ($endDate->greaterThan($dueDate)) {
            return (int) abs($dueDate->diffInDays($endDate));
        }
        return 0;
    }
}

