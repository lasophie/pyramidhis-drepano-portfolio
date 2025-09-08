<! DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
    <title>Authentification</title>
    <!-- General CSS Files -->
    <link rel="stylesheet" href="{{ asset('bootstrap-otika/css/app.min.css') }}">
    <link rel="stylesheet" href="{{ asset('bootstrap-otika/bundles/bootstrap-social/bootstrap-social.css') }}">
    <!-- Template CSS -->
    <link rel="stylesheet" href="{{ asset('bootstrap-otika/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('bootstrap-otika/css/components.css') }}">
    <!-- Custom style CSS -->
    <link rel="stylesheet" href="{{ asset('bootstrap-otika/css/custom.css') }}">
    <link rel='shortcut icon' type='image/x-icon' href="{{ asset('faviconphis.png') }}" >
</head>
<body>

    @yield ('content')


    <!-- General JS Scripts -->
    <script type="text/javascript" src="{{ asset('bootstrap-otika/js/app.min.js') }}"></script>
    <!-- JS Libraies -->
    <!-- Page Specific JS File -->
    <!-- Template JS File -->
    <script type="text/javascript" src="{{ asset('bootstrap-otika/js/scripts.js') }}"></script>
    <!-- Custom JS File -->
    <script type="text/javascript" src="{{ asset('bootstrap-otika/js/custom.js') }}"></script>

</body>
</html>
