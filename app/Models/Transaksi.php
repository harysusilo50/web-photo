<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    use HasFactory;

    protected $fillable = ['customer_id', 'paket_id', 'no_transaksi', 'nominal', 'kode_unik', 'status', 'start_date', 'end_date', 'deskripsi', 'trx_valid_until','bukti_pembayaran'];
    protected $append = ['format_nominal', 'total_hari','img_bukti_pembayaran'];

    public function getImgBuktiPembayaranAttribute()
    {
        return asset('/storage/payment_proofs/' . $this->bukti_pembayaran);
    }

    public function getFormatNominalAttribute()
    {
        return number_format($this->nominal, 0, ',', '.');
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'id');
    }

    public function paket()
    {
        return $this->belongsTo(Paket::class, 'paket_id', 'id');
    }

    public function getTotalHariAttribute()
    {
        $start = Carbon::parse($this->start_date);
        $end   = Carbon::parse($this->end_date);

        return $start->diffInDays($end);
    }
}
