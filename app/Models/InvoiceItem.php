<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvoiceItem extends Model
{
    //
    use HasFactory;

    protected $fillable = [
        'invoice_id',
        'product_name',
        'quantity',
        'price',
        'tva',
        'total_line',
    ];

    protected $casts = [
        'quantity'   => 'integer',
        'price'      => 'decimal:2',
        'tva'        => 'integer',
        'total_line' => 'decimal:2',
    ];

    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }

    // Optional helper
    public function lineWithoutTva()
    {
        return $this->quantity * $this->price;
    }
}
