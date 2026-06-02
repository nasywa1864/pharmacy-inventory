<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Stok extends Model
{
    protected $table = 'stoks';
    protected $guarded = ['id'];
    protected $fillable = [
        'obat_id',
        'tanggal_masuk',
        'tanggal_kadaluarsa',
        'jumlah_stok',
    ];

    public function obat()
    {
        return $this->belongsTo(Obat::class, 'obat_id');
    }
}