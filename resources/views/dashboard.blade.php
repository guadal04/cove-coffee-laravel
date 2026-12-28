@extends('layouts.admin')

@section('title', 'Dashboard Overview')
@section('heading', 'Dashboard Overview')

@section('content')
    <div x-data="{ range: 'Weekly', search: '', status: 'All', selectedOrder: null }">
    <div class="mb-5 flex items-center justify-between"><p class="text-sm text-stone-500">A little overview of how things are brewing today.</p><span class="rounded-full border border-coffee-100 bg-white px-3 py-1.5 text-xs font-medium text-stone-500">☕ Sample dashboard</span></div>
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">
        @foreach($overview as $item)
            <x-stat-card
                :label="$item['label']"
                :value="$item['value']"
                :change="$item['change']"
                :direction="$item['direction']"
                :icon="$item['icon']"
            />
        @endforeach
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-[minmax(0,1.65fr)_minmax(260px,.65fr)]">
        <section class="rounded-2xl border border-coffee-100 bg-white p-5 shadow-[0_8px_24px_rgba(61,41,33,0.04)] sm:p-6">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-sm font-semibold text-coffee-950">Sales Overview</p>
                <p class="mt-1 text-xs text-stone-400" x-text="range + ' sales · sample data'">Weekly sales · sample data</p>
                </div>
                <select x-model="range" class="rounded-lg border border-coffee-100 bg-white px-3 py-2 text-xs font-semibold text-stone-600"><option>Daily</option><option>Weekly</option><option>Monthly</option></select>
            </div>

            <div class="mt-6">
                <div class="mb-4 flex items-end justify-between">
                    <p class="text-2xl font-semibold text-coffee-950">$24,680</p>
                    <p class="text-xs font-semibold text-emerald-700">+16.7%</p>
                </div>
                <div class="relative h-52">
                    <div class="absolute inset-0 flex flex-col justify-between" aria-hidden="true">
                        @foreach([0, 1, 2, 3, 4] as $line)
                            <div class="border-t border-dashed border-coffee-100"></div>
                        @endforeach
                    </div>
                    <svg class="absolute inset-0 h-full w-full overflow-visible" viewBox="0 0 700 208" preserveAspectRatio="none" role="img" aria-label="Sample seven-day sales chart">
                        <defs>
                            <linearGradient id="salesFill" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0%" stop-color="#806754" stop-opacity=".18"/>
                                <stop offset="100%" stop-color="#806754" stop-opacity="0"/>
                            </linearGradient>
                        </defs>
                        <path :d="(range === 'Daily' ? 'M0 170 C58 138 70 154 116 142 C170 130 182 112 232 120 C278 128 292 88 348 96 C405 104 418 68 466 78 C520 88 546 42 594 52 C642 62 662 34 700 28' : (range === 'Monthly' ? 'M0 155 C58 148 70 116 116 124 C170 132 182 92 232 102 C278 112 292 48 348 62 C405 76 418 84 466 70 C520 56 546 28 594 38 C642 48 662 16 700 18' : 'M0 150 C58 135 70 105 116 112 C170 120 182 68 232 82 C278 94 292 42 348 54 C405 66 418 30 466 44 C520 58 546 18 594 28 C642 38 662 54 700 20')) + ' L700 208 L0 208 Z'" fill="url(#salesFill)"/>
                        <path :d="range === 'Daily' ? 'M0 170 C58 138 70 154 116 142 C170 130 182 112 232 120 C278 128 292 88 348 96 C405 104 418 68 466 78 C520 88 546 42 594 52 C642 62 662 34 700 28' : (range === 'Monthly' ? 'M0 155 C58 148 70 116 116 124 C170 132 182 92 232 102 C278 112 292 48 348 62 C405 76 418 84 466 70 C520 56 546 28 594 38 C642 48 662 16 700 18' : 'M0 150 C58 135 70 105 116 112 C170 120 182 68 232 82 C278 94 292 42 348 54 C405 66 418 30 466 44 C520 58 546 18 594 28 C642 38 662 54 700 20')" fill="none" stroke="#665044" stroke-width="3" vector-effect="non-scaling-stroke"/>
                        @foreach([[0,150],[116,112],[232,82],[348,54],[466,44],[594,28],[700,20]] as $point)
                            <circle cx="{{ $point[0] }}" cy="{{ $point[1] }}" r="4" fill="#fff" stroke="#665044" stroke-width="3" vector-effect="non-scaling-stroke"/>
                        @endforeach
                    </svg>
                </div>
                <div class="mt-2 grid grid-cols-7 text-center text-[11px] text-stone-400">
                    @foreach(['Fri','Sat','Sun','Mon','Tue','Wed','Thu'] as $day)
                        <span>{{ $day }}</span>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="rounded-2xl border border-coffee-100 bg-white p-5 shadow-[0_8px_24px_rgba(61,41,33,0.04)] sm:p-6">
            <div>
                <p class="text-sm font-semibold text-coffee-950">Sales Summary</p>
                <p class="mt-1 text-xs text-stone-400">Sample data</p>
            </div>
            <div class="mt-5 divide-y divide-coffee-100">
                @foreach($salesSummary as $summary)
                    <div class="flex items-center justify-between gap-4 py-5 first:pt-2">
                        <div>
                            <p class="text-xs text-stone-400">{{ $summary['label'] }}</p>
                            <p class="mt-1 text-lg font-semibold text-coffee-950">{{ $summary['value'] }}</p>
                        </div>
                        <span class="rounded-full bg-emerald-50 px-2 py-1 text-[11px] font-semibold text-emerald-700">{{ $summary['change'] }}</span>
                    </div>
                @endforeach
            </div>
            <a href="{{ route('admin.section', ['section' => 'reports']) }}" class="mt-2 block w-full rounded-xl border border-coffee-100 py-2.5 text-center text-sm font-semibold text-coffee-800 hover:bg-coffee-50">View Sales Report</a>
        </section>
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-[minmax(0,1.7fr)_minmax(280px,.62fr)]">
        <section class="overflow-hidden rounded-2xl border border-coffee-100 bg-white shadow-[0_8px_24px_rgba(61,41,33,0.04)]">
            <div class="flex items-center justify-between px-5 py-5 sm:px-6">
                <div>
                    <p class="text-sm font-semibold text-coffee-950">Recent Orders</p>
                    <p class="mt-1 text-xs text-stone-400">Latest sample transactions</p>
                </div>
                <div class="flex gap-2"><input x-model="search" type="search" placeholder="Search orders" class="w-28 rounded-lg border border-coffee-100 px-2 py-2 text-xs"><select x-model="status" class="rounded-lg border border-coffee-100 px-2 py-2 text-xs"><option value="All">All</option><option>Completed</option><option>Preparing</option><option>Pending</option><option>Cancelled</option></select><a href="{{ route('admin.section', ['section' => 'orders']) }}" class="self-center text-xs font-semibold text-coffee-700 hover:text-coffee-950">View all</a></div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[760px] text-left">
                    <thead class="border-y border-coffee-100 bg-coffee-50/60 text-[11px] uppercase tracking-wider text-stone-400">
                        <tr>
                            <th class="px-6 py-3 font-semibold">Order ID</th>
                            <th class="px-4 py-3 font-semibold">Customer</th>
                            <th class="px-4 py-3 font-semibold">Products</th>
                            <th class="px-4 py-3 font-semibold">Order Date</th>
                            <th class="px-4 py-3 font-semibold">Amount</th>
                            <th class="px-6 py-3 font-semibold">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-coffee-100">
                        @foreach($recentOrders as $order)
                            <tr x-show="'{{ strtolower($order['id'].' '.$order['customer'].' '.$order['products'].' '.$order['status']) }}'.includes(search.toLowerCase()) && (status === 'All' || status === '{{ $order['status'] }}')" class="text-sm text-stone-600 hover:bg-coffee-50/40">
                                <td class="px-6 py-4 font-semibold text-coffee-900">{{ $order['id'] }}</td>
                                <td class="px-4 py-4">
                                    <div class="flex items-center gap-2.5">
                                        <span class="grid size-8 place-items-center rounded-full bg-coffee-100 text-[10px] font-bold text-coffee-800">{{ $order['initials'] }}</span>
                                        <span class="whitespace-nowrap font-medium text-stone-700">{{ $order['customer'] }}</span>
                                    </div>
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap">{{ $order['products'] }}</td>
                                <td class="px-4 py-4 whitespace-nowrap">{{ $order['date'] }}</td>
                                <td class="px-4 py-4 font-semibold text-stone-800">{{ $order['amount'] }}</td>
                                <td class="px-4 py-4">
                                    <span class="{{ $order['payment'] === 'Paid' ? 'bg-emerald-50 text-emerald-700' : ($order['payment'] === 'Pending' ? 'bg-amber-50 text-amber-700' : 'bg-red-50 text-red-700') }} rounded-full px-2.5 py-1 text-[11px] font-semibold">{{ $order['payment'] }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-2"><span class="{{ $order['status'] === 'Completed' ? 'bg-emerald-50 text-emerald-700' : ($order['status'] === 'Cancelled' ? 'bg-red-50 text-red-700' : 'bg-amber-50 text-amber-700') }} rounded-full px-2.5 py-1 text-[11px] font-semibold whitespace-nowrap">{{ $order['status'] }}</span><button @click="selectedOrder = {id: '{{ $order['id'] }}', customer: '{{ $order['customer'] }}', products: '{{ $order['products'] }}', amount: '{{ $order['amount'] }}', payment: '{{ $order['payment'] }}', status: '{{ $order['status'] }}'}" class="rounded px-2 text-lg text-stone-400 hover:bg-coffee-100" aria-label="View order details">⋯</button></div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        <section class="rounded-2xl border border-coffee-100 bg-white p-5 shadow-[0_8px_24px_rgba(61,41,33,0.04)] sm:p-6">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm font-semibold text-coffee-950">Popular Products</p>
                    <p class="mt-1 text-xs text-stone-400">Sample ranking</p>
                </div>
                <a href="{{ route('admin.section', ['section' => 'products']) }}" class="text-xs font-semibold text-coffee-700">View all</a>
            </div>
            <div class="mt-5 space-y-4">
                @foreach($popularProducts as $product)
                    <div class="flex items-center gap-3">
                        <div class="{{ $product['tone'] === 'cream' ? 'bg-[#eee1cf]' : ($product['tone'] === 'caramel' ? 'bg-[#d7ad82]' : ($product['tone'] === 'blue' ? 'bg-[#d4dee1]' : 'bg-[#a98b72]')) }} grid size-12 shrink-0 place-items-center rounded-xl">
                            <svg class="size-7 text-coffee-900/70" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                <path d="M5 8h12v5a6 6 0 0 1-6 6H11a6 6 0 0 1-6-6V8Z"/><path d="M17 10h2a3 3 0 0 1 0 6h-2"/><path d="M8 5c0-1 1-1.5 1-2M13 5c0-1 1-1.5 1-2"/>
                            </svg>
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-semibold text-coffee-950">{{ $product['name'] }}</p>
                            <p class="mt-0.5 text-xs text-stone-400">{{ $product['category'] }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-semibold text-coffee-950">{{ $product['price'] }}</p>
                            <p class="mt-0.5 text-xs text-stone-400">{{ $product['orders'] }} orders</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    </div>
    <div x-show="selectedOrder" x-cloak x-transition.opacity class="fixed inset-0 z-[60] grid place-items-center bg-coffee-950/45 p-4" @click.self="selectedOrder = null" @keydown.escape.window="selectedOrder = null"><section class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl"><div class="flex items-start justify-between"><div><p class="text-xs font-semibold uppercase tracking-wider text-coffee-700">Order details</p><h2 class="mt-1 text-xl font-semibold text-coffee-950" x-text="selectedOrder?.id"></h2></div><button @click="selectedOrder = null" class="px-2 text-xl text-stone-400">×</button></div><dl class="mt-6 space-y-4 text-sm"><template x-for="[label, value] in [['Customer', selectedOrder?.customer], ['Items', selectedOrder?.products], ['Total', selectedOrder?.amount], ['Payment', selectedOrder?.payment], ['Status', selectedOrder?.status]]"><div class="flex justify-between gap-4"><dt class="text-stone-400" x-text="label"></dt><dd class="text-right font-medium" x-text="value"></dd></div></template></dl><button @click="selectedOrder = null" class="mt-6 w-full rounded-xl bg-coffee-900 py-3 text-sm font-semibold text-white">Done</button></section></div>
@endsection
