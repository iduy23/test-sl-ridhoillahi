<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'Data Pegawai')</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
      <a class="navbar-brand" href="{{ route('employees.index') }}">Data Pegawai</a>
      <div class="navbar-nav">
        <a class="nav-link" href="{{ route('departments.index') }}">Departments</a>
        <a class="nav-link" href="{{ route('positions.index') }}">Positions</a>
        <a class="nav-link" href="{{ route('employees.index') }}">Employees</a>
      </div>
    </div>
  </nav>

  <div class="container">
    @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @yield('content')
  </div>
</body>
</html>
