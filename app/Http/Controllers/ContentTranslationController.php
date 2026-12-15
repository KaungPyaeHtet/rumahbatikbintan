<?php

namespace App\Http\Controllers;

use App\Models\SiteContent;
use App\Support\SiteLanguage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ContentTranslationController extends Controller
{
    public function update(Request $request): RedirectResponse
    {
        if (! session('is_admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $groups = SiteLanguage::editorGroups(SiteLanguage::editorSources());
        $locales = array_values(array_diff(array_keys(config('site-languages.supported')), ['id']));
        $data = $request->validate([
            '_translation_locale' => ['required', 'string', Rule::in($locales)],
            '_translation_group' => ['required', 'string', Rule::in(array_keys($groups))],
            'translations' => ['required', 'array'],
            'translations.*' => ['nullable', 'string', 'max:10000'],
        ]);
        $sources = $groups[$data['_translation_group']];
        if (array_diff_key($data['translations'], $sources)) {
            throw ValidationException::withMessages(['translations' => 'Pilih hanya teks yang tersedia pada bagian ini.']);
        }

        DB::transaction(function () use ($data, $sources) {
            foreach ($data['translations'] as $key => $value) {
                $storageKey = 'i18n:'.$data['_translation_locale'].':'.$key;
                $hashKey = $storageKey.':source';
                if ($value === null || trim($value) === '') {
                    SiteContent::whereIn('key', [$storageKey, $hashKey])->delete();

                    continue;
                }
                // Preserve basic emphasis, never attributes, links, scripts or embedded content.
                $value = preg_replace('~<(strong|em|br)\b[^>]*>~i', '<$1>', strip_tags($value, '<strong><em><br>'));
                SiteContent::updateOrCreate(['key' => $storageKey], ['value' => $value]);
                SiteContent::updateOrCreate(['key' => $hashKey], ['value' => hash('sha256', $sources[$key])]);
            }
        });

        return redirect()->route('admin.dashboard', [
            'translation_locale' => $data['_translation_locale'],
            'translation_group' => $data['_translation_group'],
            'translations' => 1,
        ])->with('success', 'Terjemahan disimpan. Konten Bahasa Indonesia dan pengaturan bersama tetap terpisah.');
    }
}
