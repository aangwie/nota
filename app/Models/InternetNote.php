<?php

namespace App\Models;

use App\Models\Concerns\HasNoteNumber;
use Database\Factories\InternetNoteFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InternetNote extends Model
{
    /** @use HasFactory<InternetNoteFactory> */
    use HasFactory;

    use HasNoteNumber;

    public const SERVICE_TYPES = [
        'Indihome/Telkom',
        'CBN',
        'Data Buana Nusantara',
    ];

    protected $fillable = [
        'note_number',
        'customer_id',
        'internet_package_id',
        'service_type',
        'internet_number',
        'internet_name',
        'customer_name',
        'payment_date',
        'package_name',
        'package_price',
        'admin_fee',
    ];

    protected function casts(): array
    {
        return [
            'payment_date' => 'date',
            'package_price' => 'integer',
            'admin_fee' => 'integer',
        ];
    }

    /**
     * Pelanggan yang terkait dengan nota.
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * Paket internet yang terkait dengan nota.
     */
    public function package(): BelongsTo
    {
        return $this->belongsTo(InternetPackage::class, 'internet_package_id');
    }

    /**
     * Total pembayaran nota.
     */
    public function total(): int
    {
        return $this->package_price + $this->admin_fee;
    }
}
