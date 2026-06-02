<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailTransaksi extends Model
{
    protected $table = 'detail_transaksis';
    protected $guarded = ['id'];
    protected $fillable = [
        'transaksi_id',
        'obat_id',
        'jumlah_item',
        'subtotal',
    ];

    protected $keyType = 'int';

    public $incrementing = true;

    public function transaksi()
    {
        return $this->belongsTo(Transaksi::class, 'transaksi_id');
    }

    public function obat()
    {
        return $this->belongsTo(Obat::class, 'obat_id');
    }
}