<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="">
  <meta name="author" content="Mark Otto, Jacob Thornton, and Bootstrap contributors">
  <meta name="generator" content="Hugo 0.87.0">
  <title> Financys </title>

  <!-- Styles -->
  <link href="{{ url('css/app.css') }}" rel="stylesheet">
  <!-- Scripts -->
  <script src="{{ url('js/popper.min.js') }}"></script>
  <script src="{{ url('js/jquery-3.4.1.min.js') }}"></script>
  <link href="{{ url('css/bootstrap.min.css') }}" rel="stylesheet">
  <link href="{{ url('css/emprestimo.css') }}" rel="stylesheet">


  <style>
    .bd-placeholder-img {
      font-size: 1.125rem;
      text-anchor: middle;
      -webkit-user-select: none;
      -moz-user-select: none;
      user-select: none;
    }

    @media (min-width: 768px) {
      .bd-placeholder-img-lg {
        font-size: 3.5rem;
      }
    }
  </style>


  <!-- Custom styles for this template -->
  <!-- <link href="{!! url('assets/css/app.css') !!}" rel="stylesheet"> -->
</head>

<body>

  @include('layouts.partials.navbar')

  <main class="container">
    @yield('content')
  </main>

  <!-- <script src="{!! url('assets/bootstrap/js/bootstrap.bundle.min.js') !!}"></script> -->

</body>

</html>