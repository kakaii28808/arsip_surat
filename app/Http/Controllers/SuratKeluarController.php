<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\SuratKeluar;

class SuratKeluarController extends Controller
{
    public function index(){
        $data = SuratKeluar::latest()->get();
        return view('surat_keluar.index', compact('data'));
    }

    public function create(){
        return view('surat_keluar.create');
    }

    public function store(Request $request){
        $file = $request->file('file') 
            ? $request->file('file')->store('surat/keluar','public') 
            : null;

        SuratKeluar::create([
            'no_surat'=>$request->no_surat,
            'tanggal'=>$request->tanggal,
            'tujuan'=>$request->tujuan,
            'perihal'=>$request->perihal,
            'file'=>$file,
            'user_id' => Auth::id()
        ]);

        return redirect('/surat-keluar')->with('success','Data berhasil ditambah');
    }

    public function edit($id){
        $data = SuratKeluar::findOrFail($id);
        return view('surat_keluar.edit', compact('data'));
    }

    public function update(Request $request, $id){
        $data = SuratKeluar::findOrFail($id);

        $data->update($request->all());

        return redirect('/surat-keluar')->with('success','Data diupdate');
    }

    public function destroy($id){
        SuratKeluar::findOrFail($id)->delete();
        return back()->with('success','Data dihapus');
    }
}