@extends('layouts.back')

@section('title', 'Add Car')

@section('content')
<div class="page-header">
    <h3 class="page-title">
        <span class="page-title-icon bg-gradient-primary text-white me-2">
            <i class="mdi mdi-car"></i>
        </span> Add Car
    </h3>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ url('admin') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('cars.index') }}">Car Managements</a></li>
            <li class="breadcrumb-item active" aria-current="page">Add Car</li>
        </ol>
    </nav>
</div>

<div class="row">
    <div class="col-lg-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('cars.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="brand">Brand <span class="text-danger">*</span></label>
                                <input type="text" name="brand" class="form-control @error('brand') is-invalid @enderror" 
                                       id="brand" value="{{ old('brand') }}" required>
                                @error('brand')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="model">Model <span class="text-danger">*</span></label>
                                <input type="text" name="model" class="form-control @error('model') is-invalid @enderror" 
                                       id="model" value="{{ old('model') }}" required>
                                @error('model')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="type">Type <span class="text-danger">*</span></label>
                                <input type="text" name="type" class="form-control @error('type') is-invalid @enderror" 
                                       id="type" value="{{ old('type') }}" placeholder="Contoh: MPV, SUV, Sedan" required>
                                @error('type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="seats">Jumlah Kursi <span class="text-danger">*</span></label>
                                <input type="number" name="seats" class="form-control @error('seats') is-invalid @enderror" 
                                       id="seats" value="{{ old('seats') }}" min="1" max="50" required>
                                @error('seats')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <h5 class="mt-4 mb-3">Paket Harga</h5>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="price_per_hour">Harga Per Jam <span class="text-danger">*</span></label>
                                <input type="number" name="price_per_hour" class="form-control @error('price_per_hour') is-invalid @enderror" 
                                       id="price_per_hour" value="{{ old('price_per_hour') }}" min="0" step="1000" required>
                                @error('price_per_hour')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="price_per_day">Harga Per Hari <span class="text-danger">*</span></label>
                                <input type="number" name="price_per_day" class="form-control @error('price_per_day') is-invalid @enderror" 
                                       id="price_per_day" value="{{ old('price_per_day') }}" min="0" step="1000" required>
                                @error('price_per_day')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="price_per_week">Harga Per Minggu <span class="text-danger">*</span></label>
                                <input type="number" name="price_per_week" class="form-control @error('price_per_week') is-invalid @enderror" 
                                       id="price_per_week" value="{{ old('price_per_week') }}" min="0" step="1000" required>
                                @error('price_per_week')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="price_per_month">Harga Per Bulan <span class="text-danger">*</span></label>
                                <input type="number" name="price_per_month" class="form-control @error('price_per_month') is-invalid @enderror" 
                                       id="price_per_month" value="{{ old('price_per_month') }}" min="0" step="1000" required>
                                @error('price_per_month')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="total_units">Jumlah Unit <span class="text-danger">*</span></label>
                                <input type="number" name="total_units" class="form-control @error('total_units') is-invalid @enderror" 
                                       id="total_units" value="{{ old('total_units') }}" min="1" max="100" required>
                                @error('total_units')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="active_units">Unit Aktif <span class="text-danger">*</span></label>
                                <input type="number" name="active_units" class="form-control @error('active_units') is-invalid @enderror" 
                                       id="active_units" value="{{ old('active_units') }}" min="0" max="100" required>
                                @error('active_units')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="image">Gambar Kendaraan <span class="text-danger">*</span></label>
                        <input type="file" name="image" class="form-control @error('image') is-invalid @enderror" 
                               id="image" accept="image/*" required>
                        @error('image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">
                            <i class="fas fa-info-circle me-1"></i>
                            Format: JPG, PNG, JPEG. Maksimal 2MB
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="description">Deskripsi</label>
                        <textarea name="description" class="form-control @error('description') is-invalid @enderror" 
                                  id="description" rows="3" placeholder="Deskripsi kendaraan...">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('cars.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i>Kembali
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i>Simpan Kendaraan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
