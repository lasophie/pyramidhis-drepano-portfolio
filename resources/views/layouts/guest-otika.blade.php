<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
  <title>Connexion - PyramidHIS</title>

  <!-- CSS du template Otika -->
  <link rel="stylesheet" href="{{ asset('otika-assets/css/app.min.css') }}">
  <link rel="stylesheet" href="{{ asset('otika-assets/bundles/bootstrap-social/bootstrap-social.css') }}">
  <link rel="stylesheet" href="{{ asset('otika-assets/css/style.css') }}">
  <link rel="stylesheet" href="{{ asset('otika-assets/css/components.css') }}">
  <link rel="stylesheet" href="{{ asset('otika-assets/css/custom.css') }}">
  <link rel="shortcut icon" href="{{ asset('otika-assets/img/favicon.ico') }}" type="image/x-icon">
</head>

<body>
  <div class="loader"></div>

  <div id="app">
    @yield('content')
  </div>

  <!-- JS du template Otika -->
  <script src="{{ asset('otika-assets/js/app.min.js') }}"></script>
  <script src="{{ asset('otika-assets/js/scripts.js') }}"></script>
  <script src="{{ asset('otika-assets/js/custom.js') }}"></script>
</body>
</html>
