<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Aplikasi Musik</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-light mb-4">
  <div class="container">
    <a class="navbar-brand" href="{{ route('musics.index') }}">Aplikasi Musik</a>
    <ul class="navbar-nav ms-auto">
      @auth
        <li class="nav-item"><span class="nav-link">{{ auth()->user()->name }}</span></li>
        <li class="nav-item">
          <form action="{{ route('logout') }}" method="POST">@csrf
            <button type="submit" class="btn btn-link nav-link" dusk="logout-button">Logout</button>
          </form>
        </li>
      @endauth
    </ul>
  </div>
</nav>

<div class="container">
  @if(session('success'))
    <div class="alert alert-success" dusk="flash-success">{{ session('success') }}</div>
  @endif
  @yield('content')
</div>
</body>
</html>
