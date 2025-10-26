<?php

namespace App\Http\Controllers\Back;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Booking;
use App\Models\Car;
use App\Models\Category;
use App\Models\Faq;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $currentWeekBookings = Booking::whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])->count();
        $previousWeekBookings = Booking::whereBetween('created_at', [Carbon::now()->subWeek()->startOfWeek(), Carbon::now()->subWeek()->endOfWeek()])->count();

        $increasePercentage = $previousWeekBookings > 0
            ? (($currentWeekBookings - $previousWeekBookings) / $previousWeekBookings) * 100
            : 0;

        $totalUsersWithRoleUser = User::role('user')->count();
        $totalBlogs = Blog::count();

        $categories = Category::selectRaw('name, COUNT(*) as count')
            ->groupBy('name')
            ->pluck('count', 'name');

        // Mendapatkan label dan jumlah kategori
        $categoryLabels = $categories->keys()->toArray();
        $categoryCounts = $categories->values()->toArray();

        // Mendapatkan data order berdasarkan bulan (dari tabel bookings)
        $monthlyOrders = Booking::selectRaw('MONTH(created_at) as month, COUNT(*) as total')
            ->whereYear('created_at', Carbon::now()->year) // Menambahkan filter untuk tahun yang sama
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total', 'month')
            ->toArray();

        // Menyiapkan nama bulan untuk chart
        $monthLabels = [
            'January',
            'February',
            'March',
            'April',
            'May',
            'June',
            'July',
            'August',
            'September',
            'October',
            'November',
            'December'
        ];

        // Mengisi data dengan nilai 0 untuk bulan yang tidak ada order-nya
        $monthlyOrderCounts = [];
        foreach ($monthLabels as $key => $month) {
            $monthIndex = $key + 1; // Indeks bulan dimulai dari 1 (January = 1)
            $monthlyOrderCounts[] = $monthlyOrders[$monthIndex] ?? 0; // Menambahkan total per bulan, 0 jika tidak ada
        }
        $recentBookings = Booking::with('user', 'payment') // Memuat relasi dengan user dan payment
        ->latest() // Mengurutkan berdasarkan created_at terbaru
        ->take(4) // Membatasi hanya 4 data
        ->get();
        $recentCars = Car::latest()->take(4)->with(['galleries' => function($query) {
            $query->take(2); // Limit to 2 images per car
        }])->get();
        $faqs = Faq::all();
        return view('back.dashboard.index', compact(
            'currentWeekBookings',
            'increasePercentage',
            'totalUsersWithRoleUser',
            'totalBlogs',
            'categoryLabels',
            'categoryCounts',
            'recentBookings',
            'recentCars',
            'faqs',
            'monthlyOrderCounts', // Kirim data untuk chart
            'monthLabels' // Kirim nama bulan untuk chart
        ));
    }
}
