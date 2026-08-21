<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExpenseCategory extends Model
{
    use HasFactory;

    protected $fillable = ['vendor_id', 'name', 'color'];

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    public function expenses()
    {
        return $this->hasMany(Expense::class);
    }
}
