<?php

declare(strict_types=1);

namespace Varsite\Media\Enums;

/** Kategoria pliku wywiedziona z MIME. */
enum MediaType: string
{
    case Image = 'image';
    case Audio = 'audio';
    case Video = 'video';
    case Document = 'document';
    case Other = 'other';

    public static function fromMime(string $mime): self
    {
        return match (true) {
            str_starts_with($mime, 'image/') => self::Image,
            str_starts_with($mime, 'audio/') => self::Audio,
            str_starts_with($mime, 'video/') => self::Video,
            $mime === 'application/pdf' => self::Document,
            default => self::Other,
        };
    }
}
