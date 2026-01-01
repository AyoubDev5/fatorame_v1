<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    //
    use HasFactory;

    protected $fillable = ['user_id', 'client_id', 'invoice_number', 'date', 'due_date', 'status', 'subtotal', 'total_tva', 'total', 'note'];
    public function items()
    {
        return $this->hasMany(InvoiceItem::class);
    }
    public function client()
    {
        return $this->belongsTo(Client::class);
    }
}
