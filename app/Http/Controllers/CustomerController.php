<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $query = Customer::query();

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('package_name', 'like', "%{$search}%");
            });
        }

        if ($status = $request->input('status')) {
            if ($status !== 'Semua Status') {
                $query->where('status', $status);
            }
        }

        $customers = $query->latest()->paginate(10)->withQueryString();

        return view('customer.index', compact('customers'));
    }

    public function create()
    {
        return view('customer.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'         => ['required', 'string', 'max:255'],
            'gender'       => ['required', 'in:Laki-laki,Perempuan'],
            'email'        => ['required', 'email', 'max:255'],
            'phone'        => ['required', 'string', 'max:25'],
            'package_name' => ['required', 'string', 'max:255'],
            'status'       => ['required', 'in:Lunas,DP,Menunggu Pembayaran,Batal'],
        ]);

        Customer::create($validated);

        return redirect()->route('customers.index')
            ->with('success', 'Customer berhasil ditambahkan.');
    }

    public function edit(Customer $customer)
    {
        return view('customer.edit', compact('customer'));
    }

    public function update(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'name'         => ['required', 'string', 'max:255'],
            'gender'       => ['required', 'in:Laki-laki,Perempuan'],
            'email'        => ['required', 'email', 'max:255'],
            'phone'        => ['required', 'string', 'max:25'],
            'package_name' => ['required', 'string', 'max:255'],
            'status'       => ['required', 'in:Lunas,DP,Menunggu Pembayaran,Batal'],
        ]);

        $customer->update($validated);

        return redirect()->route('customers.index')
            ->with('success', 'Data customer berhasil diperbarui.');
    }

    public function destroy(Customer $customer)
    {
        $customer->delete();

        return redirect()->route('customers.index')
            ->with('success', 'Data customer berhasil dihapus.');
    }
}