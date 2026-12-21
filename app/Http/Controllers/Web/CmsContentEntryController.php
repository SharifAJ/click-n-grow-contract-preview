<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\CmsContentEntry;
use App\Models\CmsContentType;
use App\Models\CmsMediaAsset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CmsContentEntryController extends Controller
{
    public function index(CmsContentType $type): View
    {
        $entries = $type->entries()->orderBy('sort_order')->orderByDesc('id')->paginate(20);

        return view('dashboard.cms.entries.index', compact('type', 'entries'));
    }

    public function create(CmsContentType $type): View
    {
        $mediaAssets = CmsMediaAsset::query()->latest()->get();

        return view('dashboard.cms.entries.form', [
            'type' => $type,
            'entry' => new CmsContentEntry(),
            'mediaAssets' => $mediaAssets,
        ]);
    }

    public function store(Request $request, CmsContentType $type): RedirectResponse
    {
        $validated = $this->validateEntry($request, $type);
        $isPublished = $request->boolean('is_published');
        $type->entries()->create([
            'title' => $validated['title'],
            'slug' => $validated['slug'],
            'data' => $this->entryData($validated, $type),
            'is_published' => $isPublished,
            'published_at' => $isPublished ? now() : null,
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);

        return redirect()->route('admin.cms.entries.index', $type)->with('success', "{$type->singular_label} created.");
    }

    public function edit(CmsContentType $type, CmsContentEntry $entry): View
    {
        abort_unless($entry->cms_content_type_id === $type->id, 404);
        $mediaAssets = CmsMediaAsset::query()->latest()->get();

        return view('dashboard.cms.entries.form', compact('type', 'entry', 'mediaAssets'));
    }

    public function update(Request $request, CmsContentType $type, CmsContentEntry $entry): RedirectResponse
    {
        abort_unless($entry->cms_content_type_id === $type->id, 404);
        $validated = $this->validateEntry($request, $type, $entry);
        $isPublished = $request->boolean('is_published');

        $entry->update([
            'title' => $validated['title'],
            'slug' => $validated['slug'],
            'data' => $this->entryData($validated, $type),
            'is_published' => $isPublished,
            'published_at' => $isPublished ? ($entry->published_at ?? now()) : null,
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);

        return redirect()->route('admin.cms.entries.index', $type)->with('success', "{$type->singular_label} updated.");
    }

    public function destroy(CmsContentType $type, CmsContentEntry $entry): RedirectResponse
    {
        abort_unless($entry->cms_content_type_id === $type->id, 404);
        $entry->delete();

        return redirect()->route('admin.cms.entries.index', $type)->with('success', "{$type->singular_label} deleted.");
    }

    public function showPublic(string $typeSlug, string $entrySlug): View
    {
        $type = CmsContentType::query()->where('slug', $typeSlug)->where('is_public', true)->firstOrFail();
        $entry = $type->entries()->where('slug', $entrySlug)->where('is_published', true)->firstOrFail();
        $mediaIds = collect($type->fields)
            ->filter(fn (array $field) => in_array($field['type'], ['image', 'video', 'pdf'], true))
            ->map(fn (array $field) => $entry->data[$field['key']] ?? null)
            ->filter(fn ($id) => is_numeric($id))
            ->values();
        $mediaAssets = CmsMediaAsset::query()->whereIn('id', $mediaIds)->get()->keyBy('id');

        return view('cms.entries.show', compact('type', 'entry', 'mediaAssets'));
    }

    public function showArchive(string $typeSlug): View
    {
        $type = CmsContentType::query()
            ->where('slug', $typeSlug)
            ->where('is_public', true)
            ->where('has_archive', true)
            ->firstOrFail();
        $entries = $type->entries()->where('is_published', true)->orderBy('sort_order')->orderByDesc('id')->paginate(20);

        return view('cms.entries.index', compact('type', 'entries'));
    }

    private function validateEntry(Request $request, CmsContentType $type, ?CmsContentEntry $entry = null): array
    {
        $rules = [
            'title' => ['required', 'string', 'max:180'],
            'slug' => ['nullable', 'alpha_dash', 'max:200'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999999'],
            'is_published' => ['sometimes', 'boolean'],
        ];

        foreach ($type->fields as $field) {
            $key = 'data.' . $field['key'];
            $rules[$key] = [
                ($field['required'] ?? false) ? 'required' : 'nullable',
                match ($field['type']) {
                    'text' => 'string|max:2000',
                    'textarea' => 'string|max:20000',
                    'number' => 'numeric',
                    'boolean' => 'boolean',
                    'select' => Rule::in($field['options'] ?? []),
                    'date' => 'date',
                    'image', 'video', 'pdf' => 'integer|exists:cms_media_assets,id',
                    default => 'string',
                },
            ];
        }

        $validated = $request->validate($rules);
        $validated['slug'] = $this->uniqueSlug(
            $type,
            ($validated['slug'] ?? '') ?: $validated['title'],
            $entry
        );

        foreach ($type->fields as $field) {
            if (!in_array($field['type'], ['image', 'video', 'pdf'], true)) {
                continue;
            }

            $mediaId = $validated['data'][$field['key']] ?? null;
            if (!$mediaId) {
                continue;
            }

            $media = CmsMediaAsset::findOrFail($mediaId);
            $validType = match ($field['type']) {
                'image' => str_starts_with($media->mime_type, 'image/'),
                'video' => str_starts_with($media->mime_type, 'video/'),
                'pdf' => $media->mime_type === 'application/pdf',
            };

            if (!$validType) {
                throw ValidationException::withMessages([
                    'data.' . $field['key'] => "Select a valid {$field['type']} asset.",
                ]);
            }
        }

        return $validated;
    }

    private function entryData(array $validated, CmsContentType $type): array
    {
        $data = [];
        foreach ($type->fields as $field) {
            $value = $validated['data'][$field['key']] ?? null;
            $data[$field['key']] = $field['type'] === 'boolean' ? (bool) $value : $value;
        }

        return $data;
    }

    private function uniqueSlug(CmsContentType $type, string $value, ?CmsContentEntry $entry = null): string
    {
        $baseSlug = Str::slug($value) ?: 'entry';
        $slug = $baseSlug;
        $suffix = 2;

        while ($type->entries()
            ->where('slug', $slug)
            ->when($entry, fn ($query) => $query->where('id', '!=', $entry->id))
            ->exists()) {
            $slug = $baseSlug . '-' . $suffix++;
        }

        return $slug;
    }
}
