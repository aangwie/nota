<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ElectricityTokenPrice extends Model
{
    protected $fillable = [
        'token_amount',
        'price',
        'kwh',
    ];

    protected function casts(): array
    {
        return [
            'token_amount' => 'integer',
            'price' => 'integer',
            'kwh' => 'float',
        ];
    }
}
