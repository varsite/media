<?php

declare(strict_types=1);

namespace Varsite\Media\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Varsite\Media\Models\Media;
use Varsite\Media\Processing\MediaProcessorPipeline;

/** Asynchroniczne przetwarzanie pliku przez pipeline procesorów. */
final class ProcessMediaJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public function __construct(public readonly int $mediaId) {}

    public function handle(MediaProcessorPipeline $pipeline): void
    {
        $media = Media::find($this->mediaId);

        if ($media === null) {
            return;
        }

        $pipeline->run($media);
    }
}
