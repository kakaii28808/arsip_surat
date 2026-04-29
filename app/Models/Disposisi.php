<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Disposisi extends Model
{
    protected $table = 'disposisi';

    protected $fillable = [
        'surat_masuk_id','tujuan','isi_disposisi','tanggal'
    ];

    public function surat(){
        return $this->belongsTo(SuratMasuk::class,'surat_masuk_id');
    }
}