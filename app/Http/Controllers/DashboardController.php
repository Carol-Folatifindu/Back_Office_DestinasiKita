<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('q');

        // Data KPI Cards
        $stats = [
            'total_customer' => 1245,
            'customer_growth' => '+14.2%',
            'active_packages' => 3,
            'featured_destinations' => 4,
            'monthly_bookings' => 186,
            'booking_growth' => '+8.5%',
            'target_achieved' => '92%',
            'monthly_revenue' => 482500000,
            'revenue_growth' => '+21.4%',
        ];

        // Tren Pemesanan Paket Wisata (Semester 2: Jul - Des)
        $trendLabels = ['Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $trendValues = [62, 71, 53, 71, 71, 71];

        // Kesiapan Operasional
        $operationalReadiness = [
            [
                'label' => 'Akomodasi Mitra',
                'value_text' => '4 Properti',
                'percentage' => 100,
                'color' => 'bg-emerald-500',
                'text_color' => 'text-emerald-600',
            ],
            [
                'label' => 'Armada Transportasi',
                'value_text' => '4 Unit',
                'percentage' => 80,
                'color' => 'bg-sky-500',
                'text_color' => 'text-sky-600',
            ],
            [
                'label' => 'Vendor Konsumsi',
                'value_text' => '4 Katering',
                'percentage' => 85,
                'color' => 'bg-amber-500',
                'text_color' => 'text-amber-600',
            ],
        ];

        // Pemesanan Customer Terbaru
        $bookings = collect([
            [
                'customer_name' => 'Andi Pratama',
                'no_telpon' => '0812-3456-7890',
                'email' => 'andi.pratama@gmail.com',
                'gender' => 'Laki-laki',
                'package_name' => 'Eksplorasi Raja Ampat 4D3N',
                'payment_status' => 'Lunas',
            ],
            [
                'customer_name' => 'Siti Nurhaliza',
                'no_telpon' => '0813-9876-5432',
                'email' => 'siti.nurhaliza@gmail.com',
                'gender' => 'Perempuan',
                'package_name' => 'Bromo Midnight & Malang 3D2N',
                'payment_status' => 'DP 50%',
            ],
            [
                'customer_name' => 'Budi Santoso',
                'no_telpon' => '0857-1122-3344',
                'email' => 'budi.santoso@gmail.com',
                'gender' => 'Laki-laki',
                'package_name' => 'Nusa Penida & Ubud Bali 4D3N',
                'payment_status' => 'Lunas',
            ],
        ]);

        if ($search) {
            $keyword = mb_strtolower($search);
            $bookings = $bookings->filter(function ($item) use ($keyword) {
                return str_contains(mb_strtolower($item['customer_name']), $keyword)
                    || str_contains(mb_strtolower($item['gender']), $keyword)
                    || str_contains(mb_strtolower($item['package_name']), $keyword)
                    || str_contains(mb_strtolower($item['no_telpon']), $keyword)
                    || str_contains(mb_strtolower($item['email']), $keyword)
                    || str_contains(mb_strtolower($item['payment_status']), $keyword);
            })->values();
        }

        return view('dashboard.index', compact(
            'stats',
            'trendLabels',
            'trendValues',
            'operationalReadiness',
            'bookings',
            'search'
        ));
    }
}
