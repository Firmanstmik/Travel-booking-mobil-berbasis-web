@extends('layouts.admin')

@section('title', 'Detail Driver')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h3 mb-0 text-dark fw-bold">
                <i class="fas fa-user text-primary me-2"></i>
                Detail Driver: {{ $driver->name }}
            </h1>
            <p class="text-muted mb-0">Informasi lengkap driver</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.drivers.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i>Kembali
            </a>
            <a href="{{ route('admin.drivers.edit', $driver) }}" class="btn btn-outline-warning">
                <i class="fas fa-edit me-1"></i>Edit
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <!-- Driver Info Card -->
            <div class="card border-0 shadow-lg">
                <div class="card-header border-0 py-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <h5 class="mb-0 fw-bold text-white">
                        <i class="fas fa-user me-3 text-warning"></i>Informasi Driver
                    </h5>
                </div>
                <div class="card-body p-4">
                    <div class="row g-4">
                        <!-- Foto Driver -->
                        <div class="col-md-4">
                            <div class="text-center">
                                @if($driver->photo && file_exists(public_path('storage/' . $driver->photo)))
                                    <img src="{{ asset('storage/' . $driver->photo) }}" 
                                         alt="{{ $driver->name }}" 
                                         class="img-fluid rounded shadow-sm mb-3" 
                                         style="width: 200px; height: 200px; object-fit: cover;"
                                         onclick="showImageModal('{{ asset('storage/' . $driver->photo) }}', '{{ $driver->name }}')"
                                         title="Klik untuk melihat foto penuh">
                                @else
                                    <div class="bg-light rounded d-flex align-items-center justify-content-center mb-3" 
                                         style="width: 200px; height: 200px; margin: 0 auto;">
                                        <i class="fas fa-user fa-3x text-muted"></i>
                                    </div>
                                @endif
                                <h5 class="fw-bold mb-1">{{ $driver->name }}</h5>
                                <p class="text-muted mb-0">Driver ID: {{ $driver->id }}</p>
                            </div>
                        </div>

                        <!-- Detail Info -->
                        <div class="col-md-8">
                            <div class="row g-3">
                                <div class="col-12">
                                    <div class="d-flex align-items-center p-3 bg-light rounded">
                                        <div class="bg-primary bg-opacity-10 rounded-circle p-2 me-3">
                                            <i class="fas fa-envelope text-primary"></i>
                                        </div>
                                        <div>
                                            <h6 class="mb-1 fw-bold">Email</h6>
                                            <p class="mb-0 text-muted">{{ $driver->email }}</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="d-flex align-items-center p-3 bg-light rounded">
                                        <div class="bg-success bg-opacity-10 rounded-circle p-2 me-3">
                                            <i class="fas fa-phone text-success"></i>
                                        </div>
                                        <div>
                                            <h6 class="mb-1 fw-bold">Nomor HP</h6>
                                            <p class="mb-0 text-muted">{{ $driver->phone }}</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="d-flex align-items-center p-3 bg-light rounded">
                                        <div class="bg-info bg-opacity-10 rounded-circle p-2 me-3">
                                            <i class="fas fa-calendar-check text-info"></i>
                                        </div>
                                        <div>
                                            <h6 class="mb-1 fw-bold">Status Driver</h6>
                                            @if($driver->status === 'available')
                                                <span class="badge bg-success bg-opacity-10 text-success border border-success">
                                                    <i class="fas fa-check-circle me-1"></i>Siap Ditugaskan
                                                </span>
                                            @else
                                                <span class="badge bg-warning bg-opacity-10 text-warning border border-warning">
                                                    <i class="fas fa-car-side me-1"></i>Sedang Mengemudi
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="d-flex align-items-center p-3 bg-light rounded">
                                        <div class="bg-secondary bg-opacity-10 rounded-circle p-2 me-3">
                                            <i class="fas fa-user-check text-secondary"></i>
                                        </div>
                                        <div>
                                            <h6 class="mb-1 fw-bold">Status Akun</h6>
                                            @if($driver->is_active)
                                                <span class="badge bg-success bg-opacity-10 text-success border border-success">
                                                    <i class="fas fa-check-circle me-1"></i>Aktif
                                                </span>
                                            @else
                                                <span class="badge bg-danger bg-opacity-10 text-danger border border-danger">
                                                    <i class="fas fa-times-circle me-1"></i>Tidak Aktif
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="d-flex align-items-center p-3 bg-light rounded">
                                        <div class="bg-primary bg-opacity-10 rounded-circle p-2 me-3">
                                            <i class="fas fa-calendar text-primary"></i>
                                        </div>
                                        <div>
                                            <h6 class="mb-1 fw-bold">Bergabung</h6>
                                            <p class="mb-0 text-muted">{{ $driver->created_at->format('d M Y H:i') }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Booking History Card -->
            <div class="card border-0 shadow-lg mt-4">
                <div class="card-header border-0 py-4" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
                    <h5 class="mb-0 fw-bold text-dark">
                        <i class="fas fa-calendar-alt me-3 text-primary"></i>Riwayat Booking
                    </h5>
                </div>
                <div class="card-body p-0">
                    @if($driver->bookings && $driver->bookings->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
                                    <tr>
                                        <th class="border-0 px-4 py-3 text-sm fw-bold text-dark">Customer</th>
                                        <th class="border-0 px-4 py-3 text-sm fw-bold text-dark">Kendaraan</th>
                                        <th class="border-0 px-4 py-3 text-sm fw-bold text-dark">Tanggal</th>
                                        <th class="border-0 px-4 py-3 text-sm fw-bold text-dark">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($driver->bookings->take(5) as $booking)
                                    <tr>
                                        <td class="px-3 py-3">
                                            <div class="d-flex align-items-center">
                                                <div class="bg-primary bg-opacity-10 rounded-circle p-2 me-2">
                                                    <i class="fas fa-user text-primary"></i>
                                                </div>
                                                <div>
                                                    <div class="text-sm fw-bold">{{ $booking->customer_name }}</div>
                                                    <div class="text-xs text-muted">{{ $booking->customer_phone }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-3 py-3">
                                            <div class="text-sm fw-bold">{{ $booking->car->brand }} {{ $booking->car->model }}</div>
                                            <div class="text-xs text-muted">{{ $booking->car->type }}</div>
                                        </td>
                                        <td class="px-3 py-3">
                                            <div class="text-sm">{{ \Carbon\Carbon::parse($booking->pickup_date)->format('d M Y') }}</div>
                                            <div class="text-xs text-muted">{{ \Carbon\Carbon::parse($booking->pickup_time)->format('H:i') }}</div>
                                        </td>
                                        <td class="px-3 py-3">
                                            @switch($booking->status)
                                                @case('pending')
                                                    <span class="badge bg-warning bg-opacity-10 text-warning border border-warning">
                                                        <i class="fas fa-clock me-1"></i>Menunggu
                                                    </span>
                                                    @break
                                                @case('confirmed')
                                                    <span class="badge bg-info bg-opacity-10 text-info border border-info">
                                                        <i class="fas fa-check me-1"></i>Dikonfirmasi
                                                    </span>
                                                    @break
                                                @case('in_progress')
                                                    <span class="badge bg-primary bg-opacity-10 text-primary border border-primary">
                                                        <i class="fas fa-car me-1"></i>Berlangsung
                                                    </span>
                                                    @break
                                                @case('completed')
                                                    <span class="badge bg-success bg-opacity-10 text-success border border-success">
                                                        <i class="fas fa-check-circle me-1"></i>Selesai
                                                    </span>
                                                    @break
                                                @case('cancelled')
                                                    <span class="badge bg-danger bg-opacity-10 text-danger border border-danger">
                                                        <i class="fas fa-times me-1"></i>Dibatalkan
                                                    </span>
                                                    @break
                                            @endswitch
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        @if($driver->bookings->count() > 5)
                            <div class="text-center p-3 border-top">
                                <a href="{{ route('admin.bookings.index', ['driver' => $driver->id]) }}" class="btn btn-outline-primary btn-sm">
                                    <i class="fas fa-eye me-1"></i>Lihat Semua Booking
                                </a>
                            </div>
                        @endif
                    @else
                        <div class="text-center py-5">
                            <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                                <i class="fas fa-calendar-alt fa-2x text-muted"></i>
                            </div>
                            <h5 class="mb-2">Belum ada booking</h5>
                            <p class="text-muted mb-0">Driver belum memiliki riwayat booking</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Stats Card -->
            <div class="card border-0 shadow-lg">
                <div class="card-header border-0 py-4" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
                    <h5 class="mb-0 fw-bold text-dark">
                        <i class="fas fa-chart-bar me-3 text-primary"></i>Statistik Driver
                    </h5>
                </div>
                <div class="card-body p-4">
                    <div class="d-flex flex-column gap-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted">Total Booking:</span>
                            <span class="fw-bold">{{ $driver->bookings->count() }}</span>
                        </div>
                        
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted">Booking Aktif:</span>
                            <span class="fw-bold text-primary">
                                {{ $driver->bookings()->whereIn('status', ['pending', 'confirmed', 'in_progress'])->count() }}
                            </span>
                        </div>
                        
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted">Booking Selesai:</span>
                            <span class="fw-bold text-success">
                                {{ $driver->bookings()->where('status', 'completed')->count() }}
                            </span>
                        </div>
                        
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted">Bergabung:</span>
                            <span class="fw-bold">{{ $driver->created_at->format('d M Y') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions Card -->
            <div class="card border-0 shadow-lg mt-4">
                <div class="card-header border-0 py-4" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
                    <h5 class="mb-0 fw-bold text-dark">
                        <i class="fas fa-bolt me-3 text-primary"></i>Aksi Cepat
                    </h5>
                </div>
                <div class="card-body p-4">
                    <div class="d-grid gap-2">
                        <a href="{{ route('admin.drivers.edit', $driver) }}" class="btn btn-warning">
                            <i class="fas fa-edit me-2"></i>Edit Driver
                        </a>
                        
                        @if($driver->status === 'available')
                            <button class="btn btn-info" onclick="changeDriverStatus('{{ $driver->id }}', 'busy')">
                                <i class="fas fa-car-side me-2"></i>Set Sedang Mengemudi
                            </button>
                        @else
                            <button class="btn btn-success" onclick="changeDriverStatus('{{ $driver->id }}', 'available')">
                                <i class="fas fa-check-circle me-2"></i>Set Siap Ditugaskan
                            </button>
                        @endif
                        
                        <a href="{{ route('admin.bookings.index', ['driver' => $driver->id]) }}" class="btn btn-outline-primary">
                            <i class="fas fa-calendar-alt me-2"></i>Lihat Booking
                        </a>
                        
                        <form action="{{ route('admin.drivers.destroy', $driver) }}" method="POST" 
                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus driver {{ $driver->name }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger w-100">
                                <i class="fas fa-trash me-2"></i>Hapus Driver
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Image Modal -->
<div class="modal fade" id="imageModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="imageModalTitle">Foto Driver</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <img id="modalImage" src="" alt="" class="img-fluid rounded">
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Show image modal
function showImageModal(imageSrc, title) {
    document.getElementById('modalImage').src = imageSrc;
    document.getElementById('imageModalTitle').textContent = title;
    new bootstrap.Modal(document.getElementById('imageModal')).show();
}

// Change driver status
function changeDriverStatus(driverId, status) {
    if (confirm('Apakah Anda yakin ingin mengubah status driver?')) {
        fetch(`/admin/drivers/${driverId}/status`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                status: status
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Gagal mengubah status driver');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Terjadi kesalahan saat mengubah status driver');
        });
    }
}
</script>
@endpush