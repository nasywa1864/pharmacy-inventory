<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Stok;

class Obat extends Model
{
    protected $table = 'obats';
    protected $guarded = ['id'];
    protected $fillable = [
        'kode_obat',
        'nama_obat',
        'kategori',
        'satuan',
        'harga',
    ];

    protected $keyType = 'int';
    public $incrementing = true;

    public function stok()
    {
        return $this->hasMany(Stok::class, 'obat_id');
    }

    public function detailTransaksis()
    {
        return $this->hasMany(DetailTransaksi::class, 'obat_id');
    }
}
