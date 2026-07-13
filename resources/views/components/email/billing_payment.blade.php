<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informasi Pembayaran</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
        }

        .container {
            width: 100%;
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 8px;
            overflow: hidden;
        }

        .header {
            background-color: #212529;
            color: white;
            padding: 20px;
            text-align: center;
        }

        .content {
            padding: 25px;
        }

        .content-table {
            width: 100%;
            border-collapse: collapse;
        }

        .content-table td {
            padding: 8px 0;
            vertical-align: top;
        }

        .button {
            display: inline-block;
            background: #007bff;
            color: white;
            padding: 12px 20px;
            text-decoration: none;
            border-radius: 5px;
            text-align: center;
        }

        .footer {
            padding: 20px;
            text-align: center;
            font-size: 12px;
            color: #6c757d;
        }

        @media screen and (max-width: 600px) {
            .content {
                padding: 15px;
            }

            .content-table td {
                display: block;
                width: 100%;
                padding: 5px 0;
            }

            .content-table strong {
                display: block;
                margin-bottom: 5px;
            }
        }
    </style>
</head>

<body style="margin: 0; padding: 0; font-family: Arial, sans-serif; background-color: #f8f9fa;">
    <table width="100%" border="0" cellspacing="0" cellpadding="0" style="background-color: #f8f9fa;">
        <tr>
            <td align="center" style="padding: 20px 0;">
                <div class="container">
                    <div class="header">
                        <h1 style="margin: 0; font-size: 24px;">Informasi Pembayaran</h1>
                    </div>
                    <div class="content">
                        <h2 style="color:#333; margin-top:0;">Halo {{ $transaksi->customer->nama }},</h2>
                        <p style="color:#555; line-height: 1.5;">
                            Terima kasih telah melakukan pemesanan. Berikut kami sampaikan informasi pembayaran untuk
                            pesanan Anda dengan nomor <strong>{{ $transaksi->no_transaksi }}</strong>.
                        </p>

                        <h3 style="margin-top:30px; color:#444; border-bottom: 2px solid #eee; padding-bottom: 10px;">
                            🛒 Detail Pesanan</h3>
                        <table class="content-table">
                            <tr>
                                <td style="width: 150px;"><strong>Paket Dipilih</strong></td>
                                <td>
                                    <table border="0" cellspacing="0" cellpadding="0">
                                        <tr>
                                            <td style="padding-right: 10px;">
                                                <img src="{{ asset($transaksi->paket->img) }}" width="80"
                                                    alt="{{ $transaksi->paket->nama }}" style="border-radius: 4px;">
                                            </td>
                                            <td>
                                                <strong
                                                    style="font-size: 16px;">{{ $transaksi->paket->nama }}</strong><br>
                                                <span style="color: #6c757d;">Rp
                                                    {{ number_format($transaksi->paket->harga, 0, ',', '.') }}</span>
                                            </td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Tanggal Booking</strong></td>
                                <td>{{ \Carbon\Carbon::parse($transaksi->start_date)->isoFormat('dddd, D MMMM Y') }}
                                    -
                                    {{ \Carbon\Carbon::parse($transaksi->end_date)->isoFormat('dddd, D MMMM Y') }}
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Durasi</strong></td>
                                <td>{{ $transaksi->total_hari }} Hari</td>
                            </tr>
                            <tr>
                                <td><strong>Pesan/Catatan</strong></td>
                                <td style="color: #555;">{{ $transaksi->deskripsi ?: '-' }}</td>
                            </tr>
                        </table>

                        <h3 style="margin-top:30px; color:#444; border-bottom: 2px solid #eee; padding-bottom: 10px;">
                            💰 Rincian Biaya</h3>
                        <table class="content-table">
                            <tr>
                                <td>Harga Paket</td>
                                <td align="right">Rp
                                    {{ number_format($transaksi->paket->harga, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <td>Kode Unik</td>
                                <td align="right">{{ $transaksi->kode_unik }}</td>
                            </tr>
                            <tr>
                                <td style="border-top: 1px solid #eee; padding-top: 10px;">
                                    <strong>Total Pembayaran</strong>
                                </td>
                                <td align="right" style="border-top: 1px solid #eee; padding-top: 10px;">
                                    <strong style="font-size:18px; color: #dc3545;">Rp
                                        {{ number_format($transaksi->nominal, 0, ',', '.') }}</strong>
                                </td>
                            </tr>
                        </table>

                        <h3 style="margin-top:30px; color:#444; border-bottom: 2px solid #eee; padding-bottom: 10px;">
                            🏦 Informasi Pembayaran</h3>
                        <p style="color:#555; line-height: 1.5;">
                            Mohon selesaikan pembayaran sebelum
                            <strong>{{ \Carbon\Carbon::parse($transaksi->trx_valid_until)->isoFormat('dddd, D MMMM Y, HH:mm') }}</strong>
                            WIB.
                        </p>
                        <p style="color:#555; line-height: 1.5;">
                            Silakan lakukan transfer ke salah satu rekening berikut:
                        </p>

                        <div style="background-color: #f8f9fa; padding: 15px; border-radius: 5px;">
                            <p style="margin: 0; line-height: 1.6;">
                                <strong>Bank BNI</strong>
                                <br> No. Rekening: <strong>1313619029</strong>
                                <br> Atas Nama: <strong>I Gede Eka Pahlguna</strong>
                            </p>
                        </div>

                        <p style="margin-top:25px; color:#555; line-height: 1.5;">
                            Setelah melakukan transfer, silakan unggah bukti pembayaran melalui tautan di bawah ini
                            untuk mempercepat proses verifikasi.
                        </p>

                        <p style="text-align:center; margin:30px 0;">
                            <a href="
                            {{ route('payment.confirmation', ['token' => $paymentUrl]) }}
                             " class="button" style="color: white">
                                Halaman Pembayaran
                            </a>
                        </p>

                        <p style="color:#555; line-height: 1.5;">
                            Jika ada pertanyaan, jangan ragu untuk menghubungi kami.
                        </p>

                        <p style="color:#555; line-height: 1.5;">Terima kasih,<br>
                            <strong>Tim GTS Photoworks</strong>
                        </p>
                    </div>
                    <div class="footer">
                        &copy; {{ date('Y') }} GTS Photoworks. All rights reserved.
                    </div>
                </div>
            </td>
        </tr>
    </table>
</body>

</html>
