<?php

namespace App\Http\Controllers;

use App\Models\SuratMasuk;
use App\Models\SuratKeluar;
use App\Models\Disposisi;

class DashboardController extends Controller
{
    public function index()
    {
        $masuk  = SuratMasuk::count();
        $keluar = SuratKeluar::count();

        $grafikMasuk = [];
        $grafikKeluar = [];

        for($i=1; $i<=12; $i++){

            $grafikMasuk[] = SuratMasuk::whereMonth('tanggal',$i)->count();
            $grafikKeluar[] = SuratKeluar::whereMonth('tanggal',$i)->count();

        }

        $aktivitas = collect();

        foreach(SuratMasuk::latest()->take(3)->get() as $item){
            $aktivitas->push([
                'text' => '📥 Surat Masuk ditambahkan : '.$item->no_surat,
                'time' => $item->created_at
            ]);
        }

        foreach(SuratKeluar::latest()->take(3)->get() as $item){
            $aktivitas->push([
                'text' => '📤 Surat Keluar ditambahkan : '.$item->no_surat,
                'time' => $item->created_at
            ]);
        }

        foreach(Disposisi::latest()->take(3)->get() as $item){
            $aktivitas->push([
                'text' => '📌 Disposisi baru dibuat',
                'time' => $item->created_at
            ]);
        }

        $aktivitas = $aktivitas->sortByDesc('time')->take(5);

        return view('dashboard.index', compact(
            'masuk',
            'keluar',
            'grafikMasuk',
            'grafikKeluar',
            'aktivitas'
        ));
    }
}