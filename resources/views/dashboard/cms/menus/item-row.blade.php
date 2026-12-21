<fieldset data-menu-item class="grid gap-3 rounded border border-gray-300 p-4 md:grid-cols-2">
    <legend class="px-2 font-semibold">Menu item</legend>
    <input type="hidden" data-field="id" value="{{ $item['id'] ?? '' }}">
    <div>
        <label class="mb-1 block font-medium">Name</label>
        <input class="input input-bordered w-full" data-field="title" maxlength="120"
            value="{{ $item['title'] ?? '' }}" required>
    </div>
    <div>
        <label class="mb-1 block font-medium">Link URL</label>
        <input class="input input-bordered w-full" data-field="url" maxlength="500"
            value="{{ $item['url'] ?? '' }}" placeholder="/about or https://example.com" required>
    </div>
    <div>
        <label class="mb-1 block font-medium">Submenu parent</label>
        <select class="select select-bordered w-full" data-field="parent_id">
            <option value="">Top-level item</option>
            @foreach ($items->whereNull('parent_id') as $parent)
                @if (($parent->id ?? null) !== ($item['id'] ?? null))
                    <option value="{{ $parent->id }}" @selected((string) ($item['parent_id'] ?? '') === (string) $parent->id)>
                        {{ $parent->title }}
                    </option>
                @endif
            @endforeach
        </select>
    </div>
    <div class="grid grid-cols-2 gap-3">
        <div>
            <label class="mb-1 block font-medium">Open link</label>
            <select class="select select-bordered w-full" data-field="target">
                <option value="_self" @selected(($item['target'] ?? '_self') === '_self')>Same tab</option>
                <option value="_blank" @selected(($item['target'] ?? '_self') === '_blank')>New tab</option>
            </select>
        </div>
        <div>
            <label class="mb-1 block font-medium">Order</label>
            <input class="input input-bordered w-full" data-field="sort_order" type="number" min="0" max="999999"
                value="{{ $item['sort_order'] ?? 0 }}" required>
        </div>
    </div>
    <div class="flex items-center justify-between">
        <label class="flex items-center gap-2">
            <input type="hidden" data-field="is_visible" value="0">
            <input class="checkbox checkbox-success" type="checkbox" data-field="is_visible" value="1"
                @checked($item['is_visible'] ?? true)>
            <span>Visible</span>
        </label>
        <button class="btn btn-sm btn-error" type="button" data-remove-item>Remove item</button>
    </div>
</fieldset>
