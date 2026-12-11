<?php

namespace App\Models;

use App\Services\MoneyService;
use Database\Factories\PaymentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $pid
 * @property string $name
 * @property string $amount
 * @property string $method
 * @property string|null $description
 * @property Carbon $paid_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(["pid", "amount_minor", "method", "currency_id", "description", "legacy_id", "reference", "paid_at"])]
class Payment extends Model
{
    /** @use HasFactory<PaymentFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            "amount_minor" => "integer",
            "paid_at" => "datetime",
        ];
    }

    public function getAmountAttribute(): float 
    {
        return MoneyService::fromMinor($this->amount_minor, $this->currency);
    }
    
    public function currency(): BelongsTo 
    {
        return $this->belongsTo(Currency::class);
    }
    
}
