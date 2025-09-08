<! DOCTYPE html>
<html lang="fr">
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
                        <div class="dropdown-menu dropdown-list dropdown-menu-right pullDown">
                            <div class="dropdown-header">
                                Messages
                                <div class="float-right">
                                    <a href="#">Marquer comme lu !</a>
                                </div>
                            </div>
                            <div class="dropdown-list-content dropdown-list-message">
                                <a href="#" class="dropdown-item"> <span class="dropdown-item-avatar text-white">
                                    <img alt="image" src="{{ asset('asset/img/People-Doctor-Male-icon-1.png') }}" class="rounded-circle">
                                    </span> <span class="dropdown-item-desc"> <span class="message-user">Dr. Ousmane Tendeng
                                    </span> <span class="time messege-text">Message à lire</span>
                                    <span class="time">2 jours avant</span>
                                    </span>
                                </a>
                            </div>
                            <div class="dropdown-footer text-center">
                                <a href="#">Voir tout <i class="fas fa-chevron-right"></i></a>
                            </div>
                        </div>
                    </li>
                    @if (auth()->check())
                    @if (auth()->user()->type == 2)
                    <li class="dropdown dropdown-list-toggle">
                        <a href="{{ route('consultations.index') }}" data-toggle="" class="nav-link nav-link-lg" title="Consultation">
                            <i data-feather="corner-up-right" ></i>
                        </a>
                    </li>
                    @endif
                 @endif
                    <li class="dropdown dropdown-list-toggle list-patient-delais-bell">

                        {{-- <a href="#" data-toggle="dropdown" class="nav-link nav-link-lg message-toggle notification-toggle">
                            <i data-feather="bell" class="bell" id="patdelbell"></i>
                            <span class="badge headerBadge1" style="background: red;">  </span>
                        </a> --}}

                        <div class="dropdown-menu dropdown-list dropdown-menu-right pullDown">
                            <div class="dropdown-header">
                                Notifications
                                <div class="float-right">
                                    <!--a href="#">Marquer comme vue</a-->
                                </div>
                            </div>
                            <div class="dropdown-list-content dropdown-list-icons" id="list-patient-delais-a-voir">

                            </div>
                        </div>
                    </li>
                    <li class="dropdown">
                        <a href="#" data-toggle="dropdown" class="nav-link dropdown-toggle nav-link-lg nav-link-user">
                            @if (auth()->check())
                                @if (auth()->user()->personne->sexe == 1)
                                    <img alt="image" src="{{ asset('bootstrap-otika/img/users/user-11b.png') }}" class="user-img-radious-style">
                                @else
                                    <img alt="image" src="{{ asset('bootstrap-otika/img/users/user-11a.png') }}" class="user-img-radious-style">
                                @endif
                            @else
                                <img alt="image" src="{{ asset('bootstrap-otika/img/users/default.png') }}" class="user-img-radious-style">
                            @endif
                            <span class="d-sm-none d-lg-inline-block"></span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right pullDown">
                            <div class="dropdown-title">
                                @if (auth()->check())
                                    {{ auth()->user()->personne->prenom . ' ' . auth()->user()->personne->nom }}
                                @else
                                    Invit�
                                @endif
                            </div>
                            @if (auth()->check())
                                <a href="#" class="dropdown-item has-icon"><i class="far fa-user"></i> Profil</a>
                                <a href="#" class="dropdown-item has-icon"><i class="fas fa-bolt"></i> Activit&eacute;s</a>
                                <a href="#" class="dropdown-item has-icon"><i class="fas fa-cog"></i> Param&egravetres</a>
                                <div class="dropdown-divider"></div>

                                <form  method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">
                                        <i class="fas fa-sign-out-alt"></i>Se d&eacute;connecter
                                    </button>
                                </form>
                            </a>
                            @endif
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
                        <label>P<span>+</span></label>
                        <span class="logo-name">PyramidHIS<strong>+</strong></span>
                    </a>
                </div>

                <ul class="sidebar-menu">
                    <li class="menu-header">Menu</li>

                    <li class="dropdown dossier-patient">
                        <a href="#" class="menu-toggle nav-link has-dropdown"><i
                            data-feather="folder"></i><span>Dossiers patients</span></a>
                        <ul class="dropdown-menu">
                            <li class="menu-li-a"><a class="nav-link" href="{{ route('dossiers.create') }}">Nouveau</a></li>
                            <li class="menu-li-b"><a class="nav-link" href="{{ route('dossiers.index') }}">Liste</a></li>
                        </ul>
                    </li>

                    <li class="dropdown admission-patient">
                        <a href="#" class="menu-toggle nav-link has-dropdown"><i
                            data-feather="users"></i><span>Admissions</span></a>
                        <ul class="dropdown-menu">
                            <li class="menu-li-c"><a class="nav-link" href="{{ route('admissions.index') }}">Liste patients</a></li>
                            <li class="menu-li-d"><a class="nav-link" href="{{ route('admissions.show') }}">Patients admis</a></li>
                        </ul>
                    </li>

                    <li class="dropdown rendezvous-patient">
                        <a href="#" class="menu-toggle nav-link has-dropdown"><i
                            data-feather="calendar"></i><span>Rendez-vous</span></a>
                        <ul class="dropdown-menu">
                            <li class="menu-li-e"><a class="nav-link" href="{{ route('rendezvous.create') }}">Dossiers patients</a></li>
                            <li class="menu-li-f"><a class="nav-link" href="{{ route('rendezvous.index') }}">Rendez-vous programmés</a></li>
                            <li class="menu-li-g"><a class="nav-link" href="{{ route('rendezvous.show') }}">Rendez-vous fixés</a></li>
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
