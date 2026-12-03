<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Model;

trait HasNoteNumber
{
    protected static function bootHasNoteNumber(): void
    {
        static::creating(function (Model $model) {
            if (! $model->note_number) {
                $model->note_number = static::generateNoteNumber();
            }
        });
    }

    /**
     * Buat nomor nota dari tahun, bulan, jam, menit, dan 3 digit kode acak.
     */
    public static function generateNoteNumber(?\DateTimeInterface $at = null): string
    {
        $prefix = ($at ?? now())->format('ymHi');

        do {
            $number = $prefix.str_pad((string) random_int(0, 999), 3, '0', STR_PAD_LEFT);
        } while (static::query()->where('note_number', $number)->exists());

        return $number;
    }
}
