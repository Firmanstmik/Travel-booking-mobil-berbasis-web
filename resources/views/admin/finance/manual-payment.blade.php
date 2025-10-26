@extends('layouts.admin')

@section('title', 'Konfirmasi Pembayaran Manual')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Konfirmasi Pembayaran Manual</h1>
            <p class="text-muted">Konfirmasi pembayaran dari WhatsApp atau metode lainnya</p>
        </div>
        <div class="btn-group">
            <a href="{{ route('admin.finance.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali ke Keuangan
            </a>
        </div>
    </div>

    <!-- Pending Bookings -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Booking Menunggu Pembayaran</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Customer</th>
                            <th>Kendaraan</th>
                            <th>Tanggal Booking</th>
                            <th>Total Harga</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse(\App\Models\Booking::whereDoesntHave('payment')->orderBy('created_at', 'desc')->get() as $booking)
                        <tr>
                            <td>{{ $booking->id }}</td>
                            <td>{{ $booking->user->name ?? 'N/A' }}</td>
                            <td>{{ $booking->car->brand ?? 'N/A' }} {{ $booking->car->model ?? '' }}</td>
                            <td>{{ $booking->created_at->format('d/m/Y H:i') }}</td>
                            <td>Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                            <td>
                                <span class="badge bg-warning">{{ ucfirst($booking->status) }}</span>
                            </td>
                            <td>
                                <button type="button" class="btn btn-sm btn-success" 
                                        onclick="confirmPayment({{ $booking->id }}, '{{ $booking->user->name ?? 'N/A' }}', '{{ $booking->car->brand ?? 'N/A' }} {{ $booking->car->model ?? '' }}', {{ $booking->total_price }})">
                                    <i class="fas fa-check"></i> Konfirmasi
                                </button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                <div class="text-muted">
                                    <i class="fas fa-check-circle fa-3x mb-3"></i>
                                    <p>Semua booking sudah memiliki pembayaran</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Recent Manual Payments -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Pembayaran Manual Terbaru</h6>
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
                        @forelse(\App\Models\Payment::whereIn('payment_method', ['whatsapp', 'cash', 'other'])->orderBy('created_at', 'desc')->limit(10)->get() as $payment)
                        <tr>
                            <td>{{ $payment->id }}</td>
                            <td>{{ $payment->booking_id }}</td>
                            <td>{{ $payment->booking->user->name ?? 'N/A' }}</td>
                            <td>{{ $payment->booking->car->brand ?? 'N/A' }} {{ $payment->booking->car->model ?? '' }}</td>
                            <td>Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                            <td>
                                <span class="badge bg-info">{{ ucfirst($payment->payment_method) }}</span>
                            </td>
                            <td>
                                @if($payment->payment_status == 'success')
                                    <span class="badge bg-success">Berhasil</span>
                                @elseif($payment->payment_status == 'pending')
                                    <span class="badge bg-warning">Pending</span>
                                @else
                                    <span class="badge bg-danger">Gagal</span>
                                @endif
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
                                    <p>Belum ada pembayaran manual</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Confirm Payment Modal -->
<div class="modal fade" id="confirmPaymentModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Konfirmasi Pembayaran</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="confirmPaymentForm" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i>
                        <strong>Informasi Booking:</strong>
                        <div id="bookingInfo"></div>
                    </div>
                    
                    <input type="hidden" name="booking_id" id="confirm_booking_id">
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="confirm_amount" class="form-label">Jumlah Pembayaran <span class="text-danger">*</span></label>
                            <input type="number" name="amount" id="confirm_amount" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="confirm_payment_method" class="form-label">Metode Pembayaran <span class="text-danger">*</span></label>
                            <select name="payment_method" id="confirm_payment_method" class="form-control" required>
                                <option value="">Pilih Metode</option>
                                <option value="whatsapp">WhatsApp</option>
                                <option value="cash">Tunai</option>
                                <option value="other">Lainnya</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="confirm_payment_proof" class="form-label">Bukti Pembayaran</label>
                        <input type="file" name="payment_proof" id="confirm_payment_proof" class="form-control" accept="image/*">
                        <div class="form-text">Format: JPG, PNG. Maksimal 5MB</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="confirm_notes" class="form-label">Catatan</label>
                        <textarea name="notes" id="confirm_notes" class="form-control" rows="3" placeholder="Catatan tambahan..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">Konfirmasi Pembayaran</button>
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
// Confirm payment
function confirmPayment(bookingId, customerName, carInfo, totalPrice) {
    document.getElementById('confirm_booking_id').value = bookingId;
    document.getElementById('confirm_amount').value = totalPrice;
    
    document.getElementById('bookingInfo').innerHTML = `
        <strong>Customer:</strong> ${customerName}<br>
        <strong>Kendaraan:</strong> ${carInfo}<br>
        <strong>Total Harga:</strong> Rp ${totalPrice.toLocaleString('id-ID')}
    `;
    
    new bootstrap.Modal(document.getElementById('confirmPaymentModal')).show();
}

// Confirm payment form
document.getElementById('confirmPaymentForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    fetch('/admin/finance/confirm-manual', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Pembayaran berhasil dikonfirmasi!');
            location.reload();
        } else {
            alert('Gagal mengonfirmasi pembayaran: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Terjadi kesalahan saat mengonfirmasi pembayaran');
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
