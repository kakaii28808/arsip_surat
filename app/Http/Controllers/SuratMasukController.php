<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\SuratMasuk;

class SuratMasukController extends Controller
{
    public function index(){
        $data = SuratMasuk::latest()->get();
        return view('surat_masuk.index', compact('data'));
    }

    public function create(){
        return view('surat_masuk.create');
    }

    public function store(Request $request){

    if($request->hasFile('file')){

        $fileUpload = $request->file('file');

        $namaFile = $fileUpload->getClientOriginalName();

        $file = $fileUpload->storeAs('surat/masuk', $namaFile, 'public');

    }else{
        $file = null;
    }

    SuratMasuk::create([
        'no_surat'  => $request->no_surat,
        'tanggal'   => $request->tanggal,
        'pengirim'  => $request->pengirim,
        'perihal'   => $request->perihal,
        'file'      => $file,
        'user_id'   => Auth::id()
    ]);

    return redirect('/surat-masuk')->with('success','Data berhasil ditambah');
}

    public function show($id){
        $surat = SuratMasuk::with('disposisi')->findOrFail($id);
        return view('surat_masuk.detail', compact('surat'));
    }

    public function edit($id){
        $data = SuratMasuk::findOrFail($id);
        return view('surat_masuk.edit', compact('data'));
    }

    public function update(Request $request, $id){
        $data = SuratMasuk::findOrFail($id);
        $data->update($request->all());

        return redirect('/surat-masuk')->with('success','Data diupdate');
    }

    public function destroy($id){
        SuratMasuk::findOrFail($id)->delete();
        return back()->with('success','Data dihapus');
    }

    public function lihat($id)
{
    $surat = SuratMasuk::findOrFail($id);

    $path = storage_path('app/public/'.$surat->file);

    return response()->file($path);
}

public function download($id)
{
    $surat = SuratMasuk::findOrFail($id);
    $path = public_path('storage/' . $surat->file);

    return response()->download($path);
}
}