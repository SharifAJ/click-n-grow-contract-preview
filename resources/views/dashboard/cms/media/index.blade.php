<x-app-layout>
    <x-header-title :title="__('CMS Media Library')" />

    <div class="mt-5 space-y-6">
        @if ($errors->any())
            <div class="rounded border border-red-400 bg-red-50 px-4 py-3 text-red-700" role="alert">
                <ul class="list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif
        <div class="rounded border bg-white p-6 shadow">
            <h2 class="mb-4 text-xl font-semibold">Upload image, video, or PDF</h2>
            <form method="POST" action="{{ route('admin.cms.media.store') }}" enctype="multipart/form-data"
                class="grid gap-4 md:grid-cols-2">
                @csrf
                <div>
                    <label class="mb-1 block font-medium" for="title">Title</label>
                    <input class="input input-bordered w-full" id="title" name="title" maxlength="180" required>
                    @error('title')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="mb-1 block font-medium" for="alt_text">Alt text</label>
                    <input class="input input-bordered w-full" id="alt_text" name="alt_text" maxlength="255">
                    @error('alt_text')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="mb-1 block font-medium" for="file">File</label>
                    <input class="file-input file-input-bordered w-full" id="file" name="file" type="file"
                        accept=".jpg,.jpeg,.png,.gif,.webp,.mp4,.webm,.pdf" required>
                    <p class="mt-1 text-sm text-gray-500">JPG, PNG, GIF, WebP, MP4, WebM, or PDF. Maximum 50 MB.</p>
                    @error('file')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div class="flex items-end">
                    <button class="btn btn-primary" type="submit">Upload</button>
                </div>
            </form>
        </div>

        @if (session('success'))
            <div class="rounded border border-green-400 bg-green-100 px-4 py-3 text-green-700" role="status">
                {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="rounded border border-red-400 bg-red-100 px-4 py-3 text-red-700" role="alert">
                {{ session('error') }}
            </div>
        @endif

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($assets as $asset)
                <article class="rounded border bg-white p-4 shadow">
                    @if (str_starts_with($asset->mime_type, 'image/'))
                        <img class="mb-3 h-44 w-full rounded object-cover" src="{{ $asset->url }}"
                            alt="{{ $asset->alt_text ?? $asset->title }}" loading="lazy">
                    @elseif (str_starts_with($asset->mime_type, 'video/'))
                        <video class="mb-3 h-44 w-full rounded bg-black object-contain" controls preload="metadata">
                            <source src="{{ $asset->url }}">
                        </video>
                    @else
                        <a class="mb-3 flex h-44 items-center justify-center rounded bg-gray-100 text-lg font-semibold text-green-800 underline"
                            href="{{ $asset->url }}" target="_blank" rel="noopener">Open PDF</a>
                    @endif

                    <h3 class="font-semibold">{{ $asset->title }}</h3>
                    <p class="break-all text-sm text-gray-500">{{ $asset->original_name }}</p>
                    <label class="mt-3 block text-sm font-medium" for="media-path-{{ $asset->id }}">Use this path in a page section</label>
                    <input id="media-path-{{ $asset->id }}" class="input input-bordered mt-1 w-full text-sm"
                        value="{{ '/storage/' . $asset->file_path }}" readonly onclick="this.select()">
                    <details class="mt-4">
                        <summary class="cursor-pointer font-medium text-green-800">Edit details or replace file</summary>
                        <form class="mt-3 space-y-3" method="POST" action="{{ route('admin.cms.media.update', $asset) }}"
                            enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div>
                                <label class="mb-1 block text-sm font-medium" for="media-title-{{ $asset->id }}">Title</label>
                                <input class="input input-bordered w-full" id="media-title-{{ $asset->id }}" name="title"
                                    maxlength="180" value="{{ $asset->title }}" required>
                            </div>
                            <div>
                                <label class="mb-1 block text-sm font-medium" for="media-alt-{{ $asset->id }}">Alt text</label>
                                <input class="input input-bordered w-full" id="media-alt-{{ $asset->id }}" name="alt_text"
                                    maxlength="255" value="{{ $asset->alt_text }}">
                            </div>
                            <div>
                                <label class="mb-1 block text-sm font-medium" for="media-file-{{ $asset->id }}">Replacement file (optional)</label>
                                <input class="file-input file-input-bordered w-full" id="media-file-{{ $asset->id }}" name="file"
                                    type="file" accept=".jpg,.jpeg,.png,.gif,.webp,.mp4,.webm,.pdf">
                            </div>
                            <button class="btn btn-sm btn-primary" type="submit">Save changes</button>
                        </form>
                    </details>
                    <form class="mt-3 text-right" method="POST" action="{{ route('admin.cms.media.destroy', $asset) }}"
                        onsubmit="return confirm('Delete this media file?')">
                        @csrf
                        @method('DELETE')
                        <button class="text-red-700 underline" type="submit">Delete</button>
                    </form>
                </article>
            @empty
                <p class="col-span-full rounded border bg-white p-6 text-center text-gray-500">No CMS media uploaded yet.</p>
            @endforelse
        </div>

        <div>{{ $assets->links() }}</div>
    </div>
</x-app-layout>
