<!-- Specific CSS Files -->
<link rel="stylesheet" href="{{ asset('asset/css/consultations/index.css') }}">

<!-- General CSS Files -->
<link rel="stylesheet" href="{{ asset('bootstrap-otika/bundles/datatables/datatables.min.css') }}">
<link rel="stylesheet" href="{{ asset('bootstrap-otika/bundles/datatables/DataTables-1.10.16/css/dataTables.bootstrap4.min.css') }}">

<link rel="stylesheet" href="{{ asset('bootstrap-otika/bundles/select2/dist/css/select2.min.css') }}">
<link rel="stylesheet" href="{{ asset('bootstrap-otika/bundles/jquery-selectric/selectric.css') }}">

<link rel="stylesheet" href="{{ asset('bootstrap-otika/bundles/izitoast/css/iziToast.min.css') }}">

<link rel="stylesheet" href="{{ asset('bootstrap-otika/bundles/jquery1.12.1/jquery-ui-1.12.1/jquery-ui.css') }}">

<link rel="stylesheet" href="{{ asset('bootstrap-otika/bundles/ionicons/css/ionicons.min.css') }}">

<link rel="stylesheet" href="{{ asset('bootstrap-otika/bundles/pretty-checkbox/pretty-checkbox.min.css') }}">

@extends('layouts.consultation')


@section('content')

