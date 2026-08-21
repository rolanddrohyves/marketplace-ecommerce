<?php

namespace App\Models\POS;

use App\Models\Scopes\VendorScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Vendor;
use App\Models\Customer;
use App\Models\Order;

class PosTransaction extends Model
{
    use HasFactory;

    protected $table = 'pos_transactions';

    protected $fillable = [
        'pos_session_id',
        'vendor_id',
        'customer_id',
        'order_id',
        'transaction_number',
        'subtotal',
        'tax',
        'discount',
        'total',
        'amount_paid',
        'change',
        'payment_method',
        'payment_status',
        'items',
        'notes'
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'tax' => 'decimal:2',
        'discount' => 'decimal:2',
        'total' => 'decimal:2',
        'amount_paid' => 'decimal:2',
        'change' => 'decimal:2',
        'items' => 'array',
    ];

    protected static function booted(): void
    {
        static::addGlobalScope(new VendorScope);
    }

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    public function session()
    {
        return $this->belongsTo(PosSession::class, 'pos_session_id');
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function getTotalFormattedAttribute()
    {
        return number_format($this->total, 0) . ' CFA';
    }

    public function getItemsAttribute($value)
    {
        return json_decode($value, true) ?: [];
    }

    public function setItemsAttribute($value)
    {
        $this->attributes['items'] = json_encode($value);
    }
}
