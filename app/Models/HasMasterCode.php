<?php

namespace App\Models;

trait HasMasterCode
{
    public static function nextCode(): string
    {
        $last = static::latest('id')->value('code');

        return static::PREFIX.str_pad((int) substr($last ?? '', strlen(static::PREFIX)) + 1, 3, '0', STR_PAD_LEFT);
    }

    public static function bootHasMasterCode(): void
    {
        static::creating(function ($record) {
            $record->code ??= static::nextCode();
        });
    }
}
