@extends('layouts.admin')

@section('title', $data[0])
@section('heading', $data[0])

@section('content')
    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <div><p class="text-sm text-stone-500">{{ $data[1] }}</p><p class="mt-2 text-xs font-semibold uppercase tracking-widest text-coffee-700">Prototype · static sample data</p></div>
        <div class="flex items-center gap-2"><button class="rounded-xl border border-coffee-100 bg-white px-4 py-2.5 text-sm font-semibold text-coffee-800 hover:bg-coffee-50">Export</button><button class="rounded-xl bg-coffee-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-coffee-800">{{ $section === 'settings' ? 'Save changes' : '＋ Add new item' }}</button></div>
    </div>
    <div class="mb-5 grid gap-4 sm:grid-cols-3">
        @foreach(['Overview', $data[2], 'Updated just now'] as $index => $summary)
            <article class="rounded-2xl border border-coffee-100 bg-white p-5 shadow-sm"><p class="text-xs text-stone-400">{{ ['Workspace', 'At a glance', 'Activity'][$index] }}</p><p class="mt-2 text-xl font-semibold text-coffee-950">{{ $summary }}</p></article>
        @endforeach
    </div>
    <section class="overflow-hidden rounded-2xl border border-coffee-100 bg-white shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-coffee-100 p-5 sm:px-6"><div><h2 class="font-semibold text-coffee-950">{{ $data[0] }} overview</h2><p class="mt-1 text-xs text-stone-400">A frontend preview populated with illustrative content</p></div><div class="flex gap-2"><input type="search" placeholder="Search {{ strtolower($data[0]) }}…" class="w-48 rounded-xl border border-coffee-100 px-3 py-2 text-sm outline-none focus:border-coffee-500"><button class="rounded-xl border border-coffee-100 px-3 py-2 text-sm text-stone-600">All statuses⌄</button></div></div>
        @if($section === 'settings')
            <div class="grid gap-4 p-5 sm:grid-cols-2 sm:p-6">@foreach($data[3] as $setting)<button class="flex items-center justify-between rounded-xl border border-coffee-100 p-5 text-left hover:bg-coffee-50"><span><span class="block font-semibold text-coffee-900">{{ $setting }}</span><span class="mt-1 block text-sm text-stone-400">Configure your shop {{ strtolower($setting) }}</span></span><span class="text-coffee-700">→</span></button>@endforeach</div>
        @else
            <div class="overflow-x-auto"><table class="w-full min-w-[680px] text-left"><thead class="bg-coffee-50 text-[11px] uppercase tracking-wider text-stone-400"><tr>@foreach(array_slice($data[3], 0, 1) as $head)<th class="px-6 py-3">{{ $head }}</th>@endforeach @for($i = 1; $i < count($data[3]); $i++)<th class="px-4 py-3">{{ ['Details', 'Activity', 'Date', 'Value', 'Method', 'Status'][$i % 6] }}</th>@endfor<th class="px-6 py-3">Action</th></tr></thead><tbody class="divide-y divide-coffee-100">@for($row = 0; $row < 8; $row++)<tr class="text-sm text-stone-600 hover:bg-coffee-50/50">@foreach($data[3] as $cell)<td class="px-4 py-4 first:px-6 first:font-semibold first:text-coffee-900">{{ $cell }}</td>@endforeach<td class="px-6 py-4"><button class="font-semibold text-coffee-700 hover:text-coffee-950">View details</button></td></tr>@endfor</tbody></table></div>
            <div class="flex items-center justify-between border-t border-coffee-100 px-5 py-4 text-xs text-stone-400"><span>Showing 1–8 of {{ $data[2] }}</span><div class="flex gap-1"><button class="rounded-lg border border-coffee-100 px-3 py-2">Previous</button><button class="rounded-lg bg-coffee-900 px-3 py-2 text-white">1</button><button class="rounded-lg border border-coffee-100 px-3 py-2">2</button><button class="rounded-lg border border-coffee-100 px-3 py-2">Next</button></div></div>
        @endif
    </section>
@endsection
