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

<div class="main-content">


    <style>
        .icon-pm-container a {
            float: right !important;
            margin-right: -20px;
            margin-top: 0px;
            cursor: pointer;
        }

        .icon-pm-container a i {
            color: white;
        }


        .card-header .title-header {
            width: 200%;
            padding-left: 7px;
            cursor: pointer;
        }

        .card-header .title-header h4{
            color: rgb(14, 133, 133) !important;
        }

        .form-group input[type='text'], .form-group input[type='number'], .form-group select {
            font-weight: bold !important;
            font-size: 18px;
        }

    </style>

    <section class="section" style="margin-top: -40px;">
        <div class="section-body">

            <div class="row">

                <div class="col-12 col-sm-10 offset-sm-1 col-md-8 offset-md-2 col-lg-8 offset-lg-2 col-xl-8 offset-xl-2">
                    <div class="card">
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
                    </div>
                </div>

                <div class="col-12 col-sm-10 offset-sm-1 col-md-8 offset-md-2 col-lg-8 offset-lg-2 col-xl-8 offset-xl-2">
                    <div class="card card-primary">
                        <div class="card-header">
                            <div class="title-header">
                                <h4>Modifier les informations d'état-civil de l'utilisateur</h4>
                            </div>

                            <div class="icon-pm-container container card-header-action motif-container">
                                <a data-collapse="#modifier-infos-ec-collapse" class="btn btn-icon btn-primary">
                                    <i class="fas fa-plus pull-right"></i>
                                </a>
                            </div>

                        </div>

                        @if (Session('success-1'))
                            <div class="alert alert-success">
                                {{ Session('success-1') }}
                            </div>
                        @endif

                        @if (Session('echec-1'))
                            <div class="alert alert-danger">
                                {{ Session('echec-1') }}
                            </div>
                        @endif

                        <div class="card-body collapse" id="modifier-infos-ec-collapse">
                            <form action="{{ route('accueil.saveEditEtatCivilUser') }}" method="POST">
                            @csrf

                                <input type="hidden" name="personne_id" value="{{ $utilisateur->personne_id }}">
                                <div class="row">
                                    <div class="form-group col-6">
                                        <label >Prénom </label>
                                        <input type="text" name="prenom" id="prenom_ec" class="form-control" placeholder="---" value="{{ old('prenom', $utilisateur->personne->prenom) }}" autofocus required>
                                        <span class="text-danger">@error('prenom'){{ $message }} @enderror</span>
                                    </div>

                                    <div class="form-group col-6">
                                        <label >Nom </label>
                                        <input type="text" name="nom" id="nom_ec" class="form-control" placeholder="---" value="{{ old('nom', $utilisateur->personne->nom) }}" required>
                                        <span class="text-danger">@error('nom'){{ $message }} @enderror</span>
                                    </div>
                                </div>

                                <div class="row">

                                    <div class="form-group col-4">

                                        <label class="form-label">Sexe</label>
                                        <div class="selectgroup w-100">
                                            <label class="selectgroup-item">
                                                <input type="radio" name="sexe" id="sexe" value="1" {{ old('sexe', $utilisateur->personne->sexe==1?'checked':'') }} class="selectgroup-input-radio sexe-1" required>
                                                <span class="selectgroup-button">Masculin</span>
                                            </label>
                                            <label class="selectgroup-item">
                                                <input type="radio" name="sexe" id="sexe" value="2" {{ old('sexe', $utilisateur->personne->sexe==2?'checked':'') }} class="selectgroup-input-radio sexe-2" required>
                                                <span class="selectgroup-button">Féminin</span>
                                            </label>
                                        </div>
                                        <span class="text-danger">@error('sexe'){{ $message }} @enderror</span>
                                    </div>

                                    <div class="form-group col-4">
                                        <label >Téléphone personnel</label>
                                        <input type="number" name="telephone_personnel" class="form-control" placeholder="---" value="{{ old('telephone_personnel', $utilisateur->personne->telephone_personnel) }}" required>
                                        <span class="text-danger">@error('telephone_personnel'){{ $message }} @enderror</span>
                                    </div>

                                    <div class="form-group col-4">
                                        <label >Téléphone secondaire</label>
                                        <input type="number" name="telephone_secondaire" class="form-control" placeholder="---" value="{{ old('telephone_secondaire', $utilisateur->personne->telephone_secondaire) }}" >
                                        <span class="text-danger">@error('telephone_secondaire'){{ $message }} @enderror</span>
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


                    <div class="card card-warning">
                        <div class="card-header">
                            <div class="title-header">
                                <h4>Modifier les informations d'authentification de l'utilisateur</h4>
                            </div>
                        </div>

                        @if (Session('success-2'))
                            <div class="alert alert-success">
                                {{ Session('success-2') }}
                            </div>
                        @endif

                        @if (Session('echec-2'))
                            <div class="alert alert-danger">
                                {{ Session('echec-2') }}
                            </div>
                        @endif


                        <div class="card-body">
                            <form action="{{ route('accueil.saveEditAuthUser') }}" method="POST">
                            @csrf

                                <input type="hidden" name="user_id" value="{{ $utilisateur->id }}">
                                <input type="hidden" name="prenom_copy" id="prenom_copy" value="{{ $utilisateur->personne->prenom }}">
                                <input type="hidden" name="nom_copy" id="nom_copy" value="{{ $utilisateur->personne->nom }}">

                                <div class="row">
                                    <div class="form-group col-6">
                                        <label>Login </label>
                                        <input type="text" name="email" class="form-control" placeholder="Login" value="{{ old('email', $utilisateur->email) }}" required>
                                        <span class="text-danger">@error('email'){{ $message }} @enderror</span>
                                    </div>

                                    <div class="form-group col-6">
                                        <label>Rôle </label>
                                        <select name="type" class="form-control" placeholder="---" required>
                                            <option value=""></option>
                                            <option value=1 {{ old('type', $utilisateur->type==1?'selected':'') }} >Secrétaire</option>
                                            <option value=2 {{ old('type', $utilisateur->type==2?'selected':'') }}>Médecin</option>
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
                                    <button type="submit" class="btn btn-warning btn-lg btn-block">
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

<script type="text/javascript" src="{{ asset('bootstrap-otika/bundles/sweetalert/sweetalert.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('bootstrap-otika/bundles/izitoast/js/iziToast.min.js') }}"></script>


<script>

    setTimeout(function(){
        $(".sidebar-menu .menu-li-a").addClass("active");
    });

    $('#prenom_ec').keyup(function(){ $('#prenom_copy').val($('#prenom_ec').val()); });
    $('#nom_ec').keyup(function(){ $('#nom_copy').val($('#nom_ec').val()); });



    // <?php if($utilisateur->sexe == 1){ ?>
    //     $('.sexe-1').trigger('click');
    // <?php }else{ ?>
    //     $('.sexe-2').trigger('click');
    // <?php } ?>

</script>


@endsection
