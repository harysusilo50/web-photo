<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Pesanan - GTS Photoshoot</title>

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
    </style>
</head>

<body>

    <div class="container">
        <div class="card confirmation-card mx-auto rounded-0">
            <div class="card-header text-center py-3 rounded-0">
                <h4 class="mb-0">Konfirmasi Pesanan Anda</h4>
            </div>
            <div class="card-body p-4">
                <p class="text-center text-muted">Harap periksa kembali detail pesanan Anda sebelum melanjutkan.</p>

                <ul class="list-group list-group-flush my-4">
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <strong>Paket Dipilih</strong>
                        <div class="card rounded-0" style="max-width: 240px;">
                            <div class="row g-0">
                                <div class="col-md-4">
                                    <img src="{{ $requestData['paket']->format_img }}" class="img-fluid rounded-0"
                                        alt="{{ $requestData['paket']->nama }}">
                                </div>
                                <div class="col-md-8">
                                    <div class="card-body py-1">
                                        <p class="fw-bold mb-1">{{ $requestData['paket']->nama }}</p>
                                        <small class="text-body-secondary">Rp
                                            {{ $requestData['paket']->format_harga }} </small>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <strong>Nama Pemesan</strong>
                        <span>{{ $requestData['nama'] }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <strong>Email</strong>
                        <span>{{ $requestData['email'] }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <strong>No HP/Whatsapp</strong>
                        <span>{{ $requestData['no_hp'] }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <strong>Tanggal Booking</strong>
                        <span>{{ $requestData['start_date_formated'] }} <br> s/d
                            {{ $requestData['end_date_formated'] }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <strong>Durasi</strong>
                        <span>{{ $requestData['total_hari'] }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <strong>Total Harga</strong>
                        <span class="fw-bold">Rp {{ $requestData['paket']->format_harga }}</span>
                    </li>
                    <li class="list-group-item">
                        <strong>Pesan/Catatan</strong>
                        <p class="text-muted mt-1 mb-0">{{ $requestData['deskripsi'] }}</p>
                    </li>
                </ul>
                <div class="d-grid gap-2 d-sm-flex justify-content-center">
                    <a href="{{ route('company.profile') }}" class="btn btn-outline-secondary">Batalkan</a>
                    <button type="button" class="btn btn-dark" data-bs-toggle="modal"
                        data-bs-target="#confirmationModal">
                        Lanjutkan & Pesan
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Konfirmasi -->
    <div class="modal fade" id="confirmationModal" tabindex="-1" aria-labelledby="confirmationModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-0">
                <div class="modal-header">
                    <h5 class="modal-title" id="confirmationModalLabel">Konfirmasi Pemesanan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('createPaymentBilling') }}" method="POST" id="booking-confirmation-form">
                    @csrf
                    <input type="hidden" name="requestDataToken" value="{{ $token }}" class="d-none" required>
                    <div class="modal-body">
                        Apakah Anda yakin semua data sudah benar dan ingin melanjutkan pemesanan?
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Periksa
                            Kembali</button>
                        <button type="submit" class="btn btn-dark">Ya, Lanjutkan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @include('layout.js')
</body>

</html>
