<?php

namespace App\Support;

class WorkshopContent
{
    public static function defaults(): array
    {
        $content = config('batik-workshops.content');
        foreach (['packages' => 'workshop', 'plants' => 'dye_plant'] as $group => $prefix) {
            foreach (config("batik-workshops.$group") as $id => $fields) {
                foreach ($fields as $field => $value) {
                    if ($field !== 'max_participants') $content["{$prefix}_{$id}_{$field}"] = $value;
                }
            }
        }
        return $content;
    }

    public static function packages(array $content): array
    {
        return self::items('packages', 'workshop', $content);
    }

    public static function plants(array $content): array
    {
        return self::items('plants', 'dye_plant', $content);
    }

    public static function fabricOptions(?string $locale = null): array
    {
        return ['individual' => __('Kain individu 30 cm × 30 cm', [], $locale), 'shared' => __('Satu kain bersama', [], $locale)];
    }

    private static function items(string $group, string $prefix, array $content): array
    {
        $items = [];
        foreach (config("batik-workshops.$group") as $id => $fields) {
            $item = ['id' => $id, 'key' => "{$prefix}_{$id}"];
            foreach ($fields as $field => $value) {
                $item[$field] = $field === 'max_participants' ? $value : ($content["{$prefix}_{$id}_{$field}"] ?? (is_string($value) && !str_starts_with($field, 'image') ? SiteLanguage::text($value) : $value));
            }
            $items[$id] = $item;
        }
        return $items;
    }

    public static function validationRules(): array
    {
        $rules = [];
        foreach (self::defaults() as $key => $value) {
            if (str_ends_with($key, '_image')) {
                $rules[$key] = ['nullable', 'string', 'max:500', 'regex:~\A/(?:assets|uploads/content)/[a-zA-Z0-9_./-]+\z~', 'not_regex:~\.\.~'];
                $rules[$key.'_file'] = ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'];
            } elseif (str_ends_with($key, '_name')) {
                $rules[$key] = ['sometimes', 'required', 'string', 'max:80'];
            } elseif (str_ends_with($key, '_title') || str_ends_with($key, '_part')) {
                $rules[$key] = ['sometimes', 'required', 'string', 'max:150'];
            } else {
                $rules[$key] = ['nullable', 'string', str_ends_with($key, '_image_alt') ? 'max:300' : 'max:3000'];
            }
        }
        return $rules;
    }
}
