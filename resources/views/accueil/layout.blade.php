<! DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport"><!-- Cette balise meta n'est pas à supprimer ou modifier car il gène la responsivité-->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>PyramidHIS</title>
    <!-- General CSS Files -->
    <link rel="stylesheet" href="{{ asset('bootstrap-otika/css/app.min.css') }}">
    <!--link rel="stylesheet" href="{{ asset('bootstrap-otika/bundles/bootstrap-social/bootstrap-social.css') }}"-->
    
    <link rel="stylesheet" href="{{ asset('bootstrap-otika/bundles/weather-icon/css/weather-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('bootstrap-otika/bundles/weather-icon/css/weather-icons-wind.min.css') }}">

    <!-- Template CSS -->
    <link rel="stylesheet" href="{{ asset('bootstrap-otika/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('bootstrap-otika/css/components.css') }}">
    <!-- Custom style CSS -->
    <link rel="stylesheet" href="{{ asset('bootstrap-otika/css/custom.css') }}">
    <link rel='shortcut icon' type='image/x-icon' href="{{ asset('faviconphis.png') }}" >

    @routes
    @stack('customjs')
</head>
<body>

    <div class="loader"></div>
    <div id="app">
        <!-- EN TETE DU DOCUMENT -->
        <div class="main-wrapper main-wrapper-1">
            <div class="navbar-bg"></div>
            <nav class="navbar navbar-expand-lg main-navbar sticky">
                <div class="form-inline mr-auto">
                <ul class="navbar-nav mr-3">
                    <li><a href="#" data-toggle="sidebar" class="nav-link nav-link-lg
                                            collapse-btn"> <i data-feather="align-justify"></i></a></li>
                    <li><a href="#" class="nav-link nav-link-lg fullscreen-btn">
                        <i data-feather="maximize"></i>
                    </a></li>

                </ul>
                </div>

                <ul class="navbar-nav navbar-right">
                    <li class="dropdown dropdown-list-toggle" style="display: none;">
                        <a href="#" data-toggle="dropdown" class="nav-link nav-link-lg message-toggle">
                            <i data-feather="mail"></i>
                            <span class="badge headerBadge1"> 1 </span>
                        </a>
                
                    </li>
                    <li class="dropdown dropdown-list-toggle list-patient-delais-bell">


                    </li>
                    <li class="dropdown">
                        <a href="#" data-toggle="dropdown" class="nav-link dropdown-toggle nav-link-lg nav-link-user"> <img alt="image" src="{{ asset('bootstrap-otika/img/users/user-11b.png') }}" class="user-img-radious-style">
                            <span class="d-sm-none d-lg-inline-block"></span>
                        </a>

                        <div class="dropdown-menu dropdown-menu-right pullDown">
                            <div class="dropdown-title">ADMINISTRATEUR</div>


                            <div class="dropdown-divider"></div>
                            <form  method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger">
                                    <i class="fas fa-sign-out-alt"></i>Se d&eacute;connecter
                                </button>
                            </form>

                        </div>
                    </li>
                </ul>

            </nav>

        </div>

        <!-- MENU GAUCHE DU DOCUMENT -->
        <div class="main-sidebar sidebar-style-2">
            <aside id="sidebar-wrapper">
                <div class="sidebar-brand">
                    <a href="{{ route('dossiers.create') }}">
                        <!--img src="{{ asset('bootstrap-otika/img/logo-dark.png') }}" class="header-logo" /-->
                                                <!-- <img src="{{ asset('faviconphis.png') }}" class="header-logo" > -->

                        <label>P<span>+</span></label>
                        <span class="logo-name">PyramidHIS<strong>+</strong></span>
                    </a>
                </div>

                <ul class="sidebar-menu">

                    <li class="menu-header">Menu</li>

                    <li class="dropdown active">
                        <a href="#" class="menu-toggle nav-link has-dropdown"><i
                            data-feather="folder"></i><span>Gestion des utilisateurs</span></a>
                        <ul class="dropdown-menu">
                            <li class="menu-li-a"><a class="nav-link" href="{{ route('auth.register') }}">Nouveau</a></li>
                            <li class="menu-li-b"><a class="nav-link" href="{{ route(name: 'accueil.show') }}">Liste</a></li>
                        </ul>
                    </li>


                    <li class="dropdown profession nationalite circonstanceDiagnostic siege">
                        <a href="#" class="menu-toggle nav-link has-dropdown">
                            <i data-feather="settings"></i><span>Paramétrage</span></a>
                        <ul class="dropdown-menu">
                            <li class="menu-li-b"><a class="nav-link" href="{{ route(name: 'nationalites.index') }}">Nationalité</a></li>
                            <li class="menu-li-b"><a class="nav-link" href="{{ route(name: 'professions.index') }}">Profession</a></li>
                            <li class="menu-li-b"><a class="nav-link" href="{{ route(name: 'circonstanceDiagnostics.index') }}">Circonstance diagnostic</a></li>
                            <li class="menu-li-b"><a class="nav-link" href="{{ route(name: 'sieges.index') }}">Sièges</a></li>
                        </ul>
                    </li>
                    
                </ul>
            </aside>
        </div>



        <!-- Corps du document -->
         @yield ('content')


    </div>

</body>
</html>
