@props(['items', 'variant' => 'header'])

@foreach ($items as $item)
    @php($children = $item->children->where('is_visible', true))
    @if ($variant === 'footer')
        <li>
            <a href="{{ $item->url }}" target="{{ $item->target }}" @if ($item->target === '_blank') rel="noopener noreferrer" @endif>
                {{ $item->title }}
            </a>
            @if ($children->isNotEmpty())
                <ul class="mt-1 space-y-1 border-l border-green-800/20 pl-3">
                    @foreach ($children as $child)
                        <li><a href="{{ $child->url }}" target="{{ $child->target }}" @if ($child->target === '_blank') rel="noopener noreferrer" @endif>{{ $child->title }}</a></li>
                    @endforeach
                </ul>
            @endif
        </li>
    @elseif ($variant === 'footer-inline')
        @if (!$loop->first)<span aria-hidden="true">|</span>@endif
        <a href="{{ $item->url }}" target="{{ $item->target }}" @if ($item->target === '_blank') rel="noopener noreferrer" @endif>
            {{ $item->title }}
        </a>
    @elseif ($variant === 'mobile')
        <li>
            @if ($children->isNotEmpty())
                <details>
                    <summary><b>{{ $item->title }}</b></summary>
                    <ul>
                        @foreach ($children as $child)
                            <li><a href="{{ $child->url }}" target="{{ $child->target }}" @if ($child->target === '_blank') rel="noopener noreferrer" @endif>{{ $child->title }}</a></li>
                        @endforeach
                    </ul>
                </details>
            @else
                <a href="{{ $item->url }}" target="{{ $item->target }}" @if ($item->target === '_blank') rel="noopener noreferrer" @endif><b>{{ $item->title }}</b></a>
            @endif
        </li>
    @else
        <li @if ($children->isNotEmpty()) class="group dropdown dropdown-hover" @endif>
            <a href="{{ $item->url }}" target="{{ $item->target }}" @if ($item->target === '_blank') rel="noopener noreferrer" @endif>
                {{ $item->title }}
                @if ($children->isNotEmpty())<i class="fas fa-chevron-down ml-1" aria-hidden="true"></i>@endif
            </a>
            @if ($children->isNotEmpty())
                <ul class="menu dropdown-content z-50 w-max rounded-[2px] bg-base-100 shadow-md">
                    @foreach ($children as $child)
                        <li><a href="{{ $child->url }}" target="{{ $child->target }}" @if ($child->target === '_blank') rel="noopener noreferrer" @endif>{{ $child->title }}</a></li>
                    @endforeach
                </ul>
            @endif
        </li>
    @endif
@endforeach
