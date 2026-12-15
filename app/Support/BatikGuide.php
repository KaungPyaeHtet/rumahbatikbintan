<?php

namespace App\Support;

class BatikGuide
{
    public static function defaults(): array
    {
        $defaults = config('batik-guide.content');

        foreach (['motifs' => 'stamp', 'steps' => 'process'] as $group => $prefix) {
            foreach (config("batik-guide.$group") as $id => $fields) {
                if ($group === 'steps') {
                    $fields += array_fill_keys(array_keys(config('batik-guide.step_detail_fields')), '');
                }
                foreach ($fields as $field => $value) {
                    $defaults["{$prefix}_{$id}_{$field}"] = $value;
                }
            }
        }

        return $defaults;
    }

    public static function motifs(array $content): array
    {
        return self::items('motifs', 'stamp', $content);
    }

    public static function steps(array $content): array
    {
        return self::items('steps', 'process', $content);
    }

    public static function designs(array $content): array
    {
        $designs = [];

        foreach (config('batik-guide.designs') as $design) {
            $id = $design['id'];

            foreach (['name', 'image', 'philosophy'] as $field) {
                $design[$field] = $content["motif_{$id}_{$field}"] ?? ($field === 'image' ? $design[$field] : SiteLanguage::text($design[$field]));
            }

            $designs[] = $design;
        }

        return $designs;
    }

    private static function items(string $group, string $prefix, array $content): array
    {
        $items = [];

        foreach (config("batik-guide.$group") as $id => $fields) {
            if ($group === 'steps') {
                $fields += array_fill_keys(array_keys(config('batik-guide.step_detail_fields')), '');
            }
            $item = ['id' => $id, 'key' => "{$prefix}_{$id}"];

            foreach ($fields as $field => $default) {
                $item[$field] = $content["{$prefix}_{$id}_{$field}"] ?? ($field === 'title' && $group === 'motifs' || str_starts_with($field, 'image') ? $default : SiteLanguage::text($default));
            }

            $items[] = $item;
        }

        return $items;
    }

    public static function validationRules(): array
    {
        $rules = [];

        foreach (self::defaults() as $key => $value) {
            if (str_ends_with($key, '_image')) {
                $rules[$key] = ['nullable', 'string', 'max:500', 'regex:~\A/(?:assets|uploads/content)/[a-zA-Z0-9_./-]+\z~', 'not_regex:~\.\.~'];
                $rules["{$key}_file"] = ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'];
            } elseif (str_ends_with($key, '_title')) {
                $rules[$key] = ['sometimes', 'required', 'string', 'max:150'];
            } else {
                $rules[$key] = ['nullable', 'string', str_ends_with($key, '_image_alt') ? 'max:300' : 'max:3000'];
            }
        }

        return $rules;
    }
}
