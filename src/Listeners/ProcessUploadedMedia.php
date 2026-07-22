<?php

declare(strict_types=1);

namespace Varsite\Media\Listeners;

use Varsite\Media\Events\MediaUploaded;
use Varsite\Media\Jobs\ProcessMediaJob;

/** Po uploadzie zleca przetwarzanie do kolejki (upload zwraca natychmiast). */
final class ProcessUploadedMedia
{
    public function handle(MediaUploaded $event): void
    {
        ProcessMediaJob::dispatch($event->mediaId);
    }
}
