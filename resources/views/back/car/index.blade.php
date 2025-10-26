@extends('layouts.back')

@section('title', 'Car Management')

@section('content')
<div class="page-header">
    <h3 class="page-title">
        <span class="page-title-icon bg-gradient-primary text-white me-2">
            <i class="mdi mdi-home"></i>
        </span> Car Management
    </h3>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ url('admin') }}">Dashboard</a></li>
            <li class="breadcrumb-item active" aria-current="page">Car Management</li>
        </ol>
    </nav>
</div>
<div class="row">
    <div class="col-lg-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="card-title mb-0">
                        <i class="fas fa-car me-2 text-primary"></i>Manajemen Kendaraan
                    </h4>
                    <a href="{{ route('cars.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-1"></i>Tambah Kendaraan
                    </a>
                </div>

                <!-- Filter Section -->
                <div class="card mb-4">
                    <div class="card-body">
                        <form method="GET" action="{{ route('cars.index') }}" class="row g-3">
                            <div class="col-md-3">
                                <label class="form-label text-white fw-bold">Cari Kendaraan</label>
                                <input type="text" name="search" class="form-control" 
                                       value="{{ request('search') }}" placeholder="Brand, Model, Type...">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label text-white fw-bold">Filter Type</label>
                                <select name="type" class="form-select">
                                    <option value="">Semua Type</option>
                                    <option value="MPV" {{ request('type') == 'MPV' ? 'selected' : '' }}>MPV</option>
                                    <option value="SUV" {{ request('type') == 'SUV' ? 'selected' : '' }}>SUV</option>
                                    <option value="Sedan" {{ request('type') == 'Sedan' ? 'selected' : '' }}>Sedan</option>
                                    <option value="Hatchback" {{ request('type') == 'Hatchback' ? 'selected' : '' }}>Hatchback</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label text-white fw-bold">Status Unit</label>
                                <select name="status" class="form-select">
                                    <option value="">Semua Status</option>
                                    <option value="available" {{ request('status') == 'available' ? 'selected' : '' }}>Tersedia</option>
                                    <option value="unavailable" {{ request('status') == 'unavailable' ? 'selected' : '' }}>Tidak Tersedia</option>
                                </select>
                            </div>
                            <div class="col-md-3 d-flex align-items-end">
                                <button type="submit" class="btn btn-info me-2">
                                    <i class="fas fa-search me-1"></i>Filter
                                </button>
                                <a href="{{ route('cars.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-refresh me-1"></i>Reset
                                </a>
                            </div>
                        </form>
                    </div>
                </div>

                @if($cars->isEmpty())
                <div class="alert alert-info text-center py-5">
                    <i class="fas fa-car fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">Belum ada kendaraan terdaftar</h5>
                    <p class="text-muted">Mulai dengan menambahkan kendaraan pertama Anda</p>
                    <a href="{{ route('cars.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-1"></i>Tambah Kendaraan Pertama
                    </a>
                </div>
                @else
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th width="15%">Gambar</th>
                                <th width="20%">Nama Kendaraan</th>
                                <th width="15%">Jenis</th>
                                <th width="10%">Kursi</th>
                                <th width="15%">Paket Harga</th>
                                <th width="10%">Unit</th>
                                <th width="15%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($cars as $car)
                            <tr>
                                <td>
                                    @if($car->image)
                                        <img src="{{ asset('storage/' . $car->image) }}" 
                                             alt="{{ $car->brand }} {{ $car->model }}" 
                                             class="img-fluid rounded" 
                                             style="width: 80px; height: 60px; object-fit: cover;">
                                    @else
                                        <div class="bg-light rounded d-flex align-items-center justify-content-center" 
                                             style="width: 80px; height: 60px;">
                                            <i class="fas fa-car text-muted"></i>
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <div>
                                        <h6 class="mb-1 fw-bold">{{ $car->brand }} {{ $car->model }}</h6>
                                        <small class="text-muted">{{ $car->type }}</small>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-primary">{{ $car->type }}</span>
                                </td>
                                <td>
                                    <span class="badge bg-info">{{ $car->seats }} Kursi</span>
                                </td>
                                <td>
                                    <div class="small">
                                        <div><strong>Per Jam:</strong> Rp {{ number_format($car->price_per_hour, 0, ',', '.') }}</div>
                                        <div><strong>Per Hari:</strong> Rp {{ number_format($car->price_per_day, 0, ',', '.') }}</div>
                                        <div><strong>Per Minggu:</strong> Rp {{ number_format($car->price_per_week, 0, ',', '.') }}</div>
                                        <div><strong>Per Bulan:</strong> Rp {{ number_format($car->price_per_month, 0, ',', '.') }}</div>
                                    </div>
                                </td>
                                <td>
                                    <div class="text-center">
                                        <div class="fw-bold text-primary">{{ $car->getActiveUnits() }}</div>
                                        <small class="text-muted">dari {{ $car->total_units }}</small>
                                    </div>
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('cars.show', $car->id) }}" 
                                           class="btn btn-info btn-sm" title="Lihat Detail">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('cars.edit', $car->id) }}" 
                                           class="btn btn-warning btn-sm" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button type="button" class="btn btn-danger btn-sm" 
                                                onclick="confirmDelete({{ $car->id }})" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-between align-items-center mt-4">
                    <div class="text-muted">
                        Menampilkan {{ $cars->firstItem() }} - {{ $cars->lastItem() }} dari {{ $cars->total() }} kendaraan
                    </div>
                    <div>
                        {{ $cars->links() }}
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function confirmDelete(carId) {
    if (confirm('Apakah Anda yakin ingin menghapus kendaraan ini?')) {
        // Create form and submit
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '{{ url("dashboard/cars") }}/' + carId;
        
        const csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = '{{ csrf_token() }}';
        
        const methodField = document.createElement('input');
        methodField.type = 'hidden';
        methodField.name = '_method';
        methodField.value = 'DELETE';
        
        form.appendChild(csrfToken);
        form.appendChild(methodField);
        document.body.appendChild(form);
        form.submit();
    }
}
</script>
@endpush
