<?php

declare(strict_types=1);

namespace Afea\Cms\Popup\Models;

use Afea\Cms\Popup\Enums\PopupTriggerType;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Spatie\Image\Enums\Fit;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class Popup extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $fillable = [
        'title',
        'description',
        'content',
        'button_text',
        'button_url',
        'image_url',
        'display_rules',
        'order',
        'is_active',
        'show_once',
    ];

    protected function casts(): array
    {
        return [
            'display_rules' => 'array',
            'is_active' => 'boolean',
            'show_once' => 'boolean',
        ];
    }

    public function registerMediaCollections(): void
    {
        $collection = (string) config('afea-popup.media.collection', 'popups/images');

        $media = $this->addMediaCollection($collection)->singleFile();

        if ($disk = config('afea-popup.media.disk')) {
            $media->useDisk((string) $disk);
        }
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        [$previewWidth, $previewHeight] = config('afea-popup.media.preview_size', [300, 300]);

        $this->addMediaConversion('preview')
            ->fit(Fit::Contain, (int) $previewWidth, (int) $previewHeight)
            ->format('webp')
            ->nonQueued();

        $this->addMediaConversion('webp')
            ->format('webp')
            ->nonQueued();
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function triggerType(): ?PopupTriggerType
    {
        $value = $this->display_rules['trigger_type'] ?? null;

        return $value !== null ? PopupTriggerType::tryFrom((string) $value) : null;
    }

    /**
     * @return array<int, string>
     */
    public function targetPages(): array
    {
        return array_values((array) ($this->display_rules['target_pages'] ?? []));
    }

    /**
     * @return array<int, string>
     */
    public function excludedPages(): array
    {
        return array_values((array) ($this->display_rules['exclude_pages'] ?? []));
    }

    /**
     * Determines whether this popup should be shown on the given URL path.
     *
     *   '*'            — matches any path
     *   '/products/*'  — matches any path starting with /products/
     *   '/about'       — exact match
     *
     * An empty target list implicitly matches every path (legacy behavior).
     * Exclusion rules always take precedence over inclusions.
     */
    public function matchesPath(string $path): bool
    {
        $path = '/'.ltrim($path, '/');

        foreach ($this->excludedPages() as $pattern) {
            if (self::patternMatches($pattern, $path)) {
                return false;
            }
        }

        $targets = $this->targetPages();

        if ($targets === []) {
            return true;
        }

        foreach ($targets as $pattern) {
            if (self::patternMatches($pattern, $path)) {
                return true;
            }
        }

        return false;
    }

    public static function patternMatches(string $pattern, string $path): bool
    {
        $pattern = trim($pattern);

        if ($pattern === '' || $pattern === '*') {
            return true;
        }

        $pattern = '/'.ltrim($pattern, '/');

        if (! str_contains($pattern, '*')) {
            return $pattern === $path;
        }

        $regex = '#^'.str_replace('\*', '.*', preg_quote($pattern, '#')).'$#';

        return preg_match($regex, $path) === 1;
    }
}
