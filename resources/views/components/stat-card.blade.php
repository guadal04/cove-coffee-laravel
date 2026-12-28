@props(['label', 'value', 'change', 'direction' => 'neutral', 'icon'])

<article {{ $attributes->merge(['class' => 'rounded-2xl border border-coffee-100 bg-white p-5 shadow-[0_8px_24px_rgba(61,41,33,0.04)]']) }}>
    <div class="flex items-start justify-between gap-4">
        <div class="grid size-11 place-items-center rounded-xl bg-coffee-50 text-coffee-800">
            @switch($icon)
                @case('sales')
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                    @break
                @case('orders')
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M6 3h12v18H6z"/><path d="M9 8h6M9 12h6M9 16h4"/></svg>
                    @break
                @case('pending')
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                    @break
                @case('completed')
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="9"/><path d="m8 12 2.5 2.5L16 9"/></svg>
                    @break
                @case('customers')
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/></svg>
                    @break
                @default
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="m4 7 8-4 8 4-8 4-8-4Z"/><path d="m4 7 8 4 8-4v10l-8 4-8-4V7Z"/></svg>
            @endswitch
        </div>
        <span class="{{ $direction === 'up' ? 'bg-emerald-50 text-emerald-700' : 'bg-stone-100 text-stone-500' }} rounded-full px-2 py-1 text-[11px] font-semibold">
            {{ $change }}
        </span>
    </div>
    <div class="mt-5">
        <p class="text-2xl font-semibold tracking-tight text-coffee-950">{{ $value }}</p>
        <p class="mt-1 text-sm text-stone-500">{{ $label }}</p>
    </div>
</article>
