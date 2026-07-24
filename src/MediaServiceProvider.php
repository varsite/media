<?php

declare(strict_types=1);

namespace Varsite\Media;

use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Varsite\Media\Contracts\MediaProcessor;
use Varsite\Media\Events\MediaUploaded;
use Varsite\Media\Listeners\ProcessUploadedMedia;
use Varsite\Media\Models\Media;
use Varsite\Media\Policies\MediaPolicy;
use Varsite\Media\Processing\MediaProcessorPipeline;
use Varsite\Media\Processing\Processors\AudioMetadataProcessor;
use Varsite\Media\Processing\Processors\ImageOptimizeProcessor;
use Varsite\Media\Processing\Processors\ImageThumbnailsProcessor;
use Varsite\Media\Services\MediaLibraryService;
use Varsite\Platform\Contracts\MediaLibrary;
use Varsite\Platform\Routing\ModuleRouteRegistrar;
use Varsite\Platform\Support\ModuleManager;
use Varsite\Platform\Capabilities\Action;
use Varsite\Platform\Capabilities\Column;
use Varsite\Platform\Capabilities\Field;
use Varsite\Platform\Capabilities\Filter;
use Varsite\Platform\Capabilities\ResourceCapability;
use Varsite\Platform\Capabilities\WidgetCapability;
use Varsite\Platform\Capabilities\CapabilityRegistry;
use Varsite\Platform\Support\NavRegistry;

final class MediaServiceProvider extends ServiceProvider
{
    /**
     * Procesory Fazy 1. Extension point: kolejne (waveform, transkod) dokłada się
     * TU jako nowe wpisy — bez zmian w pipeline (JIT, niezmiennik §0.8).
     *
     * @var array<int, class-string<MediaProcessor>>
     */
    private const PROCESSORS = [
        ImageThumbnailsProcessor::class,
        ImageOptimizeProcessor::class,
        AudioMetadataProcessor::class,
    ];

    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/media.php', 'media');

        // Kontrakt Core: Media dostarcza implementację dostępu do biblioteki mediów.
        $this->app->bind(MediaLibrary::class, MediaLibraryService::class);

        $this->app->singleton(MediaProcessorPipeline::class, function ($app): MediaProcessorPipeline {
            $processors = array_map(
                static fn (string $class): MediaProcessor => $app->make($class),
                self::PROCESSORS,
            );

            return new MediaProcessorPipeline($processors);
        });
    }

    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/../database/migrations');
        $this->app->make(ModuleRouteRegistrar::class)
            ->register('media', require __DIR__.'/../routes/admin.php');

        $this->app->make(NavRegistry::class)
            ->item('Treść', ['id' => 'media', 'label' => 'Media', 'icon' => 'image', 'href' => '/media', 'order' => 30], groupOrder: 20);

        $this->registerResourceCapabilitys();

        Event::listen(MediaUploaded::class, ProcessUploadedMedia::class);

        Gate::policy(Media::class, MediaPolicy::class);

        $this->app->make(ModuleManager::class)->register(new MediaModule);

        $this->publishes([
            __DIR__.'/../config/media.php' => config_path('media.php'),
        ], 'media-config');
    }

    /** Zasób panelu modułu Media (Warstwa deklaratywna). */
    private function registerResourceCapabilitys(): void
    {
        $this->app->make(CapabilityRegistry::class)->register(
            ResourceCapability::make('media.library')
                ->label('Plik', 'Biblioteka mediów')
                ->icon('image')
                ->endpoint('/v1/admin/media')
                ->permission('media.view')
                ->columns([
                    Column::text('original_name')->label('Nazwa')->sortable()->primary(),
                    Column::badge('mime_type')->label('Typ'),
                    Column::number('size')->label('Rozmiar')->sortable(),
                    Column::date('created_at')->label('Dodano')->sortable(),
                ])
                ->filters([Filter::search(['original_name'])])
                ->form([
                    Field::text('original_name')->label('Nazwa pliku')->required(),
                ])
                ->actions([Action::edit(), Action::delete()->permission('media.delete')]),
        )->register(
            WidgetCapability::make('media.storage')
                ->label('Wykorzystanie przestrzeni')
                ->icon('hard-drive')
                ->variant(WidgetCapability::VARIANT_STAT)
                ->size(WidgetCapability::SIZE_QUARTER)
                ->order(20)
                ->endpoint('/v1/admin/media/stats/storage')
                ->permission('media.view')
                ->opensAt('/media/library'),
        );
    }
}
