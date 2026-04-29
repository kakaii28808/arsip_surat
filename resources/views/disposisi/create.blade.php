@extends('layouts.app')

@section('content')

<div class="container mt-4">

    <div class="card shadow border-0 rounded-4 p-4">
        <h3 class="mb-4 fw-bold">Tambah Disposisi</h3>

        <form action="/disposisi" method="POST">
            @csrf

            <input type="hidden" name="surat_masuk_id" value="{{ $id }}">

            <div class="mb-3">
                <label class="form-label">Tujuan Disposisi</label>
                <input type="text" name="tujuan" class="form-control"
                       placeholder="Contoh: Sekretaris / Bagian Keuangan / Staff TU" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Isi Disposisi</label>
                <textarea name="isi_disposisi" class="form-control" rows="4"
                          placeholder="Contoh: Mohon ditindaklanjuti dan diproses secepatnya." required></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Tanggal Disposisi</label>
                <input type="date" name="tanggal" class="form-control" required>
            </div>

            <button class="btn btn-success px-4">Simpan</button>
            <a href="/surat-masuk" class="btn btn-secondary">Kembali</a>

        </form>
    </div>

</div>

@endsection