<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\CmsMediaAsset;
use App\Models\CmsPage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CmsPageController extends Controller
{
    private const SECTION_TYPES = ['heading', 'text', 'image', 'video', 'pdf', 'cta'];

    public function index(): View
    {
        $pages = CmsPage::query()->orderBy('path')->paginate(20);

        return view('dashboard.cms.pages.index', compact('pages'));
    }

    public function create(): View
    {
        $mediaAssets = CmsMediaAsset::query()->latest()->get();

        return view('dashboard.cms.pages.form', ['page' => new CmsPage(), 'mediaAssets' => $mediaAssets]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge(['path' => $this->normalizePath($request->input('path'))]);
        $validated = $this->validatePage($request);
        $isPublished = $request->boolean('is_published');

        CmsPage::create([
            'title' => $validated['title'],
            'path' => $validated['path'],
            'sections' => $this->normalizeSections($validated['sections'] ?? []),
            'meta_title' => $validated['meta_title'] ?? null,
            'meta_description' => $validated['meta_description'] ?? null,
            'is_published' => $isPublished,
            'published_at' => $isPublished ? now() : null,
        ]);

        return redirect()->route('admin.cms.pages.index')->with('success', 'Page created successfully.');
    }

    public function edit(CmsPage $page): View
    {
        $mediaAssets = CmsMediaAsset::query()->latest()->get();

        return view('dashboard.cms.pages.form', compact('page', 'mediaAssets'));
    }

    public function update(Request $request, CmsPage $page): RedirectResponse
    {
        $request->merge(['path' => $this->normalizePath($request->input('path'))]);
        $validated = $this->validatePage($request, $page);
        $isPublished = $request->boolean('is_published');

        $page->update([
            'title' => $validated['title'],
            'path' => $validated['path'],
            'sections' => $this->normalizeSections($validated['sections'] ?? []),
            'meta_title' => $validated['meta_title'] ?? null,
            'meta_description' => $validated['meta_description'] ?? null,
            'is_published' => $isPublished,
            'published_at' => $isPublished ? ($page->published_at ?? now()) : null,
        ]);

        return redirect()->route('admin.cms.pages.index')->with('success', 'Page updated successfully.');
    }

    public function destroy(CmsPage $page): RedirectResponse
    {
        $page->delete();

        return redirect()->route('admin.cms.pages.index')->with('success', 'Page deleted successfully.');
    }

    public function showPublic(string $cmsPath): View
    {
        $path = '/' . trim($cmsPath, '/');
        $page = CmsPage::query()->published()->where('path', $path)->firstOrFail();

        return view('cms.pages.show', compact('page'));
    }

    private function validatePage(Request $request, ?CmsPage $page = null): array
    {
        $pathRule = Rule::unique('cms_pages', 'path');
        if ($page) {
            $pathRule->ignore($page->id);
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'path' => [
                'required',
                'string',
                'max:255',
                'regex:/^\/(?:[a-z0-9-]+(?:\/[a-z0-9-]+)*)?$/',
                $pathRule,
            ],
            'sections' => ['nullable', 'array', 'max:50'],
            'sections.*.type' => ['required', Rule::in(self::SECTION_TYPES)],
            'sections.*.title' => ['nullable', 'string', 'max:180'],
            'sections.*.body' => ['nullable', 'string', 'max:10000'],
            'sections.*.media_url' => ['nullable', 'string', 'max:2048', 'regex:/^(https:\/\/|\/|images\/|storage\/)/i'],
            'sections.*.alt_text' => ['nullable', 'string', 'max:255'],
            'sections.*.button_label' => ['nullable', 'string', 'max:120'],
            'sections.*.button_url' => ['nullable', 'string', 'max:2048', 'regex:/^(https:\/\/|\/(?!\/)|#)/i'],
            'sections.*.is_visible' => ['sometimes', 'boolean'],
            'meta_title' => ['nullable', 'string', 'max:180'],
            'meta_description' => ['nullable', 'string', 'max:320'],
            'is_published' => ['sometimes', 'boolean'],
        ]);

        if (preg_match('#^/(admin|api|sanctum|login|register|content|blogs|careers|contact-us|expert-visit-registration|trading-enquiry-form|up)(/|$)#i', $validated['path'])) {
            throw ValidationException::withMessages([
                'path' => 'This path is reserved for an application route and cannot currently be replaced by a CMS page.',
            ]);
        }

        foreach ($validated['sections'] ?? [] as $index => $section) {
            if (!in_array($section['type'], ['image', 'video', 'pdf'], true)) {
                continue;
            }

            $mediaPath = parse_url($section['media_url'] ?? '', PHP_URL_PATH);
            if (!$mediaPath) {
                continue;
            }

            $mediaPath = preg_replace('#^/?storage/#', '', $mediaPath);
            $asset = CmsMediaAsset::query()->where('file_path', $mediaPath)->first();
            if (!$asset) {
                continue;
            }

            $validType = match ($section['type']) {
                'image' => str_starts_with($asset->mime_type, 'image/'),
                'video' => str_starts_with($asset->mime_type, 'video/'),
                'pdf' => $asset->mime_type === 'application/pdf',
            };

            if (!$validType) {
                throw ValidationException::withMessages([
                    "sections.{$index}.media_url" => "Select a media library file that is an {$section['type']}.",
                ]);
            }
        }

        return $validated;
    }

    private function normalizePath(?string $path): ?string
    {
        if ($path === null || trim($path) === '') {
            return null;
        }

        $path = trim($path);
        if ($path === '/') {
            return '/';
        }

        return '/' . trim(Str::lower($path), '/');
    }

    private function normalizeSections(array $sections): array
    {
        return array_values(array_map(function (array $section): array {
            return [
                'type' => $section['type'],
                'title' => $section['title'] ?? '',
                'body' => $section['body'] ?? '',
                'media_url' => $section['media_url'] ?? '',
                'alt_text' => $section['alt_text'] ?? '',
                'button_label' => $section['button_label'] ?? '',
                'button_url' => $section['button_url'] ?? '',
                'is_visible' => (bool) ($section['is_visible'] ?? true),
            ];
        }, $sections));
    }
}
