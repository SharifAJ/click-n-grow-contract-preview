<x-guest-layout brand="click-n-grow">
    <article class="container prose mb-20 mt-8 max-w-5xl px-4 sm:px-6 lg:px-8">
        <h1 class="mb-2 text-3xl font-bold text-emerald-900 sm:text-4xl">@cmsText('privacy.page_title')</h1>
        <div class="whitespace-pre-line text-gray-700">{!! nl2br(e(app(\App\Support\CmsPageContent::class)->value('privacy.page_body'))) !!}</div>

        <p><a href="{{ route('home') }}">Return to Home</a></p>
    </article>
</x-guest-layout>
