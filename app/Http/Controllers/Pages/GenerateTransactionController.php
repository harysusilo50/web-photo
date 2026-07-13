<?php

namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Controller;
use App\Mail\BillingPaymentEmail;
use App\Models\Customer;
use App\Models\Paket;
use App\Models\Transaksi;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use RealRashid\SweetAlert\Facades\Alert;

class GenerateTransactionController extends Controller
{
    public function redirectPage(Request $request)
    {
        $requestData = json_decode(base64_decode($request->token), true);
        $totalHari = $this->calculateDays($requestData['start_date'], $requestData['end_date']);
        $selectedPaket = Paket::select('id', 'nama', 'harga', 'img')->findOrFail($requestData['paket_id']);
        $convertedDate = $this->convertDate($requestData['start_date'], $requestData['end_date']);
        $requestData = array_merge($requestData, ['total_hari' => $totalHari . ' Hari', 'paket' => $selectedPaket], $convertedDate);
        $token = base64_encode(json_encode($requestData));
        return view('pages.customer.confirmation', compact('requestData', 'token'));
    }

    public function createPaymentBilling(Request $request)
    {
        $requestData = json_decode(base64_decode($request->requestDataToken), true);
        try {
            DB::beginTransaction();
            $customer = Customer::updateOrCreate(
                [
                    'email' => $requestData['email']
                ],
                [
                    'nama' => $requestData['nama'],
                    'no_telp' => $requestData['no_hp'],

                ]
            );

            $paket = Paket::find($requestData['paket_id']);

            if (empty($paket)) {
                throw new Exception("Layanan/Paket tidak ditemukan", 1);
            }

            $kode_unik = rand(100, 999);
            $no_trx = 'INV' . now()->format('YmdHis') . '' . $kode_unik;
            $nominal = $paket->harga + $kode_unik;
            $status = 'unpaid';
            $validBilling = now()->addMinutes(15);

            $transaksi = Transaksi::create([
                'customer_id' => $customer->id,
                'paket_id' => $paket->id,
                'no_transaksi' => $no_trx,
                'nominal' => $nominal,
                'kode_unik' => $kode_unik,
                'status' => $status,
                'start_date' => $requestData['start_date'],
                'end_date' => $requestData['end_date'],
                'deskripsi' => $requestData['deskripsi'],
                'trx_valid_until' => $validBilling
            ]);

            Mail::to($requestData['email'])->send(
                new BillingPaymentEmail($transaksi->with('customer', 'paket')->first(), base64_encode($transaksi->no_transaksi))
            );

            DB::commit();
            $transaksi = $transaksi->with('paket', 'customer')->get()->first();
            return redirect()->route('payment.confirmation' , ['transaksi' => $transaksi]);
        } catch (\Throwable $th) {
            DB::rollBack();
            dd($th);
            Alert::error('Failed', $th->getMessage());
            return redirect()->back();
        }
    }

    public function paymentConfirmation(Request $request)
    {
        $token = base64_decode($request->token);
        $transaksi = Transaksi::with('paket', 'customer')->where('no_transaksi', $token)->first();
        if (empty($transaksi)) {
            Alert::error('Not Found', 'Transaksi tidak ditemukan');
            return redirect()->route('company.profile');
        }

        $checkIsExpired = now() > $transaksi->trx_valid_until;
        $checkIsPaid = !empty($transaksi->bukti_pembayaran);

        if ($checkIsExpired && !$checkIsPaid) {
            Alert::info('Expired', 'Transaksi telah kadaluwarsa/melewati batas waktu pembayaran');
            return redirect()->route('company.profile');
        }

        if ($checkIsPaid) {
            return view('pages.customer.ispaid', compact('transaksi'));
        }

        return view('pages.customer.payment', compact('transaksi'));
    }

    public function uploadPaymentProof(Request $request)
    {
        $request->validate([
            'transaksi_id' => ['required', 'exists:transaksis,id'],
            'bukti_pembayaran' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        try {
            $transaksi = Transaksi::findOrFail($request->transaksi_id);
            $file = $request->file('bukti_pembayaran');
            $filename = 'payment_proof_' . $transaksi->no_transaksi . '_' . time() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('public/payment_proofs', $filename);

            $transaksi->bukti_pembayaran = $filename;
            $transaksi->status = 'paid';
            $transaksi->save();

            Alert::success('Success', 'Bukti pembayaran berhasil diunggah. Kami akan segera melakukan verifikasi.');
            return redirect()->route('payment.confirmation', ['token' => base64_encode($transaksi->no_transaksi)]);
        } catch (\Throwable $th) {
            Log::error($th);
            Alert::error('Failed', 'Gagal mengunggah bukti pembayaran. Silakan coba lagi.');
            return redirect()->back();
        }
    }

    private function calculateDays($start_date, $end_date)
    {
        $start = Carbon::parse($start_date);
        $end   = Carbon::parse($end_date);

        return $start->diffInDays($end);
    }

    private function convertDate($start_date, $end_date)
    {
        $start = Carbon::createFromFormat('Y-m-d', $start_date)
            ->locale('id')
            ->translatedFormat('l, d F Y');

        $end = Carbon::createFromFormat('Y-m-d', $end_date)
            ->locale('id')
            ->translatedFormat('l, d F Y');
        return ['start_date_formated' => $start, 'end_date_formated' => $end];
    }
}
