<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Policies\ExpensePolicy;

#[UsePolicy(ExpensePolicy::class)]
class Expense extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'department_id',
        'budget_id',
        'amount',
        'category',
        'description',
        'status',
        'receipt_path',
        'transaction_date',
        'payment_method',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }
    public function budget(): BelongsTo
    {
        return $this->belongsTo(Budget::class);
    }
}
