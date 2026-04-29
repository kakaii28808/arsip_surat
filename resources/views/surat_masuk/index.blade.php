@extends('layouts.app')

@section('content')

<h3 class="mb-3">📥 Surat Masuk</h3>

<a href="/surat-masuk/create" class="btn btn-primary mb-3">
    + Tambah
</a>

<table class="table table-bordered">

<tr>
    <th>No</th>
    <th>No Surat</th>
    <th>Pengirim</th>
    <th>Aksi</th>
</tr>

@foreach($data as $d)
<tr>
    <td>{{ $loop->iteration }}</td>
    <td>{{ $d->no_surat }}</td>
    <td>{{ $d->pengirim }}</td>

    <td>
        <a href="/surat-masuk/{{ $d->id }}" class="btn btn-info btn-sm">Detail</a>

        <a href="/surat-masuk/{{ $d->id }}/edit" class="btn btn-warning btn-sm">Edit</a>

        <form method="POST" action="/surat-masuk/{{ $d->id }}" style="display:inline">
            @csrf
            @method('DELETE')

            <button class="btn btn-danger btn-sm">
                Hapus
            </button>
        </form>

        <a href="/disposisi/create/{{ $d->id }}" class="btn btn-success btn-sm">
            Disposisi
        </a>
    </td>
</tr>
@endforeach

</table>

@endsection