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
                            <!-- Première ligne -->
                           
                            <div class="form-row">

                                <div class="form-group col-md-3">
                                    <label>
                                        <span class="required-label">Prénom</span>
                                    </label>
                                
                                    <input type="text" name="prenom" class="form-control" required>
                                </div>

                                <div class="form-group col-md-3">
                                    <label>
                                        <span class="required-label">Nom</span>
                                    </label>
                                    <input type="text" name="nom" class="form-control" required>
                                </div>

                                <div class="form-group col-md-3">
                                    <label>
                                        <span class="required-label">Sexe</span>
                                    </label>
                                    <div class="selectgroup w-100">
                                        <label class="selectgroup-item">
                                        <input type="radio" name="sexe" value="1" class="selectgroup-input-radio" required>
                                        <span class="selectgroup-button">Masculin</span>
                                        </label>
                                        <label class="selectgroup-item">
                                        <input type="radio" name="sexe" value="2" class="selectgroup-input-radio" required>
                                        <span class="selectgroup-button">Féminin</span>
                                        </label>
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
                            <!-- Deuxième ligne -->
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

                                <div class="form-group col-md-2">
                                    <label>
                                        <span class="required-label">Age en année</span>
                                    </label>
                                    
                                    <input type="number" name="age" id="age" class="form-control" required>
                                </div>

                                <div class="form-group col-md-2">
                                    <label>Age en mois</label>
                                    <input type="number" name="age_en_mois" id="age_en_mois" class="form-control">
                                </div>

                                <div class="form-group col-md-3">
                                    <label>Origine Géographique</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                        <div class="input-group-text">
                                            <i class="fas fa-home"></i>
                                        </div>
                                        </div>
                                        <input type="text" name="origine_geographique" class="form-control">
                                    </div>
                                </div>

                                <div class="form-group col-md-2">
                                    <label>Ethnie</label>
                                    <div class="selectgroup w-100">
                                        <select class="form-control select2" id="ethnie" name="ethnie_id">
                                    </select>
                                    <div class="input-group-append">
                                        <button type="button" id="btnAjoutEthenie" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal" style="display: none;">+</button>
                                    </div>
                                    </div>
                                </div>
                            </div>



                        <!-- Troisième ligne -->
                        <!-- Troisième ligne -->
                        <div class="form-row">


                            <div class="form-group col-md-3">
                                <label>Numéro dossier source</label>
                                <input type="text" name="numero_dossier_source" class="form-control">
                            </div>

                            <div class="form-group col-md-3">
                                <label>Date d'inclusion</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                    <div class="input-group-text">
                                        <i class="fas fa-calendar"></i>
                                    </div>
                                    </div>
                                    <input type="date" name="date_inclusion" id="date_inclusion" class="form-control">
                                </div>
                            </div>
                            

                            <div class="form-group col-md-3">
                                <label> Type SDM</label>
                                <div class="selectgroup w-100">
                                    <select class="form-control select2" id="typeSdm" name="type_sdm_id">
                                </select>

                                </div>
                            </div>

                            {{-- <div class="form-group col-md-3" style="margin-top:30px;">
                                <label> 
                                    <span class="p-1 px-2 rounded text-white bold" style="background:rgb(14, 133, 133); top: -20px; font-size: 12px; position: absolute; margin-left: 5px;">
                                        <i class="fas fa-notes-medical mr-2"></i>Centre suivi
                                    </span>
                                </label>
                                <div class="selectgroup w-100">
                                    <select class="form-control select2" id="typeSdm" name="type_sdms_id">
                                </select>

                                </div>
                            </div> --}}


                        </div>

                            <!-- Quatrième ligne -->
                            <!-- Quatrième ligne -->
                            <div class="form-row">
                                            
                                <div class="form-group col-md-2">
                                    <label>
                                        <span class="required-label">Téléphone personnel</span>
                                    </label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                        <div class="input-group-text">
                                            <i class="fas fa-phone"></i>
                                        </div>
                                        </div>
                                        <input type="text" name="telephone_personnel" class="form-control phone-number" required>
                                    </div>
                                </div>

                                <div class="form-group col-md-2">
                                    <label>Autre Numéro</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                        <div class="input-group-text">
                                            <i class="fas fa-phone"></i>
                                        </div>
                                        </div>
                                        <input type="text" name="telephone_secondaire" class="form-control phone-number">
                                    </div>
                                </div>

                                <div class="form-group col-md-3">
                                    <label>Email</label>
                                    <input type="text" name="email" class="form-control">
                                </div>
                                <div class="form-group col-md-3">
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
                                <div class="form-group col-md-2">
                                    <label>Groupe Sanguin</label>
                                    <div class="selectgroup w-100">
                                        <select class="form-control select2" id="groupeSanguin" name="groupe_sanguin_id">
                                        </select>
                                    </div>
                                </div>

                            </div>

                            <!-- Cinquiéme ligne -->
                            <!-- Cinquiéme ligne -->

                            <div class="form-row">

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
                                        <select class="form-control select2" id="situation_matrimoniale" name="situation_matrimoniale_id">
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="inputPassword4">Régime matrimonial</label>
                                    <div class="selectgroup w-100">
                                        <select class="form-control select2" id="regime_matrimoniale" name="regime_matrimoniale_id">
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group col-md-3">
                                    <label>Scolarité</label>
                                    <div class="selectgroup w-100">
                                        <select class="form-control select2" id="scolarite" name="scolarite_id">
                                        </select>
                                    </div>
                                </div>


                            </div>





                                <!-- sixiéme ligne -->
                                <!-- sixiéme ligne -->
                                
                                <div class="form-row" style="margin-top:30px;" id="infos_parentales_patient">
                                    <div class="form-group col-md-12" >
                                        <div class="p-1 rounded border mb-10" >
                                            <span class="p-1 px-2 rounded text-white bold" style="background:rgb(14, 133, 133); top: -10px; font-size: 12px; position: absolute; margin-left: 5px;">
                                                <i class="fas fa-notes-medical mr-2"></i>Centre suivi
                                            </span>
                                            <div class="p-2 rounded border">
                                                    <div class="form-row">
                                                        
                                                        <div class="form-group col-md-3">
                                                            <label> Nom</label>
                                                            <div class="selectgroup w-100">
                                                                <select class="form-control select2" id="centreSuivi" name="centre_suivi_id">
                                                            </select>
                            
                                                            </div>
                                                        </div>
        

                                                    </div>
                                                    
    
                                            </div>
                                        </div>
                                    </div>
                                </div>

                         <!-- Septième ligne  -->
                         <!-- Septième ligne  -->
                                
                            <div class="form-row" style="margin-top:30px;" id="infos_parentales_patient">
                                <div class="form-group col-md-12" >
                                    <div class="p-1 rounded border mb-10" >
                                        <span class="p-1 px-2 rounded text-white bold" style="background:rgb(14, 133, 133); top: -10px; font-size: 12px; position: absolute; margin-left: 5px;">
                                            <i class="fa fa-home mr-2"></i>Adresse Personelle
                                        </span>
                                        <div class="p-2 rounded border">
                                                <div class="form-row">
                                                    
                                                    <div class="form-group col-md-4">
                                                        <label>Adresse précise</label>
                                                        <input type="text" name="precision_adresse" class="form-control" >
                                                    </div>
                                                    <div class="form-group col-md-2">
                                                        <label>Quartier</label>
                                                        <input type="text" name="quartier" class="form-control" >
                                                    </div>
                                                    <div class="form-group col-md-2">
                                                        <label>Ville ou Village</label>
                                                        <input type="text" name="village_ville" class="form-control" >
                                                    </div>
                                                    <div class="form-group col-md-2">
                                                        <label>Commune</label>
                                                        <input type="text" name="commune" class="form-control" >
                                                    </div>
                                                    <div class="form-group col-md-2">
                                                        <label>Région</label>
                                                        <input type="text" name="region" class="form-control" >
                                                    </div>
                                                </div>
                                                

                                        </div>
                                    </div>
                                </div>
                            </div>



                                <!-- Huitième ligne -->
                                <!-- Huitième ligne -->

                                <div class="form-row" style="margin-top:30px;" id="infos_parentales_patient">
                                    <div class="form-group col-md-12" >
                                        <div class="p-1 rounded border mb-10" >
                                            <span class="p-1 px-2 rounded text-white bold" style="background:rgb(14, 133, 133); top: -10px; font-size: 12px; position: absolute; margin-left: 5px;">
                                                <i class="fa fa-phone mr-2"></i>Contacts parents
                                            </span>
                                            <div class="p-2 rounded border">
                                                <div class="form-row" style="padding-top: 20px;">
                                                    
                                                    <div class="form-group col-md-2">
                                                        <label><span style="font-size: 14px;">Lien Familial</span></label>
                                                        <div class="selectgroup w-100">
                                                            <select class="form-control select2" id="lien_familial" name="lien_familial_parent1_id">
                                                            </select>
                                                    </div>
                                                    </div>
                                                    <div class="form-group col-md-3">
                                                        <label>
                                                            <span class="required-label">Prénom</span>
                                                        </label>
                                                
                                                        <input type="text" name="prenom_parent_1" class="form-control infos_parents infos_parents_1" >
                                                    </div>
                                                    <div class="form-group col-md-2">
                                                        <label>
                                                            <span class="required-label">Nom</span>
                                                        </label>
                                                       
                                                        <input type="text" name="nom_parent_1" class="form-control infos_parents infos_parents_1" >
                                                    </div>
                                                    <div class="form-group col-md-2">
                                                        <label>
                                                            <span class="required-label">Sexe</span>
                                                        </label>
                                                       
                                                        <div class="selectgroup w-100">
                                                            <label class="selectgroup-item">
                                                            <input type="radio" name="sexe_parent_1" value="1" class="selectgroup-input-radio">
                                                            <span class="selectgroup-button">Masculin</span>
                                                            </label>
                                                            <label class="selectgroup-item">
                                                            <input type="radio" name="sexe_parent_1" value="2" class="selectgroup-input-radio">
                                                            <span class="selectgroup-button">Féminin</span>
                                                            </label>
                                                        </div>
                                                    </div>

                                                    <div class="form-group col-md-3">
                                                        <label><span style="font-size: 14px;">N° Téléphone</span></label>
                                                        <input type="text" name="telephone_parent_1" class="form-control infos_parents infos_parents_1" onKeyPress="if(this.value.length==9) return false;" >
                                                    </div>
                                                    
                                                </div>

                                                <div class="form-row" style="padding-top: 20px;">
                                                    
                                                    <div class="form-group col-md-2">
                                                        <label><span style="font-size: 14px;">Lien Familial</span></label>
                                                        <div class="selectgroup w-100">
                                                            <select class="form-control select2" id="lien_familial" name="lien_familial_parent2_id">
                                                            </select>
                                                    </div>
                                                    </div>
                                                    <div class="form-group col-md-3">
                                                        <label>
                                                            <span class="required-label">Prénom</span>
                                                        </label>
                                                
                                                        <input type="text" name="prenom_parent_2" class="form-control infos_parents infos_parents_2" >
                                                    </div>
                                                    <div class="form-group col-md-2">
                                                        <label>
                                                            <span class="required-label">Nom</span>
                                                        </label>
                                                       
                                                        <input type="text" name="nom_parent_2" class="form-control infos_parents infos_parents_2" >
                                                    </div>
                                                    <div class="form-group col-md-2">
                                                        <label>
                                                            <span class="required-label">Sexe</span>
                                                        </label>
                                                       
                                                        <div class="selectgroup w-100">
                                                            <label class="selectgroup-item">
                                                            <input type="radio" name="sexe_parent_2" value="1" class="selectgroup-input-radio">
                                                            <span class="selectgroup-button">Masculin</span>
                                                            </label>
                                                            <label class="selectgroup-item">
                                                            <input type="radio" name="sexe_parent_2" value="2" class="selectgroup-input-radio">
                                                            <span class="selectgroup-button">Féminin</span>
                                                            </label>
                                                        </div>
                                                    </div>

                                                    <div class="form-group col-md-3">
                                                        <label><span style="font-size: 14px;">N° Téléphone</span></label>
                                                        <input type="text" name="telephone_parent_2" class="form-control infos_parents infos_parents_2" onKeyPress="if(this.value.length==9) return false;" >
                                                    </div>
                                                    
                                                </div>
                                                
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            <div class="form-group text-center">
                                <button type="submit" class="btn  btn-round btn-success">
                                Valider
                                </button>
                                <button onclick="cancelCreate(event)" class="btn  btn-round btn-warning">
                                Annuler
                                </button>
                            </div>

                        </form>



                        </div>

                    </div>

                </div>


                </div>
            </div>
        </section>

        <!-- Modal EN DEHORS DU FORM -->
        <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="formModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="formModalLabel">Ajout d'une nouvelle nationalité</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Fermer">
                        <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form id="formAjoutNationalite">
                            <div class="form-group">
                                <label>Libellé</label>
                                <input type="text" name="libelle" class="form-control" required>
                            </div>
                            <button type="submit" class="btn btn-success">Enregistrer</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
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
        
        $(document).ready(function() {
            $('#ethnie').on('change', function() {
                if ($(this).val() === 'autre') {
                    $('#btnAjoutEthenie').show();
                } else {
                    $('#btnAjoutEthenie').hide();
                }
            });
        });

    </script>

@endsection








