<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Pembayaran - GTS Photoworks</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Tabler Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;700&display=swap"
        rel="stylesheet">

    <!-- Custom CSS -->
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8f9fa;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 2rem 0;
        }

        .confirmation-card {
            max-width: 700px;
            width: 100%;
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 25px rgba(0, 0, 0, 0.1);
        }

        .card-header {
            background-color: #212529;
            color: white;
            border-top-left-radius: 10px;
            border-top-right-radius: 10px;
        }

        .list-group-item {
            border-left: none;
            border-right: none;
        }

        .list-group-item strong {
            color: #495057;
        }

        .btn {
            border-radius: 0;
        }

        .total-payment {
            font-size: 1.5rem;
            font-weight: bold;
            color: #dc3545;
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="card confirmation-card mx-auto rounded-0">
            <div class="card-header text-center py-3 rounded-0">
                <h4 class="mb-0">Konfirmasi Pembayaran</h4>
            </div>
            <div class="card-body p-4">
                <p class="text-center text-muted">
                    Selesaikan pembayaran untuk pesanan dengan nomor <strong>{{ $transaksi->no_transaksi }}</strong>.
                </p>

                <div class="text-center my-4">
                    <p class="mb-1">Total Pembayaran</p>
                    <h3 class="total-payment">Rp {{ number_format($transaksi->nominal, 0, ',', '.') }}</h3>
                    <small class="text-muted">Batas waktu pembayaran:
                        {{ \Carbon\Carbon::parse($transaksi->trx_valid_until)->isoFormat('dddd, D MMMM Y, HH:mm') }}
                        WIB</small>
                </div>

                <ul class="list-group list-group-flush my-4">
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <strong>Paket Dipilih</strong>
                        <span>{{ $transaksi->paket->nama }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <strong>Nama Pemesan</strong>
                        <span>{{ $transaksi->customer->nama }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <strong>Tanggal Booking</strong>
                        <span>{{ \Carbon\Carbon::parse($transaksi->start_date)->isoFormat('D MMM Y') }} -
                            {{ \Carbon\Carbon::parse($transaksi->end_date)->isoFormat('D MMM Y') }}</span>
                    </li>
                </ul>

                <div class="alert alert-info">
                    <h5 class="alert-heading">Informasi Rekening Pembayaran</h5>
                    <p>Silakan lakukan transfer ke rekening berikut:</p>
                    <hr>
                    <p class="mb-0">
                        <strong>Bank BNI</strong><br>
                        No. Rekening: <strong>1313619029</strong><br>
                        Atas Nama: <strong>I Gede Eka Pahlguna</strong>
                    </p>
                </div>

                <h5 class="mt-4">Unggah Bukti Pembayaran</h5>
                <p class="text-muted">
                    Setelah melakukan pembayaran, silakan unggah bukti transfer Anda di sini.
                    Format file yang didukung: JPG, JPEG, PNG (Maks. 2MB).
                </p>

                <form action="{{ route('payment.upload') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="transaksi_id" value="{{ $transaksi->id }}">
                    <div class="mb-3">
                        <input class="form-control" type="file" name="bukti_pembayaran" id="bukti_pembayaran"
                            required>
                        @error('bukti_pembayaran')
                            <div class="text-danger mt-1 small">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-dark">
                            <i class="ti ti-upload me-1"></i>
                            Unggah dan Konfirmasi
                        </button>
                    </div>
                </form>

                <div class="text-center mt-3">
                    <a href="{{ route('company.profile') }}" class="btn btn-link text-secondary">Kembali ke Beranda</a>
                </div>

            </div>
        </div>
    </div>

    @include('sweetalert::alert')
    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
