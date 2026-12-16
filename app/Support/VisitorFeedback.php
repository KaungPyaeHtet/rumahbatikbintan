<?php

namespace App\Support;

use App\Models\SiteContent;

class VisitorFeedback
{
    public const STORAGE_KEY = 'visitor_feedback_entries';

    public static function entries(?array $saved = null): array
    {
        $saved ??= SiteContent::pluck('value', 'key')->all();
        $encoded = $saved[self::STORAGE_KEY] ?? null;
        $entries = $encoded === null ? config('visitor-feedback.entries') : json_decode($encoded, true);

        return collect(is_array($entries) ? $entries : [])
            ->sortBy('sort_order')->values()->all();
    }

    public static function save(array $entries): void
    {
        SiteContent::updateOrCreate(['key' => self::STORAGE_KEY], [
            'value' => json_encode(array_values($entries), JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
        ]);
    }

    // Call inside a transaction to serialize edits to the shared collection.
    public static function forUpdate(): array
    {
        SiteContent::query()->insertOrIgnore([
            'key' => self::STORAGE_KEY,
            'value' => json_encode(config('visitor-feedback.entries'), JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
            'created_at' => now(), 'updated_at' => now(),
        ]);
        $row = SiteContent::where('key', self::STORAGE_KEY)->lockForUpdate()->firstOrFail();

        return self::entries([self::STORAGE_KEY => $row->value]);
    }

    public static function sources(array $entries): array
    {
        $sources = [];
        foreach ($entries as $entry) {
            foreach (['title', 'summary'] as $field) {
                $sources['feedback_'.$entry['id'].'_'.$field] = $entry[$field];
            }
        }

        return $sources;
    }

    public static function published(array $saved): array
    {
        $entries = array_values(array_filter(self::entries($saved), fn ($entry) => $entry['is_visible']));
        $translated = SiteLanguage::content(self::sources($entries) + $saved);
        foreach ($entries as &$entry) {
            foreach (['title', 'summary'] as $field) {
                $entry[$field] = $translated['feedback_'.$entry['id'].'_'.$field];
            }
        }

        return $entries;
    }
}
