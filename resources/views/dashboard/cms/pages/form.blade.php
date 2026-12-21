<x-app-layout>
    <x-header-title :title="$page->exists ? __('Edit CMS Page') : __('Add CMS Page')" />

    <div class="mt-5 rounded border bg-white p-6 shadow">
        @if ($errors->any())
            <div class="mb-5 rounded border border-red-400 bg-red-50 px-4 py-3 text-red-700" role="alert">
                <ul class="list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif
        <form id="cms-page-form" method="POST"
            action="{{ $page->exists ? route('admin.cms.pages.update', $page) : route('admin.cms.pages.store') }}"
            class="space-y-6">
            @csrf
            @if ($page->exists)
                @method('PUT')
            @endif

            <div>
                <label class="mb-1 block font-semibold" for="title">Page title</label>
                <input class="input input-bordered w-full" id="title" name="title" maxlength="180"
                    value="{{ old('title', $page->title) }}" required>
                @error('title')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="mb-1 block font-semibold" for="path">Page path</label>
                <input class="input input-bordered w-full" id="path" name="path" maxlength="255"
                    value="{{ old('path', $page->path) }}" placeholder="/new-page or /about" required
                    {{ $isTemplatePage && $page->exists ? 'readonly' : '' }}>
                @if ($isTemplatePage && $page->exists)
                    <p class="mt-1 text-sm text-gray-500">This is a built-in page route; its layout and forms are preserved.</p>
                @else
                    <p class="mt-1 text-sm text-gray-500">Use a leading slash. Publishing a page at an existing marketing path replaces that page; unpublishing restores the existing page.</p>
                @endif
                @error('path')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>

            <div class="grid gap-4 md:grid-cols-2">
                <div>
                    <label class="mb-1 block font-semibold" for="meta_title">SEO title</label>
                    <input class="input input-bordered w-full" id="meta_title" name="meta_title" maxlength="180"
                        value="{{ old('meta_title', $page->meta_title) }}">
                    @error('meta_title')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="mb-1 block font-semibold" for="meta_description">SEO description</label>
                    <textarea class="textarea textarea-bordered w-full" id="meta_description" name="meta_description"
                        maxlength="320" rows="2">{{ old('meta_description', $page->meta_description) }}</textarea>
                    @error('meta_description')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
            </div>

            @if ($isTemplatePage)
                <section class="space-y-5" aria-labelledby="content-fields-heading">
                    <div>
                        <h2 class="text-xl font-semibold" id="content-fields-heading">Page content</h2>
                        <p class="text-sm text-gray-500">Edit the copy and media used by this page without changing its layout or forms.</p>
                    </div>
                    @foreach ($contentFieldDefinitions as $key => $field)
                        @php($fieldValue = old("content_fields.$key", $page->content_fields[$key] ?? $field['default'] ?? ''))
                        <div>
                            <label class="mb-1 block font-semibold" for="content_fields_{{ $key }}">{{ $field['label'] }}</label>
                            @if ($field['type'] === 'checkbox')
                                <input type="hidden" name="content_fields[{{ $key }}]" value="0">
                                <input class="checkbox checkbox-success" id="content_fields_{{ $key }}"
                                    type="checkbox" name="content_fields[{{ $key }}]" value="1"
                                    @checked(filter_var($fieldValue, FILTER_VALIDATE_BOOLEAN))>
                            @elseif ($field['type'] === 'textarea')
                                <textarea class="textarea textarea-bordered w-full" id="content_fields_{{ $key }}"
                                    name="content_fields[{{ $key }}]" rows="3">{{ $fieldValue }}</textarea>
                            @else
                                <input class="input input-bordered w-full" id="content_fields_{{ $key }}"
                                    type="{{ in_array($field['type'], ['email', 'url'], true) ? $field['type'] : 'text' }}"
                                    name="content_fields[{{ $key }}]" value="{{ $fieldValue }}">
                                @if ($field['type'] === 'image')
                                    <select class="select select-bordered mt-2 w-full" data-content-media-selector="content_fields_{{ $key }}">
                                        <option value="">Choose an image from the media library</option>
                                        @foreach ($mediaAssets->filter(fn ($asset) => str_starts_with($asset->mime_type, 'image/')) as $asset)
                                            <option value="{{ 'storage/' . $asset->file_path }}"
                                                @selected(in_array($fieldValue, [$asset->url, 'storage/' . $asset->file_path], true))>
                                                {{ $asset->title ?: $asset->original_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                @endif
                            @endif
                            @error("content_fields.$key")<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>
                    @endforeach
                </section>
            @else
            <section aria-labelledby="sections-heading">
                <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <h2 class="text-xl font-semibold" id="sections-heading">Page sections</h2>
                        <p class="text-sm text-gray-500">Add blocks, change their order, or hide them without deleting.</p>
                    </div>
                    <button class="btn btn-outline btn-success" id="add-section" type="button">Add section</button>
                </div>

                @error('sections')<p class="mb-3 text-sm text-red-600">{{ $message }}</p>@enderror
                <div id="cms-sections" class="space-y-4">
                    @foreach (old('sections', $page->sections ?? []) as $section)
                        @include('dashboard.cms.pages.section-fields', ['section' => $section, 'mediaAssets' => $mediaAssets])
                    @endforeach
                </div>
            </section>

            <template id="cms-section-template">
                @include('dashboard.cms.pages.section-fields', ['section' => [], 'mediaAssets' => $mediaAssets])
            </template>
            @endif

            <label class="flex items-center gap-3">
                <input type="hidden" name="is_published" value="0">
                <input class="checkbox checkbox-success" type="checkbox" name="is_published" value="1"
                    @checked(old('is_published', $page->is_published))>
                <span class="font-semibold">Publish page</span>
            </label>

            <div class="flex justify-end gap-3">
                <a class="btn btn-neutral" href="{{ route('admin.cms.pages.index') }}">Cancel</a>
                <button class="btn btn-primary" type="submit">{{ $page->exists ? 'Save Changes' : 'Create Page' }}</button>
            </div>
        </form>
    </div>

    <script>
        (() => {
            const sections = document.getElementById('cms-sections');
            const template = document.getElementById('cms-section-template');

            document.querySelectorAll('[data-content-media-selector]').forEach((selector) => {
                selector.addEventListener('change', () => {
                    if (selector.value) {
                        document.getElementById(selector.dataset.contentMediaSelector).value = selector.value;
                    }
                });
            });

            if (!sections || !template) return;
            const form = document.getElementById('cms-page-form');
            const updateNames = () => {
                Array.from(sections.children).forEach((section, index) => {
                    section.querySelectorAll('[data-field]').forEach((field) => {
                        field.name = `sections[${index}][${field.dataset.field}]`;
                    });
                });
            };

            document.getElementById('add-section').addEventListener('click', () => {
                sections.appendChild(template.content.cloneNode(true));
                updateNames();
            });

            sections.addEventListener('click', (event) => {
                const section = event.target.closest('[data-cms-section]');
                if (!section) return;

                if (event.target.closest('[data-remove-section]')) {
                    section.remove();
                    updateNames();
                } else if (event.target.closest('[data-move-up]') && section.previousElementSibling) {
                    sections.insertBefore(section, section.previousElementSibling);
                    updateNames();
                } else if (event.target.closest('[data-move-down]') && section.nextElementSibling) {
                    sections.insertBefore(section.nextElementSibling, section);
                    updateNames();
                }
            });

            sections.addEventListener('change', (event) => {
                if (event.target.matches('[data-media-selector]')) {
                    event.target.closest('[data-cms-section]').querySelector('[data-field="media_url"]').value = event.target.value;
                }
            });

            form.addEventListener('submit', updateNames);
            updateNames();
        })();
    </script>
</x-app-layout>
