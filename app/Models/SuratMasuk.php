<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SuratMasuk extends Model
{
    protected $table = 'surat_masuk';

    protected $fillable = [
        'no_surat','tanggal','pengirim','perihal','file','user_id'
    ];

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function disposisi(){
        return $this->hasMany(Disposisi::class);
    }
}