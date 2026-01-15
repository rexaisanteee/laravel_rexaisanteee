@extends('layouts.app')

@section('content')
<h3>Edit Rumah Sakit</h3>

<form method="POST" action="/rumah-sakit/{{ $rs->id }}">
@csrf
@method('PUT')

<input name="nama_rumah_sakit" class="form-control mb-2"
value="{{ $rs->nama_rumah_sakit }}">

<input name="alamat" class="form-control mb-2"
value="{{ $rs->alamat }}">

<input name="email" class="form-control mb-2"
value="{{ $rs->email }}">

<input name="telepon" class="form-control mb-2"
value="{{ $rs->telepon }}">

<button class="btn btn-primary">Update</button>
<a href="/rumah-sakit" class="btn btn-secondary">Kembali</a>
</form>
@endsection
