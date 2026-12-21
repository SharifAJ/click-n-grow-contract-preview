<x-app-layout>
    <x-header-title :title="__('Contract Farming Crops')" />

    <div class="mt-5">
        <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
            <div class="flex gap-2">
                @if ($showArchived)
                    <a href="{{ route('contract_farming.crops.index') }}"
                       class="rounded-md border border-green-700 px-4 py-2 font-medium text-green-700">
                        Active crops
                    </a>
                @else
                    <a href="{{ route('contract_farming.crops.index', ['archived' => 1]) }}"
                       class="rounded-md border border-gray-300 px-4 py-2 font-medium text-gray-700">
                        Archived crops
                    </a>
                @endif
            </div>
            <a href="{{ route('contract_farming.crops.create') }}"
               class="rounded-md bg-green-700 px-4 py-2 font-medium text-white shadow-sm transition-colors hover:bg-green-600">
                Add New Crop
            </a>
        </div>

        @if (session('success'))
            <div class="mb-4 rounded border border-green-400 bg-green-100 px-4 py-3 text-green-700" role="status">
                {{ session('success') }}
            </div>
        @endif

        <div class="rounded-sm border bg-white shadow-default">
            <div class="w-full overflow-x-auto p-7">
                @unless ($showArchived)
                    <p id="crop-order-feedback" class="mb-3 text-sm text-gray-600" role="status">
                        Drag crops by the grip icon to change their public display order.
                    </p>
                @endunless

                <table class="table w-full">
                    <thead class="text-primary-content">
                        <tr>
                            <th>Order</th>
                            <th>Icon</th>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Details</th>
                            <th>Sowing Months</th>
                            <th>English PDF</th>
                            <th>Hindi PDF</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="crop-list" data-reorder-url="{{ route('contract_farming.crops.reorder') }}">
                        @forelse ($crops as $crop)
                            <tr data-crop-id="{{ $crop->id }}" @unless ($showArchived) draggable="true" @endunless>
                                <td>
                                    @unless ($showArchived)
                                        <button type="button"
                                                class="crop-drag-handle cursor-grab px-2 py-1 text-gray-500 active:cursor-grabbing"
                                                aria-label="Drag to reorder {{ $crop->name }}"
                                                title="Drag to reorder">
                                            <i class="fa-solid fa-grip-vertical" aria-hidden="true"></i>
                                        </button>
                                    @else
                                        {{ $loop->iteration }}
                                    @endunless
                                </td>
                                <td class="text-2xl">{{ $crop->icon }}</td>
                                <td>{{ $crop->name }}</td>
                                <td>{{ Str::limit($crop->description, 50) }}</td>
                                <td>{{ Str::limit($crop->details, 50) }}</td>
                                <td>
                                    {{ is_array($crop->sowing_months) && $crop->sowing_months
                                        ? implode(', ', $crop->sowing_months)
                                        : 'N/A' }}
                                </td>
                                <td>
                                    @if ($crop->pdf_en)
                                        <a href="{{ asset('storage/' . $crop->pdf_en) }}" target="_blank" rel="noopener" class="text-blue-500 underline">View</a>
                                    @else
                                        N/A
                                    @endif
                                </td>
                                <td>
                                    @if ($crop->pdf_hi)
                                        <a href="{{ asset('storage/' . $crop->pdf_hi) }}" target="_blank" rel="noopener" class="text-blue-500 underline">View</a>
                                    @else
                                        N/A
                                    @endif
                                </td>
                                <td>
                                    <span class="rounded-full px-2 py-1 text-xs {{ $crop->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-700' }}">
                                        {{ $crop->is_active ? 'Active' : 'Archived' }}
                                    </span>
                                </td>
                                <td class="whitespace-nowrap">
                                    <a href="{{ route('contract_farming.crops.show', $crop->id) }}" class="px-2 text-blue-500 underline" aria-label="View {{ $crop->name }}">
                                        <i class="fas fa-eye" aria-hidden="true"></i>
                                    </a>
                                    <a href="{{ route('contract_farming.crops.edit', $crop->id) }}" class="px-2 text-green-500 underline" aria-label="Edit {{ $crop->name }}">
                                        <i class="fas fa-edit" aria-hidden="true"></i>
                                    </a>
                                    @if ($crop->is_active)
                                        <form action="{{ route('contract_farming.crops.destroy', $crop->id) }}" method="POST" class="inline" onsubmit="return confirm('Archive this crop?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-2 text-red-600 underline">Archive</button>
                                        </form>
                                    @else
                                        <form action="{{ route('contract_farming.crops.restore', $crop->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="px-2 text-green-700 underline">Restore</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="py-6 text-center text-gray-500">
                                    {{ $showArchived ? 'No archived crops.' : 'No active crops yet. Add a crop to get started.' }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @unless ($showArchived)
        <script>
            (() => {
                const list = document.getElementById('crop-list');
                const feedback = document.getElementById('crop-order-feedback');
                const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
                let draggedRow = null;

                const cropIds = () => Array.from(list.querySelectorAll('tr[data-crop-id]'))
                    .map((row) => row.dataset.cropId);

                const saveOrder = async () => {
                    feedback.textContent = 'Saving crop order...';

                    try {
                        const response = await fetch(list.dataset.reorderUrl, {
                            method: 'PATCH',
                            headers: {
                                'Accept': 'application/json',
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': csrfToken
                            },
                            body: JSON.stringify({ crop_ids: cropIds() })
                        });

                        if (!response.ok) {
                            const result = await response.json();
                            throw new Error(result.message || 'Could not save crop order.');
                        }

                        feedback.textContent = 'Crop order saved.';
                    } catch (error) {
                        feedback.textContent = error instanceof Error ? error.message : 'Could not save crop order.';
                        window.alert(feedback.textContent);
                        window.location.reload();
                    }
                };

                list.addEventListener('dragstart', (event) => {
                    const row = event.target.closest('tr[data-crop-id]');
                    if (!row) return;

                    draggedRow = row;
                    event.dataTransfer.effectAllowed = 'move';
                    event.dataTransfer.setData('text/plain', row.dataset.cropId);
                    row.classList.add('opacity-50');
                });

                list.addEventListener('dragover', (event) => {
                    if (!draggedRow) return;

                    const targetRow = event.target.closest('tr[data-crop-id]');
                    if (!targetRow || targetRow === draggedRow) return;

                    event.preventDefault();
                    const insertBefore = event.clientY < targetRow.getBoundingClientRect().top + targetRow.offsetHeight / 2;
                    list.insertBefore(draggedRow, insertBefore ? targetRow : targetRow.nextSibling);
                });

                list.addEventListener('drop', async (event) => {
                    if (!draggedRow) return;

                    event.preventDefault();
                    draggedRow.classList.remove('opacity-50');
                    draggedRow = null;
                    await saveOrder();
                });

                list.addEventListener('dragend', () => {
                    if (draggedRow) draggedRow.classList.remove('opacity-50');
                    draggedRow = null;
                });

                list.addEventListener('keydown', async (event) => {
                    if (!['ArrowUp', 'ArrowDown'].includes(event.key)) return;

                    const row = event.target.closest('tr[data-crop-id]');
                    if (!row) return;

                    const sibling = event.key === 'ArrowUp' ? row.previousElementSibling : row.nextElementSibling;
                    if (!sibling || !sibling.matches('tr[data-crop-id]')) return;

                    event.preventDefault();
                    if (event.key === 'ArrowUp') {
                        list.insertBefore(row, sibling);
                    } else {
                        list.insertBefore(sibling, row);
                    }
                    await saveOrder();
                });
            })();
        </script>
    @endunless
</x-app-layout>