<!-- Main Content -->
<div class="main-content">
    <section class="section" style="margin-top: -40px;">
      <div class="section-body">
        <div class="row">

          <!-- IMAGE DE CHARGEMENT DE LA PAGE -->
          <div class="col-12 col-md-6 col-lg-12 align-center" id="image_load_waiting" >
            <img alt="image_load" src="{{ asset('bootstrap-otika/img/loading.gif') }}" style="margin-top: 100px;">
          </div>

          <!-- LISTE DES DOSSIERS PATIENTS -->
          <!-- LISTE DES DOSSIERS PATIENTS -->
          <div class="col-12" id="list-dossiers-patients-zone">
            <div class="card">
              <div class="card-header-div">
                <div class="icon-container row">
                    <div class="icon-preview">
                        <i class="fas fa-list"></i>
                    </div>
                    <div class="icon-class">LISTE DES PATIENTS</div>
                </div>
              </div>
              <div class="card-body">
                <div class="table-responsive">
                  <table class="table table-striped table-hover data-table table-bordered table-sm-2" style="width:100%;">
                    <thead>
                      <tr>
                        <th>N° dossier</th>
                        <th>Nom</th>
                        <th>Prénom</th>
                        <th>Age</th>
                        <th>Téléphone</th>
                        <th>Adresse</th>
                        <th>Options</th>
                      </tr>
                    </thead>
                    <tbody class="table-sm">

                    </tbody>
                  </table>
                </div>
              </div>

            </div>
          </div>

          <!-- EN-TETE DU DOSSIER PATIENT -->
          <!-- EN-TETE DU DOSSIER PATIENT -->

          <div class="col-12 col-md-6 col-lg-12 view-infos-dossier-patient-zone">

            <div class="card mb-2">
                <div class="card-body">
                    <div class="icon-container row">
                        <div class="icon-preview">
                            <i class="fas fa-folder-open"></i>
                        </div>
                        <div class="icon-class">DOSSIER DU PATIENT</div>
                    </div>
                </div>
            </div>

          </div>

          <input type='hidden' id='consultation_id'>
          <input type='hidden' id='patient_id'>


          <!-- INFOS D'ETAT CIVIL DU PATIENT -->
          <!-- INFOS D'ETAT CIVIL DU PATIENT -->

          <div class="col-12 col-md-6 col-lg-12 view-infos-dossier-patient-zone">
            <div class="card card-primary mb-2">

                <div class="card-header">
                    <div class="icon-preview color-primary">
                        <i class="far fa-address-card"></i>
                    </div>
                    <div class="title-header">
                        <h4><span>Infos d'état civil</span></h4>
                    </div>
                    <div class="container cursor-pointer fa-plus-icon" onclick="getEtatCivilAllDetail()">
                        <i class="fas fa-plus pull-right"></i>
                    </div>
                    <div class="container cursor-pointer fa-minus-icon" onclick="getEtatCivilSomeDetail()" style="display: none;">
                        <i class="fas fa-minus pull-right"></i>
                    </div>
                </div>

                <div class="row mt-sm-4" id="etat-civil-some-detail">
                    <div class="author-box col-lg-12">

                        <div class="table-responsive">
                            <table class="table table-striped">

                                <tr>
                                    <td>
                                        <a href="#">
                                            <img alt="image" src="{{ asset('asset/img/People-Patient-Female-icon-2.png') }}" class="rounded-circle patient-Female-icon" width="45" data-toggle="title">
                                            <img alt="image" src="{{ asset('asset/img/People-Patient-Male-icon-2.png') }}" class="rounded-circle patient-Male-icon" style="display: none;"  width="45" data-toggle="title">
                                        </a>
                                    </td>
                                   <td><a class="view_prenom_nom_some" id="view_all_prenom_nom_some"></a></td>
                                    <td><a class="view_age_some"></a> ans</td>
                                    <td><a class="view_groupe_sanguin_some"></a></td>
                                    <td><a class="view_adresse_some"></a></td>
                                    <td><a class="view_telephone_personnel_some"></a></td>
                                </tr>

                            </table>
                        </div>

                    </div>
                </div>

                <div class="row mt-sm-4" id="etat-civil-all-detail" style="display: none;">
                    <div class="author-box col-lg-3" >

                        <div class="author-box-center">
                            <img alt="image" src="{{ asset('asset/img/People-Patient-Female-icon-2.png') }}" class="rounded-circle author-box-picture patient-Female-icon" style="display: none;">
                            <img alt="image" src="{{ asset('asset/img/People-Patient-Male-icon-2.png') }}" class="rounded-circle author-box-picture patient-Male-icon" style="display: none;">
                            <div class="clearfix" style="padding-top: 10px;"></div>
                            <div class="author-box-name">
                            <a id="view_prenom_nom">Sarah Smith</a>
                            </div>
                            <div class="author-box-job">Groupe sanguin : <span id="view_groupe_sanguin" style="font-weight: bolder; font-size: 15px;"> </span></div>
                        </div>

                        <div class="text-center">
                             <div class="author-box-description">
                            <p> AGE: <span id="view_age"> </span></p>
                            <p> AGE EN MOIS: <span id="view_age_en_mois"> </span></p>
                            </div>
                            <div class="mb-2 mt-3">
                            <div class="text-small font-weight-bold" id="view_numero_dossier">Numéro dossier: </div>
                            </div>

                        </div>

                    </div>


                    <div class="author-box col-lg-9">
                        <div style="margin-top: -20px;">

                            <div class="tab-content padding-5"> <!-- tab-bordered -->
                                <div class="tab-pane fade show active" id="about" role="tabpanel" aria-labelledby="home-tab2">
                                <div class="row">
                                    <div class="col-md-4 col-6 b-r">
                                        <strong>Téléphone perso.</strong>
                                        <br>
                                        <p id="view_telephone_personnel" >Emily Smith</p>
                                    </div>
                                    <div class="col-md-4 col-6 b-r">
                                        <strong>Téléphone second.</strong>
                                        <br>
                                        <p id="view_telephone_secondaire">(123) 456 7890</p>
                                    </div>
                                    <div class="col-md-4 col-6 b-r">
                                        <strong>Email</strong>
                                        <br>
                                        <p id="view_email">johndeo@example.com</p>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4 col-6 b-r">
                                    <strong>Profession</strong>
                                    <br>
                                    <p id="view_profession" ></p>
                                    </div>
                                    <div class="col-md-4 col-6 b-r">
                                    <strong>Ethnie</strong>
                                    <br>
                                    <p id="view_ethnie"></p>
                                    </div>
                                    <div class="col-md-4 col-12">
                                    <strong>Situation matrimoniale</strong>
                                    <br>
                                    <p id="view_situation_matrimoniale"></p>
                                    </div>

                                </div>

                                <div class="row">

                                    <div class="col-md-4 col-6">
                                        <strong>NIN / CNI</strong>
                                        <br>
                                        <p id="view_numero_identite_nationale"></p>
                                    </div>

                                    <div class="col-md-4 col-6">
                                        <strong>Nationalité</strong>
                                        <br>
                                        <p id="view_nationalite_actuelle"></p>
                                    </div>

                                    <div class="col-md-4 col-12 b-r">
                                        <strong>Origine géographique</strong>
                                        <br>
                                        <p id="view_adresse" ></p>
                                    </div>


                                </div>

                                <div class="row">
                                    <div class="col-md-4 col-6 b-r">
                                        <strong>Date de naissance</strong>
                                        <br>
                                        <p id="view_date_naissance" ></p>
                                    </div>

                                    <div class="col-md-4 col-12">
                                        <strong>Régime matrimoniale</strong>
                                        <br>
                                        <p id="view_regime_matrimoniale"></p>
                                    </div>

                                    <div class="col-md-4 col-12 b-r">
                                        <strong>Scolarité</strong>
                                        <br>
                                        <p id="view_scolarite"></p>
                                    </div>
                                </div>



                            </div>

                            </div>
                        </div>
                    </div>
                <div class="card-body">

                    <div class="form-row" style="margin-top:0px;">
                        <div class="form-group col-md-12" >
                            <div class="p-1 rounded border mb-50" >
                                <span class="p-1 px-2 rounded text-white bold" style="background:rgb(14, 133, 133); top: -10px; font-size: 12px; position: absolute; margin-left: 5px;">
                                    <i class="fa fa-home mr-2"></i>Adresse Personelle
                                </span>
                                <div class="p-0 rounded border">
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr >
                                                <th><strong>Adresse précise</strong></th>
                                                <th><strong>Quartier</strong></th>
                                                <th><strong>Ville ou Village</strong></th>
                                                <th><strong>Commune</strong></th>
                                                <th><strong>Région</strong></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr >
                                                <td id="view_precision_adresse"></td>
                                                <td id="view_quartier" ></td>
                                                <td id="view_village_ville" ></td>
                                                <td id="view_commune" ></td>
                                                <td id="view_region" ></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="card-body">

                    <div class="form-row" style="margin-top: 0px;">
                        <div class="form-group col-md-12" >
                            <div class="p-1 rounded border mb-10" >
                                <span class="p-1 px-2 rounded text-white bold" style="background:rgb(14, 133, 133); top: -10px; font-size: 12px; position: absolute; margin-left: 5px;">
                                    <i class="fa fa-phone mr-2"></i>Contacts parents
                                </span>
                                <div class="p-0 rounded border">
                                    <div id="parentPatientsContainer">
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th><strong>Lien Familial</strong></th>
                                                    <th><strong>Sexe</strong></th>
                                                    <th><strong>Nom</strong></th>
                                                    <th><strong>Prénom</strong></th>
                                                    <th><strong>Téléphone personnel</strong></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr><td colspan="5" class="text-center">Aucun parent à afficher</td></tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                </div>

            </div>

          </div>

          <!-- MOTIFS DE CONSULTATION -->
          <!-- MOTIFS DE CONSULTATION -->
          <!-- MOTIFS DE CONSULTATION -->
          <div class="col-12 col-md-6 col-lg-12 view-infos-dossier-patient-zone">
            <div class="card card-primary mb-2">
                <div class="card-header">
                    
                    <div class="title-header" onclick="titleHeadMotif();">
                        <h4><span>Motifs de consultation & constantes</span></h4>
                    </div>

                </div>
                <div class="card-body row collapse show" id="motif-collapse"> <!-- mettre 'show' dans la class pour ouvrir par défaut-->

                <form id="form-infos-admission">
                    @csrf

                        <input type="hidden" id="patient_id" name="patient_id">
                        <input type="hidden" id="admission_id" name="admission_id">
                        <input type="hidden" id="consultation_id" name="consultation_id">

                    <div class="card-body">

                        <div class="row">

                            <div class="row col-md-3" style="z-index: 0; margin-left: 15px; margin-right: -10px; background: yello;">

                                <div class="form-group col-md-12">
                                    <label class="form-label">Type de consultation</label>
                                        <div class="selectgroup w-100">
                                    <div class="selectgroup w-100">
                                            <select class="form-control select2" id="type_consultation_id" name="type_consultation_id">
                                            </select>
                                        </div>
                                    </div>
                                </div>


                            </div>

                            <div class="row col-md-9">


                                <!-- Première ligne -->
                                <div class="form-group col-md-4">
                                    <label>Température (°C)</label>

                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <div class="input-group-text">
                                                <i class="wi wi-thermometer"></i>
                                            </div>
                                        </div>

                                        <input class="form-control number-size" id="temperature" name="temperature" type="number" min=34 max=45 step=any >

                                    </div>
                                </div>

                                <div class="form-group col-md-4">
                                    <label>Poids (kg)</label>

                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <div class="input-group-text">
                                                <i class="fas fa-weight"></i>
                                            </div>
                                        </div>

                                        <input class="form-control number-size" id="poids" name="poids" type="number" min=1 max=300  step=any >

                                    </div>
                                </div>

                                <div class="form-group col-md-4">
                                    <label>Taille (cm)</label>

                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <div class="input-group-text">
                                                <i class="fas fa-ruler-vertical"></i>
                                            </div>
                                        </div>

                                        <input class="form-control number-size" id="taille" name="taille" min=1 max=300 step=any type="number">

                                    </div>
                                </div>

                                <!-- Deuxième ligne -->

                                <div class="form-group col-md-4">
                                    <label>Pouls (bat/min)</label>

                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <div class="input-group-text">
                                                <i class="wi wi-earthquake"></i>
                                            </div>
                                        </div>

                                        <input class="form-control number-size" id="pouls" name="pouls" step=any type="number">

                                    </div>
                                </div>

                                <div class="form-group col-md-4">
                                    <label>Fréquence resp.</label>

                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <div class="input-group-text">
                                                <i class="fas fa-heartbeat"></i>
                                            </div>
                                        </div>

                                        <input class="form-control number-size" id="frequence_respiratoire" name="frequence_respiratoire" step=any type="number">

                                    </div>
                                </div>

                                <div class="form-group col-md-4">
                                    <label>Glycémie cap. (g/l)</label>

                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <div class="input-group-text">
                                                <i class="fas fa-cubes"></i>
                                            </div>
                                        </div>

                                        <input class="form-control number-size" id="glycemie_capillaire" name="glycemie_capillaire" step=any type="number">

                                    </div>
                                </div>

                                <!-- Troisième ligne -->

                                <div class="form-group col-md-3">
                                    <label>PA max (mmHg)</label>

                                    <div class="selectgroup w-100">
                                        <div class="input-group-prepend">
                                            <div class="input-group-text">
                                                <i class="fas fa-tachometer-alt"></i>
                                            </div>
                                        </div>

                                        <input class="form-control number-size" id="pression_arterielle_max" name="pression_arterielle_max" type="number" style="width: 80%;" min=1 max=200 >

                                    </div>
                                </div>
                                <div class="form-group col-md-2">
                                    <label>PA min (mmHg)</label>

                                    <div class="selectgroup w-100">

                                        <input class="form-control number-size" id="pression_arterielle_min" name="pression_arterielle_min" type="number" style="width: 80%;" min=1 max=200 >

                                    </div>
                                </div>

                                <div class="form-group col-md-3">
                                    <label>Bandelette - Albumine   </label>

                                    <div class="selectgroup w-100">
                                        <div class="input-group-prepend">
                                            <div class="input-group-text">
                                                <i class="material-icons">view_week</i>
                                            </div>
                                        </div>

                                        <select class="form-control select-size" id="albumine" name="albumine" >
                                            <option></option>
                                            <option value="Non">Non</option>
                                            <option value="1+">1+</option>
                                            <option value="2+">2+</option>
                                            <option value="3+">3+</option>
                                            <option value="4+">4+</option>
                                        </select>

                                    </div>
                                </div>
                                <div class="form-group col-md-2">
                                    <label> Sucre   </label>

                                    <div class="selectgroup w-100">

                                        <select class="form-control select-size" id="sucre" name="sucre" >
                                            <option></option>
                                            <option value="Non">Non</option>
                                            <option value="1+">1+</option>
                                            <option value="2+">2+</option>
                                            <option value="3+">3+</option>
                                            <option value="4+">4+</option>
                                        </select>


                                    </div>
                                </div>
                                <div class="form-group col-md-2">
                                    <label>Corps Cét.  </label>

                                    <div class="selectgroup w-100">

                                        <select class="form-control select-size" id="corps_cetonique" name="corps_cetonique" >
                                            <option></option>
                                            <option value="Non">Non</option>
                                            <option value="1+">1+</option>
                                            <option value="2+">2+</option>
                                            <option value="3+">3+</option>
                                            <option value="4+">4+</option>
                                        </select>

                                    </div>
                                </div>


                            </div>

                        </div>


                    </div>

                    <input type="hidden" id="id-to-edit">

                    <div class="form-group text-center">
                        <button type="submit" id="submit-form-motif-consultation" style="display: none;"></button>
                        <div class="boutons btn-motif-consultation validate-boutons boutonsValiderDesactiverDansHistorique">
                        <button type="submit" onclick="updateMotifConsultations(event)" class="btn btn-primary">Mettre à jour</button>
                        </div>
                    </div>

                </form>

                </div>

            </div>
          </div>

        </div>

            <div class="form-group text-center view-infos-dossier-patient-zone" style="margin-top: 25px;">
                <button onclick="closeView(event)" class="btn btn-lg btn-round btn-warning btn-fermer-dossier-patient" >
                    Fermer
                </button>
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
<script type="text/javascript" src="{{ asset('bootstrap-otika/bundles/jquery1.12.1/jquery-ui-1.12.1/jquery-ui.js') }}"></script>

<!-- Page Specific JS File -->
<script type="text/javascript" src="{{ asset('bootstrap-otika/js/page/datatables.js') }}"></script>

<script type="text/javascript" src="{{ asset('bootstrap-otika/bundles/select2/dist/js/select2.full.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('bootstrap-otika/bundles/jquery-selectric/jquery.selectric.min.js') }}"></script>

<!-- Specific JS Files -->

<script type="text/javascript" src="{{ asset('asset/js/consultations/show.js') }}"></script>

<script type="text/javascript" src="{{ asset('bootstrap-otika/bundles/sweetalert/sweetalert.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('bootstrap-otika/bundles/izitoast/js/iziToast.min.js') }}"></script>








<script>
    setTimeout(function(){
       $(".sidebar-menu .dropdown-menu .menu-li-a").removeClass("active");
       $(".sidebar-menu .dropdown-menu .menu-li-b").addClass("active");
    });
</script>




@endsection

