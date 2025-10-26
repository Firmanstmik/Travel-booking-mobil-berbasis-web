<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Booking Kendaraan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f8f9fa;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }
        
        .header {
            text-align: center;
            margin-bottom: 40px;
            padding-bottom: 20px;
            border-bottom: 3px solid #007bff;
        }
        
        .header h1 {
            color: #333;
            margin: 0 0 10px 0;
            font-size: 28px;
            font-weight: bold;
        }
        
        .header p {
            color: #666;
            margin: 5px 0;
            font-size: 14px;
        }
        
        .stats {
            display: flex;
            justify-content: space-around;
            margin: 20px 0;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 8px;
        }
        
        .stat-item {
            text-align: center;
        }
        
        .stat-number {
            font-size: 24px;
            font-weight: bold;
            color: #007bff;
        }
        
        .stat-label {
            font-size: 12px;
            color: #666;
            margin-top: 5px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            font-size: 12px;
        }
        
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
            vertical-align: top;
        }
        
        th {
            background-color: #007bff;
            color: white;
            font-weight: bold;
            text-align: center;
        }
        
        tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        
        tr:hover {
            background-color: #e3f2fd;
        }
        
        .status-badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
        }
        
        .status-pending {
            background-color: #fff3cd;
            color: #856404;
        }
        
        .status-confirmed {
            background-color: #d1ecf1;
            color: #0c5460;
        }
        
        .status-in_progress {
            background-color: #cce5ff;
            color: #004085;
        }
        
        .status-completed {
            background-color: #d4edda;
            color: #155724;
        }
        
        .status-cancelled {
            background-color: #f8d7da;
            color: #721c24;
        }
        
        .footer {
            margin-top: 40px;
            text-align: center;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            color: #666;
            font-size: 12px;
        }
        
        .action-buttons {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1000;
            display: flex;
            gap: 10px;
        }
        
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-primary {
            background: #007bff;
            color: white;
        }
        
        .btn-success {
            background: #28a745;
            color: white;
        }
        
        .btn:hover {
            opacity: 0.8;
        }
        
        @media print {
            .action-buttons {
                display: none;
            }
            
            body {
                background: white;
            }
            
            .container {
                box-shadow: none;
                padding: 0;
            }
            
            .stats {
                break-inside: avoid;
            }
            
            table {
                break-inside: auto;
            }
            
            tr {
                break-inside: avoid;
                break-after: auto;
            }
        }
    </style>
