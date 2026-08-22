@if(!empty($items))
    <nav aria-label="Breadcrumb" class="mb-6">
        <ol class="flex flex-wrap items-center gap-2 text-sm text-slate-500">
            @foreach($items as $item)
                @php
                    $isLast = $loop->last;
                @endphp

                <li class="flex items-center gap-2">
                    @if($isLast)
                        <span class="font-semibold text-slate-700">{{ $item['label'] }}</span>
                    @else
                        <a href="{{ $item['route'] ?? '#' }}" class="inline-flex items-center gap-2 font-medium text-slate-500 transition hover:text-slate-700">
                            @if(!empty($item['icon']))
                                <i class="{{ $item['icon'] }} text-xs"></i>
                            @endif
                            <span>{{ $item['label'] }}</span>
                        </a>
                    @endif

                    @if(!$isLast)
                        <i class="fas fa-chevron-right text-[10px] text-slate-400"></i>
                    @endif
                </li>
            @endforeach
        </ol>
    </nav>
@endif
