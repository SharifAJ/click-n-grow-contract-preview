<x-guest-layout :title="$page->meta_title ?: $page->title" :description="$page->meta_description">
    <main class="mx-auto max-w-6xl space-y-12 px-4 py-12">
        @foreach ($page->sections ?? [] as $section)
            @continue(empty($section['is_visible']))

            @php
                $mediaUrl = $section['media_url'] ?? '';
                if ($mediaUrl !== '' && !preg_match('/^https:\/\//i', $mediaUrl)) {
                    $mediaUrl = asset(ltrim($mediaUrl, '/'));
                }
            @endphp

            @switch($section['type'] ?? '')
                @case('heading')
                    <section>
                        <h1 class="text-4xl font-bold text-green-900">{{ $section['title'] ?? '' }}</h1>
                    </section>
                    @break
                @case('text')
                    <section class="space-y-3">
                        @if (!empty($section['title']))
                            <h2 class="text-3xl font-bold text-green-900">{{ $section['title'] }}</h2>
                        @endif
                        <div class="whitespace-pre-line text-gray-700">{{ $section['body'] ?? '' }}</div>
                    </section>
                    @break
                @case('image')
                    @if ($mediaUrl !== '')
                        <figure>
                            <img class="h-auto max-h-[34rem] w-full rounded-xl object-cover" src="{{ $mediaUrl }}"
                                alt="{{ $section['alt_text'] ?? '' }}" loading="lazy">
                            @if (!empty($section['body']))
                                <figcaption class="mt-2 text-sm text-gray-600">{{ $section['body'] }}</figcaption>
                            @endif
                        </figure>
                    @endif
                    @break
                @case('video')
                    @if ($mediaUrl !== '')
                        <section>
                            @if (!empty($section['title']))
                                <h2 class="mb-3 text-3xl font-bold text-green-900">{{ $section['title'] }}</h2>
                            @endif
                            <video class="w-full rounded-xl" controls preload="metadata">
                                <source src="{{ $mediaUrl }}">
                                Your browser does not support video playback.
                            </video>
                        </section>
                    @endif
                    @break
                @case('pdf')
                    @if ($mediaUrl !== '')
                        <a class="inline-flex rounded-lg bg-green-800 px-5 py-3 font-semibold text-white hover:bg-green-900"
                            href="{{ $mediaUrl }}" target="_blank" rel="noopener">
                            {{ $section['title'] ?: 'View PDF' }}
                        </a>
                    @endif
                    @break
                @case('cta')
                    <section class="rounded-xl bg-green-50 p-8 text-center">
                        @if (!empty($section['title']))
                            <h2 class="text-3xl font-bold text-green-900">{{ $section['title'] }}</h2>
                        @endif
                        @if (!empty($section['body']))
                            <p class="mx-auto mt-3 max-w-3xl whitespace-pre-line text-gray-700">{{ $section['body'] }}</p>
                        @endif
                        @if (!empty($section['button_label']) && !empty($section['button_url']))
                            <a class="mt-5 inline-flex rounded-lg bg-green-800 px-5 py-3 font-semibold text-white hover:bg-green-900"
                                href="{{ $section['button_url'] }}">{{ $section['button_label'] }}</a>
                        @endif
                    </section>
                    @break
            @endswitch
        @endforeach
    </main>
</x-guest-layout>
