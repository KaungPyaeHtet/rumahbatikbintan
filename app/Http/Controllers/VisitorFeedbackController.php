<?php

namespace App\Http\Controllers;

use App\Models\SiteContent;
use App\Support\VisitorFeedback;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class VisitorFeedbackController extends Controller
{
    public function settings(Request $request): RedirectResponse
    {
        if (! session('is_admin_logged_in')) {
            return redirect()->route('admin.login');
        }
        $data = $request->validate([
            'feedback_section_title' => ['required', 'string', 'max:120'],
            'feedback_section_intro' => ['required', 'string', 'max:600'],
            'feedback_reviews_url' => ['required', 'url:http,https', 'max:2048'],
        ]);
        DB::transaction(function () use ($data) {
            foreach ($data as $key => $value) {
                SiteContent::updateOrCreate(['key' => $key], ['value' => trim($value)]);
            }
        });

        return $this->saved();
    }

    public function store(Request $request): RedirectResponse
    {
        if (! session('is_admin_logged_in')) {
            return redirect()->route('admin.login');
        }
        $entry = $this->validatedEntry($request);
        $entry['id'] = (string) Str::uuid();
        DB::transaction(function () use ($entry) {
            $entries = VisitorFeedback::forUpdate();
            $entries[] = $entry;
            VisitorFeedback::save($entries);
        });

        return $this->saved();
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        if (! session('is_admin_logged_in')) {
            return redirect()->route('admin.login');
        }
        $entry = $this->validatedEntry($request);
        DB::transaction(function () use ($id, $entry) {
            $entries = VisitorFeedback::forUpdate();
            $index = array_search($id, array_column($entries, 'id'), true);
            abort_if($index === false, 404);
            $entries[$index] = ['id' => $id] + $entry;
            VisitorFeedback::save($entries);
        });

        return $this->saved();
    }

    public function destroy(string $id): RedirectResponse
    {
        if (! session('is_admin_logged_in')) {
            return redirect()->route('admin.login');
        }
        DB::transaction(function () use ($id) {
            $entries = VisitorFeedback::forUpdate();
            abort_unless(in_array($id, array_column($entries, 'id'), true), 404);
            VisitorFeedback::save(array_filter($entries, fn ($entry) => $entry['id'] !== $id));
            $translationKeys = [];
            foreach (array_keys(config('site-languages.supported')) as $locale) {
                foreach (['title', 'summary'] as $field) {
                    $key = 'i18n:'.$locale.':feedback_'.$id.'_'.$field;
                    $translationKeys[] = $key;
                    $translationKeys[] = $key.':source';
                }
            }
            SiteContent::whereIn('key', $translationKeys)->delete();
        });

        return $this->saved();
    }

    private function validatedEntry(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:100'],
            'summary' => ['required', 'string', 'max:600'],
            'author' => ['required', 'string', 'max:100'],
            'source_label' => ['required', 'string', 'max:40'],
            'source_url' => ['nullable', 'url:http,https', 'max:2048'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:9999'],
            'is_visible' => ['sometimes', 'boolean'],
        ]);
        $data['source_url'] = $data['source_url'] ?? '';
        $data['is_visible'] = $request->boolean('is_visible');

        return $data;
    }

    private function saved(): RedirectResponse
    {
        return redirect()->route('admin.dashboard')
            ->with('feedback_open', true)->with('success', 'Sorotan ulasan pengunjung berhasil disimpan.');
    }
}
