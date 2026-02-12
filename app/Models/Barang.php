<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $table = 'barangs';
    protected $primaryKey = 'Kode_Barang';
    public $timestamps = false;
    protected $fillable = ['Kode_Barang', 'Nama_Barang', 'Harga_Barang'];
    public $incrementing = false;
}
