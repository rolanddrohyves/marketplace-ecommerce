<?php

namespace App\Models\POS;

use App\Models\Scopes\VendorScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Vendor;
use App\Models\User;

class PosSession extends Model
{
    use HasFactory;

    protected $table = 'pos_sessions';

    protected $fillable = [
        'vendor_id',
        'user_id',
        'session_number',
        'opening_balance',
        'closing_balance',
        'total_sales',
        'total_transactions',
        'opened_at',
        'closed_at',
        'status',
        'notes'
    ];

    protected $casts = [
        'opening_balance' => 'decimal:2',
        'closing_balance' => 'decimal:2',
        'total_sales' => 'decimal:2',
        'opened_at' => 'datetime',
        'closed_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::addGlobalScope(new VendorScope);
    }

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function transactions()
    {
        return $this->hasMany(PosTransaction::class, 'pos_session_id');
    }

    public function isOpen()
    {
        return $this->status === 'open';
    }

    public function isClosed()
    {
        return $this->status === 'closed';
    }

    public function getTotalSalesFormattedAttribute()
    {
        return number_format($this->total_sales, 0) . ' CFA';
    }

    public function getDurationAttribute()
    {
        if ($this->closed_at) {
            $minutes = $this->opened_at->diffInMinutes($this->closed_at);
        } else {
            $minutes = $this->opened_at->diffInMinutes(now());
        }

        return number_format($minutes, 2, ',', ' ') . ' min';
    }
}
