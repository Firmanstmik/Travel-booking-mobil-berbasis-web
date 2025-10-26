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

            // Calculate financial statistics from real booking data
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

            // Payment method statistics from real data
            $paymentMethods = Booking::selectRaw('payment_method, COUNT(*) as count, SUM(total_price) as total')
                ->groupBy('payment_method')
                ->get();

            // Recent payments (last 10 bookings)
            $recentPayments = Booking::with(['car', 'driver'])
                ->orderBy('created_at', 'desc')
                ->limit(10)
                ->get();

            // Chart data - Monthly revenue (last 12 months) from real data
            $monthlyChartData = [];
            $monthlyLabels = [];
            for ($i = 11; $i >= 0; $i--) {
                $date = now()->subMonths($i);
                $revenue = Booking::whereMonth('created_at', $date->month)
                    ->whereYear('created_at', $date->year)
                    ->sum('total_price');
                
                $monthlyChartData[] = $revenue;
                $monthlyLabels[] = $date->format('M Y');
            }

            // Chart data - Daily revenue (last 30 days) from real data
            $dailyChartData = [];
            $dailyLabels = [];
            for ($i = 29; $i >= 0; $i--) {
                $date = now()->subDays($i);
                $revenue = Booking::whereDate('created_at', $date->toDateString())
                    ->sum('total_price');
                
                $dailyChartData[] = $revenue;
                $dailyLabels[] = $date->format('d M');
            }

            // Chart data - Revenue by payment method from real data
            $paymentMethodChartData = [];
            $paymentMethodLabels = [];
            foreach ($paymentMethods as $method) {
                $paymentMethodChartData[] = $method->total;
                $paymentMethodLabels[] = ucfirst($method->payment_method);
            }

            // Weekly revenue data (last 12 weeks)
            $weeklyChartData = [];
            $weeklyLabels = [];
            for ($i = 11; $i >= 0; $i--) {
                $startOfWeek = now()->subWeeks($i)->startOfWeek();
                $endOfWeek = now()->subWeeks($i)->endOfWeek();
                $revenue = Booking::whereBetween('created_at', [$startOfWeek, $endOfWeek])
                    ->sum('total_price');
                
                $weeklyChartData[] = $revenue;
                $weeklyLabels[] = 'W' . $startOfWeek->format('W') . ' ' . $startOfWeek->format('M');
            }

            // Revenue by status
            $statusRevenue = Booking::selectRaw('status, COUNT(*) as count, SUM(total_price) as total')
                ->groupBy('status')
                ->get();

            $statusChartData = [];
            $statusLabels = [];
            foreach ($statusRevenue as $status) {
                $statusChartData[] = $status->total;
                $statusLabels[] = ucfirst(str_replace('_', ' ', $status->status));
            }

            $stats = [
                'total_revenue' => $totalRevenue,
                'monthly_revenue' => $monthlyRevenue,
                'today_revenue' => $todayRevenue,
                'total_bookings' => $totalBookings,
                'monthly_bookings' => $monthlyBookings,
                'payment_methods' => $paymentMethods,
                'recent_payments' => $recentPayments,
                'monthly_chart_data' => $monthlyChartData,
                'monthly_chart_labels' => $monthlyLabels,
                'daily_chart_data' => $dailyChartData,
                'daily_chart_labels' => $dailyLabels,
                'payment_method_chart_data' => $paymentMethodChartData,
                'payment_method_chart_labels' => $paymentMethodLabels,
                'weekly_chart_data' => $weeklyChartData,
                'weekly_chart_labels' => $weeklyLabels,
                'status_chart_data' => $statusChartData,
                'status_chart_labels' => $statusLabels
            ];

            return view('admin.finance.index', compact('bookings', 'stats'));
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Get chart data via AJAX for real-time updates
     */
    public function getChartData(Request $request)
    {
        try {
            $type = $request->get('type', 'monthly');
            $data = [];

            switch ($type) {
                case 'monthly':
                    $data = $this->getMonthlyData();
                    break;
                case 'daily':
                    $data = $this->getDailyData();
                    break;
                case 'weekly':
                    $data = $this->getWeeklyData();
                    break;
                case 'payment_method':
                    $data = $this->getPaymentMethodData();
                    break;
                case 'status':
                    $data = $this->getStatusData();
                    break;
            }

            return response()->json($data);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Get monthly revenue data
     */
    private function getMonthlyData()
    {
        $data = [];
        $labels = [];
        
        for ($i = 11; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $revenue = Booking::whereMonth('created_at', $date->month)
                ->whereYear('created_at', $date->year)
                ->sum('total_price');
            
            $data[] = $revenue;
            $labels[] = $date->format('M Y');
        }

        return [
            'labels' => $labels,
            'data' => $data
        ];
    }

    /**
     * Get daily revenue data
     */
    private function getDailyData()
    {
        $data = [];
        $labels = [];
        
        for ($i = 29; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $revenue = Booking::whereDate('created_at', $date->toDateString())
                ->sum('total_price');
            
            $data[] = $revenue;
            $labels[] = $date->format('d M');
        }

        return [
            'labels' => $labels,
            'data' => $data
        ];
    }

    /**
     * Get weekly revenue data
     */
    private function getWeeklyData()
    {
        $data = [];
        $labels = [];
        
        for ($i = 11; $i >= 0; $i--) {
            $startOfWeek = now()->subWeeks($i)->startOfWeek();
            $endOfWeek = now()->subWeeks($i)->endOfWeek();
            $revenue = Booking::whereBetween('created_at', [$startOfWeek, $endOfWeek])
                ->sum('total_price');
            
            $data[] = $revenue;
            $labels[] = 'W' . $startOfWeek->format('W') . ' ' . $startOfWeek->format('M');
        }

        return [
            'labels' => $labels,
            'data' => $data
        ];
    }

    /**
     * Get payment method data
     */
    private function getPaymentMethodData()
    {
        $paymentMethods = Booking::selectRaw('payment_method, COUNT(*) as count, SUM(total_price) as total')
            ->groupBy('payment_method')
            ->get();

        $data = [];
        $labels = [];
        
        foreach ($paymentMethods as $method) {
            $data[] = $method->total;
            $labels[] = ucfirst($method->payment_method);
        }

        return [
            'labels' => $labels,
            'data' => $data
        ];
    }

    /**
     * Get status data
     */
    private function getStatusData()
    {
        $statusRevenue = Booking::selectRaw('status, COUNT(*) as count, SUM(total_price) as total')
            ->groupBy('status')
            ->get();

        $data = [];
        $labels = [];
        
        foreach ($statusRevenue as $status) {
            $data[] = $status->total;
            $labels[] = ucfirst(str_replace('_', ' ', $status->status));
        }

        return [
            'labels' => $labels,
            'data' => $data
        ];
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