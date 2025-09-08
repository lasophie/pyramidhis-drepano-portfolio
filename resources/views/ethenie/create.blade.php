<!-- Specific CSS Files -->
<link rel="stylesheet" href="{{ asset('asset/css/dossier-patient/create.css') }}">

<link rel="stylesheet" href="{{ asset('bootstrap-otika/bundles/select2/dist/css/select2.min.css') }}">
<link rel="stylesheet" href="{{ asset('bootstrap-otika/bundles/jquery-selectric/selectric.css') }}">

@extends('layouts.layout')

@section('content')

<!-- Main Content -->
<div class="main-content">
    <section class="section" style="margin-top: -40px;">
        <div class="section-body" >
            <div class="row">




              <div class="col-12 col-md-6 col-lg-12">
                <div class="card">
                    <div class="card-header-div">
                        <div class="icon-container row">
                            <div class="icon-preview">
                                <i class="far fa-newspaper"></i>
                            </div>
                            <div class="icon-class">CREEZ UN NOUVEAU DOSSIER</div>
                        </div>
                    </div>

                    <div class="card-body">
                      <form action="{{ route('dossiers.save') }}" method="POST">
                        @csrf

                        <!-- Première ligne -->
                        <div class="form-row">
                            <div class="form-group col-md-3">
                                <label>Prénom</label>
                                <input type="text" name="prenom" class="form-control" required>
                            </div>

                            <div class="form-group col-md-3">
                                <label>Téléphone personnel</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                    <div class="input-group-text">
                                        <i class="fas fa-phone"></i>
                                    </div>
                                    </div>
                                    <input type="number" name="telephone_personnel" class="form-control phone-number" required>
                                </div>
                            </div>

                            <div class="form-group col-md-3">
                                <label>Téléphone secondaire</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                    <div class="input-group-text">
                                        <i class="fas fa-phone"></i>
                                    </div>
                                    </div>
                                    <input type="number" name="telephone_secondaire" class="form-control phone-number">
                                </div>
                            </div>

                            <div class="form-group col-md-3">
                                <label for="inputPassword4">Nationalité actuelle</label>
                                <div class="selectgroup w-100">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text">
                                            <i class="fas fa-flag"></i>
                                        </div>
                                    </div>
                                    <select class="form-control select2" id="nationaliteActuelle" name="nationalite_actuelle_id">
                                    </select>
                                </div>
                            </div>

                        </div>


                        <!-- Deuxième ligne -->
                        <div class="form-row">
                            <div class="form-group col-md-3">
                                <label>Nom</label>
                                <input type="text" name="nom" class="form-control" required>
                            </div>

                            <div class="form-group col-md-3">
                                <label>Profession</label>
                                <div class="selectgroup w-100">
                                    <select class="form-control select2" id="profession" name="profession_id">
                                    </select>
                                </div>
                            </div>

                            <div class="form-group col-md-3">
                                <label>Situation matrimoniale</label>
                                <div class="selectgroup w-100">
                                    <select class="form-control select2" id="situation_matrimoniale_id" name="situation_matrimoniale_id">
                                    </select>
                                </div>
                            </div>

                            <div class="form-group col-md-3">
                                <label for="inputPassword4">Régime matrimoniale</label>
                                <input type="text" name="regime_matrimoniale" class="form-control" id="input" placeholder="">
                            </div>
                        </div>


                        <!-- Troisième ligne -->
                        <div class="form-row">
                            <div class="form-group col-md-3">
                                <label>Date de naissance</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                    <div class="input-group-text">
                                        <i class="fas fa-calendar"></i>
                                    </div>
                                    </div>
                                    <input type="date" name="date_naissance" id="date_naissance" class="form-control">
                                </div>
                            </div>

                            <div class="form-group col-md-1">
                                <label>Age</label>
                                <input type="number" name="age" id="age" class="form-control" required>
                            </div>

                            <div class="form-group col-md-3">
                                <label>Groupe Sanguin</label>
                                <div class="selectgroup w-100">
                                    <select class="form-control select2" id="groupeSanguin" name="groupe_sanguin_id">
                                    </select>
                                </div>
                            </div>

                            <div class="form-group col-md-5">
                                <label>Adresse</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                    <div class="input-group-text">
                                        <i class="fas fa-home"></i>
                                    </div>
                                    </div>
                                    <input type="text" name="adresse" class="form-control phone-number">
                                </div>
                            </div>
                        </div>

                        <!-- Quatrième ligne -->
                        <div class="form-row">
                            <div class="form-group col-md-4">
                                <label class="form-label">Sexe</label>
                                <div class="selectgroup w-100">
                                    <label class="selectgroup-item">
                                    <input type="radio" name="sexe" value="1" class="selectgroup-input-radio" checked required>
                                    <span class="selectgroup-button">Masculin</span>
                                    </label>
                                    <label class="selectgroup-item">
                                    <input type="radio" name="sexe" value="2" class="selectgroup-input-radio" required>
                                    <span class="selectgroup-button">Féminin</span>
                                    </label>
                                </div>
                            </div>

                            <div class="form-group col-md-4">
                                <label>Numéro d'Identité Nationale </label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                    <div class="input-group-text">
                                        <i class="fas fa-id-card"></i>
                                    </div>
                                    </div>
                                    <input type="text" name="numero_identite_nationale" id="numero_identite_nationale" class="form-control">
                                </div>
                            </div>
                            <!-- <div class="form-group col-md-3">
                                <label>Adresse d'origine</label>
                                <div class="selectgroup w-100">
                                    <select class="form-control select2" id="adresse_origine" name="adresse_id">
                                    </select>
                                </div>
                            </div> -->
                            <div class="form-group col-md-4">
                                <label>Scolarite</label>
                                <div class="selectgroup w-100">
                                    <select class="form-control select2" id="scolarite" name="scolarite_id">
                                    </select>
                                </div>
                            </div>


                        </div>


                    <div class="form-row">
                        <div class="form-group col-md-12">
                        <label style="text-align: center; color:darkolivegreen">Origine géographique</label>
                            </div>
                    </div>
                        <!-- Cinquième ligne -->

                        <div class="form-row">
                            
                            <div class="form-group col-md-4">
                                <label>Adrésse de précision</label>
                                <input type="text" name="precision_adresse" class="form-control" required>
                            </div>
                            <div class="form-group col-md-4">
                                <label>Quartier</label>
                                <input type="text" name="quartier" class="form-control" required>
                            </div>
                            <div class="form-group col-md-4">
                                <label>Village</label>
                                <input type="text" name="village" class="form-control" required>
                            </div>

                        </div>
                        
                        <!-- sixiéme ligne -->

                        <div class="form-row">
                            
                            <div class="form-group col-md-4">
                                <label>Commune</label>
                                <input type="text" name="commune" class="form-control" required>
                            </div>
                            <div class="form-group col-md-4">
                                <label>Region</label>
                                <input type="text" name="region" class="form-control" required>
                            </div>
                            <div class="form-group col-md-4">
                                <label>Ville</label>
                                <input type="text" name="ville" class="form-control" required>
                            </div>


                        </div>
                        <div class="form-group text-center">
                            <button onclick="cancelCreate(event)" class="btn  btn-round btn-warning">
                               Annuler
                            </button>
                            <button type="submit" class="btn  btn-round btn-success">
                              Valider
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
    <!-- JS Libraies -->
    <script type="text/javascript" src="{{ asset('bootstrap-otika/bundles/apexcharts/apexcharts.min.js') }}"></script>
    <!-- Page Specific JS File -->
    <script type="text/javascript" src="{{ asset('bootstrap-otika/js/scripts.js') }}"></script>
    <!-- Template JS File -->
    <script type="text/javascript" src="{{ asset('bootstrap-otika/js/page/index.js') }}"></script>
    <!-- Custom JS File -->
    <script type="text/javascript" src="{{ asset('bootstrap-otika/js/custom.js') }}"></script>

    <script type="text/javascript" src="{{ asset('bootstrap-otika/bundles/select2/dist/js/select2.full.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('bootstrap-otika/bundles/jquery-selectric/jquery.selectric.min.js') }}"></script>

    <script type="text/javascript" src="{{ asset('bootstrap-otika/bundles/jquery-ui/jquery-ui.min.js') }}"></script>


    <!-- Specific JS Files -->
    <script type="text/javascript" src="{{ asset('asset/js/dossier-patient/create.js') }}"></script>

    <script>
        setTimeout(function(){
            $(".sidebar-menu .dossier-patient, .sidebar-menu .dossier-patient .menu-li-a").addClass("active");
        });


        $('#age').change( function(){
            $('#date_naissance').val('');
        });

        $('#date_naissance').change( function(){

            var date = $('#date_naissance').val();

            if(date){
                var Age = age(date);
                $('#age').val(Age).attr('readonly', true);
            }else{
                $('#age').val('').attr('readonly', false);
            }

        });

        function age(birthDateString){
            const today = new Date();
            const birthDate = new Date(birthDateString);

            const yearsDifference = today.getFullYear() - birthDate.getFullYear();

            if (
                today.getMonth() < birthDate.getMonth() ||
                (today.getMonth() === birthDate.getMonth() && today.getDate() < birthDate.getDate())
            ) {
                return yearsDifference - 1;
            }

            return yearsDifference;
        }

    </script>

@endsection








