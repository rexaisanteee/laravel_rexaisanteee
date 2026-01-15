<!DOCTYPE html>
<html>
<head>
    <title>CRUD RS & Pasien</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body>
<nav class="navbar navbar-dark bg-dark px-3">
  <span class="navbar-brand">Aplikasi Rumah Sakit</span>

  <div>
    <a href="/rumah-sakit" class="btn btn-sm btn-light">Rumah Sakit</a>
    <a href="/pasien" class="btn btn-sm btn-light">Pasien</a>

    <form method="POST" action="/logout" class="d-inline">
      @csrf
      <button class="btn btn-danger btn-sm">Logout</button>
    </form>
  </div>
</nav>

<div class="container mt-4">
    @yield('content')
</div>

</body>
</html>