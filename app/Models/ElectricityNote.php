<?php

namespace App\Models;

use App\Models\Concerns\HasNoteNumber;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ElectricityNote extends Model
{
    use HasNoteNumber;

    protected $fillable = [
        'note_number',
        'customer_id',
        'pln_number',
        'meter_number',
        'pln_name',
        'customer_name',
        'purchase_date',
        'token_amount',
        'token_code',
        'kwh',
        'token_price',
        'admin_fee',
    ];

    protected function casts(): array
    {
        return [
            'purchase_date' => 'date',
            'token_amount' => 'integer',
            'token_price' => 'integer',
            'admin_fee' => 'integer',
            'kwh' => 'float',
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
     * Total pembayaran nota.
     */
    public function total(): int
    {
        return $this->token_price + $this->admin_fee;
    }

    /**
     * Buat kode token 20 digit angka acak berformat 4-4-4-4-4.
     */
    public static function generateTokenCode(): string
    {
        do {
            $digits = '';

            for ($i = 0; $i < 20; $i++) {
                $digits .= random_int(0, 9);
            }

            $code = implode('-', str_split($digits, 4));
        } while (static::query()->where('token_code', $code)->exists());

        return $code;
    }
}
