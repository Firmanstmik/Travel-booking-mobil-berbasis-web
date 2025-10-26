@extends('layouts.admin')

@section('title', 'Detail Kendaraan')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h3 mb-0 text-dark fw-bold">
                <i class="fas fa-car text-primary me-2"></i>
                Detail Kendaraan: {{ $vehicle->brand }} {{ $vehicle->model }}
            </h1>
            <p class="text-muted mb-0">Informasi lengkap kendaraan</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.vehicles.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i>Kembali
            </a>
            <a href="{{ route('admin.vehicles.edit', $vehicle) }}" class="btn btn-outline-warning">
                <i class="fas fa-edit me-1"></i>Edit
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <!-- Vehicle Info Card -->
            <div class="card border-0 shadow-lg">
                <div class="card-header border-0 py-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <h5 class="mb-0 fw-bold text-white">
                        <i class="fas fa-car me-3 text-warning"></i>Informasi Kendaraan
                    </h5>
                </div>
                <div class="card-body p-4">
                    <div class="row g-4">
                        <!-- Foto Kendaraan -->
                        <div class="col-md-4">
                            <div class="text-center">
                                @if($vehicle->image && file_exists(public_path('storage/' . $vehicle->image)))
                                    <img src="{{ asset('storage/' . $vehicle->image) }}" 
                                         alt="{{ $vehicle->brand }} {{ $vehicle->model }}" 
                                         class="img-fluid rounded shadow-sm mb-3" 
                                         style="width: 200px; height: 200px; object-fit: cover;"
                                         onclick="showImageModal('{{ asset('storage/' . $vehicle->image) }}', '{{ $vehicle->brand }} {{ $vehicle->model }}')"
                                         title="Klik untuk melihat gambar penuh">
                                @else
                                    <div class="bg-light rounded d-flex align-items-center justify-content-center mb-3" 
                                         style="width: 200px; height: 200px; margin: 0 auto;">
                                        <i class="fas fa-car fa-3x text-muted"></i>
                                    </div>
                                @endif
                                <h5 class="fw-bold mb-1">{{ $vehicle->brand }} {{ $vehicle->model }}</h5>
                                <p class="text-muted mb-0">Vehicle ID: {{ $vehicle->id }}</p>
                </div>
            </div>

                        <!-- Detail Info -->
                        <div class="col-md-8">
                            <div class="row g-3">
                                <div class="col-12">
                                    <div class="d-flex align-items-center p-3 bg-light rounded">
                                        <div class="bg-primary bg-opacity-10 rounded-circle p-2 me-3">
                                            <i class="fas fa-tag text-primary"></i>
                                        </div>
                                        <div>
                                            <h6 class="mb-1 fw-bold">Tipe Kendaraan</h6>
                                            <p class="mb-0">
                                                <span class="badge bg-info bg-opacity-10 text-info border border-info">
                                                    {{ strtoupper($vehicle->type) }}
                                                </span>
                                            </p>
                                </div>
                            </div>
                        </div>

                                <div class="col-12">
                                    <div class="d-flex align-items-center p-3 bg-light rounded">
                                        <div class="bg-success bg-opacity-10 rounded-circle p-2 me-3">
                                            <i class="fas fa-users text-success"></i>
                                        </div>
                                        <div>
                                            <h6 class="mb-1 fw-bold">Jumlah Kursi</h6>
                                            <p class="mb-0 text-muted">{{ $vehicle->seats }} Kursi</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="d-flex align-items-center p-3 bg-light rounded">
                                        <div class="bg-info bg-opacity-10 rounded-circle p-2 me-3">
                                            <i class="fas fa-calendar-check text-info"></i>
                                        </div>
                                        <div>
                                            <h6 class="mb-1 fw-bold">Status Kendaraan</h6>
                                            @if($vehicle->getActiveUnits() > 0)
                                                @if($vehicle->getTrulyAvailableUnits() > 0)
                                                    <span class="badge bg-success bg-opacity-10 text-success border border-success">
                                                        <i class="fas fa-check-circle me-1"></i>Tersedia
                                                    </span>
                                                @else
                                                    <span class="badge bg-warning bg-opacity-10 text-warning border border-warning">
                                                        <i class="fas fa-car-side me-1"></i>Semua Sedang Digunakan
                                                    </span>
                                                @endif
                                            @else
                                                <span class="badge bg-danger bg-opacity-10 text-danger border border-danger">
                                                    <i class="fas fa-times-circle me-1"></i>Tidak Tersedia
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
                                            <h6 class="mb-1 fw-bold">Dibuat</h6>
                                            <p class="mb-0 text-muted">{{ $vehicle->created_at->format('d M Y H:i') }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Unit Information Card -->
            <div class="card border-0 shadow-lg mt-4">
                <div class="card-header border-0 py-4" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
                    <h5 class="mb-0 fw-bold text-dark">
                        <i class="fas fa-layer-group me-3 text-primary"></i>Informasi Unit
                    </h5>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <div class="text-center p-3 bg-light rounded">
                                <div class="h4 text-primary mb-1">{{ $vehicle->total_units ?? 1 }}</div>
                                <div class="small text-muted fw-bold">Total Unit</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center p-3 bg-light rounded">
                                <div class="h4 text-success mb-1">{{ $vehicle->getActiveUnits() }}</div>
                                <div class="small text-muted fw-bold">Unit Aktif</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center p-3 bg-light rounded">
                                <div class="h4 text-warning mb-1">{{ $vehicle->inactive_units ?? 0 }}</div>
                                <div class="small text-muted fw-bold">Unit Nonaktif</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center p-3 bg-light rounded">
                                <div class="h4 text-info mb-1">{{ $vehicle->getTrulyAvailableUnits() }}</div>
                                <div class="small text-muted fw-bold">Unit Tersedia</div>
                            </div>
                        </div>
                    </div>
                    
                    @if(($vehicle->used_units ?? 0) > 0)
                        <div class="row mt-3">
                            <div class="col-12">
                                <div class="text-center p-3 bg-light rounded">
                                    <div class="h4 text-warning mb-1">{{ $vehicle->used_units }}</div>
                                    <div class="small text-muted fw-bold">Unit Sedang Digunakan</div>
                    </div>
                </div>
            </div>
            @endif
                </div>
        </div>

            <!-- Pricing Information Card -->
            <div class="card border-0 shadow-lg mt-4">
                <div class="card-header border-0 py-4" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
                    <h5 class="mb-0 fw-bold text-dark">
                        <i class="fas fa-dollar-sign me-3 text-primary"></i>Paket Harga
                    </h5>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="text-center p-4 bg-light rounded border">
                                <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                    <i class="fas fa-calendar-day text-primary fa-lg"></i>
                                </div>
                                <h5 class="text-primary mb-2">Per Hari</h5>
                                <h3 class="text-success mb-1">Rp {{ number_format($vehicle->price_per_day ?? 0, 0, ',', '.') }}</h3>
                                <small class="text-muted">24 Jam</small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="text-center p-4 bg-light rounded border">
                                <div class="bg-success bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                    <i class="fas fa-calendar-week text-success fa-lg"></i>
                                </div>
                                <h5 class="text-primary mb-2">Per Minggu</h5>
                                <h3 class="text-success mb-1">Rp {{ number_format($vehicle->price_per_week ?? 0, 0, ',', '.') }}</h3>
                                <small class="text-muted">7 Hari</small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="text-center p-4 bg-light rounded border">
                                <div class="bg-warning bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                    <i class="fas fa-calendar-alt text-warning fa-lg"></i>
                                </div>
                                <h5 class="text-primary mb-2">Per Bulan</h5>
                                <h3 class="text-success mb-1">Rp {{ number_format($vehicle->price_per_month ?? 0, 0, ',', '.') }}</h3>
                                <small class="text-muted">30 Hari</small>
                            </div>
                        </div>
                    </div>
                </div>
                </div>
            </div>

        <div class="col-lg-4">
            <!-- Quick Actions Card -->
            <div class="card border-0 shadow-lg">
                <div class="card-header border-0 py-4" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
                    <h5 class="mb-0 fw-bold text-dark">
                        <i class="fas fa-bolt me-3 text-primary"></i>Aksi Cepat
                    </h5>
                </div>
                <div class="card-body p-4">
                    <div class="d-grid gap-2">
                        <a href="{{ route('admin.vehicles.edit', $vehicle) }}" class="btn btn-warning">
                            <i class="fas fa-edit me-2"></i>Edit Kendaraan
                        </a>
                        
                        <a href="{{ route('admin.bookings.index', ['car' => $vehicle->id]) }}" class="btn btn-outline-primary">
                            <i class="fas fa-calendar-alt me-2"></i>Lihat Booking
                        </a>
                        
                        <form action="{{ route('admin.vehicles.destroy', $vehicle) }}" method="POST" 
                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus kendaraan {{ $vehicle->brand }} {{ $vehicle->model }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger w-100">
                                <i class="fas fa-trash me-2"></i>Hapus Kendaraan
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Vehicle Stats Card -->
            <div class="card border-0 shadow-lg mt-4">
                <div class="card-header border-0 py-4" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
                    <h5 class="mb-0 fw-bold text-dark">
                        <i class="fas fa-chart-bar me-3 text-primary"></i>Statistik Kendaraan
                    </h5>
                </div>
                <div class="card-body p-4">
                    <div class="d-flex flex-column gap-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted">Total Unit:</span>
                            <span class="fw-bold">{{ $vehicle->total_units ?? 1 }}</span>
                        </div>
                        
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted">Unit Aktif:</span>
                            <span class="fw-bold text-success">{{ $vehicle->getActiveUnits() }}</span>
                        </div>
                        
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted">Unit Nonaktif:</span>
                            <span class="fw-bold text-warning">{{ $vehicle->inactive_units ?? 0 }}</span>
                        </div>
                        
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted">Unit Tersedia:</span>
                            <span class="fw-bold text-primary">{{ $vehicle->getTrulyAvailableUnits() }}</span>
                        </div>
                        
                        @if(($vehicle->used_units ?? 0) > 0)
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-muted">Unit Digunakan:</span>
                                <span class="fw-bold text-info">{{ $vehicle->used_units }}</span>
                            </div>
                        @endif
                        
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted">Dibuat:</span>
                            <span class="fw-bold">{{ $vehicle->created_at->format('d M Y') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Unit Status Card -->
            <div class="card border-0 shadow-lg mt-4">
                <div class="card-header border-0 py-4" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
                    <h5 class="mb-0 fw-bold text-dark">
                        <i class="fas fa-info-circle me-3 text-primary"></i>Status Unit
                    </h5>
                </div>
                <div class="card-body p-4">
                    <div class="d-flex flex-column gap-2">
                        @if($vehicle->getActiveUnits() > 0)
                            @if($vehicle->getTrulyAvailableUnits() > 0)
                                <div class="d-flex align-items-center p-2 bg-success bg-opacity-10 rounded">
                                    <i class="fas fa-check-circle text-success me-2"></i>
                                    <span class="text-success fw-bold">Kendaraan Tersedia</span>
                                </div>
                                <small class="text-muted">Ada {{ $vehicle->getTrulyAvailableUnits() }} unit yang bisa digunakan</small>
                            @else
                                <div class="d-flex align-items-center p-2 bg-warning bg-opacity-10 rounded">
                                    <i class="fas fa-car-side text-warning me-2"></i>
                                    <span class="text-warning fw-bold">Semua Unit Sedang Digunakan</span>
                                </div>
                                <small class="text-muted">Semua unit aktif sedang digunakan</small>
                            @endif
                        @else
                            <div class="d-flex align-items-center p-2 bg-danger bg-opacity-10 rounded">
                                <i class="fas fa-times-circle text-danger me-2"></i>
                                <span class="text-danger fw-bold">Kendaraan Tidak Tersedia</span>
                            </div>
                            <small class="text-muted">Semua unit sedang nonaktif (service/maintenance)</small>
                        @endif
                        
                        @if(($vehicle->inactive_units ?? 0) > 0)
                            <div class="mt-2 p-2 bg-warning bg-opacity-10 rounded">
                                <small class="text-warning">
                                    <i class="fas fa-exclamation-triangle me-1"></i>
                                    {{ $vehicle->inactive_units }} unit sedang nonaktif
                                </small>
                            </div>
                        @endif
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
                <h5 class="modal-title" id="imageModalTitle">Gambar Kendaraan</h5>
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
</script>
@endpush