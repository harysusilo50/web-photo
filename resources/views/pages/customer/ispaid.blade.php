<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran Diterima - GTS Photoshoot</title>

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
            background-color: #198754;
            /* Green for success */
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

        .payment-proof-img {
            max-width: 100%;
            height: auto;
            border-radius: 8px;
            border: 1px solid #dee2e6;
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="card confirmation-card mx-auto rounded-0">
            <div class="card-header text-center py-3 rounded-0">
                <h4 class="mb-0"><i class="ti ti-circle-check me-2"></i>Pembayaran Diterima</h4>
            </div>
            <div class="card-body p-4">
                <p class="text-center">
                    Terima kasih! Kami telah menerima bukti pembayaran untuk pesanan <strong>{{ $transaksi->no_transaksi }}</strong>.
                </p>
                <p class="text-center text-muted">
                    Tim kami akan segera melakukan verifikasi. Anda akan menerima notifikasi selanjutnya setelah pembayaran dikonfirmasi.
                </p>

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
                        <strong>Total Pembayaran</strong>
                        <span class="fw-bold">Rp {{ number_format($transaksi->nominal, 0, ',', '.') }}</span>
                    </li>
                </ul>

                <h5 class="mt-4">Bukti Pembayaran Anda</h5>
                <div class="text-center mt-3">
                    <img src="{{ $transaksi->img_bukti_pembayaran }}" alt="Bukti Pembayaran" class="payment-proof-img">
                </div>

                <div class="text-center mt-4">
                    <a href="{{ route('company.profile') }}" class="btn btn-dark">Kembali ke Beranda</a>
                </div>

            </div>
        </div>
    </div>

    @include('sweetalert::alert')
    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>