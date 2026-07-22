<?php

declare(strict_types=1);

namespace Varsite\Media\Contracts;

use Varsite\Media\Models\Media;

/**
 * Extension point pipeline'u (niezmiennik §0.8 / JIT).
 * Nowy rodzaj przetwarzania (waveform, transkod, OCR…) = nowa implementacja
 * zarejestrowana w MediaServiceProvider — BEZ zmian w pipeline ani innych modułach.
 */
interface MediaProcessor
{
    public function supports(Media $media): bool;

    public function process(Media $media): void;
}
