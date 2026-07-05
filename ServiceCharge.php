<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceCharge extends Model
{
    // Ini penting supaya dia guna table sedia ada
    protected $table = 'service_charges'; 

    // Senaraikan column yang anda akan isi (fillable)
    protected $fillable = [
        'invoice_id', 
        'category_name',
        'service_name', 
        'item_description',
        'quantity',
        'payment_method', 
        'payment_status'
    ];

    // Hubungan ke Invoice
    public function invoice()
    {
        return $this->belongsTo(Invoice::class, 'invoice_id', 'invoice_id');
    }
}