<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    public $timestamps = false;
    public $incrementing = false;

    protected $primaryKey = 'key';
    protected $keyType = 'string';
    protected $fillable = ['key', 'value'];

    /** @var array<string, string|null>|null */
    protected static ?array $cache = null;

    /** Todas as configurações em memória (1 consulta por requisição). */
    public static function map(): array
    {
        // rescue(): antes das migrations rodarem a tabela não existe; o site usa os padrões.
        return static::$cache ??= rescue(
            fn () => static::query()->pluck('value', 'key')->all(),
            [],
            false,
        );
    }

    public static function read(string $key, mixed $default = null): mixed
    {
        return static::map()[$key] ?? $default;
    }

    /** Grava vários valores de uma vez. */
    public static function write(array $values): void
    {
        foreach ($values as $key => $value) {
            static::query()->updateOrInsert(['key' => $key], ['value' => $value]);
        }

        static::$cache = null;
    }
}
