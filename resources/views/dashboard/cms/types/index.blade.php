<x-app-layout>
    <x-header-title :title="__('Custom Content Types')" />

    <div class="mt-5">
        <div class="mb-4 flex justify-end">
            <a class="btn btn-primary" href="{{ route('admin.cms.types.create') }}">Add Content Type</a>
        </div>

        @if (session('success'))
            <div class="mb-4 rounded border border-green-400 bg-green-100 px-4 py-3 text-green-700" role="status">
                {{ session('success') }}
            </div>
        @endif

        <div class="overflow-x-auto rounded border bg-white p-6 shadow">
            <table class="table w-full">
                <thead>
                    <tr>
                        <th>Content type</th>
                        <th>Slug</th>
                        <th>Fields</th>
                        <th>Entries</th>
                        <th>Visibility</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($contentTypes as $type)
                        <tr>
                            <td>{{ $type->plural_label }}</td>
                            <td>{{ $type->slug }}</td>
                            <td>{{ count($type->fields) }}</td>
                            <td>{{ $type->entries_count }}</td>
                            <td>{{ $type->is_public ? 'Public' : 'Admin only' }}</td>
                            <td class="whitespace-nowrap">
                                <a class="px-2 text-blue-700 underline" href="{{ route('admin.cms.entries.index', $type) }}">Entries</a>
                                <a class="px-2 text-green-700 underline" href="{{ route('admin.cms.types.edit', $type) }}">Edit</a>
                                <form class="inline" method="POST" action="{{ route('admin.cms.types.destroy', $type) }}"
                                    onsubmit="return confirm('Delete this content type and all its entries?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="px-2 text-red-700 underline" type="submit">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td class="py-6 text-center text-gray-500" colspan="6">No custom content types yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
            <div class="mt-4">{{ $contentTypes->links() }}</div>
        </div>
    </div>
</x-app-layout>
