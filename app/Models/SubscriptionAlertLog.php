<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubscriptionAlertLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'vendor_id',
        'user_id',
        'recipient_type',
        'stage',
        'title',
        'message',
        'type',
        'status',
        'sent_at',
        'read_at',
        'meta',
    ];

    protected $casts = [
        'sent_at' => 'datetime',
        'read_at' => 'datetime',
        'meta' => 'array',
    ];

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopeRecent($query)
    {
        return $query->orderByDesc('sent_at');
    }
}
