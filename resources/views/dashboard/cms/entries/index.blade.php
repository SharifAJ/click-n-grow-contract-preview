<x-app-layout>
    <x-header-title :title="$type->plural_label" />

    <div class="mt-5">
        <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
            <a class="text-green-700 underline" href="{{ route('admin.cms.types.index') }}">← Content types</a>
            <a class="btn btn-primary" href="{{ route('admin.cms.entries.create', $type) }}">Add {{ $type->singular_label }}</a>
        </div>
        @if (session('success'))
            <div class="mb-4 rounded border border-green-400 bg-green-100 px-4 py-3 text-green-700" role="status">{{ session('success') }}</div>
        @endif
        <div class="overflow-x-auto rounded border bg-white p-6 shadow">
            <table class="table w-full">
                <thead><tr><th>Title</th><th>Path</th><th>Status</th><th>Order</th><th>Actions</th></tr></thead>
                <tbody>
                    @forelse ($entries as $entry)
                        <tr>
                            <td>{{ $entry->title }}</td>
                            <td>{{ '/content/' . $type->slug . '/' . $entry->slug }}</td>
                            <td>{{ $entry->is_published ? 'Published' : 'Draft' }}</td>
                            <td>{{ $entry->sort_order }}</td>
                            <td class="whitespace-nowrap">
                                @if ($entry->is_published && $type->is_public)
                                    <a class="px-2 text-blue-700 underline" href="{{ url('/content/' . $type->slug . '/' . $entry->slug) }}" target="_blank" rel="noopener">View</a>
                                @endif
                                <a class="px-2 text-green-700 underline" href="{{ route('admin.cms.entries.edit', [$type, $entry]) }}">Edit</a>
                                <form class="inline" method="POST" action="{{ route('admin.cms.entries.destroy', [$type, $entry]) }}"
                                    onsubmit="return confirm('Delete this entry?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="px-2 text-red-700 underline" type="submit">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td class="py-6 text-center text-gray-500" colspan="5">No entries yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
            <div class="mt-4">{{ $entries->links() }}</div>
        </div>
    </div>
</x-app-layout>
