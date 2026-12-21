<x-app-layout>
    <x-header-title :title="__('Website Menus')" />

    <div class="mt-5">
        <div class="mb-4 flex justify-end">
            <a class="btn btn-primary" href="{{ route('admin.cms.menus.create') }}">Add Menu</a>
        </div>
        @if (session('success'))
            <div class="mb-4 rounded border border-green-400 bg-green-100 px-4 py-3 text-green-700" role="status">{{ session('success') }}</div>
        @endif
        <div class="overflow-x-auto rounded border bg-white p-6 shadow">
            <table class="table w-full">
                <thead><tr><th>Menu</th><th>Location</th><th>Items</th><th>Actions</th></tr></thead>
                <tbody>
                    @forelse ($menus as $menu)
                        <tr>
                            <td>{{ $menu->name }}</td>
                            <td>{{ $menu->location ? ucfirst($menu->location) : 'Not displayed' }}</td>
                            <td>{{ $menu->items_count }}</td>
                            <td class="whitespace-nowrap">
                                <a class="px-2 text-green-700 underline" href="{{ route('admin.cms.menus.edit', $menu) }}">Edit</a>
                                <form class="inline" method="POST" action="{{ route('admin.cms.menus.destroy', $menu) }}"
                                    onsubmit="return confirm('Delete this menu and all its items?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="px-2 text-red-700 underline" type="submit">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td class="py-6 text-center text-gray-500" colspan="4">No custom menus yet. Existing site navigation is still displayed.</td></tr>
                    @endforelse
                </tbody>
            </table>
            <div class="mt-4">{{ $menus->links() }}</div>
        </div>
    </div>
</x-app-layout>
