<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Category Model
 * Categorizes income and expenses.
 */
class Category extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'name', 'type', 'icon', 'color'];

    /**
     * Relationship: A category belongs to a user (or null for system-wide).
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relationship: A category can have many transactions.
     */
    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    /**
     * Relationship: A category can have budgets set for it.
     */
    public function budgets(): HasMany
    {
        return $this->hasMany(Budget::class);
    }
}
