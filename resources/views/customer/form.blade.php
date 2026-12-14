@php($customer = $customer ?? null)

<div class="space-y-4">
    <div>
        <label class="block text-sm font-medium mb-1">Nama Customer</label>
        <input type="text" name="name" value="{{ old('name', $customer?->name) }}" required
            class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:outline-none focus:border-emerald-600">
        @error('name') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
    </div>

     <div>
        <label class="block text-sm font-medium mb-1">No. Telepon</label>
        <input type="text" name="phone" value="{{ old('phone', $customer?->phone) }}" required
            class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:outline-none focus:border-emerald-600">
        @error('phone') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Email</label>
        <input type="email" name="email" value="{{ old('email', $customer?->email) }}" required
            class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:outline-none focus:border-emerald-600">
        @error('email') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Gender</label>
        <select name="gender" required class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-white focus:outline-none focus:border-emerald-600">
            <option value="" disabled {{ old('gender', $customer?->gender) ? '' : 'selected' }}>Pilih Gender</option>
            @foreach (['Laki-laki', 'Perempuan'] as $g)
                <option value="{{ $g }}" {{ old('gender', $customer?->gender) === $g ? 'selected' : '' }}>
                    {{ $g }}
                </option>
            @endforeach
        </select>
        @error('gender') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Paket Dipesan</label>
        <input type="text" name="package_name" value="{{ old('package_name', $customer?->package_name) }}" required
            class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:outline-none focus:border-emerald-600">
        @error('package_name') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Status</label>
        <select name="status" class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-white focus:outline-none focus:border-emerald-600">
            @foreach (['Lunas', 'DP', 'Menunggu Pembayaran', 'Batal'] as $st)
                <option value="{{ $st }}" {{ old('status', $customer?->status ?? 'Menunggu Pembayaran') === $st ? 'selected' : '' }}>
                    {{ $st }}
                </option>
            @endforeach
        </select>
        @error('status') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
    </div>
</div>