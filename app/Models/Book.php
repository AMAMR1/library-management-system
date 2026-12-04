<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use App\Models\Member;


class Book extends Model
{
    protected $fillable = [
        'title',
        'author',
        'status',
        'member_id',
        'borrowed_at',
    ];

    protected function casts(): array
{
    return [
        'borrowed_at' => 'datetime',
    ];
}

    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function borrowings()
    {
        return $this->hasMany(Borrowing::class);
    }
}