@extends('layouts.app')

@section('content')

<div class="container mt-4">

    <div class="card shadow border-0 rounded-4 p-4 mb-4">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold mb-0">Detail Surat</h3>

            <a href="/surat-masuk" class="btn btn-secondary">
                ← Kembali
            </a>
        </div>

        <div class="row g-4">

            <div class="col-md-6">
                <div class="bg-light rounded-4 p-3 h-100">
                    <small class="text-muted">Nomor Surat</small>
                    <h5>{{ $surat->no_surat }}</h5>
                </div>
            </div>

            <div class="col-md-6">
                <div class="bg-light rounded-4 p-3 h-100">
                    <small class="text-muted">Tanggal</small>
                    <h5>{{ $surat->tanggal }}</h5>
                </div>
            </div>

            <div class="col-md-6">
                <div class="bg-light rounded-4 p-3 h-100">
                    <small class="text-muted">Pengirim</small>
                    <h5>{{ $surat->pengirim }}</h5>
                </div>
            </div>

            <div class="col-md-6">
                <div class="bg-light rounded-4 p-3 h-100">
                    <small class="text-muted">Perihal</small>
                    <h5>{{ $surat->perihal }}</h5>
                </div>
            </div>

        </div>

    </div>



    @if($surat->file)

    @php
        $ext = pathinfo($surat->file, PATHINFO_EXTENSION);
    @endphp

    <div class="card shadow border-0 rounded-4 p-4 mb-4">

        <h4 class="fw-bold mb-3">File Lampiran</h4>

        <div class="d-flex justify-content-between align-items-center bg-light rounded-4 p-3">

            <div>
                <h5 class="mb-1">
                    @if($ext == 'pdf')
                        PDF File
                    @elseif($ext == 'docx' || $ext == 'doc')
                        Word Document
                    @elseif($ext == 'jpg' || $ext == 'png')
                        Gambar
                    @else
                        📄 File Dokumen
                    @endif
                </h5>

                <small class="text-muted">{{ basename($surat->file) }}</small>
            </div>

            <div>

    <a href="/lihat-surat/{{ $surat->id }}" target="_blank" class="btn btn-primary me-2">
        Lihat File
    </a>

    <a href="{{ url('download-surat/'.$surat->id) }}" class="btn btn-success">
    Download
</a>

            </div>

        </div>

    </div>

    @endif



    <div class="card shadow border-0 rounded-4 p-4">

        <h4 class="fw-bold mb-3">Data Disposisi</h4>

        @if($surat->disposisi->count() > 0)

        <div class="table-responsive">
            <table class="table table-hover">

                <tr>
                    <th>No</th>
                    <th>Tujuan</th>
                    <th>Isi</th>
                    <th>Tanggal</th>
                </tr>

                @foreach($surat->disposisi as $d)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $d->tujuan }}</td>
                    <td>{{ $d->isi_disposisi }}</td>
                    <td>{{ $d->tanggal }}</td>
                </tr>
                @endforeach

            </table>
        </div>

        @else

        <div class="alert alert-warning mb-0">
            Belum ada disposisi.
        </div>

        @endif

    </div>

</div>

@endsection