</head>
<body>
    <div class="action-buttons">
        <button class="btn btn-primary" onclick="window.print()">
            🖨️ Print / Save as PDF
        </button>
        <button class="btn btn-success" onclick="downloadAsPDF()">
            📄 Download PDF
        </button>
        <a href="{{ route('admin.bookings.export.test', ['format' => 'csv']) }}" class="btn btn-info">
            📊 Download CSV
        </a>
        <a href="{{ route('admin.bookings.index') }}" class="btn btn-secondary">
            ← Kembali
        </a>
    </div>
    
    <div class="container">
        <div class="header">
            <h1>LAPORAN BOOKING KENDARAAN</h1>
            <p>Tanggal Laporan: {{ now()->format('d F Y H:i') }}</p>
            <p>Sistem Travel Mobil Management</p>
        </div>
        
        <div class="stats">
            <div class="stat-item">
                <div class="stat-number">{{ $bookings->count() }}</div>
                <div class="stat-label">Total Booking</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">{{ $bookings->where('status', 'in_progress')->count() }}</div>
                <div class="stat-label">Sedang Berlangsung</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">{{ $bookings->where('status', 'completed')->count() }}</div>
                <div class="stat-label">Selesai</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">Rp {{ number_format($bookings->sum('total_price'), 0, ',', '.') }}</div>
                <div class="stat-label">Total Pendapatan</div>
            </div>
        </div>
        
        <table>
            <thead>
                <tr>
                    <th style="width: 5%;">No</th>
                    <th style="width: 12%;">Nama Customer</th>
                    <th style="width: 10%;">Nomor HP</th>
                    <th style="width: 12%;">Email</th>
                    <th style="width: 12%;">Kendaraan</th>
                    <th style="width: 10%;">Driver</th>
                    <th style="width: 12%;">Lokasi Jemput</th>
                    <th style="width: 10%;">Tanggal Jemput</th>
                    <th style="width: 8%;">Paket</th>
                    <th style="width: 10%;">Total Harga</th>
                    <th style="width: 8%;">Status</th>
                    <th style="width: 8%;">Pembayaran</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bookings as $index => $booking)
                <tr>
                    <td style="text-align: center;">{{ $index + 1 }}</td>
                    <td>
                        <strong>{{ $booking->customer_name }}</strong>
                    </td>
                    <td>{{ $booking->customer_phone }}</td>
                    <td>{{ $booking->customer_email ?? '-' }}</td>
                    <td>
                        @if($booking->car)
                            {{ $booking->car->brand }} {{ $booking->car->model }}
                            <br><small class="text-muted">{{ $booking->car->type }} - {{ $booking->car->seats }} Kursi</small>
                        @else
                            -
                        @endif
                    </td>
                    <td>
                        @if($booking->driver)
                            {{ $booking->driver->name }}
                        @else
                            <span class="text-muted">Belum Ditugaskan</span>
                        @endif
                    </td>
                    <td>{{ $booking->pickup_location }}</td>
                    <td>
                        {{ $booking->pickup_date->format('d/m/Y') }}
                        <br><small class="text-muted">{{ $booking->pickup_time }}</small>
                    </td>
                    <td>
                        @php
                            $packageType = '';
                            if ($booking->duration_hours == 24) {
                                $packageType = 'Per Hari';
                            } elseif ($booking->duration_hours == 168) {
                                $packageType = 'Per Minggu';
                            } elseif ($booking->duration_hours == 720) {
                                $packageType = 'Per Bulan';
                            }
                        @endphp
                        {{ $packageType }}
                    </td>
                    <td>
                        <strong>Rp {{ number_format($booking->total_price, 0, ',', '.') }}</strong>
                        <br><small class="text-muted">{{ ucfirst($booking->payment_method) }}</small>
                    </td>
                    <td>
                        <span class="status-badge status-{{ $booking->status }}">
                            {{ ucfirst($booking->status) }}
                        </span>
                    </td>
                    <td>
                        <span class="status-badge status-{{ $booking->payment_status }}">
                            {{ ucfirst($booking->payment_status) }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="12" style="text-align: center; padding: 40px; color: #666;">
                        <i class="fas fa-inbox"></i><br>
                        Tidak ada data booking
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
        
        <div class="footer">
            <p><strong>Laporan ini dibuat secara otomatis pada {{ now()->format('d F Y H:i') }}</strong></p>
            <p>Sistem Travel Mobil Management - Admin Panel</p>
            <p>Untuk informasi lebih lanjut, hubungi administrator sistem</p>
        </div>
    </div>
    
    <!-- Include jsPDF library -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    
    <script>
        // Function to download as PDF using browser print
        function downloadAsPDF() {
            // Use browser's built-in print to PDF functionality
            window.print();
        }
        
        // Function to download as PDF using browser's print functionality
        function printAsPDF() {
            window.print();
        }
        
        // Auto print when page loads if print parameter is present
        window.onload = function() {
            @if(request('print') === 'true')
                setTimeout(() => {
                    window.print();
                }, 1000);
            @endif
        }
        
        // Add keyboard shortcut for print (Ctrl+P)
        document.addEventListener('keydown', function(e) {
            if (e.ctrlKey && e.key === 'p') {
                e.preventDefault();
                window.print();
            }
        });
        
        // Function to download as CSV
        function downloadAsCSV() {
            window.location.href = '{{ route("admin.bookings.export.test", ["format" => "csv"]) }}';
        }
    </script>
</body>
</html>
