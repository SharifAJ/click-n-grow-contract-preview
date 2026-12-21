<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\CmsContentType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CmsContentTypeController extends Controller
{
    private const FIELD_TYPES = ['text', 'textarea', 'number', 'boolean', 'select', 'date', 'image', 'video', 'pdf'];

    public function index(): View
    {
        $contentTypes = CmsContentType::query()->withCount('entries')->orderBy('plural_label')->paginate(20);

        return view('dashboard.cms.types.index', compact('contentTypes'));
    }

    public function create(): View
    {
        return view('dashboard.cms.types.form', ['contentType' => new CmsContentType()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge(['slug' => Str::slug($request->input('slug') ?: $request->input('plural_label'))]);
        $validated = $this->validateType($request);

        CmsContentType::create([
            'name' => $validated['name'],
            'slug' => $validated['slug'],
            'singular_label' => $validated['singular_label'],
            'plural_label' => $validated['plural_label'],
            'fields' => $this->normalizeFields($validated['fields']),
            'is_public' => $request->boolean('is_public'),
            'has_archive' => $request->boolean('has_archive'),
        ]);

        return redirect()->route('admin.cms.types.index')->with('success', 'Content type created successfully.');
    }

    public function edit(CmsContentType $type): View
    {
        return view('dashboard.cms.types.form', ['contentType' => $type]);
    }

    public function update(Request $request, CmsContentType $type): RedirectResponse
    {
        $request->merge(['slug' => Str::slug($request->input('slug') ?: $request->input('plural_label'))]);
        $validated = $this->validateType($request, $type);

        $type->update([
            'name' => $validated['name'],
            'slug' => $validated['slug'],
            'singular_label' => $validated['singular_label'],
            'plural_label' => $validated['plural_label'],
            'fields' => $this->normalizeFields($validated['fields']),
            'is_public' => $request->boolean('is_public'),
            'has_archive' => $request->boolean('has_archive'),
        ]);

        return redirect()->route('admin.cms.types.index')->with('success', 'Content type updated successfully.');
    }

    public function destroy(CmsContentType $type): RedirectResponse
    {
        $type->delete();

        return redirect()->route('admin.cms.types.index')->with('success', 'Content type and its entries were deleted.');
    }

    private function validateType(Request $request, ?CmsContentType $type = null): array
    {
        $slugRule = Rule::unique('cms_content_types', 'slug');
        if ($type) {
            $slugRule->ignore($type->id);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'slug' => ['required', 'alpha_dash', 'max:120', $slugRule],
            'singular_label' => ['required', 'string', 'max:120'],
            'plural_label' => ['required', 'string', 'max:120'],
            'fields' => ['required', 'array', 'min:1', 'max:30'],
            'fields.*.key' => ['required', 'regex:/^[a-z][a-z0-9_]*$/', 'max:60', 'distinct'],
            'fields.*.label' => ['required', 'string', 'max:120'],
            'fields.*.type' => ['required', Rule::in(self::FIELD_TYPES)],
            'fields.*.required' => ['sometimes', 'boolean'],
            'fields.*.options_text' => ['nullable', 'string', 'max:2000'],
            'is_public' => ['sometimes', 'boolean'],
            'has_archive' => ['sometimes', 'boolean'],
        ]);

        foreach ($validated['fields'] as $index => $field) {
            if ($field['type'] === 'select' && trim($field['options_text'] ?? '') === '') {
                throw ValidationException::withMessages([
                    "fields.{$index}.options_text" => 'Add at least one option for a select field.',
                ]);
            }
        }

        return $validated;
    }

    private function normalizeFields(array $fields): array
    {
        return array_values(array_map(function (array $field): array {
            $options = preg_split('/\r\n|\r|\n/', $field['options_text'] ?? '');

            return [
                'key' => Str::snake($field['key']),
                'label' => $field['label'],
                'type' => $field['type'],
                'required' => (bool) ($field['required'] ?? false),
                'options' => $field['type'] === 'select'
                    ? array_values(array_filter(array_map('trim', $options), fn ($option) => $option !== ''))
                    : [],
            ];
        }, $fields));
    }
}
