@extends('layouts.app')

@section('content')

<h3>Edit Surat Keluar</h3>

<form method="POST" action="/surat-keluar/{{ $data->id }}">
@csrf
@method('PUT')

<input name="no_surat" value="{{ $data->no_surat }}" class="form-control mb-2">
<input type="date" name="tanggal" value="{{ $data->tanggal }}" class="form-control mb-2">
<input name="tujuan" value="{{ $data->tujuan }}" class="form-control mb-2">
<input name="perihal" value="{{ $data->perihal }}" class="form-control mb-2">

<button class="btn btn-primary">Update</button>

</form>

@endsection