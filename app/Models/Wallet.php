<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\User;
use App\Models\Transaction;

class Wallet extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'name',
        'balance',
        'icon',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function incomingTransfers(): HasMany
    {
        return $this->hasMany(Transaction::class, 'to_wallet_id');
    }
}
