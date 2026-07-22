<?php

declare(strict_types=1);

namespace Varsite\Media\Processing;

use Varsite\Media\Contracts\MediaProcessor;
use Varsite\Media\Models\Media;

/**
 * Uruchamia zarejestrowane procesory dla danego pliku. Kolejność = kolejność rejestracji.
 * Pipeline nie zna konkretnych procesorów — tylko kontrakt (Open/Closed).
 */
final class MediaProcessorPipeline
{
    /** @param array<int, MediaProcessor> $processors */
    public function __construct(private readonly array $processors) {}

    public function run(Media $media): void
    {
        foreach ($this->processors as $processor) {
            if ($processor->supports($media)) {
                $processor->process($media);
            }
        }
    }
}
