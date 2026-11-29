<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RecurringTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'account_id',
        'title',
        'type',
        'category',
        'amount',
        'frequency',
        'interval_value',
        'next_date',
        'ends_at',
        'active',
    ];

    protected $casts = [
        'amount' => 'integer',
        'next_date' => 'date',
        'ends_at' => 'date',
        'active' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function account()
    {
        return $this->belongsTo(Account::class);
    }
}
