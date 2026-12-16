<?php

declare(strict_types=1);

namespace App\Domains\ErpIntegration\Concerns;

use LogicException;

/**
 * Trait proteksi Read-Only untuk model cross-database ke BucketFlow ERP.
 * Setiap aplikasi hanya boleh menulis ke database miliknya sendiri.
 */
trait ReadOnlyErpModel
{
    public static function bootReadOnlyErpModel(): void
    {
        $blockWrite = static function (): never {
            throw new LogicException(
                'Operasi tulis ditolak: Model ' . static::class . ' bersifat Read-Only terhadap database BucketFlow ERP.'
            );
        };

        static::creating($blockWrite);
        static::updating($blockWrite);
        static::saving($blockWrite);
        static::deleting($blockWrite);
    }

    /**
     * @param array<string, mixed> $options
     */
    public function save(array $options = []): bool
    {
        throw new LogicException(
            'Operasi save() ditolak: Model ' . static::class . ' bersifat Read-Only.'
        );
    }

    /**
     * @param array<string, mixed> $attributes
     * @param array<string, mixed> $options
     */
    public function update(array $attributes = [], array $options = []): bool
    {
        throw new LogicException(
            'Operasi update() ditolak: Model ' . static::class . ' bersifat Read-Only.'
        );
    }

    public function delete(): ?bool
    {
        throw new LogicException(
            'Operasi delete() ditolak: Model ' . static::class . ' bersifat Read-Only.'
        );
    }
}
