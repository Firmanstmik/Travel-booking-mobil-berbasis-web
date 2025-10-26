@extends('layouts.admin')

@section('title', 'Semua Pembayaran')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Semua Pembayaran</h1>
            <p class="text-muted">Kelola dan monitor semua pembayaran</p>
        </div>
        <div class="btn-group">
            <a href="{{ route('admin.finance.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addPaymentModal">
                <i class="fas fa-plus"></i> Input Pembayaran Manual
            </button>
        </div>
    </div>

    <!-- Filters -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Filter Pembayaran</h6>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('admin.finance.payments') }}">
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select name="status" id="status" class="form-control">
                            <option value="">Semua Status</option>
                            @foreach($paymentStatuses as $status)
                                <option value="{{ $status }}" {{ request('status') == $status ? 'selected' : '' }}>
                                    {{ ucfirst($status) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label for="method" class="form-label">Metode Pembayaran</label>
                        <select name="method" id="method" class="form-control">
                            <option value="">Semua Metode</option>
                            @foreach($paymentMethods as $method)
                                <option value="{{ $method }}" {{ request('method') == $method ? 'selected' : '' }}>
                                    {{ ucfirst($method) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label for="date_from" class="form-label">Tanggal Dari</label>
                        <input type="date" name="date_from" id="date_from" class="form-control" 
                               value="{{ request('date_from') }}">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label for="date_to" class="form-label">Tanggal Sampai</label>
                        <input type="date" name="date_to" id="date_to" class="form-control" 
                               value="{{ request('date_to') }}">
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search"></i> Filter
                        </button>
                        <a href="{{ route('admin.finance.payments') }}" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Payments Table -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Pembayaran</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Booking ID</th>
                            <th>Customer</th>
                            <th>Kendaraan</th>
                            <th>Jumlah</th>
                            <th>Metode</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($payments as $payment)
                        <tr>
                            <td>{{ $payment->id }}</td>
                            <td>
                                <a href="{{ route('admin.bookings.show', $payment->booking_id) }}" 
                                   class="text-primary">#{{ $payment->booking_id }}</a>
                            </td>
                            <td>{{ $payment->booking->customer_name ?? 'N/A' }}</td>
                            <td>{{ $payment->booking->car->brand ?? 'N/A' }} {{ $payment->booking->car->model ?? '' }}</td>
                            <td>Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                            <td>
                                <span class="badge bg-info">{{ ucfirst($payment->payment_method) }}</span>
                            </td>
                            <td>
                                <select class="form-select form-select-sm payment-status" 
                                        data-payment-id="{{ $payment->id }}">
                                    <option value="pending" {{ $payment->payment_status == 'pending' ? 'selected' : '' }}>
                                        Pending
                                    </option>
                                    <option value="success" {{ $payment->payment_status == 'success' ? 'selected' : '' }}>
                                        Berhasil
                                    </option>
                                    <option value="paid" {{ $payment->payment_status == 'paid' ? 'selected' : '' }}>
                                        Dibayar
                                    </option>
                                    <option value="failed" {{ $payment->payment_status == 'failed' ? 'selected' : '' }}>
                                        Gagal
                                    </option>
                                </select>
                            </td>
                            <td>{{ $payment->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                <div class="btn-group" role="group">
                                    @if($payment->payment_proof)
                                        <button type="button" class="btn btn-sm btn-info" 
                                                onclick="viewPaymentProof({{ $payment->id }})" title="Lihat Bukti">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    @endif
                                    <button type="button" class="btn btn-sm btn-danger" 
                                            onclick="deletePayment({{ $payment->id }})" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center py-4">
                                <div class="text-muted">
                                    <i class="fas fa-receipt fa-3x mb-3"></i>
                                    <p>Belum ada pembayaran</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <div class="d-flex justify-content-center">
                {{ $payments->links() }}
            </div>
        </div>
    </div>
</div>

<!-- Add Payment Modal -->
<div class="modal fade" id="addPaymentModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Input Pembayaran Manual</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="addPaymentForm" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="booking_id" class="form-label">Booking ID <span class="text-danger">*</span></label>
                            <select name="booking_id" id="booking_id" class="form-control" required>
                                <option value="">Pilih Booking</option>
                                @foreach(\App\Models\Booking::whereDoesntHave('payment')->get() as $booking)
                                    <option value="{{ $booking->id }}">
                                        #{{ $booking->id }} - {{ $booking->user->name ?? 'N/A' }} - {{ $booking->car->brand ?? 'N/A' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="amount" class="form-label">Jumlah <span class="text-danger">*</span></label>
                            <input type="number" name="amount" id="amount" class="form-control" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="payment_method" class="form-label">Metode Pembayaran <span class="text-danger">*</span></label>
                            <select name="payment_method" id="payment_method" class="form-control" required>
                                <option value="">Pilih Metode</option>
                                <option value="whatsapp">WhatsApp</option>
                                <option value="bank_transfer">Transfer Bank</option>
                                <option value="cash">Tunai</option>
                                <option value="other">Lainnya</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="payment_status" class="form-label">Status <span class="text-danger">*</span></label>
                            <select name="payment_status" id="payment_status" class="form-control" required>
                                <option value="success">Berhasil</option>
                                <option value="pending">Pending</option>
                                <option value="failed">Gagal</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="payment_proof" class="form-label">Bukti Pembayaran</label>
                        <input type="file" name="payment_proof" id="payment_proof" class="form-control" accept="image/*">
                        <div class="form-text">Format: JPG, PNG. Maksimal 5MB</div>
                    </div>
                    <div class="mb-3">
                        <label for="notes" class="form-label">Catatan</label>
                        <textarea name="notes" id="notes" class="form-control" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Pembayaran</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Payment Proof Modal -->
<div class="modal fade" id="paymentProofModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Bukti Pembayaran</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <img id="proofImage" src="" alt="Bukti Pembayaran" class="img-fluid">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                <a id="downloadProof" href="#" class="btn btn-primary" download>
                    <i class="fas fa-download"></i> Download
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Delete Payment Modal -->
<div class="modal fade" id="deletePaymentModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Konfirmasi Hapus</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menghapus pembayaran ini?</p>
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle"></i>
                    Tindakan ini tidak dapat dibatalkan!
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <form id="deletePaymentForm" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Update payment status
document.querySelectorAll('.payment-status').forEach(select => {
    select.addEventListener('change', function() {
        const paymentId = this.dataset.paymentId;
        const status = this.value;
        
        fetch(`/admin/finance/payments/${paymentId}/status`, {
            method: 'PATCH',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ status: status })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Status pembayaran berhasil diperbarui!');
                location.reload();
            } else {
                alert('Gagal memperbarui status pembayaran: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Terjadi kesalahan saat memperbarui status pembayaran');
        });
    });
});

// Add payment form
document.getElementById('addPaymentForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    fetch('/admin/finance/payments', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Pembayaran berhasil ditambahkan!');
            location.reload();
        } else {
            alert('Gagal menambahkan pembayaran: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Terjadi kesalahan saat menambahkan pembayaran');
    });
});

// View payment proof
function viewPaymentProof(paymentId) {
    fetch(`/admin/finance/payments/${paymentId}`)
    .then(response => response.json())
    .then(data => {
        if (data.payment_proof) {
            document.getElementById('proofImage').src = `/storage/${data.payment_proof}`;
            document.getElementById('downloadProof').href = `/admin/finance/payments/${paymentId}/download-proof`;
            new bootstrap.Modal(document.getElementById('paymentProofModal')).show();
        } else {
            alert('Bukti pembayaran tidak tersedia');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Terjadi kesalahan saat mengambil bukti pembayaran');
    });
}

// Delete payment
function deletePayment(paymentId) {
    document.getElementById('deletePaymentForm').action = `/admin/finance/payments/${paymentId}`;
    new bootstrap.Modal(document.getElementById('deletePaymentModal')).show();
}
</script>
@endpush
