<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Booking;
use Carbon\Carbon;

class FinanceController extends Controller
{
    /**
     * Display financial overview.
     */
    public function index(Request $request)
    {
        try {
            // Get all bookings with payment information
            $query = Booking::with(['car', 'driver']);

            // Apply filters
            if ($request->filled('payment_method')) {
                $query->where('payment_method', $request->payment_method);
            }

            if ($request->filled('date_from')) {
                $query->whereDate('created_at', '>=', $request->date_from);
            }

            if ($request->filled('date_to')) {
                $query->whereDate('created_at', '<=', $request->date_to);
            }

            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('customer_name', 'like', "%{$search}%")
                      ->orWhere('customer_phone', 'like', "%{$search}%")
                      ->orWhere('order_id', 'like', "%{$search}%")
                      ->orWhereHas('car', function($carQuery) use ($search) {
                          $carQuery->where('brand', 'like', "%{$search}%")
                                   ->orWhere('model', 'like', "%{$search}%");
                      });
                });
            }

            $bookings = $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();

            // Calculate financial statistics from bookings
            $totalRevenue = Booking::sum('total_price');
            $monthlyRevenue = Booking::whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->sum('total_price');
            
            $todayRevenue = Booking::whereDate('created_at', today())
                ->sum('total_price');

            $totalBookings = Booking::count();
            $monthlyBookings = Booking::whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->count();

            // Payment method statistics
            $paymentMethods = Booking::selectRaw('payment_method, COUNT(*) as count, SUM(total_price) as total')
                ->groupBy('payment_method')
                ->get();

            // Recent payments (last 10 bookings)
            $recentPayments = Booking::with(['car', 'driver'])
                ->orderBy('created_at', 'desc')
                ->limit(10)
                ->get();

            $stats = [
                'total_revenue' => $totalRevenue,
                'monthly_revenue' => $monthlyRevenue,
                'today_revenue' => $todayRevenue,
                'total_bookings' => $totalBookings,
                'monthly_bookings' => $monthlyBookings,
                'payment_methods' => $paymentMethods,
                'recent_payments' => $recentPayments
            ];

            return view('admin.finance.index', compact('bookings', 'stats'));
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Export financial data to CSV.
     */
    public function export(Request $request)
    {
        try {
            $query = Booking::with(['car', 'driver']);

            // Apply same filters as index
            if ($request->filled('payment_method')) {
                $query->where('payment_method', $request->payment_method);
            }

            if ($request->filled('date_from')) {
                $query->whereDate('created_at', '>=', $request->date_from);
            }

            if ($request->filled('date_to')) {
                $query->whereDate('created_at', '<=', $request->date_to);
            }

            $bookings = $query->orderBy('created_at', 'desc')->get();

            $filename = 'financial_report_' . now()->format('Y-m-d_H-i-s') . '.csv';
            
            $headers = [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            ];

            $callback = function() use ($bookings) {
                $file = fopen('php://output', 'w');
                
                // CSV Headers
                fputcsv($file, [
                    'Tanggal',
                    'Customer',
                    'Nomor HP',
                    'Kendaraan',
                    'Driver',
                    'Paket',
                    'Total Harga',
                    'Metode Pembayaran',
                    'Status'
                ]);

                // CSV Data
                foreach ($bookings as $booking) {
                    fputcsv($file, [
                        $booking->created_at->format('d/m/Y H:i'),
                        $booking->customer_name,
                        $booking->customer_phone,
                        $booking->car ? $booking->car->brand . ' ' . $booking->car->model : 'N/A',
                        $booking->driver ? $booking->driver->name : 'Belum Ditugaskan',
                        $this->getPackageType($booking->duration_hours),
                        $booking->total_price,
                        ucfirst($booking->payment_method),
                        ucfirst(str_replace('_', ' ', $booking->status))
                    ]);
                }

                fclose($file);
            };

            return response()->stream($callback, 200, $headers);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Get package type based on duration hours.
     */
    private function getPackageType($durationHours)
    {
        if ($durationHours == 24) {
            return 'Per Hari';
        } elseif ($durationHours == 168) {
            return 'Per Minggu';
        } elseif ($durationHours == 720) {
            return 'Per Bulan';
        } else {
            return $durationHours . ' Jam';
        }
    }
}
