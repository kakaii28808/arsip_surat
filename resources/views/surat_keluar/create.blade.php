@extends('layouts.app')

@section('content')

<div class="container mt-4">

    <div class="card shadow border-0 rounded-4 p-4">
        <h3 class="mb-4 fw-bold">Tambah Surat Keluar</h3>

        <form action="/surat-keluar" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nomor Surat</label>
                <input type="text" name="no_surat" class="form-control"
                       placeholder="Contoh: 002/SK/IV/2026" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Tanggal Surat</label>
                <input type="date" name="tanggal" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Tujuan</label>
                <input type="text" name="tujuan" class="form-control"
                       placeholder="Contoh: Dinas Pendidikan Kota" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Perihal</label>
                <input type="text" name="perihal" class="form-control"
                       placeholder="Contoh: Permohonan Kerjasama" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Upload File Surat</label>
                <input type="file" name="file" class="form-control">
                <small class="text-muted">Format: PDF / DOCX / JPG / PNG</small>
            </div>

            <button class="btn btn-success px-4">Simpan</button>
            <a href="/surat-keluar" class="btn btn-secondary">Kembali</a>

        </form>

    </div>

</div>

@endsection