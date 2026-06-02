<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    protected $table = 'pelanggans';
    protected $guarded = ['id'];
    protected $fillable = [
        'nama_pelanggan',
        'jenis_kelamin',
        'alamat',
        'no_telp',
    ];

    protected $keyType = 'int';
    public $incrementing = true;
}
