@extends('layouts.app')

@section('content')
<h3>Data Rumah Sakit</h3>

<form method="POST" action="/rumah-sakit" class="mb-3">
@csrf
<input name="nama_rumah_sakit" placeholder="Nama RS" class="form-control mb-1">
<input name="alamat" placeholder="Alamat" class="form-control mb-1">
<input name="email" placeholder="Email" class="form-control mb-1">
<input name="telepon" placeholder="Telepon" class="form-control mb-1">
<button class="btn btn-primary">Simpan</button>
</form>

<table class="table table-bordered">
<thead>
<tr>
  <th>Nama RS</th>
  <th>Alamat</th>
  <th>Email</th>
  <th>Telepon</th>
  <th>Aksi</th>
</tr>
</thead>

<tbody>
@foreach($data as $rs)
<tr id="row-{{ $rs->id }}">
  <td>{{ $rs->nama_rumah_sakit }}</td>
  <td>{{ $rs->alamat }}</td>
  <td>{{ $rs->email }}</td>
  <td>{{ $rs->telepon }}</td>
  <td>
    <a href="/rumah-sakit/{{ $rs->id }}/edit"
      class="btn btn-warning btn-sm">
      Edit
    </a>
    <button class="btn btn-danger btn-sm delete" data-id="{{ $rs->id }}">
      Hapus
    </button>
  </td>
</tr>
@endforeach
</tbody>
</table>

<script>
$('.delete').click(function(){
if(confirm('Hapus data?')){
$.ajax({
url:'/rumah-sakit/'+$(this).data('id'),
type:'DELETE',
data:{ _token:'{{ csrf_token() }}' },
success:()=>location.reload()
});
}
});
</script>
@endsection
