@extends('layouts.app')

@section('content')
<h3>Edit Pasien</h3>

<form method="POST" action="/pasien/{{ $pasien->id }}">
@csrf
@method('PUT')

<input name="nama_pasien" class="form-control mb-2"
value="{{ $pasien->nama_pasien }}">

<input name="alamat" class="form-control mb-2"
value="{{ $pasien->alamat }}">

<input name="no_telepon" class="form-control mb-2"
value="{{ $pasien->no_telepon }}">

<select name="rumah_sakit_id" class="form-control mb-2">
@foreach($rumahSakit as $rs)
<option value="{{ $rs->id }}"
{{ $pasien->rumah_sakit_id == $rs->id ? 'selected' : '' }}>
{{ $rs->nama_rumah_sakit }}
</option>
@endforeach
</select>

<button class="btn btn-primary">Update</button>
<a href="/pasien" class="btn btn-secondary">Kembali</a>
</form>
@endsection
