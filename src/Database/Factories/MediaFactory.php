<?php

declare(strict_types=1);

namespace Varsite\Media\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Varsite\Media\Models\Media;

/** @extends Factory<Media> */
final class MediaFactory extends Factory
{
    protected $model = Media::class;

    /** @return array<string, mixed> */
    public function definition(): array
    {
        $name = $this->faker->unique()->slug(2);

        return [
            'disk' => 'local',
            'path' => "media/2026/01/{$name}.jpg",
            'filename' => "{$name}.jpg",
            'original_name' => "{$name}.jpg",
            'mime_type' => 'image/jpeg',
            'extension' => 'jpg',
            'size' => $this->faker->numberBetween(1000, 5_000_000),
            'checksum' => hash('sha256', $name),
            'width' => 1024,
            'height' => 768,
            'duration' => null,
            'alt' => $this->faker->sentence(3),
            'slug' => $name,
            'tags' => [],
            'uploaded_by' => null,
            'meta' => [],
        ];
    }
}
