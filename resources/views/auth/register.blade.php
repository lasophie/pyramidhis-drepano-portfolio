<!-- Specific CSS Files -->
<link rel="stylesheet" href="{{ asset('asset/css/admissions/index.css') }}">
<!-- General CSS Files -->
<link rel="stylesheet" href="{{ asset('bootstrap-otika/bundles/datatables/datatables.min.css') }}">
<link rel="stylesheet" href="{{ asset('bootstrap-otika/bundles/datatables/DataTables-1.10.16/css/dataTables.bootstrap4.min.css') }}">

<link rel="stylesheet" href="{{ asset('bootstrap-otika/bundles/select2/dist/css/select2.min.css') }}">
<link rel="stylesheet" href="{{ asset('bootstrap-otika/bundles/jquery-selectric/selectric.css') }}">

<link rel="stylesheet" href="{{ asset('bootstrap-otika/bundles/izitoast/css/iziToast.min.css') }}">

@extends('accueil.layout')


@section('content')

<?php /*
<!-- Main Content -->
<div class="main-content">
    <section class="section" style="margin-top: -40px;">
        <div class="section-body">
            <div class="row">



                <div class="row">
                    <div class="col-lg-12 margin-tb">
                        <div class="pull-left">
                            <h2>Enregistrement</h2>
                        </div>
                    </div>
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <strong>Whoops!</strong> There were some problems with your input.<br><br>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (Session::get('success'))
                    <div class="alert alert-success">
                        {{ Session::get('success') }}
                    </div>
                @endif

                @if (Session::get('echec'))
                    <div class="alert alert-danger">
                        {{ Session::get('echec') }}
                    </div>
                @endif


                <form action="{{ route('auth.save') }}" method="POST">
                @csrf
                    <div class="row">
                        <div class="col-xs-12 col-sm-12 col-md-12">
                            <div class="form-group">
                                <strong>Name :</strong>
                                <input type="text" name="name" class="form-control" placeholder="Name" value="{{ old('name') }}">
                                <span class="text-danger">@error('name'){{ $message }} @enderror</span>
                            </div>
                        </div>
                        <div class="col-xs-12 col-sm-12 col-md-12">
                            <div class="form-group">
                                <strong>Login :</strong>
                                <input type="text" name="email" class="form-control" placeholder="Login" value="{{ old('email') }}">
                                <span class="text-danger">@error('email'){{ $message }} @enderror</span>
                            </div>
                        </div>
                        <div class="col-xs-12 col-sm-12 col-md-12">
                            <div class="form-group">
                                <strong>Password :</strong>
                                <input type="password" name="password" class="form-control" placeholder="Password" value="{{ old('password') }}">
                                <span class="text-danger">@error('password'){{ $message }} @enderror</span>
                            </div>
                        </div>
                        <div class="col-xs-12 col-sm-12 col-md-12 text-center">
                                <button type="submit" class="btn btn-primary">Enregistrer</button>
                        </div>
                    </div>

                    <a href="{{ route('auth.login') }}">J'ai déjà un compte</a>

                </form>




            </div>
        </div>
    </section>
</div>

*/ ?>






















