<?php

// Tujuan file: Model Eloquent untuk tabel settings - pengaturan global platform (key-value).

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'key', 'value', 'group',
    ];

    /** Ambil nilai pengaturan; bila belum ada, pakai nilai bawaan. */
    public static function get(string $key, mixed $default = null): mixed
    {
        return static::query()->where('key', $key)->value('value') ?? $default;
    }

    /** Simpan (buat atau perbarui) satu pengaturan. */
    public static function set(string $key, mixed $value, string $group = 'general'): void
    {
        static::query()->updateOrCreate(['key' => $key], ['value' => $value, 'group' => $group]);
    }
}
