@extends('layout')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard')
@section('page_subtitle', 'Ringkasan operasional & performa Destinasi Kita')

@section('content')
    <!-- KPI Cards Row -->
    <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
        <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-xs">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Customer</p>
                    <p class="mt-2 text-2xl font-bold text-slate-900">{{ number_format($stats['total_customer'], 0, ',', '.') }}</p>
                </div>
                <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </div>
            </div>
            <p class="mt-4 text-xs text-slate-500">
                <span class="font-semibold text-emerald-600">↗ {{ $stats['customer_growth'] }}</span> dari bulan lalu
            </p>
        </div>

        <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-xs">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Paket Destinasi Aktif</p>
                    <p class="mt-2 text-2xl font-bold text-slate-900">{{ $stats['active_packages'] }} Paket</p>
                </div>
                <div class="w-10 h-10 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" />
                    </svg>
                </div>
            </div>
            <p class="mt-4 text-xs text-slate-500">
                <span class="font-semibold text-sky-600">{{ $stats['featured_destinations'] }} Destinasi Unggulan</span> musim liburan
            </p>
        </div>

        <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-xs">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Booking Bulan Ini</p>
                    <p class="mt-2 text-2xl font-bold text-slate-900">{{ $stats['monthly_bookings'] }} Trip</p>
                </div>
                <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
            </div>
            <p class="mt-4 text-xs text-slate-500">
                <span class="font-semibold text-emerald-600">↗ {{ $stats['booking_growth'] }}</span> target tercapai {{ $stats['target_achieved'] }}
            </p>
        </div>

        <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-xs">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Pendapatan Bulan Ini</p>
                    <p class="mt-2 text-2xl font-bold text-slate-900">Rp {{ number_format($stats['monthly_revenue'], 0, ',', '.') }}</p>
                </div>
                <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                    </svg>
                </div>
            </div>
            <p class="mt-4 text-xs text-slate-500">
                <span class="font-semibold text-emerald-600">↗ {{ $stats['revenue_growth'] }}</span> pertumbuhan bersih
            </p>
        </div>
    </section>

    <!-- Middle Section: Chart & Operational Readiness -->
    <section class="grid grid-cols-1 lg:grid-cols-12 gap-5 mb-6">
        <div class="lg:col-span-8 bg-white border border-slate-200/80 rounded-2xl p-5 shadow-xs">
            <div class="flex items-start justify-between gap-3 mb-4">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Tren Pemesanan Paket Wisata (2026)</h2>
                    <p class="text-xs text-slate-500">Jumlah keberangkatan grup &amp; privat per bulan</p>
                </div>
                <span class="px-3 py-1 text-xs font-semibold text-emerald-700 bg-emerald-50 rounded-full">
                    Semester 2
                </span>
            </div>

            <div class="h-64">
                <canvas id="bookingTrendChart"></canvas>
            </div>
        </div>

        <div class="lg:col-span-4 bg-white border border-slate-200/80 rounded-2xl p-5 shadow-xs flex flex-col justify-between">
            <div>
                <h2 class="text-base font-bold text-slate-900">Kesiapan Operasional</h2>
                <p class="text-xs text-slate-500 mb-5">Status mitra aktif hari ini</p>

                <div class="space-y-5">
                    @foreach ($operationalReadiness as $item)
                        <div>
                            <div class="flex items-center justify-between text-sm mb-2">
                                <span class="font-medium text-slate-700">{{ $item['label'] }}</span>
                                <span class="font-semibold {{ $item['text_color'] }}">{{ $item['value_text'] }}</span>
                            </div>
                            <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden">
                                <div class="h-full {{ $item['color'] }} rounded-full" style="width: {{ $item['percentage'] }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <a href="#" class="mt-6 block w-full text-center py-2.5 px-4 text-xs font-semibold text-slate-700 bg-slate-50 hover:bg-slate-100 border border-slate-200 rounded-xl transition">
                Kelola Semua Paket Wisata →
            </a>
        </div>
    </section>

    <!-- Bottom Section: Pemesanan Customer Terbaru -->
    <section class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-xs">
    <div class="flex items-center justify-between mb-4">
        <div>
            <h2 class="text-base font-bold text-slate-900">Pemesanan Customer Terbaru</h2>
            <p class="text-xs text-slate-500">Daftar transaksi masuk yang perlu dipantau</p>
        </div>
        <a href="{{ route('customers.index') }}" class="text-xs font-semibold text-emerald-600 hover:text-emerald-700">
            Lihat Semua
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-slate-100 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                    <th class="py-3 pr-4">Nama Customer</th>
                    <th class="py-3 px-4">No Telpon</th>
                    <th class="py-3 px-4">Email</th>
                    <th class="py-3 px-4">Gender</th>
                    <th class="py-3 px-4">Paket Destinasi</th>
                    <th class="py-3 pl-4">Status Pembayaran</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                @forelse ($bookings as $booking)
                    <tr class="hover:bg-slate-50/70 transition">
                        <td class="py-3.5 pr-4 font-semibold text-slate-800">{{ $booking['customer_name'] }}</td>
                        <td class="py-3.5 px-4 text-slate-500">{{ $booking['no_telpon'] }}</td>
                        <td class="py-3.5 px-4 text-slate-500">{{ $booking['email'] }}</td>
                        <td class="py-3.5 px-4 text-slate-600">{{ $booking['gender'] }}</td>
                        <td class="py-3.5 px-4 text-slate-600">{{ $booking['package_name'] }}</td>
                        <td class="py-3.5 pl-4">
                            @if ($booking['payment_status'] === 'Lunas')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700">
                                    Lunas
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-50 text-amber-700">
                                    DP 50%
                                </span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-6 text-center text-sm text-slate-500">
                            Data pemesanan tidak ditemukan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection

@push('scripts')
    <div id="chart-palette" class="hidden">
    <span class="bg-emerald-600"></span>
    <span class="bg-emerald-200"></span>
    <span class="bg-slate-800"></span>
    <span class="text-slate-500"></span>
    <span class="border-slate-100"></span>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const getBgColor = (className) => {
        const el = document.querySelector(`#chart-palette .${className}`);
        return el ? getComputedStyle(el).backgroundColor : '';
    };

    const getTextColor = (className) => {
        const el = document.querySelector(`#chart-palette .${className}`);
        return el ? getComputedStyle(el).color : '';
    };

    const getBorderColor = (className) => {
        const el = document.querySelector(`#chart-palette .${className}`);
        return el ? getComputedStyle(el).borderColor : '';
    };

    const ctx = document.getElementById('bookingTrendChart').getContext('2d');
    const gradient = ctx.createLinearGradient(0, 0, 0, 240);
    gradient.addColorStop(0, getBgColor('bg-emerald-600'));
    gradient.addColorStop(1, getBgColor('bg-emerald-200'));

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: @json($trendLabels),
            datasets: [{
                label: 'Jumlah Keberangkatan',
                data: @json($trendValues),
                backgroundColor: gradient,
                borderRadius: {
                    topLeft: 10,
                    topRight: 10,
                    bottomLeft: 0,
                    bottomRight: 0
                },
                barPercentage: 0.22,
                categoryPercentage: 0.85
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: getBgColor('bg-slate-800'),
                    padding: 10,
                    cornerRadius: 8
                }
            },
            scales: {
                x: {
                    grid: { display: false },
                    border: { display: false },
                    ticks: {
                        color: getTextColor('text-slate-500'),
                        font: { size: 12 }
                    }
                },
                y: {
                    beginAtZero: true,
                    max: 85,
                    border: { display: false },
                    grid: {
                        color: getBorderColor('border-slate-100')
                    },
                    ticks: { display: false }
                }
            }
        }
    });
</script>
@endpush