<div class="main-content">

    <style>
        .form-group input[type='text'], .form-group input[type='number'], .form-group select {
            font-weight: bold !important;
            font-size: 18px;
        }
    </style>
    <section class="section" style="margin-top: -40px;">
        <div class="section-body">

            <div class="row">

                <div class="col-12 col-sm-10 offset-sm-1 col-md-8 offset-md-2 col-lg-8 offset-lg-2 col-xl-8 offset-xl-2">
                    <div class="card card-primary">
                        <div class="card-header">
                            <h4>Créer un nouvel utilisateur</h4>
                        </div>

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <strong>Whoops!</strong> Il y'a des problèmes avec les données saisies dans vos inputs.<br><br>
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        @if (Session('success'))
                            <div class="alert alert-success">
                                {{ Session('success') }}
                            </div>
                        @endif

                        @if (Session('echec'))
                            <div class="alert alert-danger">
                                {{ Session('echec') }}
                            </div>
                        @endif


                        <div class="card-body">
                            <form action="{{ route('auth.save') }}" method="POST">
                            @csrf
                                <div class="row">
                                    <div class="form-group col-6">
                                        <label >Prénom </label>
                                        <input type="text" name="prenom" class="form-control" placeholder="---" value="{{ old('prenom') }}" autofocus required>
                                        <span class="text-danger">@error('prenom'){{ $message }} @enderror</span>
                                    </div>

                                    <div class="form-group col-6">
                                        <label >Nom </label>
                                        <input type="text" name="nom" class="form-control" placeholder="---" value="{{ old('nom') }}" required>
                                        <span class="text-danger">@error('nom'){{ $message }} @enderror</span>
                                    </div>
                                </div>

                                <div class="row">

                                    <div class="form-group col-4">

                                        <label class="form-label">Sexe</label>
                                        <div class="selectgroup w-100">
                                            <label class="selectgroup-item">
                                                <input type="radio" name="sexe" id="sexe" value="1" class="selectgroup-input-radio sexe-1" required>
                                                <span class="selectgroup-button">Masculin</span>
                                            </label>
                                            <label class="selectgroup-item">
                                                <input type="radio" name="sexe" id="sexe" value="2" class="selectgroup-input-radio sexe-2" required>
                                                <span class="selectgroup-button">Féminin</span>
                                            </label>
                                        </div>
                                        <span class="text-danger">@error('sexe'){{ $message }} @enderror</span>
                                    </div>

                                    <div class="form-group col-4">
                                        <label >Téléphone personnel</label>
                                        <input type="number" name="telephone_personnel" class="form-control" placeholder="---" value="{{ old('telephone_personnel') }}" required>
                                        <span class="text-danger">@error('telephone_personnel'){{ $message }} @enderror</span>
                                    </div>

                                    <div class="form-group col-4">
                                        <label >Téléphone secondaire</label>
                                        <input type="number" name="telephone_secondaire" class="form-control" placeholder="---" value="{{ old('telephone_secondaire') }}" >
                                        <span class="text-danger">@error('telephone_secondaire'){{ $message }} @enderror</span>
                                    </div>

                                </div>

                                <div class="row">
                                    <div class="form-group col-6">
                                        <label>Login </label>
                                        <input type="text" name="email" class="form-control" placeholder="Login" value="{{ old('email') }}" required>
                                        <span class="text-danger">@error('email'){{ $message }} @enderror</span>
                                    </div>

                                    <div class="form-group col-6">
                                        <label>Rôle </label>
                                        <select name="type" class="form-control" placeholder="---" value="{{ old('type') }}" required>
                                            <option value=""></option>
                                            <option value=1>Secrétaire</option>
                                            <option value=2>Médecin</option>
                                        </select>
                                        <span class="text-danger">@error('type'){{ $message }} @enderror</span>

                                    </div>
                                </div>

                                <div class="row">
                                    <div class="form-group col-6">
                                        <label>Password </label>
                                        <input type="password" name="password" class="form-control" placeholder="Password" value="{{ old('password') }}" required>
                                        <span class="text-danger">@error('password'){{ $message }} @enderror</span>
                                    </div>

                                    <div class="form-group col-6">
                                        <label>Password confirmation </label>
                                        <input type="password" name="password_confirmation" class="form-control" placeholder="Password confirmation" value="{{ old('password_confirmation') }}" required>
                                        <span class="text-danger">@error('password_confirmation'){{ $message }} @enderror</span>
                                    </div>
                                </div>


                                <div class="form-group">
                                    <button type="submit" class="btn btn-primary btn-lg btn-block">
                                        Enregistrer
                                    </button>
                                </div>

                            </form>

                        </div>

                    </div>

                </div>

            </div>

      </div>
    </section>
  </div>






<!-- General JS Scripts -->
<script type="text/javascript" src="{{ asset('bootstrap-otika/js/app.min.js') }}"></script>
<!-- Page Specific JS File -->
<script type="text/javascript" src="{{ asset('bootstrap-otika/js/scripts.js') }}"></script>

<!-- JS Libraies -->
<script type="text/javascript" src="{{ asset('bootstrap-otika/bundles/datatables/datatables.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('bootstrap-otika/bundles/datatables/DataTables-1.10.16/js/dataTables.bootstrap4.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('bootstrap-otika/bundles/jquery-ui/jquery-ui.min.js') }}"></script>
<!-- Page Specific JS File -->
<script type="text/javascript" src="{{ asset('bootstrap-otika/js/page/datatables.js') }}"></script>

<script type="text/javascript" src="{{ asset('bootstrap-otika/bundles/select2/dist/js/select2.full.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('bootstrap-otika/bundles/jquery-selectric/jquery.selectric.min.js') }}"></script>

<!-- Specific JS Files -->
{{-- <script type="text/javascript" src="{{ asset('asset/js/admissions/index.js') }}"></script> --}}

<script type="text/javascript" src="{{ asset('bootstrap-otika/bundles/sweetalert/sweetalert.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('bootstrap-otika/bundles/izitoast/js/iziToast.min.js') }}"></script>


<script>
    setTimeout(function(){
        $(".sidebar-menu .menu-li-a").addClass("active");
    });
</script>


@endsection
