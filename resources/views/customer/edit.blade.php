@extends('layout')

@section('title', 'Edit Customer')

@section('content')
<div class="max-w-xl mx-auto bg-white rounded-3xl border border-slate-200 p-6 md:p-8 shadow-sm">
    <h1 class="text-xl font-bold text-slate-800 mb-6">Edit Customer</h1>

    <form action="{{ route('customers.update', $customer) }}" method="POST">
        @csrf
        @method('PUT')
        @include('customer.form', ['customer' => $customer])

        <div class="pt-6 flex items-center justify-end gap-3">
            <a href="{{ route('customers.index') }}" class="px-4 py-2.5 rounded-xl border border-slate-200 text-sm font-medium text-slate-600 hover:bg-slate-50">
                Batal
            </a>
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold transition cursor-pointer">
                Simpan
            </button>
        </div>
    </form>
</div>
@endsection