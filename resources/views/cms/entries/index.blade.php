<x-guest-layout :title="$type->plural_label">
    <main class="mx-auto max-w-6xl px-4 py-12">
        <h1 class="mb-8 text-4xl font-bold text-green-950">{{ $type->plural_label }}</h1>
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($entries as $entry)
                <article class="rounded-xl border bg-white p-6 shadow-sm">
                    <h2 class="text-xl font-semibold text-green-900">{{ $entry->title }}</h2>
                    <a class="mt-4 inline-block text-green-700 underline"
                        href="{{ url('/content/' . $type->slug . '/' . $entry->slug) }}">Read more</a>
                </article>
            @empty
                <p class="text-gray-600">No published items yet.</p>
            @endforelse
        </div>
        <div class="mt-6">{{ $entries->links() }}</div>
    </main>
</x-guest-layout>
