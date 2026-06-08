<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Account Model
 * Represents a financial account like a Bank, Cash, or Credit Card.
 */
class Account extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'name', 'type', 'balance', 'currency'];

    /**
     * Relationship: An account belongs to a user.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relationship: An account can have many transactions.
     */
    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }
}
