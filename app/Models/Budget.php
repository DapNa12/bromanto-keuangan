<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Budget extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'category_id',
        'amount',
        'period',
        'month',
        'year',
    ];

    protected $casts = [
        'amount' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function getSpentAttribute()
    {
        $query = Transaction::where('user_id', $this->user_id)
            ->where('type', 'expense');

        if ($this->category_id) {
            $query->where('category_id', $this->category_id);
        }

        if ($this->period === 'monthly' && $this->month) {
            $query->whereMonth('transaction_date', $this->month)
                ->whereYear('transaction_date', $this->year);
        } else {
            $query->whereYear('transaction_date', $this->year);
        }

        return $query->sum('amount');
    }

    public function getPercentageAttribute()
    {
        return $this->amount > 0 ? round(($this->spent / $this->amount) * 100, 1) : 0;
    }
}
