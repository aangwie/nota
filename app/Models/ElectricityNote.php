<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ElectricityNote extends Model
{
    protected $fillable = [
        'pln_number',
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
