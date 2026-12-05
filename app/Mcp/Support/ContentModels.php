<?php

namespace App\Mcp\Support;

use App\Models;
use Illuminate\Database\Eloquent\Model;
use InvalidArgumentException;

/**
 * Models exposed to the MCP content tools. Users and OAuth tables are deliberately excluded.
 */
final class ContentModels
{
    /** @var array<string, array{class: class-string<Model>, label: string}> */
    public const MAP = [
        'projects' => ['class' => Models\Project::class, 'label' => 'Portfolio and homepage projects'],
        'project_images' => ['class' => Models\ProjectImage::class, 'label' => 'Project gallery images'],
        'project_videos' => ['class' => Models\ProjectVideo::class, 'label' => 'Project videos'],
        'project_guides' => ['class' => Models\ProjectGuide::class, 'label' => 'Project guides'],
        'reviews' => ['class' => Models\Review::class, 'label' => 'Client testimonials'],
        'messages' => ['class' => Models\Contact::class, 'label' => 'Contact form enquiries'],
        'responses' => ['class' => Models\Response::class, 'label' => 'Replies sent to enquiries'],
        'newsletter_subscribers' => ['class' => Models\NewsLetter::class, 'label' => 'Newsletter subscribers'],
        'portfolio' => ['class' => Models\Portfolio::class, 'label' => 'Portfolio entries'],
        'site_settings' => ['class' => Models\SiteSetting::class, 'label' => 'Site settings'],
        'visitors' => ['class' => Models\Visitor::class, 'label' => 'Visitor log'],
    ];

    /** @return list<string> */
    public static function keys(): array
    {
        return array_keys(self::MAP);
    }

    public static function describe(): string
    {
        return collect(self::MAP)->map(fn ($m, $k) => "{$k} ({$m['label']})")->implode(', ');
    }

    public static function make(string $key): Model
    {
        if (! isset(self::MAP[$key])) {
            throw new InvalidArgumentException("Unknown model [{$key}]. Use one of: ".implode(', ', self::keys()));
        }

        return new (self::MAP[$key]['class']);
    }

    /** @return list<string> */
    public static function fillable(string $key): array
    {
        return self::make($key)->getFillable();
    }
}
