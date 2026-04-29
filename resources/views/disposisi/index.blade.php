@extends('layouts.app')

@section('content')

<h3 class="mb-4">📌 Data Disposisi</h3>

<table class="table table-hover align-middle">
    <thead class="table-primary">
        <tr>
            <th>No</th>
            <th>No Surat</th>
            <th>Pengirim</th>
            <th>Tujuan</th>
            <th>Isi Disposisi</th>
            <th>Tanggal</th>
        </tr>
    </thead>

    <tbody>
        @foreach($data as $d)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $d->surat->no_surat }}</td>
            <td>{{ $d->surat->pengirim }}</td>
            <td>{{ $d->tujuan }}</td>
            <td>{{ $d->isi_disposisi }}</td>
            <td>{{ $d->tanggal }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection