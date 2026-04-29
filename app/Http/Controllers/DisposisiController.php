<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Disposisi;

class DisposisiController extends Controller
{
    public function index()
    {
        $data = Disposisi::with('surat')->latest()->get();
        return view('disposisi.index', compact('data'));
    }

    public function create($id)
    {
        return view('disposisi.create', ['id' => $id]);
    }

    public function store(Request $request)
    {
    Disposisi::create([
        'surat_masuk_id' => $request->surat_masuk_id,
        'tujuan' => $request->tujuan,
        'isi_disposisi' => $request->isi_disposisi,
        'tanggal' => $request->tanggal
    ]);

    return redirect('/surat-masuk')->with('success', 'Disposisi ditambahkan');
    }
}