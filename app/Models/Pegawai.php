<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pegawai extends Model
{
    protected $table = 'pegawai';

    protected $primaryKey = 'id_pegawai';

    public $timestamps = false;

    protected $fillable = [
        'nama_pegawai',
    ];

    // Relasi ke tabel admin
    public function admin()
    {
        return $this->hasMany(
            Admin::class,
            'pegawai_id',
            'id_pegawai'
        );
    }
}