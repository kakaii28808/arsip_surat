@extends('layouts.app')

@section('content')

<h3 class="mb-3">Surat Keluar</h3>

<a href="/surat-keluar/create" class="btn btn-primary mb-3">+ Tambah</a>

<table class="table table-bordered">
<tr>
    <th>No</th>
    <th>No Surat</th>
    <th>Tujuan</th>
    <th>Aksi</th>
</tr>

@foreach($data as $d)
<tr>
    <td>{{ $loop->iteration }}</td>
    <td>{{ $d->no_surat }}</td>
    <td>{{ $d->tujuan }}</td>
    <td>
        <a href="/surat-keluar/{{ $d->id }}/edit" class="btn btn-warning btn-sm">Edit</a>

        <form method="POST" action="/surat-keluar/{{ $d->id }}" style="display:inline">
            @csrf @method('DELETE')
            <button class="btn btn-danger btn-sm">Hapus</button>
        </form>
    </td>
</tr>
@endforeach
</table>

@endsection