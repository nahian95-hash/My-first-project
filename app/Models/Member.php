<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'student_id',
        'name',
        'email',
        'phone',
        'department',
        'address',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function borrowings()
    {
        return $this->hasMany(Borrowing::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    // Active currently borrowed books count
    public function activeBorrowingsCount(): int
    {
        return $this->borrowings()->where('status', '!=', 'returned')->count();
    }
}

