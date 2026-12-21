<x-app-layout>
    <x-header-title :title="__('CMS Pages')" />

    <div class="mt-5">
        <section class="mb-5 rounded border bg-white p-6 shadow" aria-labelledby="existing-pages-heading">
            <h2 class="mb-2 text-xl font-semibold" id="existing-pages-heading">Edit existing website pages</h2>
            <p class="mb-4 text-sm text-gray-600">Create an editable content record for a built-in page. Its existing layout and forms stay in place.</p>
            <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($cmsTemplates as $templateKey => $template)
                    <form method="POST" action="{{ route('admin.cms.pages.templates.store', $templateKey) }}"
                        class="flex items-center justify-between gap-3 rounded border p-3">
                        @csrf
                        <span class="font-medium">{{ $template['title'] }}</span>
                        <button class="shrink-0 text-sm font-semibold text-green-700 underline" type="submit">
                            {{ $templatePages->has($template['path']) ? 'Edit content' : 'Set up' }}
                        </button>
                    </form>
                @endforeach
            </div>
        </section>

        <div class="mb-4 flex justify-end">
            <a href="{{ route('admin.cms.pages.create') }}"
                class="rounded-md bg-green-700 px-4 py-2 font-medium text-white hover:bg-green-600">
                Add Page
            </a>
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
                        <th>Title</th>
                        <th>Path</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pages as $page)
                        <tr>
                            <td>{{ $page->title }}</td>
                            <td>{{ $page->path }}</td>
                            <td>{{ $page->is_published ? 'Published' : 'Draft' }}</td>
                            <td class="whitespace-nowrap">
                                @if ($page->is_published && !in_array($page->path, ['/site-content'], true))
                                    <a class="px-2 text-blue-700 underline" href="{{ $page->path }}" target="_blank" rel="noopener">View</a>
                                @endif
                                <a class="px-2 text-green-700 underline" href="{{ route('admin.cms.pages.edit', $page) }}">Edit</a>
                                <form class="inline" method="POST" action="{{ route('admin.cms.pages.destroy', $page) }}"
                                    onsubmit="return confirm('Delete this CMS page?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="px-2 text-red-700 underline" type="submit">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="py-6 text-center text-gray-500" colspan="4">
                                No CMS pages yet. Existing site pages remain unchanged until a CMS page for their path is published.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="mt-4">{{ $pages->links() }}</div>
        </div>
    </div>
</x-app-layout>
