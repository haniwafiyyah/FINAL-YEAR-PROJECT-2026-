<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    // 1. Tentukan nama table (Kalau table anda 'invoices', baris ni optional)
    protected $table = 'invoices';

    // 2. Tentukan primary key (Tukar 'invoice_id' kepada nama column sebenar anda)
    protected $primaryKey = 'invoice_id';

    // 3. Jika primary key bukan auto-increment (contoh: format string INV001)
    public $incrementing = false; 
    protected $keyType = 'string';

    // 4. Jika tiada column created_at/updated_at, set false
    public $timestamps = false;

    // 5. Senaraikan column yang boleh di-insert/update
    protected $fillable = [
        'invoice_id',
        'billing_type',
        'guest_name',
        'email',
        'room_category',
        'room_number',
        'nights',
        'pic_name',
        'guest_id',
        'subtotal',
        'sst_amount',
        'tourism_tax',
        'grand_total',
        'payment_method',
        'payment_status',
        'nationality',
        'invoice_date',
        'company_name',
        'company_email'
    ];
    // Dalam Invoice.php
    public function serviceCharges()
    {
        return $this->hasMany(ServiceCharge::class, 'invoice_id', 'invoice_id');
    }
}
