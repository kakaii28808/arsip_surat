<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SuratKeluar extends Model
{
    protected $table = 'surat_keluar';

    protected $fillable = [
        'no_surat','tanggal','tujuan','perihal','file','user_id'
    ];

    public function user(){
        return $this->belongsTo(User::class);
    }
}