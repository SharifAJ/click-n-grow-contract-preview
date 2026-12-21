<x-app-layout>
    <x-header-title :title="$entry->exists ? 'Edit ' . $type->singular_label : 'Add ' . $type->singular_label" />

    <div class="mt-5 rounded border bg-white p-6 shadow">
        @if ($errors->any())
            <div class="mb-5 rounded border border-red-400 bg-red-50 px-4 py-3 text-red-700" role="alert">
                <ul class="list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif
        <form id="cms-entry-form" method="POST"
            action="{{ $entry->exists ? route('admin.cms.entries.update', [$type, $entry]) : route('admin.cms.entries.store', $type) }}"
            class="space-y-5">
            @csrf
            @if ($entry->exists) @method('PUT') @endif

            <div>
                <label class="mb-1 block font-medium" for="title">Title</label>
                <input class="input input-bordered w-full" id="title" name="title" maxlength="180"
                    value="{{ old('title', $entry->title) }}" required>
                @error('title')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="mb-1 block font-medium" for="slug">Slug</label>
                <input class="input input-bordered w-full" id="slug" name="slug" maxlength="200"
                    value="{{ old('slug', $entry->slug) }}" placeholder="generated-from-title">
                @error('slug')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>

            @foreach ($type->fields as $field)
                @php
                    $value = old('data.' . $field['key'], $entry->data[$field['key']] ?? null);
                @endphp
                <div>
                    <label class="mb-1 block font-medium" for="data-{{ $field['key'] }}">{{ $field['label'] }} @if ($field['required'])<span class="text-red-600">*</span>@endif</label>
                    @switch($field['type'])
                        @case('textarea')
                            <textarea class="textarea textarea-bordered w-full" id="data-{{ $field['key'] }}"
                                name="data[{{ $field['key'] }}]" rows="4" @required($field['required'])>{{ $value }}</textarea>
                            @break
                        @case('boolean')
                            <input type="hidden" name="data[{{ $field['key'] }}]" value="0">
                            <input class="checkbox checkbox-success" type="checkbox" id="data-{{ $field['key'] }}"
                                name="data[{{ $field['key'] }}]" value="1" @checked($value) @required($field['required'])>
                            @break
                        @case('select')
                            <select class="select select-bordered w-full" id="data-{{ $field['key'] }}"
                                name="data[{{ $field['key'] }}]" @required($field['required'])>
                                <option value="">Choose one</option>
                                @foreach ($field['options'] ?? [] as $option)
                                    <option value="{{ $option }}" @selected((string) $value === (string) $option)>{{ $option }}</option>
                                @endforeach
                            </select>
                            @break
                        @case('image')
                        @case('video')
                        @case('pdf')
                            <select class="select select-bordered w-full" id="data-{{ $field['key'] }}"
                                name="data[{{ $field['key'] }}]" @required($field['required'])>
                                <option value="">Choose media</option>
                                @foreach ($mediaAssets as $asset)
                                    @php
                                        $matchesFieldType = match ($field['type']) {
                                            'image' => str_starts_with($asset->mime_type, 'image/'),
                                            'video' => str_starts_with($asset->mime_type, 'video/'),
                                            'pdf' => $asset->mime_type === 'application/pdf',
                                        };
                                    @endphp
                                    @if ($matchesFieldType)
                                        <option value="{{ $asset->id }}" @selected((string) $value === (string) $asset->id)>
                                            {{ $asset->title }} ({{ $asset->original_name }})
                                        </option>
                                    @endif
                                @endforeach
                            </select>
                            @break
                        @default
                            <input class="input input-bordered w-full" id="data-{{ $field['key'] }}"
                                name="data[{{ $field['key'] }}]" type="{{ $field['type'] === 'number' ? 'number' : ($field['type'] === 'date' ? 'date' : 'text') }}"
                                value="{{ $value }}" @required($field['required'])>
                    @endswitch
                    @error('data.' . $field['key'])<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
            @endforeach

            <div class="max-w-xs">
                <label class="mb-1 block font-medium" for="sort_order">Display order</label>
                <input class="input input-bordered w-full" id="sort_order" name="sort_order" type="number" min="0"
                    value="{{ old('sort_order', $entry->sort_order ?? 0) }}">
            </div>

            <label class="flex items-center gap-3">
                <input type="hidden" name="is_published" value="0">
                <input class="checkbox checkbox-success" type="checkbox" name="is_published" value="1"
                    @checked(old('is_published', $entry->is_published))>
                <span>Publish entry</span>
            </label>

            <div class="flex justify-end gap-3">
                <a class="btn btn-neutral" href="{{ route('admin.cms.entries.index', $type) }}">Cancel</a>
                <button class="btn btn-primary" type="submit">{{ $entry->exists ? 'Save Changes' : 'Create Entry' }}</button>
            </div>
        </form>
    </div>

    <script>
        const titleInput = document.getElementById('title');
        const slugInput = document.getElementById('slug');
        titleInput.addEventListener('input', () => {
            if (!slugInput.dataset.edited) {
                slugInput.value = titleInput.value.toLowerCase().trim().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');
            }
        });
        slugInput.addEventListener('input', () => { slugInput.dataset.edited = 'true'; });
    </script>
</x-app-layout>
