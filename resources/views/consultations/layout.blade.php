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
                    <li>
                    <!--form class="form-inline mr-auto">
                        <div class="search-element">
                        <input class="form-control" type="search" placeholder="Search" aria-label="Search" data-width="200">
                        <button class="btn form-control" type="submit">
                            <i class="fas fa-search"></i>
                        </button>
                        </div>
                    </form-->
                    </li>
                </ul>
                </div>

                <ul class="navbar-nav navbar-right">
                    <!--li class="dropdown dropdown-list-toggle">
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
                    </li-->

                    <li class="dropdown dropdown-list-toggle">
                        <a href="{{ route('admissions.index') }}" data-toggle="" class="nav-link nav-link-lg" title="admettre un patient">
                            <i data-feather="corner-up-left" ></i>
                        </a>
                    </li>
                    <li class="dropdown dropdown-list-toggle">
                    
                        <a href="#" data-toggle="dropdown" class="nav-link notification-toggle nav-link-lg">
                            <i data-feather="bell" class="bel"></i>
                        </a>

                        <!--div class="dropdown-menu dropdown-list dropdown-menu-right pullDown">
                            <div class="dropdown-header">
                                Notifications
                                <div class="float-right">
                                    <a href="#">Mark All As Read</a>
                                </div>
                            </div>
                            <div class="dropdown-list-content dropdown-list-icons">
                                <a href="#" class="dropdown-item">
                                    <span class="dropdown-item-icon bg-danger text-white">
                                        <i class="fas fa-exclamation-triangle"></i>
                                    </span>
                                    <span class="dropdown-item-desc"> Low disk space. Let's clean it!
                                        <span class="time">17 Hours Ago</span>
                                    </span>
                                </a>

                                <a href="#" class="dropdown-item"> <span class="dropdown-item-icon bg-info text-white"> <i class="fas
                                                                fa-bell"></i>
                                    </span> <span class="dropdown-item-desc"> Welcome to Otika
                                    template! <span class="time">Yesterday</span>
                                    </span>
                                </a>
                            </div>
                            <div class="dropdown-footer text-center">
                                <a href="#">View All <i class="fas fa-chevron-right"></i></a>
                            </div>
                        </div-->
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
                                    {{ auth()->user()->personne->prenom . ' ' . auth()->user()->personne->nom }}
                        </div>
                        {{-- <a href="#" class="dropdown-item has-icon"> 
                            <i class="fas fa-bolt"></i>Activities
                        </a> 
                        <a href="#" class="dropdown-item has-icon"> 
                            <i class="fas fa-cog"></i>Settings
                        </a> --}}
                        <div class="dropdown-divider"></div>
                        <a href="{{ route('logout') }}" class="dropdown-item has-icon text-danger"> <i class="fas fa-sign-out-alt"></i>

                            Déconnexion
                        </a>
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

                    <li class="dropdown active consultation">
                        <a href="#" class="menu-toggle nav-link has-dropdown"><i
                            data-feather="users"></i><span>Consultations</span></a>
                        <ul class="dropdown-menu">
                            <li class="menu-li-c active"><a class="nav-link" href="{{ route('consultations.index') }}">Patients admis</a></li>
                            <li class="menu-li-d"><a class="nav-link" href="{{ route('consultations.show') }}">Historique</a></li>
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