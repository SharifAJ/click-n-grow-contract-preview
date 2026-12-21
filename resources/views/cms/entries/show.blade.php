<x-guest-layout :title="$entry->title" :description="$type->singular_label . ': ' . $entry->title">
    <main class="mx-auto max-w-5xl space-y-8 px-4 py-12">
        <header>
            <p class="font-semibold uppercase tracking-wide text-green-700">{{ $type->singular_label }}</p>
            <h1 class="mt-2 text-4xl font-bold text-green-950">{{ $entry->title }}</h1>
        </header>

        <div class="space-y-6">
            @foreach ($type->fields as $field)
                @php
                    $value = $entry->data[$field['key']] ?? null;
                    $asset = in_array($field['type'], ['image', 'video', 'pdf'], true)
                        ? $mediaAssets->get($value)
                        : null;
                @endphp
                @if ($value !== null && $value !== '' && $value !== false)
                    <section class="space-y-2">
                        <h2 class="text-xl font-semibold text-green-900">{{ $field['label'] }}</h2>
                        @if ($field['type'] === 'image' && $asset)
                            <img class="max-h-[34rem] w-full rounded-xl object-cover" src="{{ $asset->url }}"
                                alt="{{ $asset->alt_text ?? $asset->title }}" loading="lazy">
                        @elseif ($field['type'] === 'video' && $asset)
                            <video class="w-full rounded-xl" controls preload="metadata"><source src="{{ $asset->url }}"></video>
                        @elseif ($field['type'] === 'pdf' && $asset)
                            <a class="text-green-800 underline" href="{{ $asset->url }}" target="_blank" rel="noopener">{{ $asset->title }}</a>
                        @elseif ($field['type'] === 'boolean')
                            <p>{{ $value ? 'Yes' : 'No' }}</p>
                        @else
                            <p class="whitespace-pre-line text-gray-700">{{ $value }}</p>
                        @endif
                    </section>
                @endif
            @endforeach
        </div>
    </main>
</x-guest-layout>
