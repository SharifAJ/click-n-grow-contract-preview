<fieldset data-cms-section class="space-y-4 rounded border border-gray-300 p-4">
    <legend class="px-2 font-semibold">Section</legend>

    <div class="flex flex-wrap items-center justify-between gap-2">
        <label class="font-medium">
            Type
            <select class="select select-bordered ml-2" data-field="type" required>
                @foreach (['heading', 'text', 'image', 'video', 'pdf', 'cta'] as $type)
                    <option value="{{ $type }}" @selected(($section['type'] ?? 'text') === $type)>{{ ucfirst($type) }}</option>
                @endforeach
            </select>
        </label>

        <div class="flex gap-2">
            <button class="btn btn-sm" type="button" data-move-up aria-label="Move section up">↑</button>
            <button class="btn btn-sm" type="button" data-move-down aria-label="Move section down">↓</button>
            <button class="btn btn-sm btn-error" type="button" data-remove-section>Remove</button>
        </div>
    </div>

    <div>
        <label class="mb-1 block font-medium">Heading</label>
        <input class="input input-bordered w-full" data-field="title" maxlength="180"
            value="{{ $section['title'] ?? '' }}">
    </div>

    <div>
        <label class="mb-1 block font-medium">Text / description</label>
        <textarea class="textarea textarea-bordered w-full" data-field="body" rows="4" maxlength="10000">{{ $section['body'] ?? '' }}</textarea>
    </div>

    <div>
        <label class="mb-1 block font-medium">Choose from media library</label>
        <select class="select select-bordered w-full" data-media-selector>
            <option value="">No library asset / enter a URL below</option>
            @foreach ($mediaAssets as $asset)
                <option value="{{ '/storage/' . $asset->file_path }}"
                    @selected(($section['media_url'] ?? '') === '/storage/' . $asset->file_path)>
                    {{ $asset->title }} ({{ $asset->original_name }})
                </option>
            @endforeach
        </select>
        <label class="mb-1 mt-3 block font-medium">Media URL or public storage path</label>
        <input class="input input-bordered w-full" data-field="media_url" maxlength="2048"
            value="{{ $section['media_url'] ?? '' }}" placeholder="/storage/cms/example.jpg">
        <p class="mt-1 text-sm text-gray-500">Selecting a library file fills its path above. Clear the path to remove media from this section.</p>
    </div>

    <div>
        <label class="mb-1 block font-medium">Image alt text / media caption</label>
        <input class="input input-bordered w-full" data-field="alt_text" maxlength="255"
            value="{{ $section['alt_text'] ?? '' }}">
    </div>

    <div class="grid gap-4 md:grid-cols-2">
        <div>
            <label class="mb-1 block font-medium">Button label</label>
            <input class="input input-bordered w-full" data-field="button_label" maxlength="120"
                value="{{ $section['button_label'] ?? '' }}">
        </div>
        <div>
            <label class="mb-1 block font-medium">Button URL</label>
            <input class="input input-bordered w-full" data-field="button_url" maxlength="2048"
                value="{{ $section['button_url'] ?? '' }}" placeholder="/contact-us">
        </div>
    </div>

    <label class="flex items-center gap-3">
        <input type="hidden" data-field="is_visible" value="0">
        <input class="checkbox checkbox-success" type="checkbox" data-field="is_visible" value="1"
            @checked($section['is_visible'] ?? true)>
        <span>Show this section</span>
    </label>
</fieldset>
