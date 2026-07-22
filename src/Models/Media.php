<?php

declare(strict_types=1);

namespace Varsite\Media\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;
use Varsite\Media\Database\Factories\MediaFactory;
use Varsite\Media\Enums\MediaType;

/**
 * @property int $id
 * @property string $disk
 * @property string $path
 * @property string $mime_type
 * @property int $size
 * @property string $checksum
 * @property int|null $width
 * @property int|null $height
 * @property float|null $duration
 * @property string|null $alt
 * @property string $slug
 * @property array<int, string> $tags
 * @property array<string, mixed> $meta
 */
final class Media extends Model
{
    /** @use HasFactory<MediaFactory> */
    use HasFactory;

    use SoftDeletes;

    protected $table = 'media';

    protected $guarded = ['id'];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'size' => 'integer',
            'width' => 'integer',
            'height' => 'integer',
            'duration' => 'float',
            'tags' => 'array',
            'meta' => 'array',
        ];
    }

    /** @return HasMany<MediaConversion, $this> */
    public function conversions(): HasMany
    {
        return $this->hasMany(MediaConversion::class);
    }

    public function type(): MediaType
    {
        return MediaType::fromMime($this->mime_type);
    }

    /** Publiczny URL pliku (dysk konfigurowalny — local/S3/R2). */
    public function url(): string
    {
        return Storage::disk($this->disk)->url($this->path);
    }

    protected static function newFactory(): MediaFactory
    {
        return MediaFactory::new();
    }
}
