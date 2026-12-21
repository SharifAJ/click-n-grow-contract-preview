<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\CmsContentType;
use App\Models\CmsContentEntry;
use App\Models\CmsMediaAsset;
use App\Models\CmsPage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use RuntimeException;

class CmsMediaController extends Controller
{
    public function index(): View
    {
        $assets = CmsMediaAsset::query()->latest()->paginate(24);

        return view('dashboard.cms.media.index', compact('assets'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'alt_text' => ['nullable', 'string', 'max:255'],
            'file' => ['required', 'file', 'mimes:jpg,jpeg,png,gif,webp,mp4,webm,pdf', 'max:51200'],
        ]);

        $file = $request->file('file');
        $path = $file->store('cms', 'public');
        if ($path === false) {
            throw new RuntimeException('Unable to store the CMS media file.');
        }

        CmsMediaAsset::create([
            'title' => $validated['title'],
            'file_path' => $path,
            'original_name' => $file->getClientOriginalName(),
            'mime_type' => $file->getMimeType() ?: $file->getClientMimeType(),
            'file_size' => $file->getSize(),
            'alt_text' => $validated['alt_text'] ?? null,
        ]);

        return redirect()->route('admin.cms.media.index')->with('success', 'Media uploaded successfully.');
    }

    public function update(Request $request, CmsMediaAsset $media): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'alt_text' => ['nullable', 'string', 'max:255'],
            'file' => ['nullable', 'file', 'mimes:jpg,jpeg,png,gif,webp,mp4,webm,pdf', 'max:51200'],
        ]);

        $oldPath = $media->file_path;
        $newPath = $oldPath;
        $file = $request->file('file');

        if ($file) {
            $replacementMime = $file->getMimeType() ?: $file->getClientMimeType();
            if ($this->mediaCategory($replacementMime) !== $this->mediaCategory($media->mime_type)) {
                throw ValidationException::withMessages([
                    'file' => 'Replace this asset with a file of the same type (image, video, or PDF) to keep current page and content references valid.',
                ]);
            }

            $newPath = $file->store('cms', 'public');
            if ($newPath === false) {
                throw new RuntimeException('Unable to store the replacement CMS media file.');
            }
        }

        DB::transaction(function () use ($media, $validated, $file, $oldPath, $newPath) {
            if ($file) {
                $oldStorageUrl = '/storage/' . $oldPath;
                $newStorageUrl = '/storage/' . $newPath;

                CmsPage::query()->get(['id', 'sections'])->each(function (CmsPage $page) use ($oldStorageUrl, $newStorageUrl, $oldPath, $newPath) {
                    $originalSections = $page->sections ?? [];
                    $sections = collect($originalSections)->map(function (array $section) use ($oldStorageUrl, $newStorageUrl, $oldPath, $newPath) {
                        $url = $section['media_url'] ?? '';
                        if ($url !== '') {
                            $url = str_replace(
                                [$oldStorageUrl, 'storage/' . $oldPath, $oldPath],
                                [$newStorageUrl, 'storage/' . $newPath, $newPath],
                                $url
                            );
                        }
                        $section['media_url'] = $url;

                        return $section;
                    })->all();

                    if ($sections !== $originalSections) {
                        $page->update(['sections' => $sections]);
                    }
                });
            }

            $media->update([
                'title' => $validated['title'],
                'alt_text' => $validated['alt_text'] ?? null,
                'file_path' => $newPath,
                'original_name' => $file ? $file->getClientOriginalName() : $media->original_name,
                'mime_type' => $file ? ($file->getMimeType() ?: $file->getClientMimeType()) : $media->mime_type,
                'file_size' => $file ? $file->getSize() : $media->file_size,
            ]);
        });

        if ($file && $oldPath !== $newPath && !Storage::disk('public')->delete($oldPath)) {
            throw new RuntimeException('The media was replaced, but the previous file could not be removed.');
        }

        return redirect()->route('admin.cms.media.index')->with('success', 'Media updated successfully.');
    }

    private function mediaCategory(string $mimeType): string
    {
        if (str_starts_with($mimeType, 'image/')) {
            return 'image';
        }

        if (str_starts_with($mimeType, 'video/')) {
            return 'video';
        }

        return $mimeType === 'application/pdf' ? 'pdf' : 'unknown';
    }

    public function destroy(CmsMediaAsset $media): RedirectResponse
    {
        $storagePath = 'storage/' . $media->file_path;
        $isInUse = CmsPage::query()->get(['sections'])->contains(function (CmsPage $page) use ($storagePath) {
            return collect($page->sections ?? [])->contains(
                fn (array $section) => str_contains($section['media_url'] ?? '', $storagePath)
            );
        });

        if ($isInUse) {
            return redirect()->route('admin.cms.media.index')
                ->with('error', 'This file is used by a CMS page. Replace or remove those references before deleting it.');
        }

        $contentTypes = CmsContentType::query()->get()->keyBy('id');
        $isUsedByEntry = CmsContentEntry::query()->get(['cms_content_type_id', 'data'])->contains(
            function (CmsContentEntry $entry) use ($media, $contentTypes) {
                $fields = $contentTypes->get($entry->cms_content_type_id)?->fields ?? [];

                return collect($fields)
                    ->filter(fn (array $field) => in_array($field['type'], ['image', 'video', 'pdf'], true))
                    ->contains(fn (array $field) => (string) ($entry->data[$field['key']] ?? '') === (string) $media->id);
            }
        );

        if ($isUsedByEntry) {
            return redirect()->route('admin.cms.media.index')
                ->with('error', 'This file is used by a content entry. Replace or remove those references before deleting it.');
        }

        $media->delete();
        Storage::disk('public')->delete($media->file_path);

        return redirect()->route('admin.cms.media.index')->with('success', 'Media deleted successfully.');
    }
}
