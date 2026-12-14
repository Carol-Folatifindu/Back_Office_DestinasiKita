@extends('layout')

@section('title', 'Data Customer')

@section('content')
@if (session('success'))
    <div class="mb-4 rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-700">
        {{ session('success') }}
    </div>
@endif

<div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
    {{-- Toolbar Atas --}}
    <div class="p-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <form method="GET" action="{{ route('customers.index') }}" class="flex flex-wrap items-center gap-3 flex-1">
            <div class="relative w-full sm:w-72">
                <span class="absolute inset-y-0 left-3.5 flex items-center text-slate-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35M17 10a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z" />
                    </svg>
                </span>
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari nama, email, paket..."
                    class="w-full pl-10 pr-4 py-2.5 text-sm rounded-xl border border-slate-200 text-slate-700 placeholder-slate-400 focus:outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/15"
                >
            </div>

            <select
                name="status"
                onchange="this.form.submit()"
                class="py-2.5 px-4 text-sm rounded-xl border border-slate-200 bg-white text-slate-700 focus:outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/15"
            >
                <option value="Semua Status" {{ request('status', 'Semua Status') === 'Semua Status' ? 'selected' : '' }}>
                    Semua Status
                </option>
                @foreach (['Lunas', 'DP', 'Menunggu Pembayaran', 'Batal'] as $statusOption)
                    <option value="{{ $statusOption }}" {{ request('status') === $statusOption ? 'selected' : '' }}>
                        {{ $statusOption }}
                    </option>
                @endforeach
            </select>

            <button type="submit" class="sr-only">Cari</button>
        </form>

        <a href="{{ route('customers.create') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold px-5 py-3 transition shadow-sm shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            <span>Tambah Customer</span>
        </a>
    </div>

    {{-- Tabel Data --}}
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-y border-slate-100 bg-slate-50/50 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                    <th class="py-4 px-6">Nama Customer</th>
                    <th class="py-4 px-6">No. Telepon</th>
                    <th class="py-4 px-6">Email</th>
                    <th class="py-4 px-6">Gender</th>
                    <th class="py-4 px-6">Paket Dipesan</th>
                    <th class="py-4 px-6">Status</th>
                    <th class="py-4 px-6 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                @forelse ($customers as $customer)
                    @php
                        $badgeClass = match($customer->status) {
                            'Lunas' => 'bg-emerald-50 text-emerald-600 border-emerald-200',
                            'DP' => 'bg-sky-50 text-sky-600 border-sky-200',
                            'Menunggu Pembayaran' => 'bg-amber-50 text-amber-600 border-amber-200',
                            default => 'bg-rose-50 text-rose-600 border-rose-200',
                        };
                    @endphp
                    <tr class="hover:bg-slate-50/70 transition">
                        <td class="py-5 px-6 font-semibold text-slate-800 max-w-[140px]">{{ $customer->name }}</td>
                        <td class="py-5 px-6 text-slate-600 max-w-[130px]">{{ $customer->phone }}</td>
                        <td class="py-5 px-6 text-slate-600">{{ $customer->email }}</td>
                        <td class="py-5 px-6 text-slate-600 whitespace-nowrap">{{ $customer->gender }}</td>
                        <td class="py-5 px-6 font-medium text-emerald-600 max-w-[180px]">{{ $customer->package_name }}</td>
                        <td class="py-5 px-6">
                            <span class="inline-flex items-center px-3.5 py-1 rounded-full text-xs font-semibold border {{ $badgeClass }}">
                                {{ $customer->status }}
                            </span>
                        </td>
                        <td class="py-5 px-6 text-right whitespace-nowrap">
                            <div class="inline-flex items-center justify-end gap-3 text-slate-400">
                                <a href="{{ route('customers.edit', $customer) }}" title="Edit" class="hover:text-emerald-600 transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L6.832 19.82a4.5 4.5 0 0 1-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 0 1 1.13-1.897L16.863 4.487Z" />
                                    </svg>
                                </a>

                                <form action="{{ route('customers.destroy', $customer) }}" method="POST" class="inline-flex items-center" onsubmit="return confirm('Yakin ingin menghapus data customer ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" title="Hapus" class="hover:text-rose-600 transition cursor-pointer">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="py-10 px-6 text-center text-slate-400">
                            Belum ada data customer yang cocok.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($customers->hasPages())
        <div class="px-6 py-4 border-t border-slate-100">
            {{ $customers->links() }}
        </div>
    @endif
</div>
@endsection