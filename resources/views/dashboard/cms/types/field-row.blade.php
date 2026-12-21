<fieldset data-cms-field class="grid gap-3 rounded border border-gray-300 p-4 md:grid-cols-2">
    <legend class="px-2 font-semibold">Field</legend>
    <div>
        <label class="mb-1 block font-medium">Field key</label>
        <input class="input input-bordered w-full" data-field="key" maxlength="60"
            value="{{ $field['key'] ?? '' }}" placeholder="short_description" required>
    </div>
    <div>
        <label class="mb-1 block font-medium">Label</label>
        <input class="input input-bordered w-full" data-field="label" maxlength="120"
            value="{{ $field['label'] ?? '' }}" placeholder="Short description" required>
    </div>
    <div>
        <label class="mb-1 block font-medium">Type</label>
        <select class="select select-bordered w-full" data-field="type" required>
            @foreach (['text', 'textarea', 'number', 'boolean', 'select', 'date', 'image', 'video', 'pdf'] as $type)
                <option value="{{ $type }}" @selected(($field['type'] ?? 'text') === $type)>{{ ucfirst($type) }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="mb-1 block font-medium">Select options (one per line)</label>
        <textarea class="textarea textarea-bordered w-full" data-field="options_text" rows="2">{{ $field['options_text'] ?? implode("\n", $field['options'] ?? []) }}</textarea>
    </div>
    <label class="flex items-center gap-3">
        <input type="hidden" data-field="required" value="0">
        <input class="checkbox checkbox-success" type="checkbox" data-field="required" value="1"
            @checked($field['required'] ?? false)>
        <span>Required</span>
    </label>
    <div class="flex items-center justify-end">
        <button class="btn btn-sm btn-error" type="button" data-remove-field>Remove field</button>
    </div>
</fieldset>
