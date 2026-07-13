<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Paket extends Model
{
    use HasFactory;

    protected $fillable = ['nama', 'harga', 'img', 'deskripsi'];
    protected $append = ['format_img','format_harga'];

    public function getFormatImgAttribute()
    {
        return asset('/storage/paket/' . $this->img);
    }

    public function getFormatHargaAttribute()
    {
        return number_format($this->harga, 0, ',', '.');
    }
}
