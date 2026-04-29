# 📂 FILE: `resources/views/surat_masuk/create.blade.php`

### Ganti isi form jadi ini (sudah ada placeholder jelas):

```php
@extends('layouts.app')

@section('content')

<div class="container mt-4">

    <div class="card shadow border-0 rounded-4 p-4">
        <h3 class="mb-4 fw-bold">Tambah Surat Masuk</h3>

        <form action="/surat-masuk" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nomor Surat</label>
                <input type="text" name="no_surat" class="form-control"
                       placeholder="Contoh: 001/SM/IV/2026" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Tanggal Surat</label>
                <input type="date" name="tanggal" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Pengirim</label>
                <input type="text" name="pengirim" class="form-control"
                       placeholder="Contoh: Dinas Pendidikan Kota" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Perihal</label>
                <input type="text" name="perihal" class="form-control"
                       placeholder="Contoh: Undangan Rapat Koordinasi" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Upload File Surat</label>
                <input type="file" name="file" class="form-control">
                <small class="text-muted">Format: PDF / DOCX / JPG / PNG</small>
            </div>

            <button class="btn btn-primary px-4">Simpan</button>
            <a href="/surat-masuk" class="btn btn-secondary">Kembali</a>

        </form>
    </div>

</div>

@endsection
```
