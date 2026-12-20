<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <title>@yield('title', 'Ma TODO List')</title>

    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet"
    />
  </head>
  <body>
    <nav class="navbar navbar-expand navbar-dark bg-dark">
      <div class="container-fluid px-3 px-md-4">
        <a class="navbar-brand fs-5" href="/todo">Ma TODO List</a>
        <div class="navbar-nav align-items-center">
          @auth
          <a class="nav-link text-secondary" href="/todo">TODO</a>
          <a class="nav-link text-secondary" href="/contact">Contact</a>
          <span class="navbar-text text-secondary ms-2">{{ Auth::user()->name }}</span>
          <a class="nav-link text-secondary" href="/logout">Déconnexion</a>
          @else
          <a class="nav-link text-secondary" href="/login">Connexion</a>
          <a class="nav-link text-secondary" href="/register">Inscription</a>
          @endauth
        </div>
      </div>
    </nav>

    <main class="container-fluid px-3 px-md-4 py-3 py-md-4">
      @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
