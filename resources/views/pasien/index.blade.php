@extends('layouts.app')

@section('content')
<h3>Data Pasien</h3>

<form method="POST" action="/pasien" class="mb-3">
@csrf

<input name="nama_pasien" class="form-control mb-1" placeholder="Nama Pasien">
<input name="alamat" class="form-control mb-1" placeholder="Alamat">
<input name="no_telepon" class="form-control mb-1" placeholder="No Telpon">

<select name="rumah_sakit_id" class="form-control mb-1">
@foreach($rumahSakit as $rs)
<option value="{{ $rs->id }}">{{ $rs->nama_rumah_sakit }}</option>
@endforeach
</select>

<button class="btn btn-primary">Simpan</button>
</form>

<table class="table table-bordered">
<thead>
<tr>
  <th>Nama Pasien</th>
  <th>Alamat</th>
  <th>No Telpon</th>
  <th>Rumah Sakit</th>
  <th>Aksi</th>
</tr>
</thead>

<tbody>
@foreach($data as $p)
<tr id="row-{{ $p->id }}">
  <td>{{ $p->nama_pasien }}</td>
  <td>{{ $p->alamat }}</td>
  <td>{{ $p->no_telepon }}</td>
  <td>{{ $p->rumahSakit->nama_rumah_sakit }}</td>
  <td>
    <a href="/pasien/{{ $p->id }}/edit"
        class="btn btn-warning btn-sm">
        Edit
    </a>
    <button class="btn btn-danger btn-sm delete" data-id="{{ $p->id }}">Hapus</button>
  </td>
</tr>
@endforeach
</tbody>
</table>

<script>
$('.delete').click(function () {

    if (!confirm('Hapus data?')) return;

    let id = $(this).data('id');

    $.ajax({
        url: '/pasien/' + id,
        type: 'POST', // ⬅️ PENTING
        data: {
            _token: '{{ csrf_token() }}',
            _method: 'DELETE'
        },
        success: function () {
            location.reload();
        },
        error: function (xhr) {
            alert('Gagal hapus data');
            console.log(xhr.responseText);
        }
    });

});
</script>

@endsection
