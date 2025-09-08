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

@extends('consultations.layout')


@section('content')

<!-- Main Content -->
<div class="main-content">
    <section class="section" style="margin-top: -40px;">
      <div class="section-body">
        <div class="row">

          <!-- IMAGE DE CHARGEMENT DE LA PAGE -->
          <div class="col-12 col-md-6 col-lg-12 align-center" id="image_load_wainting" >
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
                    <div class="title-header" >
                        <h4><span>Infos d'état civil </span></h4>
                    </div>
                    <div class="icon-pm-container container cursor-pointer fa-plus-icon" onclick="getEtatCivilAllDetail()">
                      <a class="btn btn-icon btn-primary">
                        <i class="fas fa-plus pull-right"></i>
                      </a>
                    </div>
                    <div class="icon-pm-container container cursor-pointer fa-minus-icon" onclick="getEtatCivilSomeDetail()" style="display: none;">
                      <a class="btn btn-icon btn-primary">
                        <i class="fas fa-minus pull-right"></i>
                      </a>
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
                                    <td><a class="view_prenom_nom" id="view_all_prenom_nom"></a></td>
                                    <td><a class="view_age"></a> ans</td>
                                    <td><a class="view_numero_dossier"></a></td>
                                    <td><a class="view_telephone_personnel"></a></td>
                                    <td><a class="view_adresse"></a></td>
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
                            <a class="view_prenom_nom" id="view_all_prenom_nom"></a>
                            </div>
                            <div class="author-box-job view_groupe_sanguin">Groupe sanguin : AB+</div>
                        </div>

                        <div class="text-center">
                            <div class="author-box-description">
                            <p>
                                AGE: <a class="view_age"></a> ans</td>
                            </p>
                            </div>
                            <div class="mb-2 mt-3">
                            <div class="text-small font-weight-bold view_numero_dossier">Numéro dossier: </div>
                            </div>

                        </div>

                    </div>


                    <div class="author-box col-lg-9">
                        <div style="margin-top: -20px;">

                        <div class="tab-content padding-5"> <!-- tab-bordered -->
                            <div class="tab-pane fade show active" id="about" role="tabpanel" aria-labelledby="home-tab2">
                            <div class="row">
                                <div class="col-md-3 col-6 b-r">
                                    <strong>Téléphone perso.</strong>
                                    <br>
                                    <p class="view_telephone_personnel view_infos_perso" >-</p>
                                </div>
                                <div class="col-md-3 col-6 b-r">
                                    <strong>Téléphone second.</strong>
                                    <br>
                                    <p class="view_telephone_secondaire view_infos_perso">-</p>
                                </div>
                                <div class="col-md-3 col-6 b-r">
                                    <strong>Email</strong>
                                    <br>
                                    <p class="view_email view_infos_perso">-</p>
                                </div>
                                <div class="col-md-3 col-6">
                                    <strong>Fax</strong>
                                    <br>
                                    <p class="view_fax view_infos_perso" >-</p>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-3 col-6 b-r">
                                <strong>Profession</strong>
                                <br>
                                <p class="view_profession view_infos_perso" >-</p>
                                </div>
                                <div class="col-md-3 col-6 b-r">
                                <strong>Ethnie</strong>
                                <br>
                                <p class="view_ethnie view_infos_perso">-</p>
                                </div>
                                <div class="col-md-6 col-12">
                                <strong>Situation matrimoniale</strong>
                                <br>
                                <p class="view_situation_matrimoniale view_infos_perso">-</p>
                                </div>

                            </div>

                            <div class="row">
                                <div class="col-md-3 col-6 b-r">
                                <strong>Date de naissance</strong>
                                <br>
                                <p class="view_date_naissance view_infos_perso" >-</p>
                                </div>
                                <div class="col-md-3 col-6 b-r">
                                <strong>Race</strong>
                                <br>
                                <p class="view_race view_infos_perso">-</p>
                                </div>
                                <div class="col-md-6 col-12">
                                <strong>Régime matrimoniale</strong>
                                <br>
                                <p class="view_regime_matrimoniale view_infos_perso">-</p>
                                </div>

                            </div>

                            <div class="row">

                                <div class="col-md-3 col-6">
                                    <strong>Nationalité</strong>
                                    <br>
                                    <p class="view_nationalite_actuelle view_infos_perso">-</p>
                                </div>

                                <div class="col-md-9 col-18 b-r">
                                    <strong>Adresse</strong>
                                    <br>
                                    <p class="view_adresse view_infos_perso" >-</p>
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
                <div class="card-header motif-head">
                    <div class="title-header" onclick="titleHeadMotif();">
                        <h4><span>Motifs de consultation & constantes</span></h4>
                    </div>

                    <div class="icon-pm-container container card-header-action motif-container">
                        <a data-collapse="#motif-collapse" class="btn btn-icon btn-primary motif-class" onclick="btnIconMotif();">
                            <i class="fas fa-minus pull-right"></i>
                        </a>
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

                                <div class="form-group col-md-3">
                                    <label>Motifs de consultation</label>

                                    <div class="field_wrapper">
                                        <div>

                                            <select name="field_name[]" class="form-control select2 selectric_select_motif motif-consultation-select" id="field_name_0"  style="width: 100%;" required>

                                            </select>

                                        </div>
                                    </div>

                                    <div style="cursor: pointer; margin-top: 10px;">
                                        <button class="btn btn-success add_button"
                                                onclick='return false;' title="Ajouter un champ">
                                            <i class="fas fa-plus"></i>
                                        </button>
                                    </div>

                                </div>

                                {{-- <div class="col-md-1" style="z-index: 0; margin-left: 40px; margin-right: -45px;"></div> --}}

                                <div class="row col-md-3" style="z-index: 0; margin-left: 25px; margin-right: -10px;">

                                    <div class="col-md-12" >
                                        <label class="form-label">Type de consultation</label>
                                        <div class="selectgroup w-100" >
                                            <label class="selectgroup-item">
                                            <input type="radio" name="type_consultation" id="type_consultation" value="1" class="selectgroup-input-radio type_consultation-1" required>
                                            <span class="selectgroup-button">Externe</span>
                                            </label>
                                            <label class="selectgroup-item">
                                            <input type="radio" name="type_consultation" id="type_consultation" value="2" class="selectgroup-input-radio type_consultation-2" required>
                                            <span class="selectgroup-button">Urgence</span>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-md-12 empty-input">
                                        <label>Durée d'évolution des signes</label>
                                        <textarea class="form-control duree_evol_signes" id="duree_evolution_signes" name="duree_evolution_signes" style="min-height: 150px; text-align: left; font-size: 16px !important; font-weight: normal !important; padding-left: 5px !important;"></textarea>
                                    </div>

                                </div>

                                <div class="row col-md-6">

                                    <!-- Première ligne -->
                                    <div class="form-group col-md-4">
                                        <label>Température (°C)</label>

                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <div class="input-group-text">
                                                    <i class="wi wi-thermometer"></i>
                                                </div>
                                            </div>

                                            <input class="form-control number-size" id="temperature" name="temperature" type="number" min=34 max=45 step=any required>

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

                                            <input class="form-control number-size" id="poids" name="poids" type="number" min=1 max=300  step=any required>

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
                                        <label title="Glycémie capillaire">Glycémie. (g/l)</label>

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

                                    <div class="form-group col-md-5">
                                        <label>PA max/min (mmHg)</label>

                                        <div class="selectgroup w-100">
                                            <div class="input-group-prepend">
                                                <div class="input-group-text">
                                                    <i class="fas fa-tachometer-alt"></i>
                                                </div>
                                            </div>

                                            <input class="form-control number-size" id="pa_max" name="pa_max" type="number" style="width: 80%;" min=1 max=200 >
                                            <input class="form-control number-size" id="pa_min" name="pa_min" type="number" style="width: 80%;" min=1 max=200 >

                                        </div>
                                    </div>

                                    <div class="form-group col-md-7">
                                        <label><i title="Bandelettes">B.</i> - Albumine | Sucre | Corps Cét.  </label>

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
                                            <select class="form-control select-size" id="sucre" name="sucre" >
                                                <option></option>
                                                <option value="Non">Non</option>
                                                <option value="1+">1+</option>
                                                <option value="2+">2+</option>
                                                <option value="3+">3+</option>
                                                <option value="4+">4+</option>
                                            </select>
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



                        <button type="submit" id="submit-form-motif-consultation" style="display: none;"></button>
                        <div class="boutons btn-motif-consultation validate-boutons boutonsValiderDesactiverDansHistorique">
                            <button class="btn btn-danger btn-icon" onclick="validerMotifsConsultation(event);" id="submit-form-motif-consultation-event" >Valider</button>
                        </div>

                    </form>

                </div>

            </div>
          </div>

        <!-- HISTORIQUES OU TERRAIN PARTICULIER -->
        <!-- HISTORIQUES OU TERRAIN PARTICULIER -->
        <!-- HISTORIQUES OU TERRAIN PARTICULIER -->
        <div class="col-12 col-md-6 col-lg-12 view-infos-dossier-patient-zone">
            <div class="card card-primary mb-2">

                <div class="card-header antecedent-terrain-head">
                    <div class="title-header" onclick="titleHeadAntecedentTerrain();">
                        <h4><span> Historiques ou terrain particulier </span></h4>
                    </div>

                    <div class="icon-pm-container container card-header-action">
                        <a data-collapse="#antecedent-terrain-collapse" class="btn btn-icon btn-primary antecedent-terrain-class" onclick="btnIconAntecedentTerrain();">
                            <i class="fas fa-plus pull-right"></i>
                        </a>
                    </div>
                </div>

                <div class="card-body collapse" id="antecedent-terrain-collapse">

                    <div id="menu-antecedent-terrain-historique-interface">
                        <ul class="nav nav-pills" id="myTab2" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" id="terrain-particulier-tab" data-toggle="tab" href="#terrain-particulier" role="tab"
                                aria-controls="terrain-particulier" aria-selected="true">Terrain particulier</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="historiques-tab" data-toggle="tab" href="#historiques" role="tab"
                                aria-controls="historiques" aria-selected="false">Historiques</a>
                            </li>

                        </ul>
                        <div class="tab-content tab-bordered" id="myTab3Content">
                            <div class="tab-pane fade show active" id="terrain-particulier" role="tabpanel" aria-labelledby="terrain-particulier-tab">

                                <!-- MENU TERRAIN PARTICULIER-->
                                <!-- MENU TERRAIN PARTICULIER-->
                                <div class="input-terrain-particulier">

                                    <div id="menu-antecedent-terrain-interface">

                                        <div class="row col-md-12 text-center ">
                                            <!-- Antécédents personnels -->
                                            <div class="form-group col-md-6">
                                                <div class="col-md-12">
                                                    <i class="fas fa-female" style="font-size: 100px;" onclick="antecedentsPersonnelsInterface();"></i>
                                                    <i class="fas fa-male" style="font-size: 100px;" onclick="antecedentsPersonnelsInterface();"></i>
                                                </div>
                                                <div class="col-md-12 title-picture">
                                                    <span  onclick="antecedentsPersonnelsInterface();" >Antécédents personnels</span>
                                                </div>
                                            </div>

                                            <!-- Antécédents familiaux -->
                                            <div class="form-group col-md-6 svg-picture">

                                                <div class="col-md-12">
                                                    <svg onclick="antecedentsFamiliauxInterface();" width="98.666px" height="98.666px" viewBox="0 0 98.666 98.666" style="enable-background:new 0 0 98.666 98.666; font-size: 100px; cursor: pointer;" xml:space="preserve">
                                                        <circle class="st1" cx="49.332" cy="53.557" r="10.297"/>
                                                        <path class="st1" d="M53.7,64.556h-8.737c-7.269,0-13.183,5.916-13.183,13.184v10.688l0.027,0.166l0.735,0.229
                                                            c6.937,2.168,12.965,2.892,17.927,2.892c9.688,0,15.303-2.764,15.65-2.938l0.688-0.351l0.071,0.002V77.739
                                                            C66.883,70.472,60.971,64.556,53.7,64.556z"/>
                                                        <circle class="st1" cx="28.312" cy="23.563" r="16.611"/>
                                                        <path class="st1" d="M70.35,40.174c9.174,0,16.609-7.44,16.609-16.613c0-9.17-7.438-16.609-16.609-16.609c-9.176,0-16.61,7.437-16.61,16.609
                                                            S61.174,40.174,70.35,40.174z"/>
                                                        <path class="st1" d="M41.258,62.936c-2.637-2.274-4.314-5.632-4.314-9.378c0-4.594,2.519-8.604,6.243-10.743
                                                            c-2.425-0.965-5.061-1.511-7.826-1.511H21.266C9.54,41.303,0,50.847,0,62.571v17.241l0.043,0.269L1.23,80.45
                                                            c10.982,3.432,20.542,4.613,28.458,4.656v-7.367C29.688,70.595,34.623,64.599,41.258,62.936z"/>
                                                        <path class="st1" d="M77.398,41.303H63.305c-2.765,0-5.398,0.546-7.824,1.511c3.727,2.139,6.246,6.147,6.246,10.743
                                                            c0,3.744-1.678,7.102-4.313,9.376c2.656,0.661,5.101,2.02,7.088,4.008c2.888,2.89,4.479,6.726,4.478,10.8v7.365
                                                            c7.916-0.043,17.477-1.225,28.457-4.656l1.187-0.369l0.044-0.269V62.571C98.664,50.847,89.124,41.303,77.398,41.303z"/>
                                                    </svg>
                                                </div>
                                                <div class="col-md-12 title-picture">
                                                    <span  onclick="antecedentsFamiliauxInterface();" >Antécédents familiaux</span>
                                                </div>


                                            </div>
                                        </div>

                                    </div>

                                    <div style="display: none;" id="antecedents-personnels-interface">

                                        <div class="form-row col-md-12 text-center">
                                            <button class="btn badge btn-outline-primary btn-sm btn-icon icon-left btn-menu-principal-terrain-particulier" onclick="antecedentsPersonnelsRetourMenuInterface();">
                                                <i class="fas fa-arrow-left"></i> Menu principal
                                            </button>
                                            <span style="color: rgb(14, 133, 133); font-size: 15px;"> &nbsp;&nbsp; Antécédents personnels</span>
                                            
                                            
                                        </div>

                                        <div class="form-row col-md-12 text-center" style="margin-top: 10px;">

                                            <!-- Habitudes de vie -->
                                            <div class="form-group col-md-3 svg-picture">

                                                <div class="col-md-12">

                                                    <svg onclick="antecedentsPersHabitudesDeVieInterface();" x="0px" y="0px" width="98.666px" height="98.666px"
                                                        viewBox="0 0 460.552 460.552" style="enable-background:new 0 0 460.552 460.552; cursor: pointer;" xml:space="preserve">
                                                        <circle class="st1" id="XMLID_1053_" cx="165.878" cy="37.906" r="37.906"/>
                                                        <path class="st1" id="XMLID_1070_" d="M363.011,107.406c-1.546-4.751-6.652-7.351-11.403-5.803l-37.119,12.082
                                                            c-7.17-5.357-17.363-4.79-23.868,1.732l-31.077,31.157l-2.221-16.916c-0.81-23.145-19.948-41.763-43.257-41.763
                                                            c-12.033,0-85.696,0-97.38,0c-23.747,0-43.163,19.319-43.282,43.066L72.729,265.33c-0.051,10.101,8.097,18.331,18.197,18.381
                                                            c0.031,0,0.063,0,0.094,0c10.058,0,18.237-8.129,18.288-18.198l0.675-134.369c0-0.001,0-0.001,0-0.002
                                                            c0.011-2,1.638-3.615,3.639-3.609c2,0.006,3.618,1.629,3.618,3.629l0.009,307.442c0,12.122,9.827,21.948,21.948,21.948
                                                            s21.948-9.827,21.948-21.948V267.91c0-2.617,2.121-4.738,4.738-4.738s4.738,2.121,4.738,4.738v170.694
                                                            c0,12.122,9.827,21.948,21.948,21.948c12.121,0,21.948-9.827,21.948-21.948l-0.389-307.437c-0.002-1.831,1.478-3.319,3.31-3.325
                                                            c1.831-0.006,3.323,1.471,3.332,3.304c0-0.001,0,0,0,0c0.008,1.645-0.426-2.139,7.343,57.039
                                                            c0.907,6.91,5.663,12.704,12.263,14.941c6.606,2.238,13.902,0.525,18.821-4.406l57.324-57.471
                                                            c3.046-3.054,4.777-6.916,5.217-10.893l35.471-11.546C361.959,117.263,364.558,112.157,363.011,107.406z"/>
                                                        <path class="st1" id="XMLID_1075_" d="M387.302,29.68c-2.94-10.61-5.845-15.312-4.512-23.32c0.087-0.523-0.108-1.053-0.471-1.283
                                                            c-0.363-0.23-0.8-0.1-1.056,0.316c-2.478,4.02-5.669,11.143-4.77,20.227c1.023,10.338,3.347,15.658,2.365,22.343
                                                            c-0.14,0.952,0.214,1.906,0.867,2.336c0.653,0.43,1.445,0.232,1.94-0.485C385.404,44.404,389.245,36.695,387.302,29.68z"/>
                                                        <path class="st1" id="XMLID_1076_" d="M361.011,45.418c0.087-0.522-0.108-1.053-0.471-1.283c-0.363-0.23-0.8-0.1-1.056,0.315
                                                            c-2.478,4.02-5.668,11.143-4.77,20.227c1.022,10.338,3.347,15.658,2.365,22.343c-0.14,0.952,0.214,1.906,0.867,2.336
                                                            c0.653,0.43,1.445,0.232,1.94-0.485c3.74-5.409,7.58-13.118,5.637-20.133C362.583,58.128,359.679,53.426,361.011,45.418z"/>

                                                    </svg>

                                                </div>
                                                <div class="col-md-12 title-picture">
                                                    <span  onclick="antecedentsPersHabitudesDeVieInterface();" >Habitude de vie</span>
                                                </div>

                                            </div>

                                            <!-- Antécédents médicaux -->
                                            <div class="form-group col-md-3 svg-picture">

                                                <div class="col-md-12">

                                                    <svg onclick="antecedentsPersAntecedentsMedicauxInterface();"  x="0px" y="0px" width="98.666px" height="98.666px" viewBox="0 0 97.594 97.594" style="enable-background:new 0 0 97.594 97.594; cursor: pointer;"
                                                            xml:space="preserve">
                                                                <circle  class="st1" cx="48.194" cy="10.099" r="10.099"/>
                                                                <path  class="st1" d="M50.708,20.784l-2.515,2.532c0,0-2.474-2.552-2.465-2.556c-0.011,0.004-20.023,6.825-16.406,30.535
                                                                    c0.202,2.021,1.708,4.031,3.697,4.031c0.131,0,0.263-0.006,0.396-0.02c2.154-0.216,3.726-2.138,3.511-4.291
                                                                    c-0.593-5.93-0.166-10.081,0.931-13.155c0,0,0,10.928,0,13.993c0,3.463,0.717,3.813,0.717,3.813l0.002,37.294
                                                                    c0.001,2.559,2.075,4.633,4.634,4.633c2.56,0,4.634-2.074,4.634-4.633L47.842,60.74c0.184,0.009,0.367,0.023,0.552,0.023
                                                                    c0.036,0,0.071-0.005,0.107-0.005L48.5,92.96c0,2.56,2.075,4.633,4.634,4.633c2.56,0,4.634-2.073,4.634-4.633l0.001-37.312
                                                                    c0,0,0.763-1.023,0.763-3.795c0-2.373,0-4.715,0-4.715c3.321-0.638,8.882-2.425,10.082-7.347
                                                                    C69.917,34.442,57.647,22.777,50.708,20.784z M58.53,34.812c1.87,1.756,2.318,2.772,2.421,3.11
                                                                    c-0.354,0.367-1.284,0.803-2.421,1.151V34.812z M54.205,50.818h-12.02c-0.583,0-1.057-0.473-1.057-1.057V31.931
                                                                    c0-0.583,0.474-1.056,1.057-1.056h2.675v-0.462c0-0.583,0.473-1.057,1.056-1.057h4.559c0.583,0,1.057,0.473,1.057,1.057v0.462
                                                                    h2.675c0.583,0,1.057,0.473,1.057,1.056v7.797c-0.932,0.224-1.759,0.333-2.188,0.364c-2.159,0.156-3.784,2.033-3.628,4.192
                                                                    c0.148,2.064,1.869,3.639,3.905,3.639c0.096,0,0.189-0.003,0.286-0.01c0.452-0.033,1.008-0.098,1.623-0.196v2.045
                                                                    C55.261,50.346,54.788,50.818,54.205,50.818z"/>
                                                    </svg>
                                                </div>
                                                <div class="col-md-12 title-picture">
                                                    <span  onclick="antecedentsPersAntecedentsMedicauxInterface();" >Antécédents médicaux</span>
                                                </div>

                                            </div>

                                            <!-- Antécédents chirurgicaux -->
                                            <div class="form-group col-md-3 svg-picture">

                                                <div class="col-md-12">

                                                    <svg onclick="antecedentsPersAntecedentsChirurgicauxInterface();" width="98.666px" height="98.666px" viewBox="0 0 48 48" fill="none" style="cursor: pointer; ">
                                                        <path class="st1" fill-rule="evenodd" clip-rule="evenodd" d="M27.1847 36.6487C26.5567 36.2385 25.8062 36 25 36C22.7909 36 21 37.7908 21 40C21 42.2091 22.7909 44 25 44C27.2011 44 28.987 42.2221 28.9999 40.0239L29.2239 36H30.7761L31.0001 40.0232C31.0126 42.2217 32.7986 44 35 44C37.2091 44 39 42.2091 39 40C39 37.7908 37.2091 36 35 36C34.1938 36 33.4434 36.2385 32.8153 36.6487L30.9985 4.01025L30 4.06583L29.0016 4.01025L27.1847 36.6487ZM30.6648 34L30 22.058L29.3353 34H30.6648ZM31 17.9999C31 18.5522 30.5523 18.9999 30 18.9999C29.4477 18.9999 29 18.5522 29 17.9999C29 17.4476 29.4477 16.9999 30 16.9999C30.5523 16.9999 31 17.4476 31 17.9999ZM23 40C23 38.8954 23.8954 38 25 38C26.1046 38 27 38.8954 27 40C27 41.1045 26.1046 42 25 42C23.8954 42 23 41.1045 23 40ZM35 38C33.8954 38 33 38.8954 33 40C33 41.1045 33.8954 42 35 42C36.1046 42 37 41.1045 37 40C37 38.8954 36.1046 38 35 38Z" fill="#333333"/>
                                                        <path class="st1" d="M16 14V4C16 4 12.5667 6.05996 12.0617 13.9968C11.9916 15.0992 12.8954 16 14 16C15.1046 16 16 15.1046 16 14Z" fill="#333333"/>
                                                        <path class="st1" fill-rule="evenodd" clip-rule="evenodd" d="M13 18.5C13 17.6716 13.6716 17 14.5 17C15.3284 17 16 17.6716 16 18.5V19.2929L13 22.2929V18.5ZM13 23.7071V26.2929L16 23.2929V20.7071L13 23.7071ZM13 30.2929V27.7071L16 24.7071V27.2929L13 30.2929ZM13 31.7071V42.5C13 43.3284 13.6716 44 14.5 44C15.3284 44 16 43.3284 16 42.5V28.7071L13 31.7071Z" fill="#333333"/>
                                                    </svg>
                                                </div>
                                                <div class="col-md-12 title-picture">
                                                    <span  onclick="antecedentsPersAntecedentsChirurgicauxInterface();" >Antécédents chirurgicaux</span>
                                                </div>

                                            </div>

                                            <!-- Gynéco-obstétrique -->
                                            <div class="form-group col-md-3 svg-picture menu-tp-interface-gyneco-obstetrique">

                                                <div class="col-md-12">

                                                    <svg onclick="antecedentsPersGynecoObstetriqueInterface();" version="1.1" x="0px" y="0px" width="98.666px" height="98.666px" viewBox="0 0 97.042 97.043" style="enable-background:new 0 0 97.042 97.043; cursor: pointer;" xml:space="preserve">
                                                        <path class="st1" d="M4.04,30.251c0.83,0.435,1.872,0.607,2.88,0.775c1.223,0.203,2.488,0.414,3.264,1.065c0.597,0.552,0.923,1.31,1.237,2.043
                                                            c0.06,0.14,0.121,0.271,0.182,0.406c-0.576,3.079,0.707,6.34,3.503,8.145c3.688,2.377,8.607,1.316,10.985-2.373
                                                            c2.38-3.688,1.317-8.606-2.371-10.986c-3.688-2.379-8.608-1.316-10.987,2.371c-0.282,0.438-0.513,0.895-0.699,1.36
                                                            c-0.282-0.596-0.634-1.203-1.188-1.715c-1.002-0.845-2.404-1.077-3.761-1.303c-0.974-0.162-1.892-0.314-2.569-0.67
                                                            c-1.306-0.722-1.922-1.552-1.692-2.276c0.207-0.652,1.133-1.24,2.463-1.376v1.267h30.45c0.87,1.428,2.217,3.225,3.43,3.099
                                                            c0.675-0.077,1.154-0.669,1.424-1.759c0.607-2.452,1.088-2.535,1.093-2.536c0.74-0.036,2.147,4.456,2.828,6.609
                                                            c0.042,0.131,0.082,0.258,0.124,0.388c-0.865,0.573-1.465,1.355-1.465,2.489c0,0.983,0.429,1.86,1.101,2.476
                                                            c0.028,0.385,0.087,0.781,0.203,1.186c0.229,0.792,0.603,1.471,1.044,1.988l3.633-1.047c0.079-0.53,0.063-1.124-0.057-1.739
                                                            c3.534-1.365,6.012-5.031,5.85-4.889v5.456c-0.038,0.162-0.081,0.35-0.127,0.551c3.724,0.55,8.371,2.783,9.625,10.273
                                                            c0,0,5.496-0.848,10.854,1.562c0,0-2.133-10.422-2.601-12.362v-6.485c1.288,2.681,2.091,6.522,2.009,12.41
                                                            c-0.025,1.858,1.461,3.387,3.319,3.414c0.017,0,0.032,0,0.048,0c1.838,0,3.34-1.477,3.364-3.32
                                                            c0.224-16.004-5.666-22.101-15.5-26.364c-0.008-0.002-0.017-0.002-0.021-0.004l-2.097,2.199l-2.159-2.175
                                                            c-1.203,0.295-2.379,0.833-3.404,1.565c-0.029,0.016-2.859,2.053-5.059,5.071c-1.738,2.388-3.499,5.816-6.663,6.867
                                                            c-0.347,0.115-0.683,0.249-1.006,0.396c-0.022-0.069-0.043-0.137-0.065-0.206c-1.43-4.523-2.382-7.308-3.779-7.308
                                                            c-0.011,0-0.022,0.001-0.034,0.001c-0.859,0.027-1.467,1.013-2.032,3.295c-0.177,0.714-0.409,0.987-0.567,1.006
                                                            c-0.482,0.052-1.325-0.887-2.128-2.105h1.216v-4.269h-2.203V4.142H7.287v18.574H5.285v2.005c-1.697,0.148-3.052,0.922-3.416,2.071
                                                            C1.686,27.37,1.53,28.863,4.04,30.251z M9.685,6.539H33.54v15.379H9.685V6.539z"/>
                                                        <path class="st1" d="M92.902,68.555l-14.884-6.013c-0.516-0.207-1.066-0.313-1.621-0.313h-3.793v-0.824c0-0.422-0.109-0.813-0.291-1.166
                                                            l14.032,3.83c0.37,0.102,0.743,0.149,1.11,0.149c1.851,0,3.545-1.229,4.057-3.101c0.611-2.242-0.709-4.557-2.951-5.168
                                                            l-18.484-5.045c-0.367-0.102-0.728-0.149-1.13-0.148l-5.702,0.028c-1.816-14.507-16.083-9.661-16.083-9.661
                                                            c-4.023,1.498-7.182,1.022-8.689,0.617l-3.862-2.49c-0.208-0.134-0.42-0.245-0.634-0.346l-1.585-0.462
                                                            c-2.175-0.279-4.415,0.747-5.888,2.14c0,0-0.664,0.567-1.13,1.326c-0.446,0.726-0.794,1.631-0.794,1.631l-0.011,0.021
                                                            c-0.899,2.603-0.61,6.176,2.136,7.947l14.744,9.509c0.175,0.112,0.354,0.213,0.532,0.305c0,0.027-0.008,0.055-0.008,0.082v0.824
                                                            h-4.192L18.168,48.615c0.097-0.107,0.19-0.221,0.27-0.348c0.72-1.149,0.371-2.667-0.78-3.389l-6.677-4.182
                                                            c-1.121-0.702-2.584-0.384-3.327,0.698c-1.888-0.924-4.214-0.372-5.449,1.406c-1.363,1.965-0.876,4.662,1.089,6.025l30.665,21.285
                                                            c0.724,0.504,1.586,0.771,2.468,0.771h5.717c0.364,0.98,1.302,1.684,2.407,1.684h5.439v20.326h-2.649
                                                            c-1.146,0-2.074,0.93-2.074,2.074c0,1.146,0.929,2.076,2.074,2.076h20.027c1.146,0,2.075-0.93,2.075-2.076
                                                            s-0.93-2.074-2.075-2.074h-2.779V72.568h5.439c1.105,0,2.043-0.701,2.408-1.684h3.119l14.105,5.697
                                                            c0.53,0.214,1.08,0.316,1.618,0.316c1.716,0,3.337-1.024,4.017-2.709C96.19,71.973,95.12,69.449,92.902,68.555z M55.568,52.564
                                                            c-0.63,0.644-1.668,0.871-2.612,1.078c-2.08,0.455-4.194,0.688-6.292,0.688c-10.229,0-17.198-5.471-17.489-5.702
                                                            c-1.002-0.799-1.634-1.941-1.777-3.216c-0.145-1.275,0.216-2.529,1.017-3.533c0.916-1.15,2.286-1.809,3.757-1.809
                                                            c1.074,0,2.131,0.366,2.976,1.033c1.187,0.916,4.263,4.009,11.166,4.009c1.622,0,3.332-0.194,5.084-0.578
                                                            c0.344-0.075,0.693-0.111,1.042-0.111c2.271,0,4.271,1.61,4.754,3.828C57.625,50.764,55.641,52.439,55.568,52.564z"/>
                                                        <path class="st1" d="M63.947,17.723c4.488,0,8.128-3.638,8.128-8.127c0-1.877-0.65-3.592-1.724-4.965h-2.628V3.398h1.443
                                                            c-0.506-0.425-1.055-0.799-1.653-1.092C66.897,0.95,65.534,0,63.95,0c-1.582,0-2.941,0.947-3.562,2.303
                                                            c-0.601,0.293-1.152,0.669-1.659,1.095h1.65v1.233h-2.836c-1.067,1.373-1.722,3.088-1.722,4.965
                                                            C55.823,14.085,59.459,17.723,63.947,17.723z M63.95,1.715c1.219,0,2.207,0.99,2.207,2.208c0,1.217-0.988,2.207-2.207,2.207
                                                            c-1.217,0-2.207-0.99-2.207-2.207C61.743,2.706,62.733,1.715,63.95,1.715z"/>
                                                        <path class="st1" d="M54.379,46.061c-0.004-0.002-0.006-0.004-0.01-0.006c-0.758-0.484-1.701-0.681-2.648-0.475
                                                            c-10.815,2.364-16.723-2.847-17.001-3.116c-1.366-1.362-3.577-1.375-4.954-0.021c-1.389,1.361-1.411,3.592-0.049,4.98
                                                            c0.271,0.274,6.188,5.828,16.47,5.828c2.136,0,4.483-0.229,7.039-0.792c1.899-0.414,3.103-2.294,2.687-4.191
                                                            C55.706,47.321,55.135,46.547,54.379,46.061z"/>
                                                        <path class="st1" d="M16.932,13.264c0.833-1.405,0.367-3.227-1.038-4.058c-0.457-0.271-0.978-0.415-1.507-0.415
                                                            c-1.043,0-2.02,0.557-2.55,1.453c-0.403,0.68-0.518,1.477-0.322,2.243c0.196,0.766,0.68,1.411,1.361,1.814
                                                            c0.457,0.27,0.977,0.413,1.505,0.413l0,0C15.423,14.715,16.4,14.16,16.932,13.264z"/>
                                                        <path class="st1" d="M30.669,17.408c-0.258-0.198-2.584-1.928-4.949-1.928c-0.331,0-0.653,0.033-0.957,0.101
                                                            c-0.158,0.033-0.31,0.079-0.458,0.132l-0.106,0.057l-0.263,0.199c-2.339-0.903-2.194-2.676-2.115-3.639l0.014-0.168
                                                            c0.005-0.592-0.135-1.298-0.469-2.386c-0.219-0.715-1.008-1.136-1.727-0.918c-0.728,0.222-1.141,0.996-0.919,1.727
                                                            c0.39,1.274,0.365,1.327,0.205,1.671l-0.048,0.105c-0.063,0.141-0.181,0.289-0.359,0.457c-1.62,1.002-2.574,2.283-2.56,3.471
                                                            c0.007,0.612,0.289,1.142,0.755,1.418l4.9,2.902c0.335,0.198,0.702,0.3,1.09,0.3c0.914,0,1.841-1.069,2.363-1.949
                                                            c0.038-0.063,0.065-0.119,0.082-0.175c0.153-0.244,0.279-0.272,0.365-0.291c0.064-0.014,0.139-0.021,0.222-0.021
                                                            c0.871,0,2.197,0.386,2.81,0.71c1.045,0.554,2.077,0.726,2.45,0.176C31.542,18.549,31.421,17.984,30.669,17.408z"/>
                                                    </svg>
                                                </div>
                                                <div class="col-md-12 title-picture">
                                                    <span  onclick="antecedentsPersGynecoObstetriqueInterface();" >Gynéco-obstétrique</span>
                                                </div>

                                            </div>

                                        </div>

                                    </div>

                                    <!-- Vue Habitudes de vie -->
                                    <div style="display: none;" class="form-row col-md-12 text-center" id="interface-habitude-vie">

                                        <div class="col-md-1 text-left">
                                            <button class="btn badge btn-outline-primary btn-sm btn-icon icon-left btn-retour-menu-habitude-vie" onclick="btnRetourMenuHabitudeVieInterface();">
                                                <i class="fas fa-arrow-left"></i> Menu
                                            </button>
                                        </div>
                                        <div class="row col-md-11 text-left title-contenu-interface-menu" >
                                            <span> Habitudes de vie </span>
                                        </div>


                                        <div class="col-md-12 text-left" style="margin-top: 10px;">

                                            <nav aria-label="breadcrumb">
                                                <ol class="breadcrumb">
                                                    <li class="breadcrumb-item form-row col-md-12" style="border:1px solid re;">

                                                        <div class="col-md-3 text-left title-contenu-simple" style="border: 1px solid gree;">

                                                            <div class="selectgroup selectgroup-pills svg-picture" style="margin-left: -20px;">
                                                                {{-- <svg width="30px" height="30px" viewBox="0 0 512 512">
                                                                    <path class="st1" fill="#000" d="M224 32c9.036 24.71 106.984 58.72 156.096 64-37.096 7.89-53.042 10.52-57.545 32-13.076 62.384 191.477 60.478 115.73 152.223 69.11-15.788 57.922-116.197 15.887-129.84-27.237-8.84-63.75-11.67-47.75-38.383C425.962 88.104 503.57 59.74 448 32zM28.096 292v64h87v-64zm105 0v64h274v-64zm292 0v64h16v-64zm34 0v64h17v-64z"/>
                                                                </svg>  --}}

                                                                <svg width="30px" height="30px" x="0px" y="0px" viewBox="0 0 386.143 386.143" style="enable-background:new 0 0 386.143 386.143;" xml:space="preserve">
                                                                    <path class="st1" d="M293.071,57.795h-18.895c-5.522,0-10,4.478-10,10v1.404c0,2.276-0.401,4.456-1.105,6.497V46c0-5.522-4.477-10-10-10h-30h-30
                                                                        h-20V10c0-5.522-4.478-10-10-10h-30c-5.522,0-10,4.478-10,10v65.696c-0.703-2.041-1.104-4.221-1.104-6.497v-1.404
                                                                        c0-5.522-4.477-10-10-10H93.071c-5.522,0-10,4.478-10,10v286.543c0,17.537,14.266,31.805,31.801,31.805h156.398
                                                                        c17.535,0,31.801-14.268,31.801-31.805V67.795C303.071,62.272,298.594,57.795,293.071,57.795z M243.071,86.398h-10V56h10V86.398z
                                                                        M213.071,86.398h-10V56h10V86.398z M183.071,56v30.398h-10V56H183.071z M143.071,20h10v26v40.398h-10V20z M141.967,109.199h102.209
                                                                        c18.836,0,34.673-13.086,38.895-30.646v151.305l-83.391-73.415c-3.777-3.326-9.438-3.324-13.215,0l-83.395,73.415V78.554
                                                                        C107.294,96.113,123.131,109.199,141.967,109.199z M271.271,366.143H114.872c-6.507,0-11.801-5.296-11.801-11.805v-97.834
                                                                        l90.002-79.231l89.998,79.231v97.834C283.071,360.847,277.777,366.143,271.271,366.143z"/>
                                                                </svg> &ensp;
                                                                <span> Fumeur &ensp;&ensp;&ensp;</span>
                                                                <label class="selectgroup-item">
                                                                    <input type="radio" name="hv_fumeur" id="hv_fumeur" value="1" class="selectgroup-input group-hv-options" onclick="habitudeVieShowInterfaceInput(this.value, 'habitudeVieFumeurInputs');">
                                                                    <span class="selectgroup-button selectgroup-button-icon group-hv-options" style="font-size: 12px;">Oui</span>
                                                                </label>
                                                                <label class="selectgroup-item">
                                                                    <input type="radio" name="hv_fumeur" id="hv_fumeur" value="-1" class="selectgroup-input group-hv-options" onclick="habitudeVieShowInterfaceInput(this.value, 'habitudeVieFumeurInputs');">
                                                                    <span class="selectgroup-button selectgroup-button-icon group-hv-options" style="font-size: 12px;">Non</span>
                                                                </label>

                                                            </div>
                                                        </div>

                                                        <div class="input-group col-md-3 habitudeVieFumeurInputs group-hv-interface" style="display: none;">
                                                            <div class="input-group-prepend">
                                                                <div class="input-group-text style-historique-antecedent-span">
                                                                    <span title="Date début">DD</span>
                                                                </div>
                                                            </div>

                                                            <input class="form-control style-historique-antecedent-input  group-hv-inputs" id="hv_fumeur_date_debut" name="hv_fumeur_date_debut" type="date">

                                                        </div>

                                                        <div class="input-group col-md-3 habitudeVieFumeurInputs group-hv-interface" style="display: none;">
                                                            <div class="input-group-prepend">
                                                                <div class="input-group-text style-historique-antecedent-span">
                                                                    <span title="Date d'arr&ecirc;t">DA</span>
                                                                </div>
                                                            </div>

                                                            <input class="form-control style-historique-antecedent-input  group-hv-inputs" id="hv_fumeur_date_arret" name="hv_fumeur_date_arret" type="date">
                                                        </div>

                                                        <div class="input-group col-md-2 habitudeVieFumeurInputs group-hv-interface" style="display: none;">
                                                            <div class="input-group-prepend">
                                                                <div class="input-group-text style-historique-antecedent-span">
                                                                    <span title="nombre de paquet / jour">Nb Paq/j </span>
                                                                </div>
                                                            </div>

                                                            <input class="form-control style-historique-antecedent-input  group-hv-inputs" id="hv_fumeur_nb_paquet_jour" name="hv_fumeur_nb_paquet_jour" max="10" min="0" step=any type="number" onchange="habitudeVieShowNbPaquetParAnnnee(this.value);" onkeyup="habitudeVieShowNbPaquetParAnnnee(this.value);">
                                                        </div>

                                                        <div class="input-group col-md-1 habitudeVieFumeurInputs group-hv-interface" style="display: none;">
                                                            <span class="hv_fumeur_nb_paquet_annee" > </span> <br>
                                                            <span class="hv_fumeur_nb_paquet_annee_unite">  </span>
                                                        </div>

                                                    </li>
                                                </ol>
                                            </nav>

                                            <nav aria-label="breadcrumb">
                                                <ol class="breadcrumb">
                                                    <li class="breadcrumb-item form-row col-md-12">

                                                        <div class="col-md-3 text-left title-contenu-simple">
                                                            <div class="selectgroup selectgroup-pills svg-picture" style="margin-left: -20px;">

                                                                <svg width="30px" height="30px" viewBox="0 0 15 15">
                                                                    <path class="st1" d="M14,4h-4v3.44l0,0c0,0,0,0,0,0.06c0.003,0.9096,0.6193,1.7026,1.5,1.93V13H11c-0.2761,0-0.5,0.2239-0.5,0.5&#xA;&#x9;S10.7239,14,11,14h2c0.2761,0,0.5-0.2239,0.5-0.5S13.2761,13,13,13h-0.5V9.43c0.8807-0.2274,1.497-1.0204,1.5-1.93c0,0,0,0,0-0.06&#xA;&#x9;l0,0V4z M13,7.5c0,0.5523-0.4477,1-1,1s-1-0.4477-1-1V5h2V7.5z M5.5,2.5V2C5.7761,2,6,1.7761,6,1.5S5.7761,1,5.5,1V0.5&#xA;&#x9;C5.5,0.2239,5.2761,0,5,0H4C3.7239,0,3.5,0.2239,3.5,0.5V1C3.2239,1,3,1.2239,3,1.5S3.2239,2,3.5,2v0.5C3.5,3.93,1,5.57,1,7v6&#xA;&#x9;c0,0.5523,0.4477,1,1,1h5c0.5318-0.0465,0.9535-0.4682,1-1V7C8,5.65,5.5,3.85,5.5,2.5z M4.5,12C3.1193,12,2,10.8807,2,9.5&#xA;&#x9;S3.1193,7,4.5,7S7,8.1193,7,9.5S5.8807,12,4.5,12z"/>
                                                                </svg> &ensp;
                                                                <span> Alcoolique &ensp;</span>
                                                                <label class="selectgroup-item">
                                                                    <input type="radio" name="hv_alcoolique" id="hv_alcoolique" value="1" class="selectgroup-input group-hv-options"  onclick="habitudeVieShowInterfaceInput(this.value, 'habitudeVieAlcooliqueInputs');">
                                                                    <span class="selectgroup-button selectgroup-button-icon group-hv-options" style="font-size: 12px;">Oui</span>
                                                                </label>
                                                                <label class="selectgroup-item">
                                                                    <input type="radio" name="hv_alcoolique" id="hv_alcoolique" value="-1" class="selectgroup-input group-hv-options"  onclick="habitudeVieShowInterfaceInput(this.value, 'habitudeVieAlcooliqueInputs');">
                                                                    <span class="selectgroup-button selectgroup-button-icon group-hv-options" style="font-size: 12px;">Non</span>
                                                                </label>
                                                            </div>
                                                        </div>

                                                        <div class="input-group col-md-3 habitudeVieAlcooliqueInputs group-hv-interface" style="display: none;">
                                                            <div class="input-group-prepend">
                                                                <div class="input-group-text style-historique-antecedent-span">
                                                                    <span title="Date début">DD</span>
                                                                </div>
                                                            </div>

                                                            <input class="form-control style-historique-antecedent-input group-hv-inputs" id="hv_alcoolique_date_debut" name="hv_alcoolique_date_debut" type="date">

                                                        </div>

                                                        <div class="input-group col-md-3 habitudeVieAlcooliqueInputs group-hv-interface" style="display: none;">
                                                            <div class="input-group-prepend">
                                                                <div class="input-group-text style-historique-antecedent-span">
                                                                    <span title="Date d'arr&ecirc;t">DA</span>
                                                                </div>
                                                            </div>

                                                            <input class="form-control style-historique-antecedent-input group-hv-inputs" id="hv_alcoolique_date_arret" name="hv_alcoolique_date_arret" type="date">
                                                        </div>

                                                        <div class="input-group col-md-3 habitudeVieAlcooliqueInputs group-hv-interface" style="display: none;">

                                                        </div>

                                                    </li>
                                                </ol>
                                            </nav>

                                            <nav aria-label="breadcrumb">
                                                <ol class="breadcrumb">
                                                    <li class="breadcrumb-item form-row col-md-12">

                                                        <div class="col-md-3 text-left title-contenu-simple">

                                                            <div class="selectgroup selectgroup-pills svg-picture" style="margin-left: -20px;">

                                                                <svg width="30px" height="30px" x="0px" y="0px" viewBox="0 0 512 512" style="enable-background:new 0 0 512 512;" xml:space="preserve">

                                                                    <path class="st1" d="M509.013,98.41L413.591,2.987C411.677,1.075,409.084,0,406.379,0s-5.299,1.075-7.212,2.987L375.135,27.02
                                                                        c-3.983,3.983-3.983,10.441,0,14.424l29.543,29.543l-26.572,26.572l-13.993-13.993c-3.984-3.982-10.44-3.982-14.425,0
                                                                        L115.02,318.235c-3.983,3.983-3.983,10.441,0,14.425l24.948,24.948L25.606,471.97c-3.983,3.983-3.983,10.441,0,14.425
                                                                        c1.992,1.992,4.602,2.987,7.212,2.987s5.22-0.995,7.212-2.987l114.363-114.363l24.948,24.948c1.992,1.991,4.602,2.987,7.212,2.987
                                                                        s5.22-0.996,7.212-2.987l234.668-234.668c3.983-3.983,3.983-10.441,0-14.425l-13.993-13.993l26.572-26.572l29.544,29.544
                                                                        c1.913,1.912,4.507,2.987,7.212,2.987s5.298-1.075,7.212-2.987l24.032-24.032C512.996,108.85,512.996,102.393,509.013,98.41z
                                                                        M186.553,375.344l-49.898-49.898l19.504-19.504l10.105,10.105c1.992,1.992,4.602,2.987,7.212,2.987s5.22-0.995,7.212-2.987
                                                                        c3.983-3.983,3.983-10.441,0-14.425l-10.105-10.105l16.677-16.677l10.105,10.105c1.992,1.992,4.602,2.987,7.212,2.987
                                                                        c2.61,0,5.22-0.995,7.212-2.987c3.983-3.983,3.983-10.441,0-14.425l-10.105-10.105l16.677-16.677l10.105,10.105
                                                                        c1.992,1.992,4.602,2.987,7.212,2.987s5.22-0.995,7.212-2.987c3.983-3.983,3.983-10.441,0-14.425l-10.105-10.105l16.677-16.677
                                                                        l10.105,10.105c1.992,1.992,4.602,2.987,7.212,2.987c2.61,0,5.22-0.995,7.212-2.987c3.983-3.983,3.983-10.441,0-14.425
                                                                        l-10.105-10.105l16.676-16.677l10.105,10.105c1.992,1.992,4.602,2.987,7.212,2.987c2.61,0,5.22-0.995,7.212-2.987
                                                                        c3.983-3.983,3.983-10.441,0-14.425l-10.105-10.105l61.914-61.914l49.9,49.903L186.553,375.344z M400.018,119.471l-7.488-7.488
                                                                        l26.572-26.572l7.488,7.488L400.018,119.471z M477.769,115.231L396.77,34.232l9.609-9.609l80.999,80.999L477.769,115.231z"/>

                                                                    <path class="st1" d="M19.531,492.468c-3.984-3.982-10.44-3.982-14.424,0.001l-2.12,2.12c-3.983,3.983-3.983,10.441,0,14.425
                                                                        C4.979,511.005,7.589,512,10.199,512s5.22-0.995,7.212-2.987l2.12-2.12C23.514,502.91,23.514,496.451,19.531,492.468z"/>
                                                                </svg> &ensp;
                                                                <span> Drogué &ensp;&ensp;&ensp;</span>
                                                                <label class="selectgroup-item">
                                                                    <input type="radio" name="hv_drogue" id="hv_drogue" value="1" class="selectgroup-input group-hv-options" onclick="habitudeVieShowInterfaceInput(this.value, 'habitudeVieDrogueInputs');">
                                                                    <span class="selectgroup-button selectgroup-button-icon group-hv-options" style="font-size: 12px;">Oui</span>
                                                                </label>
                                                                <label class="selectgroup-item">
                                                                    <input type="radio" name="hv_drogue" id="hv_drogue" value="-1" class="selectgroup-input group-hv-options" onclick="habitudeVieShowInterfaceInput(this.value, 'habitudeVieDrogueInputs');">
                                                                    <span class="selectgroup-button selectgroup-button-icon group-hv-options" style="font-size: 12px;">Non</span>
                                                                </label>
                                                            </div>

                                                        </div>

                                                        <div class="input-group col-md-3 habitudeVieDrogueInputs group-hv-interface" style="display: none;">
                                                            <div class="input-group-prepend">
                                                                <div class="input-group-text style-historique-antecedent-span">
                                                                    <span title="Date début">DD</span>
                                                                </div>
                                                            </div>

                                                            <input class="form-control style-historique-antecedent-input group-hv-inputs" id="hv_drogue_date_debut" name="hv_drogue_date_debut" type="date">

                                                        </div>

                                                        <div class="input-group col-md-3 habitudeVieDrogueInputs group-hv-interface" style="display: none;">
                                                            <div class="input-group-prepend">
                                                                <div class="input-group-text style-historique-antecedent-span">
                                                                    <span title="Date d'arr&ecirc;t">DA</span>
                                                                </div>
                                                            </div>

                                                            <input class="form-control style-historique-antecedent-input group-hv-inputs" id="hv_drogue_date_arret" name="hv_drogue_date_arret" type="date">
                                                        </div>

                                                        <div class="input-group col-md-3 habitudeVieDrogueInputs group-hv-interface" style="display: none;">

                                                        </div>

                                                    </li>
                                                </ol>
                                            </nav>


                                            <nav aria-label="breadcrumb">
                                                <ol class="breadcrumb">
                                                    <li class="breadcrumb-item form-row col-md-12">
                                                        <div class="col-md-3 text-left title-contenu-simple">
                                                            <div class="selectgroup selectgroup-pills svg-picture"  style="margin-left: -20px;">
                                                                <svg width="30px" height="30px" x="0px" y="0px" viewBox="0 0 60 60" style="enable-background:new 0 0 60 60;" xml:space="preserve">
                                                                    <path class="st1" d="M18,26c-2.206,0-4,1.794-4,4s1.794,4,4,4s4-1.794,4-4S20.206,26,18,26z"/>
                                                                    <path class="st1" d="M30,26c-2.206,0-4,1.794-4,4s1.794,4,4,4s4-1.794,4-4S32.206,26,30,26z"/>
                                                                    <path class="st1" d="M46,30c0-2.206-1.794-4-4-4s-4,1.794-4,4s1.794,4,4,4S46,32.206,46,30z"/>
                                                                    <path class="st1" d="M2.414,30l13.293-13.293c0.391-0.391,0.391-1.023,0-1.414s-1.023-0.391-1.414,0l-14,14c-0.391,0.391-0.391,1.023,0,1.414
                                                                        l14,14C14.488,44.902,14.744,45,15,45s0.512-0.098,0.707-0.293c0.391-0.391,0.391-1.023,0-1.414L2.414,30z"/>
                                                                    <path class="st1" d="M59.707,29.293l-14-14c-0.391-0.391-1.023-0.391-1.414,0s-0.391,1.023,0,1.414L57.586,30L44.293,43.293
                                                                        c-0.391,0.391-0.391,1.023,0,1.414C44.488,44.902,44.744,45,45,45s0.512-0.098,0.707-0.293l14-14
                                                                        C60.098,30.316,60.098,29.684,59.707,29.293z"/>
                                                                </svg>&ensp;
                                                                <span> Autres &ensp;&ensp;&ensp;&ensp;</span>
                                                                <label class="selectgroup-item">
                                                                    <input type="radio" name="hv_autres" id="hv_autres" value="1" class="selectgroup-input group-hv-options" onclick="habitudeVieShowInterfaceInput(this.value, 'habitudeVieAutresInputs');">
                                                                    <span class="selectgroup-button selectgroup-button-icon group-hv-options" style="font-size: 12px;">Oui</span>
                                                                </label>
                                                                <label class="selectgroup-item">
                                                                    <input type="radio" name="hv_autres" id="hv_autres" value="-1" class="selectgroup-input group-hv-options" onclick="habitudeVieShowInterfaceInput(this.value, 'habitudeVieAutresInputs');">
                                                                    <span class="selectgroup-button selectgroup-button-icon group-hv-options" style="font-size: 12px;">Non</span>
                                                                </label>
                                                            </div>
                                                        </div>

                                                        <div class="input-group col-md-9 habitudeVieAutresInputs group-hv-interface" style="display: none;">
                                                            <div class="input-group-prepend">
                                                                <div class="input-group-text style-historique-antecedent-span">
                                                                    <span title="Note sur les autres habitudes de vie">Note</span>
                                                                </div>
                                                            </div>

                                                            <input class="form-control style-historique-antecedent-input group-hv-inputs" id="hv_note" name="hv_note" type="text">

                                                        </div>


                                                    </li>
                                                </ol>
                                            </nav>

                                        </div>

                                        <div class="boutons btn-terrain-particulier-habitude-vie  boutonsValiderDesactiverDansHistorique">
                                            <button class="btn btn-danger btn-icon" onclick="validerTerrainParticulierHabitudeVie()" >Valider</button>
                                        </div>

                                    </div>

                                    <!-- Vue Antécédents médicaux -->
                                    <div style="display: none;" class="form-row col-md-12 text-center" id="interface-antecedents-medicaux">

                                        <div class="col-md-1 text-left">
                                            <button class="btn badge btn-outline-primary btn-sm btn-icon icon-left btn-retour-menu-antecedents-medicaux" onclick="btnRetourMenuAntecedentsMedicauxInterface();">
                                                <i class="fas fa-arrow-left"></i> Menu
                                            </button>
                                        </div>
                                        <div class="row col-md-11 text-left title-contenu-interface-menu" >
                                            <span> Antécédents médicaux </span>
                                        </div>

                                        <div class="col-md-12 text-left" style="margin-top: 10px;">

                                            <nav aria-label="breadcrumb">
                                                <ol class="breadcrumb">
                                                    <li class="breadcrumb-item form-row col-md-12" style="border:1px solid re;">

                                                        <div class="col-md-12 text-left title-contenu-simple" style="border: 1px solid gree;">

                                                            <div class="selectgroup selectgroup-pills svg-picture" style="margin-left: -20px;">

                                                                <svg width="30px" height="30px"  x="0px" y="0px" viewBox="0 0 439.814 439.814" style="enable-background:new 0 0 439.814 439.814;" xml:space="preserve">

                                                                    <path class="st1"  d="M166.864,91.238H272.95c16.821,0,30.457-13.636,30.457-30.457c0-16.821-13.636-30.457-30.457-30.457h-5.395
                                                                        C265.158,13.19,250.451,0,232.657,0h-25.5c-17.795,0-32.501,13.189-34.898,30.324h-5.395c-16.821,0-30.457,13.636-30.457,30.457
                                                                        C136.407,77.602,150.043,91.238,166.864,91.238z"/>
                                                                    <path class="st1"  d="M313.407,20.814h-18.821c11.413,6.203,19.879,17.154,22.75,30.182c22.979,1.998,41.071,21.33,41.071,44.818v269
                                                                        c0,24.812-20.188,45-45,45h-187c-24.813,0-45-20.188-45-45v-269c0-23.488,18.092-42.82,41.071-44.818
                                                                        c2.87-13.028,11.336-23.979,22.75-30.182h-18.821c-41.355,0-75,33.645-75,75v269c0,41.354,33.645,75,75,75h187
                                                                        c41.355,0,75-33.646,75-75v-269C388.407,54.459,354.763,20.814,313.407,20.814z"/>
                                                                    <path class="st1"  d="M312.907,143.314h-93c-8.284,0-15,6.716-15,15c0,8.284,6.716,15,15,15h93c8.284,0,15-6.716,15-15
                                                                        C327.907,150.03,321.191,143.314,312.907,143.314z"/>
                                                                    <path class="st1"  d="M312.907,223.314h-93c-8.284,0-15,6.716-15,15c0,8.283,6.716,15,15,15h93c8.284,0,15-6.717,15-15
                                                                        C327.907,230.03,321.191,223.314,312.907,223.314z"/>
                                                                    <path class="st1"  d="M312.907,303.314h-93c-8.284,0-15,6.716-15,15c0,8.283,6.716,15,15,15h93c8.284,0,15-6.717,15-15
                                                                        C327.907,310.03,321.191,303.314,312.907,303.314z"/>
                                                                    <path class="st1"  d="M197.407,158.314c0-24.854-20.147-45-45.001-45c-24.853,0-45,20.146-45,45c0,17.423,9.909,32.522,24.392,40
                                                                        c-14.483,7.477-24.392,22.576-24.392,40c0,17.423,9.909,32.521,24.392,40c-14.483,7.477-24.392,22.576-24.392,40
                                                                        c0,24.853,20.147,45,45,45c24.854,0,45.001-20.147,45.001-45c0-17.424-9.909-32.523-24.393-40
                                                                        c14.484-7.479,24.393-22.577,24.393-40c0-17.424-9.909-32.523-24.393-40C187.499,190.836,197.407,175.737,197.407,158.314z
                                                                        M180.139,298.631c3.307,3.308,3.307,8.67,0,11.979l-27.39,27.39c-1.654,1.653-3.82,2.479-5.989,2.479s-4.335-0.826-5.989-2.479
                                                                        l-16.096-16.095c-3.307-3.307-3.307-8.671,0-11.979c3.31-3.309,8.672-3.309,11.979,0l10.105,10.104l21.399-21.399
                                                                        C171.467,295.322,176.829,295.322,180.139,298.631z M180.139,218.63c3.307,3.308,3.307,8.67,0,11.979l-27.39,27.39
                                                                        c-1.654,1.653-3.82,2.479-5.989,2.479s-4.335-0.826-5.989-2.479l-16.096-16.095c-3.307-3.307-3.307-8.671,0-11.979
                                                                        c3.31-3.309,8.672-3.309,11.979,0l10.105,10.104l21.399-21.4C171.467,215.322,176.829,215.322,180.139,218.63z M180.139,150.608
                                                                        l-27.39,27.39c-1.654,1.653-3.82,2.48-5.989,2.48s-4.335-0.827-5.989-2.48l-16.096-16.095c-3.307-3.307-3.307-8.671,0-11.979
                                                                        c3.31-3.308,8.672-3.308,11.979,0l10.105,10.105l21.399-21.4c3.307-3.308,8.67-3.308,11.979,0
                                                                        C183.446,141.938,183.446,147.301,180.139,150.608z"/>
                                                                </svg>

                                                                &ensp;&ensp;&ensp;&ensp;
                                                                <div class="pretty p-icon p-curve p-tada">
                                                                    <input type="checkbox" name="am_diabete" id="am_diabete" value="1" class="group-am-checkbox" onclick="tPChangeStyleLabelSelectForAntecedentMedicauxFamiliaux('am', 'tp', 'diabete');"/>
                                                                    <div class="state p-success-o title-contenu-simple tp-diabete-label am-checkbox-label">
                                                                        <i class="icon fa fa-check"></i>
                                                                        <label>Diabète</label>
                                                                    </div>
                                                                </div>
                                                                &ensp;&ensp;
                                                                <div class="pretty p-icon p-curve p-tada">
                                                                    <input type="checkbox" name="am_hta"  id="am_hta" value="2" class="group-am-checkbox" onclick="tPChangeStyleLabelSelectForAntecedentMedicauxFamiliaux('am', 'tp', 'hta');" />
                                                                    <div class="state p-success-o title-contenu-simple tp-hta-label am-checkbox-label">
                                                                        <i class="icon fa fa-check"></i>
                                                                        <label>Hypertension artérielle (HTA)</label>
                                                                    </div>
                                                                </div>
                                                                &ensp;&ensp;
                                                                <div class="pretty p-icon p-curve p-tada">
                                                                    <input type="checkbox" name="am_drepanocytose" id="am_drepanocytose" value="3" class="group-am-checkbox" onclick="tPChangeStyleLabelSelectForAntecedentMedicauxFamiliaux('am', 'tp', 'drepanocytose');"/>
                                                                    <div class="state p-success-o title-contenu-simple tp-drepanocytose-label am-checkbox-label">
                                                                        <i class="icon fa fa-check"></i>
                                                                        <label>Drépanocytose</label>
                                                                    </div>
                                                                </div>
                                                                &ensp;&ensp;
                                                                <div class="pretty p-icon p-curve p-tada">
                                                                    <input type="checkbox" name="am_dyslepidemie" id="am_dyslepidemie" value="4" class="group-am-checkbox" onclick="tPChangeStyleLabelSelectForAntecedentMedicauxFamiliaux('am', 'tp', 'dyslepidemie');"/>
                                                                    <div class="state p-success-o title-contenu-simple tp-dyslepidemie-label am-checkbox-label">
                                                                        <i class="icon fa fa-check"></i>
                                                                        <label>Dyslépidémie</label>
                                                                    </div>
                                                                </div>
                                                                &ensp;&ensp;
                                                                <div class="pretty p-icon p-curve p-tada">
                                                                    <input type="checkbox" name="am_asthme" id="am_asthme" value="5" class="group-am-checkbox" onclick="tPChangeStyleLabelSelectForAntecedentMedicauxFamiliaux('am', 'tp', 'asthme');"/>
                                                                    <div class="state p-success-o title-contenu-simple tp-asthme-label am-checkbox-label">
                                                                        <i class="icon fa fa-check"></i>
                                                                        <label>Asthme</label>
                                                                    </div>
                                                                </div>

                                                            </div>

                                                        </div>

                                                    </li>
                                                </ol>
                                            </nav>

                                            <nav aria-label="breadcrumb">
                                                <ol class="breadcrumb">
                                                    <li class="breadcrumb-item form-row col-md-12">
                                                        <div class="col-md-3 text-left title-contenu-simple">
                                                            <div class="selectgroup selectgroup-pills svg-picture"  style="margin-left: -20px;">
                                                                <svg width="30px" height="30px" x="0px" y="0px" viewBox="0 0 60 60" style="enable-background:new 0 0 60 60;" xml:space="preserve">
                                                                    <path class="st1" d="M18,26c-2.206,0-4,1.794-4,4s1.794,4,4,4s4-1.794,4-4S20.206,26,18,26z"/>
                                                                    <path class="st1" d="M30,26c-2.206,0-4,1.794-4,4s1.794,4,4,4s4-1.794,4-4S32.206,26,30,26z"/>
                                                                    <path class="st1" d="M46,30c0-2.206-1.794-4-4-4s-4,1.794-4,4s1.794,4,4,4S46,32.206,46,30z"/>
                                                                    <path class="st1" d="M2.414,30l13.293-13.293c0.391-0.391,0.391-1.023,0-1.414s-1.023-0.391-1.414,0l-14,14c-0.391,0.391-0.391,1.023,0,1.414
                                                                        l14,14C14.488,44.902,14.744,45,15,45s0.512-0.098,0.707-0.293c0.391-0.391,0.391-1.023,0-1.414L2.414,30z"/>
                                                                    <path class="st1" d="M59.707,29.293l-14-14c-0.391-0.391-1.023-0.391-1.414,0s-0.391,1.023,0,1.414L57.586,30L44.293,43.293
                                                                        c-0.391,0.391-0.391,1.023,0,1.414C44.488,44.902,44.744,45,45,45s0.512-0.098,0.707-0.293l14-14
                                                                        C60.098,30.316,60.098,29.684,59.707,29.293z"/>
                                                                </svg>&ensp;
                                                                <span> Autres &ensp;&ensp;&ensp;&ensp;</span>
                                                                <label class="selectgroup-item">
                                                                    <input type="radio" name="am_autres" id="am_autres" value="1" class="selectgroup-input group-am-options" onclick="antecedentsMedicauxAutres(this.value);">
                                                                    <span class="selectgroup-button selectgroup-button-icon group-am-options" style="font-size: 12px;">Oui</span>
                                                                </label>
                                                                <label class="selectgroup-item">
                                                                    <input type="radio" name="am_autres" id="am_autres" value="-1" class="selectgroup-input group-am-options" onclick="antecedentsMedicauxAutres(this.value);">
                                                                    <span class="selectgroup-button selectgroup-button-icon group-am-options" style="font-size: 12px;">Non</span>
                                                                </label>
                                                            </div>
                                                        </div>

                                                        <div class="input-group col-md-9 antecedentsMedicauxAutresInputs group-am-interface" style="display: none;">
                                                            <div class="input-group-prepend">
                                                                <div class="input-group-text style-historique-antecedent-span">
                                                                    <span title="Note sur les autres antécédents médicaux">Note</span>
                                                                </div>
                                                            </div>

                                                            <input class="form-control style-historique-antecedent-input group-am-inputs" id="am_note"  name="am_note" type="text">

                                                        </div>



                                                    </li>
                                                </ol>
                                            </nav>

                                        </div>

                                        <div class="boutons btn-terrain-particulier-antecedents-medicaux    boutonsValiderDesactiverDansHistorique">
                                            <button class="btn btn-danger btn-icon" onclick="validerTerrainParticulierAntecedentsMedicaux()" >Valider</button>
                                        </div>

                                    </div>

                                    <!-- Vue Antécédents chirurgicaux -->
                                    <div style="display: none;" class="form-row col-md-12 text-center" id="interface-antecedents-chirurgicaux">

                                        <div class="col-md-1 text-left">
                                            <button class="btn badge btn-outline-primary btn-sm btn-icon icon-left btn-retour-menu-antecedents-chirurgicaux" onclick="btnRetourMenuAntecedentsChirurgicauxInterface();">
                                                <i class="fas fa-arrow-left"></i> Menu
                                            </button>
                                        </div>
                                        <div class="row col-md-11 text-left title-contenu-interface-menu" >
                                            <span> Antécédents chirurgicaux </span>
                                        </div>

                                        <div class="form-row col-md-12 text-left" id="antecedents-chirurgicaux-interface">
                                                <!-- Vue Antécédents chirurgicaux 2 -->
                                                <div class="input-group col-md-12 antecedents-chirurgicaux-ligne-interface"></div>

                                        </div>

                                        <div class="col-md-12 text-left">
                                            <div style="cursor: pointer; margin-top: 10px;">
                                                <button class="btn btn-success add_button_antecedents_chirurgicaux"
                                                        onclick='return false;' title="Ajouter un champ">
                                                    <i class="fas fa-plus"></i>
                                                </button>
                                            </div>
                                        </div>

                                        <div class="col-md-12 text-left" style="margin-left: -15px; margin-top: 15px;">
                                            <div class="boutons btn-tp-antecedents-chirurgicaux  boutonsValiderDesactiverDansHistorique">
                                                <button class="btn btn-danger btn-icon" onclick="validerTpAntecedentsChirurgicaux(event);" id="submit-tp-antecedents-chirurgicaux-event" >Valider</button>
                                            </div>
                                        </div>

                                    </div>

                                    <!-- Vue Gynéco-obstétrique -->
                                    <div style="display: none;" class="form-row col-md-12 text-center" id="interface-antecedents-gyneco-obstetrique">

                                        <div class="col-md-1 text-left">
                                            <button class="btn badge btn-outline-primary btn-sm btn-icon icon-left btn-retour-menu-antecedents-gyneco-obstetrique" onclick="btnRetourMenuAntecedentsGynecoObstetriqueInterface();">
                                                <i class="fas fa-arrow-left"></i> Menu
                                            </button>
                                        </div>
                                        <div class="row col-md-11 text-left title-contenu-interface-menu" >
                                            <span> Antécédents gynéco-obstétrique </span>
                                        </div>

                                        <div class="col-md-12 text-left" style="margin-top: 10px;">

                                            <nav aria-label="breadcrumb">
                                                <ol class="breadcrumb">
                                                    <li class="breadcrumb-item form-row col-md-12" style="border:1px solid re;">

                                                        <div class="col-md-3 text-left title-contenu-simple" style="border: 1px solid gree;">

                                                            <div class="selectgroup selectgroup-pills svg-picture" style="margin-left: -20px;">

                                                                <svg width="30px" height="30px" viewBox="0 0 512 512">
                                                                    <path class="st1" fill="#000" d="M255.9 63.99l-5.8.1h-.2l-4.1.16.5 16c-11.7.51-23.2 1.96-34.4 4.27l-3.4-15.82-5 1.26h-.2l-5.4 1.32h-.2l-5.4 1.44h-.2l-1.7.51 4.6 15.52c-11.3 3.31-22.2 7.49-32.6 12.45l-6.8-14.57-.5.32h-.1l-.1.1-4.9 2.42h-.2l-4.8 2.54-.1.1h-.1l-4.7 2.64-.1.1h-.1l-1 .61 8.2 13.84c-10.2 6-19.8 12.7-28.9 20.2l-10-12.5-.3.1-.1.1-.1.1-4.1 3.5-.1.1-.1.1-3.96 3.6-.1.1-.1.1-3.94 3.7-.1.1-.1.1-.95.9L105.3 141c-8.34 8.1-16.08 16.8-23.07 26.2l-12.96-10 .12.3-.1.1-.1.1-3.18 4.3-.1.1-.1.1-3.07 4.4-.1.1-.1.1-2.97 4.5-.1.1-.1.1-.79 1.3 13.85 8.6c-6.16 9.8-11.56 20-16.13 30.7l-14.52-6.3-.39.4v.2l-2.06 5.1-.1.1v.1l-1.94 5.1v.2l-1.82 5.2v.2l-.35 1 15.04 4.9c-3.66 11-6.46 22.3-8.34 34l-15.72-2.6-.37 1.7v.2l-.78 5.6v.2l-.65 5.7v.2l-.43 4.9 15.86 1.4c-.46 5.8-.7 11.5-.7 17.4h18C57.03 187 146 98.01 256 98.01S455 187 455 297h18c0-6.5-.3-12.9-.9-19.2l16-1.4-.3-3.1v-.2l-.7-5.7v-.2l-.8-5.6v-.2l-.6-3.5-15.8 2.7c-1.9-11.6-4.8-22.9-8.5-33.8l15.1-5.3-1.6-4.5v-.1l-.1-.1-1.9-5.1-.1-.1v-.1l-2.1-5.1v-.1l-.1-.1-.9-2.1-14.7 6.5c-4.6-10.7-10.1-21-16.3-30.7l13.4-8.8-2.8-4.3-.1-.1-.1-.1-3-4.4-.1-.1-.1-.1-3.1-4.3-.1-.1-.1-.1-1.2-1.7-12.8 9.8c-7-9.2-14.8-17.9-23.2-25.9l10.9-11.7-3.6-3.4v-.1l-.1-.1-4-3.6-.1-.1-.1-.1-4.1-3.4-.1-.1-.1-.1-1.8-1.5-10.1 12.7c-9-7.3-18.6-13.9-28.7-19.6l7.9-14.06-4.2-2.35h-.1l-.1-.1-4.8-2.54h-.2l-4.9-2.42-.1-.1h-.1l-2.1-.98-6.8 14.45c-10.4-4.89-21.3-8.99-32.5-12.2l4.2-15.48-5.4-1.44h-.2l-5.4-1.32h-.2l-5.4-1.18H302.8l-1.3-.25-3 15.56c-11.3-2.24-22.8-3.6-34.6-4.02l.5-15.98-2.3-.1h-.2l-5.8-.1h-.1zM256 146c-83.5 0-151 67.5-151 151s67.5 151 151 151 151-67.5 151-151c0-56-30.3-104.8-75.5-130.8L289.6 250l-15.8-8.8 41.5-83.1c-18.2-7.8-38.2-12.1-59.3-12.1z"/>
                                                                </svg>&ensp;
                                                                <span> M&eacute;narche &ensp;</span>
                                                                <label class="selectgroup-item">
                                                                    <input type="radio" name="go_menarche" id="go_menarche" value="1" class="selectgroup-input group-go-options" onclick="gynecoObstetriqueShowInterfaceInput(this.value, 'gynecoObstetriqueMenarcheInputs');">
                                                                    <span class="selectgroup-button selectgroup-button-icon group-go-options" style="font-size: 12px;">Oui</span>
                                                                </label>
                                                                <label class="selectgroup-item">
                                                                    <input type="radio" name="go_menarche" id="go_menarche" value="-1" class="selectgroup-input group-go-options" onclick="gynecoObstetriqueShowInterfaceInput(this.value, 'gynecoObstetriqueMenarcheInputs');">
                                                                    <span class="selectgroup-button selectgroup-button-icon group-go-options" style="font-size: 12px;">Non</span>
                                                                </label>

                                                            </div>
                                                        </div>

                                                        <div class="input-group col-md-9 gynecoObstetriqueMenarcheInputs group-go-interface" style="display: none;">
                                                            <div class="input-group-prepend">
                                                                <div class="input-group-text style-historique-antecedent-span">
                                                                    <span title="">Note </span>
                                                                </div>
                                                            </div>

                                                            <input class="form-control style-historique-antecedent-input group-go-inputs" id="go_menarche_note" name="go_menarche_note" type="number">

                                                        </div>

                                                    </li>
                                                </ol>
                                            </nav>

                                            <nav aria-label="breadcrumb">
                                                <ol class="breadcrumb">
                                                    <li class="breadcrumb-item form-row col-md-12">

                                                        <div class="col-md-3 text-left title-contenu-simple">
                                                            <div class="selectgroup selectgroup-pills svg-picture" style="margin-left: -20px;">

                                                                <svg width="30px" height="30px" x="0px" y="0px" viewBox="0 0 457.508 457.508" style="enable-background:new 0 0 457.508 457.508;" xml:space="preserve">
                                                                    <circle class="st1" cx="204.986" cy="56.687" r="56.687"/>
                                                                    <path class="st1" d="M389.136,381.719c-83.138-212.078-74.939-209.576-92.184-229.516c-11.745-13.582-27.162-20.76-44.583-20.76
                                                                        c-41.048,0-53.831,0-94.768,0c-17.421,0-32.838,7.179-44.583,20.76c-14.331,16.572-15.878,28.237-44.935,109.236
                                                                        c-3.408,9.5-1.308,20.104,5.463,27.587c6.771,7.483,17.112,10.631,26.905,8.187l102.047-25.469
                                                                        c14.656-3.658,23.572-18.504,19.914-33.161c-3.658-14.657-18.508-23.575-33.161-19.915l-52.543,13.114
                                                                        c3.087-8.76,5.803-16.536,8.144-23.314l39.398-9.833c25.721-6.422,51.775,9.227,58.195,34.948
                                                                        c6.375,25.545-9.086,51.74-34.948,58.195c-110.56,27.594-102.736,25.711-105.644,26.208c-5.657,13.504-8.785,28.349-8.785,43.932
                                                                        c0,16.908,3.689,30.729,10.289,41.903l-6.893,35.588c-0.863,4.453,0.311,9.058,3.196,12.558c2.885,3.501,7.185,5.543,11.721,5.543
                                                                        c42.263,0,144.972,0,187.202,0c4.539,0,8.84-2.03,11.727-5.532c2.887-3.503,4.054-8.113,3.19-12.569l-6.893-35.588
                                                                        c6.6-11.174,10.289-24.995,10.289-41.903c0-6.575-0.563-13.018-1.632-19.285c12.37,32.087,22.016,56.701,22.939,59.057
                                                                        c5.518,14.072,21.397,20.991,35.449,15.479C387.72,411.654,394.651,395.782,389.136,381.719z M243.451,294.589
                                                                        c9.706-9.854,25.563-9.974,35.417-0.268s9.974,25.563,0.268,35.417c-9.706,9.854-25.563,9.974-35.417,0.268
                                                                        C233.865,320.3,233.745,304.443,243.451,294.589z M125.016,352.331c0.978-6.914,7.385-11.727,14.288-10.748l32.546,4.603
                                                                        c5.321,0.752,9.585,4.787,10.63,10.059l2.598,13.097l20.614-20.928l-19.941-26.667c-4.181-5.592-3.038-13.515,2.554-17.696
                                                                        c5.592-4.181,13.514-3.038,17.696,2.554l22.531,30.129c4.273,0.547,8.411,2.424,11.717,5.68c8.03,7.91,8.128,20.832,0.218,28.862
                                                                        l-40.3,40.915c-12.115,12.3-33.369,4.859-34.86-12.573l-5.882-29.652l-23.661-3.346
                                                                        C128.85,365.642,124.038,359.244,125.016,352.331z M282.772,280.735c-8.325-42.984-6.763-33.936-8.231-45.938
                                                                        c7.388,20.238,16.206,43.694,24.897,66.526C294.694,293.808,289.091,286.901,282.772,280.735z"/>
                                                                </svg> &ensp;
                                                                <span> Gestit&eacute; &ensp;&ensp;</span>
                                                                <label class="selectgroup-item">
                                                                    <input type="radio" name="go_gestite" id="go_gestite" value="1" class="selectgroup-input group-go-options"  onclick="gynecoObstetriqueShowInterfaceInput(this.value, 'gynecoObstetriqueGestiteInputs');">
                                                                    <span class="selectgroup-button selectgroup-button-icon group-go-options" style="font-size: 12px;">Oui</span>
                                                                </label>
                                                                <label class="selectgroup-item">
                                                                    <input type="radio" name="go_gestite" id="go_gestite" value="-1" class="selectgroup-input group-go-options"  onclick="gynecoObstetriqueShowInterfaceInput(this.value, 'gynecoObstetriqueGestiteInputs');">
                                                                    <span class="selectgroup-button selectgroup-button-icon group-go-options" style="font-size: 12px;">Non</span>
                                                                </label>
                                                            </div>
                                                        </div>

                                                        <div class="input-group col-md-9 gynecoObstetriqueGestiteInputs group-go-interface" style="display: none;">
                                                            <div class="input-group-prepend">
                                                                <div class="input-group-text style-historique-antecedent-span">
                                                                    <span title="Note sur la gestité">Note </span>
                                                                </div>
                                                            </div>

                                                            <input class="form-control style-historique-antecedent-input group-go-inputs" id="go_gestite_note" name="go_gestite_note" type="number">

                                                        </div>

                                                    </li>
                                                </ol>
                                            </nav>

                                            <nav aria-label="breadcrumb">
                                                <ol class="breadcrumb">
                                                    <li class="breadcrumb-item form-row col-md-12">

                                                        <div class="col-md-3 text-left title-contenu-simple">
                                                            <div class="selectgroup selectgroup-pills svg-picture" style="margin-left: -20px;">

                                                                <svg width="30px" height="30px" x="0px" y="0px" viewBox="0 0 512 512" style="enable-background:new 0 0 512 512;" xml:space="preserve">

                                                                    <path class="st1"  d="M255.999,131.548c-63.353,0-115.838,47.412-123.846,108.616h32.991c7.722-43.16,45.509-76.031,90.855-76.031
                                                                        c45.346,0,83.133,32.872,90.855,76.031h32.991C371.837,178.96,319.352,131.548,255.999,131.548z"/>

                                                                    <path class="st1"  d="M304.878,371.393c39.867-17.019,69.152-54.191,74.969-98.646h-32.991c-7.256,40.547-41.047,72.008-82.71,75.669h-16.296
                                                                        c-41.663-3.663-75.453-35.123-82.707-75.669h-32.991c5.816,44.455,35.101,81.627,74.969,98.646v63.916h20.406l-53.649,53.65
                                                                        L196.92,512L256,452.921L315.081,512l23.041-23.041l-53.649-53.65h20.406V371.393z"/>
                                                                    <path class="st1"  d="M255.999,238.955c-26.952,0-48.877,21.926-48.877,48.877c0,26.951,21.926,48.877,48.877,48.877
                                                                        s48.877-21.926,48.877-48.877C304.876,260.881,282.951,238.955,255.999,238.955z"/>

                                                                    <path class="st1"  d="M255.999,0c-32.94,0-59.739,26.799-59.739,59.739s26.799,59.739,59.739,59.739s59.739-26.799,59.739-59.739
                                                                        C315.738,26.799,288.939,0,255.999,0z"/>
                                                                </svg>


                                                                &ensp;
                                                                <span> Parit&eacute; &ensp;&ensp;&ensp;</span>
                                                                <label class="selectgroup-item">
                                                                    <input type="radio" name="go_parite" id="go_parite" value="1" class="selectgroup-input group-go-options"  onclick="gynecoObstetriqueShowInterfaceInput(this.value, 'gynecoObstetriquePariteInputs');">
                                                                    <span class="selectgroup-button selectgroup-button-icon group-go-options" style="font-size: 12px;">Oui</span>
                                                                </label>
                                                                <label class="selectgroup-item">
                                                                    <input type="radio" name="go_parite" id="go_parite" value="-1" class="selectgroup-input group-go-options"  onclick="gynecoObstetriqueShowInterfaceInput(this.value, 'gynecoObstetriquePariteInputs');">
                                                                    <span class="selectgroup-button selectgroup-button-icon group-go-options" style="font-size: 12px;">Non</span>
                                                                </label>
                                                            </div>
                                                        </div>

                                                        <div class="input-group col-md-9 gynecoObstetriquePariteInputs group-go-interface" style="display: none;">
                                                            <div class="input-group-prepend">
                                                                <div class="input-group-text style-historique-antecedent-span">
                                                                    <span title="Note sur la parité">Note </span>
                                                                </div>
                                                            </div>

                                                            <input class="form-control style-historique-antecedent-input group-go-inputs" id="go_parite_note" name="go_parite_note" type="number">

                                                        </div>

                                                    </li>
                                                </ol>
                                            </nav>

                                            <nav aria-label="breadcrumb">
                                                <ol class="breadcrumb">
                                                    <li class="breadcrumb-item form-row col-md-12">

                                                        <div class="col-md-3 text-left title-contenu-simple">

                                                            <div class="selectgroup selectgroup-pills svg-picture" style="margin-left: -20px;">

                                                                <svg width="30px" height="30px" viewBox="0 0 20 20" >
                                                                    <path class="st1" d="M5.516 14.224c-2.262-2.432-2.222-6.244.128-8.611a6.074 6.074 0 0 1 3.414-1.736L8.989 1.8a8.112 8.112 0 0 0-4.797 2.351c-3.149 3.17-3.187 8.289-.123 11.531l-1.741 1.752 5.51.301-.015-5.834-2.307 2.323zm6.647-11.959l.015 5.834 2.307-2.322c2.262 2.434 2.222 6.246-.128 8.611a6.07 6.07 0 0 1-3.414 1.736l.069 2.076a8.122 8.122 0 0 0 4.798-2.35c3.148-3.172 3.186-8.291.122-11.531l1.741-1.754-5.51-.3z"/>
                                                                </svg>

                                                                &ensp;
                                                                <span> Cycle &ensp;&ensp;&ensp;</span>
                                                                <label class="selectgroup-item">
                                                                    <input type="radio" name="go_cycle" id="go_cycle" value="1" class="selectgroup-input group-go-options" onclick="gynecoObstetriqueShowInterfaceInput(this.value, 'gynecoObstetriqueCycleInputs');">
                                                                    <span class="selectgroup-button selectgroup-button-icon group-go-options" style="font-size: 12px;">Oui</span>
                                                                </label>
                                                                <label class="selectgroup-item">
                                                                    <input type="radio" name="go_cycle" id="go_cycle" value="-1" class="selectgroup-input group-go-options" onclick="gynecoObstetriqueShowInterfaceInput(this.value, 'gynecoObstetriqueCycleInputs');">
                                                                    <span class="selectgroup-button selectgroup-button-icon group-go-options" style="font-size: 12px;">Non</span>
                                                                </label>
                                                            </div>

                                                        </div>

                                                        <div class="input-group col-md-3 gynecoObstetriqueCycleInputs group-go-interface" style="display: none;">
                                                            <div class="input-group-prepend">
                                                                <div class="input-group-text style-historique-antecedent-span">
                                                                    <span title="Durée du cycle">Durée</span>
                                                                </div>
                                                            </div>

                                                            <input class="form-control style-historique-antecedent-input group-go-inputs" id="go_cycle_duree" name="go_cycle_duree" type="number" min=1 max=100>

                                                        </div>

                                                        <div class="input-group col-md-3 gynecoObstetriqueCycleInputs group-go-interface" style="display: none;">
                                                            <div class="input-group-prepend">
                                                                <div class="input-group-text style-historique-antecedent-span">
                                                                    <span title="Régularité du cycle">Régularité</span>
                                                                </div>
                                                            </div>

                                                            <select class="form-control style-historique-antecedent-input group-go-inputs" id="go_cycle_regularite" name="go_cycle_regularite">
                                                                <option></option>
                                                                <option value="1">Oui</option>
                                                                <option value="-1">Non</option>
                                                            </select>
                                                        </div>

                                                        <div class="input-group col-md-3 gynecoObstetriqueCycleInputs group-go-interface" style="display: none;">
                                                            <div class="input-group-prepend">
                                                                <div class="input-group-text style-historique-antecedent-span">
                                                                    <span title="Dysménorrhée">Dysménorrhée</span>
                                                                </div>
                                                            </div>

                                                            <select class="form-control style-historique-antecedent-input group-go-inputs" id="go_cycle_dysmenorrhee" name="go_cycle_dysmenorrhee">
                                                                <option></option>
                                                                <option value="1">Oui</option>
                                                                <option value="-1">Non</option>
                                                            </select>
                                                        </div>

                                                    </li>
                                                </ol>
                                            </nav>


                                            <nav aria-label="breadcrumb">
                                                <ol class="breadcrumb">
                                                    <li class="breadcrumb-item form-row col-md-12">
                                                        <div class="col-md-3 text-left title-contenu-simple">
                                                            <div class="selectgroup selectgroup-pills svg-picture"  style="margin-left: -20px;">
                                                                <svg width="30px" height="30px" x="0px" y="0px" viewBox="0 0 60 60" style="enable-background:new 0 0 60 60;" xml:space="preserve">
                                                                    <path class="st1" d="M18,26c-2.206,0-4,1.794-4,4s1.794,4,4,4s4-1.794,4-4S20.206,26,18,26z"/>
                                                                    <path class="st1" d="M30,26c-2.206,0-4,1.794-4,4s1.794,4,4,4s4-1.794,4-4S32.206,26,30,26z"/>
                                                                    <path class="st1" d="M46,30c0-2.206-1.794-4-4-4s-4,1.794-4,4s1.794,4,4,4S46,32.206,46,30z"/>
                                                                    <path class="st1" d="M2.414,30l13.293-13.293c0.391-0.391,0.391-1.023,0-1.414s-1.023-0.391-1.414,0l-14,14c-0.391,0.391-0.391,1.023,0,1.414
                                                                        l14,14C14.488,44.902,14.744,45,15,45s0.512-0.098,0.707-0.293c0.391-0.391,0.391-1.023,0-1.414L2.414,30z"/>
                                                                    <path class="st1" d="M59.707,29.293l-14-14c-0.391-0.391-1.023-0.391-1.414,0s-0.391,1.023,0,1.414L57.586,30L44.293,43.293
                                                                        c-0.391,0.391-0.391,1.023,0,1.414C44.488,44.902,44.744,45,45,45s0.512-0.098,0.707-0.293l14-14
                                                                        C60.098,30.316,60.098,29.684,59.707,29.293z"/>
                                                                </svg>&ensp;
                                                                <span> Autres &ensp;&ensp;&ensp;</span>
                                                                <label class="selectgroup-item">
                                                                    <input type="radio" name="go_autres" id="go_autres" value="1" class="selectgroup-input group-go-options"  onclick="gynecoObstetriqueShowInterfaceInput(this.value, 'gynecoObstetriqueAutresInputs');">
                                                                    <span class="selectgroup-button selectgroup-button-icon group-go-options" style="font-size: 12px;">Oui</span>
                                                                </label>
                                                                <label class="selectgroup-item">
                                                                    <input type="radio" name="go_autres" id="go_autres" value="-1" class="selectgroup-input group-go-options"  onclick="gynecoObstetriqueShowInterfaceInput(this.value, 'gynecoObstetriqueAutresInputs');">
                                                                    <span class="selectgroup-button selectgroup-button-icon group-go-options" style="font-size: 12px;">Non</span>
                                                                </label>
                                                            </div>
                                                        </div>

                                                        <div class="input-group col-md-9 gynecoObstetriqueAutresInputs group-go-interface" style="display: none;">
                                                            <div class="input-group-prepend">
                                                                <div class="input-group-text style-historique-antecedent-span">
                                                                    <span title="Note sur les autres gyneco-obst&eacute;trique">Note</span>
                                                                </div>
                                                            </div>

                                                            <input class="form-control style-historique-antecedent-input group-go-inputs" id="go_autres_note" name="go_autres_note" type="text">

                                                        </div>

                                                    </li>
                                                </ol>
                                            </nav>

                                        </div>

                                        <div class="boutons btn-terrain-particulier-gyneco-obstetrique   boutonsValiderDesactiverDansHistorique">
                                            <button class="btn btn-danger btn-icon" onclick="validerTerrainParticulierGynecoObstetrique();" >Valider</button>
                                        </div>

                                    </div>



                                    <!-- Vue Antecedents familiaux -->
                                    <div style="display: none;" class="form-row col-md-12 text-center" id="antecedents-familiaux-interface">

                                        <div class="col-md-1 text-left">
                                            <button class="btn badge btn-outline-primary btn-sm btn-icon icon-left btn-menu-principal-terrain-particulier" onclick="antecedentsFamiliauxRetourMenuInterface();">
                                                <i class="fas fa-arrow-left"></i> Menu
                                            </button>
                                        </div>
                                        <div class="row col-md-11 text-left title-contenu-interface-menu" >
                                            <span> Antécédents familiaux </span>
                                        </div>


                                        <div class="col-md-12 text-left" style="margin-top: 10px;">

                                            <nav aria-label="breadcrumb">
                                                <ol class="breadcrumb">
                                                    <li class="breadcrumb-item form-row col-md-12" style="border:1px solid re;">

                                                        <div class="col-md-12 text-left title-contenu-simple" style="border: 1px solid gree;">

                                                            <div class="selectgroup selectgroup-pills svg-picture" style="margin-left: -20px;">

                                                                <svg width="30px" height="30px"  x="0px" y="0px" viewBox="0 0 439.814 439.814" style="enable-background:new 0 0 439.814 439.814;" xml:space="preserve">

                                                                    <path class="st1"  d="M166.864,91.238H272.95c16.821,0,30.457-13.636,30.457-30.457c0-16.821-13.636-30.457-30.457-30.457h-5.395
                                                                        C265.158,13.19,250.451,0,232.657,0h-25.5c-17.795,0-32.501,13.189-34.898,30.324h-5.395c-16.821,0-30.457,13.636-30.457,30.457
                                                                        C136.407,77.602,150.043,91.238,166.864,91.238z"/>
                                                                    <path class="st1"  d="M313.407,20.814h-18.821c11.413,6.203,19.879,17.154,22.75,30.182c22.979,1.998,41.071,21.33,41.071,44.818v269
                                                                        c0,24.812-20.188,45-45,45h-187c-24.813,0-45-20.188-45-45v-269c0-23.488,18.092-42.82,41.071-44.818
                                                                        c2.87-13.028,11.336-23.979,22.75-30.182h-18.821c-41.355,0-75,33.645-75,75v269c0,41.354,33.645,75,75,75h187
                                                                        c41.355,0,75-33.646,75-75v-269C388.407,54.459,354.763,20.814,313.407,20.814z"/>
                                                                    <path class="st1"  d="M312.907,143.314h-93c-8.284,0-15,6.716-15,15c0,8.284,6.716,15,15,15h93c8.284,0,15-6.716,15-15
                                                                        C327.907,150.03,321.191,143.314,312.907,143.314z"/>
                                                                    <path class="st1"  d="M312.907,223.314h-93c-8.284,0-15,6.716-15,15c0,8.283,6.716,15,15,15h93c8.284,0,15-6.717,15-15
                                                                        C327.907,230.03,321.191,223.314,312.907,223.314z"/>
                                                                    <path class="st1"  d="M312.907,303.314h-93c-8.284,0-15,6.716-15,15c0,8.283,6.716,15,15,15h93c8.284,0,15-6.717,15-15
                                                                        C327.907,310.03,321.191,303.314,312.907,303.314z"/>
                                                                    <path class="st1"  d="M197.407,158.314c0-24.854-20.147-45-45.001-45c-24.853,0-45,20.146-45,45c0,17.423,9.909,32.522,24.392,40
                                                                        c-14.483,7.477-24.392,22.576-24.392,40c0,17.423,9.909,32.521,24.392,40c-14.483,7.477-24.392,22.576-24.392,40
                                                                        c0,24.853,20.147,45,45,45c24.854,0,45.001-20.147,45.001-45c0-17.424-9.909-32.523-24.393-40
                                                                        c14.484-7.479,24.393-22.577,24.393-40c0-17.424-9.909-32.523-24.393-40C187.499,190.836,197.407,175.737,197.407,158.314z
                                                                        M180.139,298.631c3.307,3.308,3.307,8.67,0,11.979l-27.39,27.39c-1.654,1.653-3.82,2.479-5.989,2.479s-4.335-0.826-5.989-2.479
                                                                        l-16.096-16.095c-3.307-3.307-3.307-8.671,0-11.979c3.31-3.309,8.672-3.309,11.979,0l10.105,10.104l21.399-21.399
                                                                        C171.467,295.322,176.829,295.322,180.139,298.631z M180.139,218.63c3.307,3.308,3.307,8.67,0,11.979l-27.39,27.39
                                                                        c-1.654,1.653-3.82,2.479-5.989,2.479s-4.335-0.826-5.989-2.479l-16.096-16.095c-3.307-3.307-3.307-8.671,0-11.979
                                                                        c3.31-3.309,8.672-3.309,11.979,0l10.105,10.104l21.399-21.4C171.467,215.322,176.829,215.322,180.139,218.63z M180.139,150.608
                                                                        l-27.39,27.39c-1.654,1.653-3.82,2.48-5.989,2.48s-4.335-0.827-5.989-2.48l-16.096-16.095c-3.307-3.307-3.307-8.671,0-11.979
                                                                        c3.31-3.308,8.672-3.308,11.979,0l10.105,10.105l21.399-21.4c3.307-3.308,8.67-3.308,11.979,0
                                                                        C183.446,141.938,183.446,147.301,180.139,150.608z"/>
                                                                </svg>

                                                                &ensp;&ensp;&ensp;&ensp;
                                                                <div class="pretty p-icon p-curve p-tada">
                                                                    <input type="checkbox" name="af_diabete" id="af_diabete" class="group-af-checkbox"  value="1" onclick="tPChangeStyleLabelSelectForAntecedentMedicauxFamiliaux('af', 'af', 'diabete');"/>
                                                                    <div class="state p-success-o title-contenu-simple af-diabete-label af-checkbox-label">
                                                                        <i class="icon fa fa-check"></i>
                                                                        <label>Diabète</label>
                                                                    </div>
                                                                </div>
                                                                &ensp;&ensp;
                                                                <div class="pretty p-icon p-curve p-tada">
                                                                    <input type="checkbox" name="af_hta"  id="af_hta" class="group-af-checkbox" value="2" onclick="tPChangeStyleLabelSelectForAntecedentMedicauxFamiliaux('af', 'af', 'hta');" />
                                                                    <div class="state p-success-o title-contenu-simple af-hta-label af-checkbox-label">
                                                                        <i class="icon fa fa-check"></i>
                                                                        <label>Hypertension artérielle (HTA)</label>
                                                                    </div>
                                                                </div>
                                                                &ensp;&ensp;
                                                                <div class="pretty p-icon p-curve p-tada">
                                                                    <input type="checkbox" name="af_drepanocytose" id="af_drepanocytose" class="group-af-checkbox" value="3" onclick="tPChangeStyleLabelSelectForAntecedentMedicauxFamiliaux('af', 'af', 'drepanocytose');"/>
                                                                    <div class="state p-success-o title-contenu-simple af-drepanocytose-label af-checkbox-label">
                                                                        <i class="icon fa fa-check"></i>
                                                                        <label>Drépanocytose</label>
                                                                    </div>
                                                                </div>
                                                                &ensp;&ensp;
                                                                <div class="pretty p-icon p-curve p-tada">
                                                                    <input type="checkbox" name="af_dyslepidemie" id="af_dyslepidemie" class="group-af-checkbox" value="4" onclick="tPChangeStyleLabelSelectForAntecedentMedicauxFamiliaux('af', 'af', 'dyslepidemie');"/>
                                                                    <div class="state p-success-o title-contenu-simple af-dyslepidemie-label af-checkbox-label">
                                                                        <i class="icon fa fa-check"></i>
                                                                        <label>Dyslépidémie</label>
                                                                    </div>
                                                                </div>
                                                                &ensp;&ensp;
                                                                <div class="pretty p-icon p-curve p-tada">
                                                                    <input type="checkbox" name="af_asthme" id="af_asthme" class="group-af-checkbox" value="5" onclick="tPChangeStyleLabelSelectForAntecedentMedicauxFamiliaux('af', 'af', 'asthme');"/>
                                                                    <div class="state p-success-o title-contenu-simple af-asthme-label af-checkbox-label">
                                                                        <i class="icon fa fa-check"></i>
                                                                        <label>Asthme</label>
                                                                    </div>
                                                                </div>

                                                            </div>

                                                        </div>

                                                    </li>
                                                </ol>
                                            </nav>

                                            <nav aria-label="breadcrumb">
                                                <ol class="breadcrumb">
                                                    <li class="breadcrumb-item form-row col-md-12">
                                                        <div class="col-md-3 text-left title-contenu-simple">
                                                            <div class="selectgroup selectgroup-pills svg-picture"  style="margin-left: -20px;">
                                                                <svg width="30px" height="30px" x="0px" y="0px" viewBox="0 0 60 60" style="enable-background:new 0 0 60 60;" xml:space="preserve">
                                                                    <path class="st1" d="M18,26c-2.206,0-4,1.794-4,4s1.794,4,4,4s4-1.794,4-4S20.206,26,18,26z"/>
                                                                    <path class="st1" d="M30,26c-2.206,0-4,1.794-4,4s1.794,4,4,4s4-1.794,4-4S32.206,26,30,26z"/>
                                                                    <path class="st1" d="M46,30c0-2.206-1.794-4-4-4s-4,1.794-4,4s1.794,4,4,4S46,32.206,46,30z"/>
                                                                    <path class="st1" d="M2.414,30l13.293-13.293c0.391-0.391,0.391-1.023,0-1.414s-1.023-0.391-1.414,0l-14,14c-0.391,0.391-0.391,1.023,0,1.414
                                                                        l14,14C14.488,44.902,14.744,45,15,45s0.512-0.098,0.707-0.293c0.391-0.391,0.391-1.023,0-1.414L2.414,30z"/>
                                                                    <path class="st1" d="M59.707,29.293l-14-14c-0.391-0.391-1.023-0.391-1.414,0s-0.391,1.023,0,1.414L57.586,30L44.293,43.293
                                                                        c-0.391,0.391-0.391,1.023,0,1.414C44.488,44.902,44.744,45,45,45s0.512-0.098,0.707-0.293l14-14
                                                                        C60.098,30.316,60.098,29.684,59.707,29.293z"/>
                                                                </svg>&ensp;
                                                                <span> Autres &ensp;&ensp;&ensp;&ensp;</span>
                                                                <label class="selectgroup-item">
                                                                    <input type="radio" name="af_autres" id="af_autres" value="1" class="selectgroup-input group-af-options" onclick="antecedentsFamiliauxAutres(this.value);">
                                                                    <span class="selectgroup-button selectgroup-button-icon group-af-options" style="font-size: 12px;">Oui</span>
                                                                </label>
                                                                <label class="selectgroup-item">
                                                                    <input type="radio" name="af_autres" id="af_autres" value="-1" class="selectgroup-input group-af-options" onclick="antecedentsFamiliauxAutres(this.value);">
                                                                    <span class="selectgroup-button selectgroup-button-icon group-af-options" style="font-size: 12px;">Non</span>
                                                                </label>
                                                            </div>
                                                        </div>

                                                        <div class="input-group col-md-9 antecedentsFamiliauxAutresInputs group-af-interface" style="display: none;">
                                                            <div class="input-group-prepend">
                                                                <div class="input-group-text style-historique-antecedent-span">
                                                                    <span title="Note sur les autres antécédents familiaux">Note</span>
                                                                </div>
                                                            </div>

                                                            <input class="form-control style-historique-antecedent-input group-af-inputs" id="af_note" name="af_note" type="text">

                                                        </div>



                                                    </li>
                                                </ol>
                                            </nav>


                                        </div>


                                        <div class="boutons btn-terrain-particulier-antecedents-familiaux  boutonsValiderDesactiverDansHistorique">
                                            <button class="btn btn-danger btn-icon" onclick="validerTerrainParticulierAntecedentsFamiliaux()" >Valider</button>
                                        </div>

                                    </div>







                                </div>

                            </div>

                            <div class="tab-pane fade" id="historiques" role="tabpanel" aria-labelledby="historiques-tab">

                                <div id="historiques-patient-menu-interface">

                                    <div class="form-row col-md-12 text-center" style="margin-top: 10px;">

                                        <!-- Consultations -->
                                        <div class="form-group col-md-3 svg-picture">

                                            <div class="col-md-12">

                                                <svg onclick="historiquesConsultationsInterface();" x="0px" y="0px" width="98.666px" height="98.666px" viewBox="0 0 458.838 458.838" style="cursor: pointer;">
                                                    <circle class="st1"  cx="337.094" cy="137.86" r="35.469"/>
                                                    <path class="st1"  d="M391.509,314.344c1.938-1.665,3.512-3.809,4.502-6.357c3.212-8.273-0.89-17.584-9.164-20.797l-51.818-20.119
                                                        l-11.176-50.894l18.831,36.627l16.238,6.305l6.283-38.625c2.124-13.061-6.742-25.372-19.803-27.496
                                                        c-32.925-5.355-9.43-1.535-42.174-6.86c-8.274-1.346-16.242,1.722-21.515,7.47c0.643-11.169-2.953-20.183-8.824-21.142
                                                        c-3.626-0.592-7.392,1.997-10.437,6.583c-1.22-2-2.821-3.764-4.736-5.173c-4.904-20.991-14.909-41.456-30.625-56.44
                                                        c-9.722-43.63-22.265-68.191-29.502-79.665c0.002-0.158,0.012-0.313,0.012-0.472C197.6,16.695,180.905,0,160.311,0
                                                        s-37.289,16.695-37.289,37.289c0,19.007,14.224,34.681,32.606,36.986c8.42,14.407,21.921,30.061,43.388,40.675
                                                        c21.485,10.624,35.146,30.791,42.384,53.622L179.411,154.2l-27.267-39.565l26.822,22.249l1.193-14.514
                                                        c1.235-15.021-9.941-28.199-24.962-29.433c-5.106-0.42-36.865-3.031-48.502-3.987c-15.021-1.235-28.199,9.941-29.433,24.962
                                                        L68.414,253.67l11.661,76.024l-27.867,101.64c-3.176,11.582,3.639,23.546,15.222,26.722c11.578,3.175,23.546-3.638,26.722-15.222
                                                        l29.092-106.106c0.807-2.945,0.986-6.028,0.522-9.047l-10.79-70.347l8.131,0.668l26.501,72.252l-21.67,102.325
                                                        c-2.488,11.75,5.02,23.292,16.769,25.779c11.73,2.488,23.289-5.007,25.779-16.768l22.966-108.445
                                                        c0.847-3.999,0.549-8.156-0.859-11.993l-21.872-59.633l4.569-55.588l-12.416-2.879c-6.27-1.454-16.25-2.47-20.11-13.687
                                                        l-18.463-54.163l31.253,45.349c2.564,3.721,6.426,6.349,10.828,7.37l78.511,18.203c4.031,0.935,8.158,0.472,11.88-1.304
                                                        c0.504,0.554,1.034,1.108,1.592,1.661c0.652,5.763,3.128,13.25,8.653,14.153c2.78,0.454,5.642-0.963,8.199-3.714
                                                        c0.224,0.079,0.463,0.148,0.69,0.225c-10.425,63.657-15.496,101.513-15.599,105.675c-0.203,8.217,1.628,11.853,5.67,15.814
                                                        h-22.107c-8.425,0-15.255,6.83-15.255,15.255v89.694c0,8.425,6.83,15.255,15.255,15.255s15.255-6.83,15.255-15.255v-25.084
                                                        h60.415v25.084c0,8.425,6.83,15.255,15.255,15.255c8.425,0,15.255-6.83,15.255-15.255c0-97.753,0.266-90.99-0.635-94.031
                                                        l18.355,1.404l-13.719,85.541c-1.686,10.516,5.471,20.408,15.987,22.094c10.514,1.686,20.407-5.471,22.094-15.987l17.036-106.224
                                                        C408.776,326.356,402.176,316.243,391.509,314.344z M171.705,72.798c8.509-2.729,15.684-8.428,20.308-15.88
                                                        c5.133,10.333,11.397,25.68,17.196,47.314C203.585,101.097,186.314,94.158,171.705,72.798z M317.542,398.156h-60.415v-29.015
                                                        h60.415V398.156z M306.594,307.746l-3.318-1.288c-8.662-3.364-13.846-11.838-13.486-20.631l2.671-62.756l13.024,59.309
                                                        c1.155,5.256,4.863,9.585,9.879,11.534l46.524,18.064L306.594,307.746z"/>
                                                </svg>

                                            </div>
                                            <div class="col-md-12 title-picture">
                                                <span onclick="historiquesConsultationsInterface();" >Consultations</span>
                                            </div>

                                        </div>

                                        <!-- Hospitalisations -->
                                        <div class="form-group col-md-3 svg-picture">

                                            <div class="col-md-12">

                                                <svg onclick="historiquesHospitalisationsInterface();"  x="0px" y="0px" viewBox="0 0 451.731 451.731"  width="98.666px" height="98.666px" style="enable-background:new 0 0 451.731 451.731; cursor: pointer; " >
                                                    <path class="st1" id="XMLID_105_" d="M433.672,326.154H177.59c-15.148,0-27.537-11.877-28.081-27.101c-0.322-9.026-0.178-17.876,0.436-26.702
                                                        h-12.401c-3.988-2.034-105.11-53.61-112.544-57.401V104.147c0-6.904-5.596-12.5-12.5-12.5S0,97.243,0,104.147
                                                        c0,3.942,0,220.241,0,228.007c0,6.903,5.597,12.5,12.5,12.5h21.786v7.325c0,4.476,3.628,8.104,8.104,8.104h40.652
                                                        c4.476,0,8.104-3.628,8.104-8.104v-7.325h272.08v7.325c0,4.476,3.628,8.104,8.104,8.104h40.652c4.476,0,8.104-3.628,8.104-8.104
                                                        v-7.325h19.145c6.903,0,12.5-5.597,12.5-12.5v-12.531C446.829,323.727,440.519,326.154,433.672,326.154z"/>
                                                    <circle class="st1" id="XMLID_914_" cx="85.551" cy="180.9" r="33.403"/>
                                                    <path class="st1" id="XMLID_924_" d="M132.381,244.115c19.049,7.106,7.955,2.968,19.927,7.434c1.305-8.176,2.98-15.83,4.91-22.958
                                                        l-4.474-6.954l48.668,47.045c3.773,3.648,9.286,5.332,14.654,4.155l62.898-13.791c8.678-1.903,14.201-10.485,12.292-19.195
                                                        c0-0.002-0.001-0.004-0.002-0.006c-1.861-8.476-10.318-14.207-19.157-12.292c-0.012,0.003-0.024,0.003-0.037,0.006l-54.457,11.94
                                                        l0,0c-5.046-4.878-42.21-40.802-47.45-45.867c4.284-8.919,8.642-16.224,12.446-21.9l-20.381-7.603
                                                        c-11.864-4.426-24.757,1.807-29.027,13.252c0,0.001-0.001,0.002-0.001,0.002l-14.065,37.703c-0.001,0.004-0.002,0.007-0.004,0.011
                                                        C114.82,226.644,120.62,239.727,132.381,244.115z"/>
                                                    <path class="st1" id="XMLID_927_" d="M268.748,212.447c17.364-3.807,33.994,7.54,37.622,24.091c3.72,16.967-6.993,33.875-24.091,37.622
                                                        l-62.898,13.791c-14.503,3.18-26.96-4.651-30.98-10.896l-15.946-24.783c-2.342,13.657-3.568,29.016-2.959,46.068
                                                        c0.156,4.358,3.732,7.815,8.094,7.815h256.082c3.974,0,7.361-2.881,7.999-6.803l6.24-38.379
                                                        c4.691-28.854-12.886-56.527-40.972-64.635c-43.8-12.644-109.12-28.424-162.308-28.424c-12.985,0-25.237,0.939-36.288,3.094
                                                        c0,0-10.954,11.253-21.251,33.532l32.966,18.582L268.748,212.447z"/>
                                                </svg>

                                            </div>
                                            <div class="col-md-12 title-picture">
                                                <span  onclick="historiquesHospitalisationsInterface();" >Hospitalisations</span>
                                            </div>

                                        </div>

                                        <!-- Examens -->
                                        <div class="form-group col-md-3 svg-picture">

                                            <div class="col-md-12">

                                                <svg onclick="historiquesExamensInterface();" x="0px" y="0px" width="98.666px" height="98.666px" viewBox="0 0 30.835 30.835" style="enable-background:new 0 0 30.835 30.835; cursor: pointer;">
                                                    <path class="st1" d="M27.928,27.938L6.13,27.968c-1.686-7.122,0.39-10.839,2.247-12.594c0.514,0.322,1.116,0.518,1.768,0.518
                                                        c0.947,0,1.798-0.398,2.406-1.032l3.649,3.65l0.957-0.958l4.354,4.354l4.627-4.626l-4.354-4.354l0.959-0.957L10.776,0L4.234,6.543
                                                        l3.6,3.599c-0.632,0.608-1.029,1.46-1.029,2.406c0,0.128,0.023,0.249,0.038,0.373c-2.505,2.137-5.479,6.57-3.673,15.019H2.907
                                                        c-0.8,0-1.448,0.647-1.448,1.449c0,0.799,0.648,1.446,1.448,1.446h25.021c0.8,0,1.448-0.647,1.448-1.446
                                                        C29.376,28.587,28.728,27.938,27.928,27.938z M21.512,19.175l-2.986-2.985l1.896-1.897l2.985,2.989L21.512,19.175z M6.964,6.543
                                                        l3.812-3.813l9.236,9.237L16.2,15.78l-2.76-2.76c0.022-0.155,0.048-0.311,0.048-0.472c0-1.846-1.497-3.342-3.344-3.342
                                                        c-0.161,0-0.314,0.025-0.47,0.047L6.964,6.543z"/>
                                                    <rect class="st1" x="20.123" y="23.145" width="7.805" height="3.619"/>
                                                </svg>

                                            </div>
                                            <div class="col-md-12 title-picture">
                                                <span  onclick="historiquesExamensInterface();" >Analyses Biologiques</span>
                                            </div>

                                        </div>

                                        <!-- Autres -->
                                        <div class="form-group col-md-3 svg-picture">

                                            <div class="col-md-12">

                                                <svg onclick="historiquesAutresExamensInterface();" width="98.666px" height="98.666px" viewBox="0 0 64 64" aria-hidden="true" role="img" class="iconify iconify--medical-icon" style="cursor: pointer;" preserveAspectRatio="xMidYMid meet">
                                                    <path class="st1" d="M50.579 56.62a2.99 2.99 0 1 1-5.98 0v-2.608h5.979l.001 2.608z" fill="currentColor"></path>
                                                    <path class="st1" d="M42.69 63.723h-8.503l.013-4.196h-2.849l-.004 4.196h-8.519v-9.711H42.69z" fill="currentColor"></path>
                                                    <path class="st1" d="M20.852 56.62a2.989 2.989 0 1 1-5.979 0v-2.608h5.979v2.608z" fill="currentColor"></path>
                                                    <path class="st1" d="M32.729.704a7.723 7.723 0 0 1 7.722 7.726a7.722 7.722 0 0 1-7.722 7.724a7.725 7.725 0 1 1 0-15.45z" fill="currentColor"></path>
                                                    <path class="st1" d="M54.697 51.001h-43.94V25.322h43.94v25.679zm-6.863-23.558H17.787v21.472h30.047V27.443z" fill="currentColor"></path>
                                                    <path class="st1" d="M34.187 40.135v1.885h5.503c.229 0 .565.206.565.562c0 3.21-.402 4.722-2.093 4.722c-1.754 0-2.114-3.797-3.975-4.047v3.634h-2.941V43.25c-1.953.148-2.268 4.054-4.091 4.054c-1.69 0-2.001-1.512-2.001-4.722c0-.356.337-.562.565-.562h5.526v-1.885h-5.721a.593.593 0 1 1 0-1.189h5.721v-1.885h-6.439a.595.595 0 1 1 0-1.191h6.439v-1.883h-6.044a.595.595 0 0 1-.596-.596c0-.326.267-.597.596-.597h6.044v-1.882H26.51a.596.596 0 1 1 0-1.194h4.735v-1.041h2.941v1.041h4.735a.597.597 0 0 1 0 1.194h-4.735v1.881h6.062a.6.6 0 0 1 .597.597a.595.595 0 0 1-.597.596h-6.062v1.883h6.459a.595.595 0 1 1 0 1.191h-6.459v1.885h5.722a.595.595 0 1 1 0 1.189l-5.722.001z" fill="currentColor"></path>
                                                    <path class="st1" d="M41.729 18.044H23.982c-3.211 0-6.182 1.713-7.853 4.268h33.194a8.905 8.905 0 0 0-7.594-4.268z" fill="currentColor"></path>
                                                </svg>
                                            </div>
                                            <div class="col-md-12 title-picture">
                                                <span  onclick="historiquesAutresExamensInterface();" >Analyses morphologiques</span>
                                            </div>

                                        </div>

                                    </div>

                                </div>


                                <!-- Vue Consultation -->
                                <div style="display: none;"  class="form-row col-md-12 text-center" id="interface-historiques-consultation">

                                    <div class="col-md-1 text-left">
                                        <button class="btn badge btn-outline-primary btn-sm btn-icon icon-left btn-retour-menu-consultation" onclick="btnRetourMenuHistroriqueConsultationInterface();">
                                            <i class="fas fa-arrow-left"></i> Menu
                                        </button>
                                    </div>
                                    <div class="col-md-11 text-left title-contenu-interface-menu" >
                                        <span> Liste des consultations </span>
                                    </div>

                                    <div class="col-md-12 text-left" style="margin-top: 10px;">

                                        <!-- Liste des consultations -->
                                        <!-- Liste des consultations -->
                                        <div class="table-responsive">
                                            <table class="table table-striped table-hover data-table-historique-consultation table-bordered table-sm-2" style="width:100%;">
                                                <thead>
                                                        <tr>
                                                            <th>Date</th>
                                                            <th>Heure</th>
                                                            <th>Motif</th>
                                                            <th>Admis par</th>
                                                            <th>Médecin consultant</th>
                                                            <th>Options</th>
                                                        </tr>
                                                </thead>
                                                <tbody class="table-sm">
                                                </tbody>
                                            </table>
                                        </div>

                                        <div id="bouton-imprimer-historique-consultation-patient" style="display: none;"></div>

                                    </div>
                                </div>

                                <!-- Vue hospitalisation -->
                                <div style="display: none;"  class="form-row col-md-12 text-center" id="interface-historiques-hospitalisation">

                                    <div class="col-md-1 text-left">
                                        <button class="btn badge btn-outline-primary btn-sm btn-icon icon-left btn-retour-menu-hospitalisation" onclick="btnRetourMenuHistroriqueHospitalisationInterface();">
                                            <i class="fas fa-arrow-left"></i> Menu
                                        </button>
                                    </div>
                                    <div class="col-md-11 text-left title-contenu-interface-menu" >
                                        <span> Liste des hospitalisation </span>
                                    </div>

                                    <div class="col-md-12 text-left" style="margin-top: 10px;">

                                    </div>

                                </div>

                                <!-- Vue examens -->
                                <div style="display: none;"  class="form-row col-md-12 text-center" id="interface-historiques-examens">

                                    <div class="col-md-1 text-left">
                                        <button class="btn badge btn-outline-primary btn-sm btn-icon icon-left btn-retour-menu-examens" onclick="btnRetourMenuHistroriqueExamensInterface();">
                                            <i class="fas fa-arrow-left"></i> Menu
                                        </button>
                                    </div>
                                    <div class="col-md-11 text-left title-contenu-interface-menu" >
                                        <span> Liste des analyses </span>
                                    </div>

                                    <div class="col-md-12 text-left" style="margin-top: 10px;">

                                    </div>

                                </div>

                                <!-- Vue autres examens -->
                                <div style="display: none;"  class="form-row col-md-12 text-center" id="interface-historiques-autres-examens">

                                    <div class="col-md-1 text-left">
                                        <button class="btn badge btn-outline-primary btn-sm btn-icon icon-left btn-retour-menu-autres-examens" onclick="btnRetourMenuHistroriqueAutresExamensInterface();">
                                            <i class="fas fa-arrow-left"></i> Menu
                                        </button>
                                    </div>
                                    <div class="col-md-11 text-left title-contenu-interface-menu" >
                                        <span> Liste des examens </span>
                                    </div>

                                    <div class="col-md-12 text-left" style="margin-top: 10px;">

                                    </div>

                                </div>

                            </div>

                        </div>
                    </div>


                </div>


            </div>
        </div>


        <!-- EXAMEN PHYSIQUE -->
        <!-- EXAMEN PHYSIQUE -->
        <!-- EXAMEN PHYSIQUE -->
        <div class="col-12 col-md-6 col-lg-12 view-infos-dossier-patient-zone">
            <div class="card card-primary mb-2">
                <div class="card-header examen-physique-head">
                    <div class="title-header"  onclick="titleHeadExamenPhysique();">
                        <h4><span> Examen physique </span></h4>
                    </div>

                    <div class="icon-pm-container container card-header-action">
                        <a data-collapse="#examen-physique-collapse" class="btn btn-icon btn-primary examen-physique-class" onclick="btnIconExamenPhysique();">
                            <i class="fas fa-plus pull-right"></i>
                        </a>
                    </div>
                </div>

                <div class="card-body collapse" id="examen-physique-collapse" >

                    <div class="form-row col-md-12" >
                        <div class="form-group col-md-8 empty-input">
                            <label>Note sur l'examen physique</label>
                            <textarea id="examen_physique" class="form-control"> </textarea>
                        </div>

                        <div class="form-group col-md-4 text-center svg-picture">

                            <svg x="0px" y="0px" width="135.666px" height="135.666px" viewBox="0 0 460.899 460.899" style="enable-background:new 0 0 460.899 460.899;" xml:space="preserve">
                                <path  class="st1" d="M57.225,365.475l-29.609-30.017l-5.843,2.862c-9.781,4.859-13.872,16.655-9.2,26.527l40.025,84.574
                                    c4.736,10.008,16.687,14.28,26.695,9.545c10.007-4.736,14.281-16.687,9.545-26.695L57.225,365.475z"/>
                                <path  class="st1" d="M254.391,242.209c-2.634-4.739-4.004-9.837-4.235-14.909v-0.001l-74.322-22.907c-8.734-2.692-17.981-4.169-27.12-4.295
                                    c-16.552-0.228-46.352-0.552-80.895-0.524c-21.383,0-38.923,17.15-39.518,38.418c-0.666,6.524-5.703,55.899-6.437,63.094
                                    c-0.505,4.947,1.221,9.862,4.707,13.408l39.644,40.317c6.469,6.58,17.048,6.667,23.624,0.199
                                    c6.578-6.469,6.667-17.045,0.199-23.624L55.9,296.664c6.185-60.626,5.792-56.441,5.797-57.589
                                    c0.01-1.878,1.537-3.393,3.415-3.388c1.877,0.005,3.396,1.529,3.396,3.406v51.881l30.786,31.309
                                    c5.872,5.971,8.695,13.796,8.502,21.555h16.933l43.547,21.636l-31.612,66.797c-4.736,10.007-0.463,21.959,9.545,26.695
                                    c10.002,4.735,21.957,0.465,26.695-9.545l40.025-84.574c4.673-9.872,0.581-21.668-9.2-26.527l-46.735-23.219
                                    c0-16.201,0-64.484,0-81.554l116.764,35.989c8.837,2.719,18.173-2.242,20.885-11.043c0.062-0.2,0.099-0.401,0.153-0.602
                                    C279.6,262.993,262.458,256.723,254.391,242.209z"/>
                                <path class="st1" d="M112.75,188.537c19.1,0,34.622-15.492,34.622-34.622c0-19.121-15.501-34.622-34.622-34.622
                                    c-19.121,0-34.622,15.501-34.622,34.622C78.128,173.064,93.664,188.537,112.75,188.537z"/>
                                <circle class="st1" cx="340.531" cy="37.578" r="37.578"/>
                                <path class="st1" d="M449.472,433.184l-28.084-102.427l11.52-75.103l-8.685-140.86c-1.244-15.137-14.524-26.4-29.661-25.155l-48.877,4.018
                                    c-15.137,1.244-26.4,14.524-25.155,29.661l0.296,3.595l-26.285,39.381l-62.575,36.76l22.101,6.812
                                    c2.965-5.614,7.53-10.464,13.493-13.779c13.705-7.618,51.523-28.638,66.459-36.94l21.361-31.301l-15.413,45.904l-64.803,36.019
                                    c-8.815,4.899-11.99,16.018-7.09,24.834c4.9,8.815,16.019,11.99,24.834,7.09l70.99-39.458c3.98-2.212,6.99-5.831,8.44-10.149
                                    l17.666-52.613l-2.827,57.595c-0.58,11.816-9.809,15.591-15.674,18.848l-41.465,23.048l1.92,23.359l-21.941,59.823
                                    c-1.418,3.868-1.719,8.056-0.865,12.086l23.144,109.285c2.507,11.838,14.135,19.405,25.979,16.899
                                    c11.84-2.507,19.406-14.139,16.899-25.979l-21.838-103.118l26.141-71.275l8.525-0.701l-10.641,69.382
                                    c-0.466,3.043-0.286,6.148,0.527,9.116l29.318,106.929c3.199,11.684,15.268,18.544,26.925,15.342
                                    C445.804,456.913,452.671,444.856,449.472,433.184z"/>
                            </svg>

                        </div>
                    </div>

                    <div class="boutons btn-examen-physique  boutonsValiderDesactiverDansHistorique">
                        <button class="btn btn-danger btn-icon" onclick="validerExamenPhysique()" >Valider</button>
                    </div>


                </div>
            </div>
        </div>


        <!-- EXAMEN COMPLEMENTAIRE -->
        <!-- EXAMEN COMPLEMENTAIRE -->
        <!-- EXAMEN COMPLEMENTAIRE -->
        <div class="col-12 col-md-6 col-lg-12 view-infos-dossier-patient-zone">
        <div class="card card-primary mb-2">
            <div class="card-header examens-complementaires-head">
                <div class="title-header" onclick="titleHeadExamensComplementaires();">
                    <h4><span> Examens compl&eacute;mentaires </span></h4>
                </div>

                <div class="icon-pm-container container card-header-action">
                    <a data-collapse="#examens-complementaires-collapse" class="btn btn-icon btn-primary examens-complementaires-class" onclick="btnIconExamensComplementaires();">
                        <i class="fas fa-plus pull-right"></i>
                    </a>
                </div>
            </div>
            <div class="card-body collapse" id="examens-complementaires-collapse" >


                <div id="accordion">
                    <div class="accordion">
                        <div class="accordion-header" role="button" data-toggle="collapse" data-target="#panel-body-1"
                            aria-expanded="true">
                            <h4>&#9654; Demandes</h4>
                        </div>
                        <div class="accordion-body collapse show" id="panel-body-1" data-parent="#accordion">
                            <!-- Demandes d'examen -->
                        
                            <ul class="nav nav-pills" id="myTab2" role="tablist">
                                <li class="nav-item">
                                <a class="nav-link active" id="analyse-biologique-tab" data-toggle="tab" href="#analyse-biologique" role="tab"
                                    aria-controls="analyse-biologique" aria-selected="true">Analyse biologique</a>
                                </li>
                                <li class="nav-item">
                                <a class="nav-link" id="examen-imagerie-tab" data-toggle="tab" href="#examen-imagerie" role="tab"
                                    aria-controls="examen-imagerie" aria-selected="false">Examen d'imagerie</a>
                                </li>
                                <li class="nav-item">
                                <a class="nav-link" id="endoscopie-tab" data-toggle="tab" href="#endoscopie" role="tab"
                                    aria-controls="endoscopie" aria-selected="false">Endoscopie</a>
                                </li>
                            </ul>
            
                            <div class="tab-content tab-bordered" id="myTab3Content">
            
                                <div class="tab-pane fade show active" id="analyse-biologique" role="tabpanel" aria-labelledby="analyse-biologique-tab">
            
                                    <!-- ANALYSE BIOLOGIQUE -->
                                    <!-- ANALYSE BIOLOGIQUE -->
            
                                    <div id="lesDemandesExamens" style="width: 100%; height:310px;">
            
                                        <table class="table table-sm entete-table" style="width: 100%; margin-bottom: 0px; margin-left: 0px; ">
                                            <thead style="width: 100%;">
                                                <tr style="width: 100%; height: 40px; font-family: cursive;">
                                                    <th style="width:  4%; font-weight: bold; font-size: 15px; ">N&ordm;</th>
                                                    <th style="width: 25%; font-weight: bold; font-size: 15px; text-align: left;">Type d'analyse</th>
                                                    <th style="width: 62%; font-weight: bold; font-size: 15px; text-align: left;">Analyse biologique</th>
                                                </tr>
                                            </thead>
                                        </table>
            
                                        <div id="Acte_0">
                                            <!-- A ne pas enlever -->
                                        </div>
            
                                    </div>
            
                                    <div class="text-md-right" style="background: re;">
                                        <div class="float-lg-left mb-lg-0 mb-3 boutons btn-analyse-biologique  boutonsValiderDesactiverDansHistorique" style="display: none; margin-top: -30px;">
                                            <button class="btn btn-danger btn-icon" onclick="validerAnalyseBiologique()" >Valider</button>
                                        </div>
                                        <div class="float-lg-right mb-lg-0 mb-3 bouton-imprimer-analyse-biologique-route" style="margin-top: -30px;">
                                            <!-- EMPLACEMENT DU BOUTON D'IMPRESSION-->
                                        </div>
                                    </div>
            
                                </div>
            
            
                                <div class="tab-pane fade" id="examen-imagerie" role="tabpanel" aria-labelledby="examen-imagerie-tab">
            
                                    <!-- EXAMEN D'IMAGERIE -->
                                    <!-- EXAMEN D'IMAGERIE -->
                
                                    <div id="lesDemandesExamensImagerie" style="width: 100%; height:180px;">
                
                                        <table class="table table-sm entete-table" style="width: 100%; margin-bottom: 0px; margin-left: 0px; ">
                                            <thead style="width: 100%;">
                                                <tr style="width: 100%; height: 40px; font-family: cursive;">
                                                <th style="width:  4%; font-weight: bold; font-size: 15px; ">N&ordm;</th>
                                                <th style="width: 25%; font-weight: bold; font-size: 15px; text-align: left;">Type d'examen</th>
                                                <th style="width: 62%; font-weight: bold; font-size: 15px; text-align: left;">Examen d'imagerie</th>
                                                </tr>
                                            </thead>
                                        </table>
                
                                        <div id="ExamenImagerie_0">
                                        <!-- A ne pas enlever -->
                                        </div>
                
                                    </div>
            
                                    <div class="text-md-right" style="background: re;">
                                        <div class="float-lg-left mb-lg-0 mb-3 boutons btn-examen-imagerie  boutonsValiderDesactiverDansHistorique" style="display: none; margin-top: -30px;">
                                            <button class="btn btn-danger btn-icon" onclick="validerExamenImagerie()" >Valider</button>
                                        </div>
                                        <div class="float-lg-right mb-lg-0 mb-3 bouton-imprimer-examen-imagerie-route" style="margin-top: -30px;">
                                            <!-- EMPLACEMENT DU BOUTON D'IMPRESSION-->
                                        </div>
                                    </div>
            
                                </div>
            
                                <div class="tab-pane fade" id="endoscopie" role="tabpanel" aria-labelledby="endoscopie-tab">
            
            
                                    <!-- ENDOSCOPIE -->
                                    <!-- ENDOSCOPIE -->
            
                                    <div id="lesDemandesEndoscopie" style="width: 100%; height:310px;">
            
                                        <table class="table table-sm entete-table" style="width: 100%; margin-bottom: 0px; margin-left: 0px; ">
                                            <thead style="width: 100%;">
                                                <tr style="width: 100%; height: 40px; font-family: cursive;">
                                                    <th style="width:  4%; font-weight: bold; font-size: 15px; ">N&ordm;</th>
                                                    <th style="width: 25%; font-weight: bold; font-size: 15px; text-align: left;">Type d'endoscopie</th>
                                                    <th style="width: 47%; font-weight: bold; font-size: 15px; text-align: left;">Motif </th>
                                                    <th style="width: 15%; font-weight: bold; font-size: 15px; text-align: left;">Délais </th>
            
                                                </tr>
                                            </thead>
                                        </table>
            
                                        <div id="Endoscopie_0">
                                            <div style=" margin-top: 30px; font-size: 17px;"  align="center">Veuillez patienter !</div>
                                        </div>
            
            
            
                                    </div>
            
                                    <div class="text-md-right" style="">
                                        <div class="float-lg-left mb-lg-0 mb-3 boutons btn-endoscopie  boutonsValiderDesactiverDansHistorique" style="display: none; margin-top: -30px;">
                                            <button class="btn btn-danger btn-icon" onclick="validerEndoscopie()" >Valider</button>
                                        </div>
                                        <div class="float-lg-right mb-lg-0 mb-3 bouton-imprimer-endoscopie-route" style="margin-top: -30px;">
                                            <!-- EMPLACEMENT DU BOUTON D'IMPRESSION-->
                                        </div>
                                    </div>
            
                                </div>
            
                            </div>            


                        </div>
                    </div>

                    <div class="accordion">
                        <div class="accordion-header" role="button" data-toggle="collapse" data-target="#panel-body-2" > <!-- onclick="resultatExamensComplementairesClickoptionOFF()" -->
                          <h4>&#9654; Résultats</h4>
                        </div>
                        <div class="accordion-body collapse" id="panel-body-2" data-parent="#accordion">
                            <!-- Résultats d'examen -->
                            <ul class="nav nav-pills" id="myTab2" role="tablist">
                                <li class="nav-item">
                                <a class="nav-link active" id="analyse-biologique-result-tab" data-toggle="tab" href="#analyse-biologique-result" role="tab"
                                    aria-controls="analyse-biologique-result" aria-selected="true">Analyse biologique</a>
                                </li>
                                <li class="nav-item">
                                <a class="nav-link" id="examen-imagerie-result-tab" data-toggle="tab" href="#examen-imagerie-result" role="tab"
                                    aria-controls="examen-imagerie-result" aria-selected="false">Examen d'imagerie</a>
                                </li>
                                <li class="nav-item">
                                <a class="nav-link" id="endoscopie-result-tab" data-toggle="tab" href="#endoscopie-result" role="tab"
                                    aria-controls="endoscopie-result" aria-selected="false">Endoscopie</a>
                                </li>
                            </ul>

                            
                            <div class="tab-content tab-bordered" id="myTab3Content">
            
                                <!-- ANALYSE BIOLOGIQUE -->
                                <!-- ANALYSE BIOLOGIQUE -->
                                <div class="tab-pane fade show active" id="analyse-biologique-result" role="tabpanel" aria-labelledby="analyse-biologique-result-tab">
    
                                    <div style=" margin-top: 30px; font-size: 17px;" id="analyses-biologiques-resultats-veuillez-patienter-xyz" align="center">Veuillez patienter !</div>

                                    <div class="col-md-12 text-left" style="margin-top: 10px; display: none;" id="analyses-biologiques-resultats-inputs-xyz-tab">

                                        <nav aria-label="breadcrumb" style="margin-bottom: -20px;">
                                            <ol class="breadcrumb ">
                                                <li class="breadcrumb-item form-row col-md-12 form-infos-resultats-examens" >

                                                    <div class="col-md-12">
                                                        &ensp;
                                                        <span class="title-resultats-examens-infos" style="font-weight: bold; margin-left: -20px;">&#10148; H&Eacute;MOGRAMME (NFS) &ensp;</span> <br><br>
                                                    </div>
                                                    
                                                    <div class="form-group col-md-2" >
                                                        <label>H&eacute;moglobines </label>
                                                        <div class="input-group">
                                                            <input class="form-control number-size resultat_ecab_xyz" id="hemoglobine_resultat_ecab" name="hemoglobine_resultat_ecab" type="number" min=1 max=2000 step=any >
                                                            <div class="input-group-prepend">
                                                                <div class="input-group-text" title="Résultat">g/dl</div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="form-group col-md-2" >
                                                        <label>Globules blancs </label>
                                                        <div class="input-group">
                                                            <input class="form-control number-size resultat_ecab_xyz" id="globules_blancs_resultat_ecab" name="globules_blancs_resultat_ecab" type="number" min=1 max=2000 step=any >
                                                            <div class="input-group-prepend">
                                                                <div class="input-group-text" title="Résultat">10<sup>3</sup>/ul</div>
                                                            </div>
                                                            
                                                        </div>
                                                    </div>

                                                    <div class="form-group col-md-2" >
                                                        <label>H&eacute;matocrites </label>
                                                        <div class="input-group">
                                                            <input class="form-control number-size resultat_ecab_xyz" id="hematocrites_resultat_ecab" name="hematocrites_resultat_ecab" type="number" min=1 max=2000 step=any >
                                                            <div class="input-group-prepend">
                                                                <div class="input-group-text" title="Résultat">%</div>
                                                            </div>
                                                            
                                                        </div>
                                                    </div>

                                                    <div class="form-group col-md-3" >
                                                        <label>Plaquettes </label>
                                                        <div class="input-group">
                                                            <input class="form-control number-size resultat_ecab_xyz" id="plaquettes_resultat_ecab" name="plaquettes_resultat_ecab" type="number" min=1 max=2000 step=any >
                                                            <div class="input-group-prepend">
                                                                <div class="input-group-text" title="Résultat">10<sup>3</sup>/ul</div>
                                                            </div>
                                                            
                                                        </div>
                                                    </div>

                                                    <div class="form-group col-md-3" >
                                                        <label>Neutrophiles </label>
                                                        <div class="input-group">
                                                            <input class="form-control number-size resultat_ecab_xyz" id="neutrophiles_resultat_ecab" name="neutrophiles_resultat_ecab" type="number" min=1 max=2000 step=any >
                                                            <div class="input-group-prepend">
                                                                <div class="input-group-text" title="Résultat">10<sup>3</sup>/ul</div>
                                                            </div>
                                                            
                                                        </div>
                                                    </div>
                                                    
                                                            
                                                </li>


                                            </ol>
                                        </nav>

                                        <nav aria-label="breadcrumb" style="margin-bottom: -20px;">
                                            <ol class="breadcrumb ">
                                                <li class="breadcrumb-item form-row col-md-12 form-infos-resultats-examens" >

                                                    <div class="col-md-3">

                                                        <div class="col-md-12">
                                                            &ensp;
                                                            <span class="title-resultats-examens-infos" style="font-weight: bold; margin-left: -20px;">&#10148; TP &ensp;</span> <br><br>
                                                        </div>
                                                        
                                                        <div class="form-group col-md-9" >
                                                            <label>TP </label>
                                                            <div class="input-group">
                                                                <input class="form-control number-size resultat_ecab_xyz" id="tp_resultat_ecab" name="tp_resultat_ecab" type="number" min=1 max=2000 step=any >
                                                                <div class="input-group-prepend">
                                                                    <div class="input-group-text" title="Résultat">%</div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                    </div>

                                                    <div class="form-row col-md-9">
                                                        <div class="col-md-12">
                                                            &ensp;
                                                            <span class="title-resultats-examens-infos" style="font-weight: bold; margin-left: -20px;">&#10148; IONOGRAMME &ensp;</span> <br><br>
                                                        </div>
                                                        
                                                        <div class="form-group col-md-4" >
                                                            <label>Na<sup>+</sup> </label>
                                                            <div class="input-group">
                                                                <input class="form-control number-size resultat_ecab_xyz" id="tp_na_resultat_ecab" name="tp_na_resultat_ecab" type="number" min=1 max=2000 step=any >
                                                                <div class="input-group-prepend">
                                                                    <div class="input-group-text" title="Résultat">mmol/l</div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="form-group col-md-4" >
                                                            <label>K<sup>+</sup> </label>
                                                            <div class="input-group">
                                                                <input class="form-control number-size resultat_ecab_xyz" id="tp_k_resultat_ecab" name="tp_k_resultat_ecab" type="number" min=1 max=2000 step=any >
                                                                <div class="input-group-prepend">
                                                                    <div class="input-group-text" title="Résultat">mmol/l</div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="form-group col-md-4" >
                                                            <label>Cl<sup>-</sup> </label>
                                                            <div class="input-group">
                                                                <input class="form-control number-size resultat_ecab_xyz" id="tp_cl_resultat_ecab" name="tp_cl_resultat_ecab" type="number" min=1 max=2000 step=any >
                                                                <div class="input-group-prepend">
                                                                    <div class="input-group-text" title="Résultat">mmol/l</div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                    </div>

                                                </li>
                                            </ol>
                                        </nav>


                                        <nav aria-label="breadcrumb">
                                            <ol class="breadcrumb ">
                                                <li class="breadcrumb-item form-row col-md-12 form-infos-resultats-examens" >

                                                    <div class="col-md-3">

                                                        <div class="col-md-12">
                                                            &ensp;
                                                            <span class="title-resultats-examens-infos" style="font-weight: bold; margin-left: -20px;">&#10148; GROUPE SANGUIN &ensp;</span> <br><br>
                                                        </div>
                                                        
                                                        <div class="form-group col-md-9" >
                                                            <label>GS-Rh </label>
                                                            <div class="input-group">
                                                                <select class="form-control number-size resultat_ecab_xyz" id="tp_gsrh_resultat_ecab" name="tp_gsrh_resultat_ecab" style="font-size: 15px !important;">
                                                                    <option> </option>
                                                                    <option value="A+"> A<sup>+</sup> </option>
                                                                    <option value="B+"> B<sup>+</sup> </option>
                                                                    <option value="AB+"> AB<sup>+</sup> </option>
                                                                    <option value="O+"> O<sup>+</sup> </option>
                                                                    <option value="A-"> A<sup>-</sup> </option>
                                                                    <option value="B-"> B<sup>-</sup> </option>
                                                                    <option value="AB-"> AB<sup>-</sup> </option>
                                                                    <option value="O-"> O<sup>-</sup> </option>
                                                                </select>
                                                            </div>
                                                        </div>

                                                    </div>

                                                    <div class="form-row col-md-9">
                                                        <div class="col-md-12">
                                                            &ensp;
                                                            <span class="title-resultats-examens-infos" style="font-weight: bold; margin-left: -20px;">&#10148; AUTRES .... &ensp;</span> <br><br>
                                                        </div>
                                                        
                                                        <div class="form-group col-md-12" >
                                                            <label>Note<sup></sup> </label>
                                                            <div class="input-group">
                                                                <input class="form-control number-size resultat_ecab_xyz" id="tp_note_resultat_ecab" name="tp_note_resultat_ecab" type="text" style="text-align: left; font-size: 15px !important; padding-left: 10px !important;">
                                                                
                                                            </div>
                                                        </div>

                                                    </div>

                                                </li>
                                            </ol>
                                        </nav>
           
                                        <div class="text-md-right">
                                            <div class="btn-resultat-analyses-bio-ec boutonsValiderDesactiverDansHistorique" style="display: non; width: 100%; height: 40px;">
                                                <button class="btn btn-danger btn-icon" onclick="validerResultatsAnalysesBios()" style="float: left;">Valider</button>
                                            </div>
                                        </div>

                                    </div>   
                                    
                                </div>

                                <!-- EXAMEN D'IMAGERIE -->
                                <!-- EXAMEN D'IMAGERIE -->
                                <div class="tab-pane fade" id="examen-imagerie-result" role="tabpanel" aria-labelledby="examen-imagerie-result-tab">
                
                                    <div class="col-md-12 text-left" style="margin-top: 10px;">

                                        <nav aria-label="breadcrumb">
                                            <ol class="breadcrumb ">
                                                <li class="breadcrumb-item form-row col-md-12 form-infos-resultats-examens" >
                                                    
                                                    <div class="form-group col-md-6" >
                                                        <span class="title-resultats-examens-infos">&#10148; ASP </span><br><br>
                                                        <div class="input-group">
                                                            <input class="form-control number-size resultat_ecei_xyz" id="asp_resultat_ecei" name="asp_resultat_ecei" type="text" style="text-align: left; font-size: 15px !important; padding-left: 10px !important;" >
                                                
                                                        </div>
                                                    </div>

                                                    <div class="form-group col-md-6" >
                                                        <span class="title-resultats-examens-infos">&#10148; &Eacute;chographie </span><br><br>
                                                        <div class="input-group">
                                                            <input class="form-control number-size resultat_ecei_xyz" id="echographie_resultat_ecei" name="echographie_resultat_ecei" type="text" style="text-align: left; font-size: 15px !important; padding-left: 10px !important;" >
                                                
                                                        </div>
                                                    </div>

                                                    <div class="form-group col-md-6" >
                                                        <span class="title-resultats-examens-infos">&#10148; TDM </span><br><br>
                                                        <div class="input-group">
                                                            <input class="form-control number-size resultat_ecei_xyz" id="tdm_resultat_ecei" name="tdm_resultat_ecei" type="text" style="text-align: left; font-size: 15px !important; padding-left: 10px !important;" >
                                                
                                                        </div>
                                                    </div>

                                                    <div class="form-group col-md-6" >
                                                        <span class="title-resultats-examens-infos">&#10148; IRM </span><br><br>
                                                        <div class="input-group">
                                                            <input class="form-control number-size resultat_ecei_xyz" id="irm_resultat_ecei" name="irm_resultat_ecei" type="text" style="text-align: left; font-size: 15px !important; padding-left: 10px !important;" >
                                                
                                                        </div>
                                                    </div>

                                                </li>
                                            </ol>
                                        </nav>

                                        <nav aria-label="breadcrumb">
                                            <ol class="breadcrumb ">
                                                <li class="breadcrumb-item form-row col-md-12 form-infos-resultats-examens" >
                                                    
                                                    <div class="form-group col-md-12" >
                                                        <span class="title-resultats-examens-infos">&#10148;  AUTRES .... </span><br><br>
                                                        <div class="input-group">
                                                            <input class="form-control number-size resultat_ecei_xyz" id="autres_resultat_ecei" name="autres_resultat_ecei" type="text" style="text-align: left; font-size: 15px !important; padding-left: 10px !important;" >
                                                
                                                        </div>
                                                    </div>
                                                </li>
                                            </ol>
                                        </nav>

                                        <div class="text-md-right">
                                            <div class="btn-resultat-examens-imageries-ec boutonsValiderDesactiverDansHistorique" style="display: non; width: 100%; height: 40px;">
                                                <button class="btn btn-danger btn-icon" onclick="validerResultatsExamensImageries()" style="float: left;">Valider</button>
                                            </div>
                                        </div>

                                    </div>


                                </div>

                                <!-- ENDOSCOPIE -->
                                <!-- ENDOSCOPIE -->
                                <div class="tab-pane fade" id="endoscopie-result" role="tabpanel" aria-labelledby="endoscopie-result-tab">
                                    
                                    <div class="col-md-12 text-left" style="margin-top: 10px;">

                                        <nav aria-label="breadcrumb">
                                            <ol class="breadcrumb ">
                                                <li class="breadcrumb-item form-row col-md-12 form-infos-resultats-examens" >
                                                    
                                                    <div class="col-md-12" >
                                                        <span class="title-resultats-examens-infos">&#10148; ENDOSCOPIE </span><br><br>
                                                        <div class="form-group">
                                                            <select class="form-control select2 select-size resultat_ecendos_xyz" id="endoscopies_resultats_ecen" name="endoscopies_resultats_ecen"  multiple='' style="width: 100%; text-align: left; padding-left: 10px !important;" >
                                                            
                                                            </select>
                                                        </div>
                                                    </div>
                                                </li>
                                            </ol>
                                        </nav>

                                        <nav aria-label="breadcrumb">
                                            <ol class="breadcrumb ">
                                                <li class="breadcrumb-item form-row col-md-12 form-infos-resultats-examens" >
                                                    
                                                    <div class="form-group col-md-12" >
                                                        <span class="title-resultats-examens-infos">&#10148; Note de précisions </span><br><br>
                                                        <div class="input-group">
                                                            <input class="form-control number-size resultat_ecendos_xyz" id="note_precision_resultats_ecen" name="note_precision_resultats_ecen" type="text" style="text-align: left; font-size: 15px !important; padding-left: 10px !important;" >
                                                
                                                        </div>
                                                    </div>
                                                </li>
                                            </ol>
                                        </nav>

                                        <div class="text-md-right">
                                            <div class="btn-resultat-endoscopies-ec boutonsValiderDesactiverDansHistorique" style="display: non; width: 100%; height: 40px;">
                                                <button class="btn btn-danger btn-icon" onclick="validerResultatsEndoscopies()" style="float: left;">Valider</button>
                                            </div>
                                        </div>

                                    </div>

                                </div>
                                    

                            </div>



                        </div>
                      </div>

                </div>


            </div>
        </div>
        </div>



        <!-- DIAGNOSTIC -->
        <!-- DIAGNOSTIC -->
        <!-- DIAGNOSTIC -->
        <div class="col-12 col-md-12 col-lg-12 view-infos-dossier-patient-zone">
            <div class="card card-primary mb-2">
                <div class="card-header diagnostic-preliminaire-final-head">

                    <div class="title-header" onclick="titleHeadDiagnostic();">
                        <h4><span> Diagnostic <!-- (préliminaire et/ou final) --> </span></h4>
                    </div>

                    <div class="icon-pm-container container card-header-action">
                        <a data-collapse="#diagnostic-preliminaire-final-collapse" class="btn btn-icon btn-primary histoire-maladie-class" onclick="btnIconDiagnosticPreliminaireFinal();">
                            <i class="fas fa-plus pull-right"></i>
                        </a>
                    </div>

                </div>

                <div class="card-body collapse form-row col-md-12" id="diagnostic-preliminaire-final-collapse" >

                    <div class="form-group col-md-9 empty-input">

                        <div class="form-row col-md-12 text-left" style="padding-right: 50px;">
                            <!-- Vue de la liste des diagnostics -->
                            <div class="input-group col-md-12 diagnostic-preliminaire-final-ligne-interface"></div>

                        </div>

                        <div class="col-md-12 text-left">
                            <div style="cursor: pointer; margin-top: 10px;">
                                <button class="btn btn-success add_button_diagnostic_preliminaire_final"
                                        onclick='return false;' title="Ajouter un champ">
                                    <i class="fas fa-plus"></i>
                                </button>
                            </div>
                        </div>

                        <div class="col-md-12 text-left" style="margin-left: -15px; margin-top: 15px;">
                            <div class="boutons btn-d-diagnostic-preliminaire-final  boutonsValiderDesactiverDansHistorique">
                                <button class="btn btn-danger btn-icon" onclick="validerDDiagnosticPreliminaireFinal(event);" id="submit-d-diagnostic-preliminaire-final-event" >Valider</button>
                            </div>
                        </div>

                    </div>

                    <div class="col-md-3 text-center svg-picture" >
                        <svg width="135.666px" height="135.666px" viewBox="0 -64 640 640">
                            <path class="st1" d="M496 256c8.8 0 16-7.2 16-16s-7.2-16-16-16-16 7.2-16 16 7.2 16 16 16zm-176-80c48.5 0 88-39.5 88-88S368.5 0 320 0s-88 39.5-88 88 39.5 88 88 88zM59.8 364c10.2 15.3 29.3 17.8 42.9 9.8 16.2-9.6 56.2-31.7 105.3-48.6V416h224v-90.7c49.1 16.8 89.1 39 105.3 48.6 13.6 8 32.7 5.3 42.9-9.8l17.8-26.7c8.8-13.2 7.6-34.6-10-45.1-11.9-7.1-29.7-17-51.1-27.4-28.1 46.1-99.4 17.8-87.7-35.1C409.3 217.2 365.1 208 320 208c-57 0-112.9 14.5-160 32.2-.2 40.2-47.6 63.3-79.2 36-11.2 6-21.3 11.6-28.7 16-17.6 10.5-18.8 31.8-10 45.1L59.8 364zM368 344c13.3 0 24 10.7 24 24s-10.7 24-24 24-24-10.7-24-24 10.7-24 24-24zm-96-96c13.3 0 24 10.7 24 24s-10.7 24-24 24-24-10.7-24-24 10.7-24 24-24zm-160 8c8.8 0 16-7.2 16-16s-7.2-16-16-16-16 7.2-16 16 7.2 16 16 16zm512 192H16c-8.8 0-16 7.2-16 16v32c0 8.8 7.2 16 16 16h608c8.8 0 16-7.2 16-16v-32c0-8.8-7.2-16-16-16z"/>
                        </svg>
                    </div>


                </div>
            </div>
        </div>









          <!-- TRAITEMENT MEDICAMENTEUX -->
          <!-- TRAITEMENT MEDICAMENTEUX -->
          <!-- TRAITEMENT MEDICAMENTEUX -->
          <div class="col-12 col-md-6 col-lg-12 view-infos-dossier-patient-zone" >
            <div class="card card-primary mb-2">
                <div class="card-header traitement-medicamenteux-head">
                    <div class="title-header" onclick="titleHeadTraitementMedicamenteux();">
                        <h4><span> Traitements </span></h4>
                    </div>

                    <div class="icon-pm-container container card-header-action">
                        <a data-collapse="#traitement-medicamenteux-collapse" class="btn btn-icon btn-primary traitement-medicamenteux-class" onclick="btnIconTraitementMedicamenteux();">
                            <i class="fas fa-plus"></i>
                        </a>
                    </div>
                </div>


                <div class="card-body collapse" id="traitement-medicamenteux-collapse" >


                    <ul class="nav nav-pills" id="myTab2" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="traitement-medicamenteux-tab" data-toggle="tab" href="#traitement-medicamenteux" role="tab"
                            aria-controls="traitement-medicamenteux" aria-selected="true">Médicamenteux</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="traitement-chirurgical-tab" data-toggle="tab" href="#traitement-chirurgical" role="tab"
                            aria-controls="traitement-chirurgical" aria-selected="false">Chirurgicaux</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="traitement-instrumental-tab" data-toggle="tab" href="#traitement-instrumental" role="tab"
                            aria-controls="traitement-instrumental" aria-selected="false">Instrumentaux</a>
                        </li>

                    </ul>
                    <div class="tab-content tab-bordered" id="myTab3Content">

                        <div class="tab-pane fade show active row" id="traitement-medicamenteux" role="tabpanel" aria-labelledby="traitement-medicamenteux-tab">

                            <div class="col-md-12" id="listeMedicaments" style="margin-bottom: 30px; ">

                                <table class="table table-sm entete-table" style="margin-bottom: 0px; margin-left: 0px;">
                                    <thead style="width: 100%;">
                                    <tr style="width: 100%; font-family: cursive;">
                                        <th style="width: 4%;  font-weight: bold; font-size: 15px; ">N&ordm;</th>
                                        <th style="width: 26%; font-weight: bold; font-size: 15px; text-align: left;">M&eacute;dicaments</th>
                                        <th style="width: 23%; font-weight: bold; font-size: 15px; text-align: left;">Forme</th>
                                        <th style="width: 20%; font-weight: bold; font-size: 15px; text-align: left;">Quantit&eacute;</th>

                                        <th style="width: 18%; font-weight: bold; font-size: 15px; text-align: left;">Posologie</th>
                                        <th style="width: 9%;  font-weight: bold; font-size: 15px; ">Options</th>
                                    </tr>
                                    </thead>
                                </table>

                                <div id="Medicament_0" style="width: 100%;">
                                    <!-- A ne pas enlever -->
                                </div>


                                <!--********************* BOUTON AJOUTER-SUPPRIMER ************************-->
                                <!--********************* BOUTON AJOUTER-SUPPRIMER ************************-->
                                <div id="controls_medicament" style="margin-top: 20px; width: 100%;">
                                    <div style="width: 100%;" class="icon-pm-container">
                                    <div style="width: 3%; float: left; cursor: pointer; " id="supprimer_medicament" onclick="supprimerMedicamentFunction();">
                                        <a class="btn btn-icon btn-primary">
                                        <i class="fas fa-minus"></i>
                                        </a>
                                    </div>
                                    <div style="width: 3%; float: left; cursor: pointer; margin-left: 15px;" id="ajouter_medicament" onclick="ajouterMedicamentFunction();">
                                        <a class="btn btn-icon btn-primary">
                                        <i class="fas fa-plus"></i>
                                        </a>
                                    </div>
                                    </div>
                                </div>

                            </div>


                            <div class="col-md-12 form-row" style="background: re;">
                                <div class="col-md-12" style="padding-top: 15px;">
                                    <div class="float-lg-left mb-lg-0 mb-3 boutons btn-recharger-prescription-medicamenteux" style="display: none; color: white;">
                                        <a class="btn btn-warning icon-left btn-icon" onclick="rechargerPrescriptionMedicamenteux()">
                                            <i class="fas fa-redo"></i> Retour
                                        </a>
                                    </div>
                                    <div class="float-lg-left mb-lg-0 mb-3 boutons btn-prescription-medicamenteux  boutonsValiderDesactiverDansHistorique"  style="display: none;">
                                        <button class="btn btn-danger btn-icon" onclick="validerPrescriptionMedicamenteux()" >Valider</button>
                                    </div>

                                    <div class="float-lg-right mb-lg-0 mb-3 bouton-imprimer-prescription-medicamenteux-route" style="background: yello;">
                                        <!-- EMPLACEMENT DU BOUTON D'IMPRESSION-->
                                    </div>
                                </div>

                            </div>


                        </div>

                        <div class="tab-pane fade form-row" id="traitement-chirurgical" role="tabpanel" aria-labelledby="traitement-chirurgical-tab">

                            <div class="col-md-12 text-left" style="margin-top: 10px;">
                                <nav aria-label="breadcrumb">
                                    <ol class="breadcrumb">
                                        <li class="breadcrumb-item form-row col-md-12" style="border:1px solid re;">

                                            <div class="col-md-2 text-left title-contenu-simple" style="border: 1px solid gree;">

                                                <div class="selectgroup selectgroup-pills svg-picture" style="margin-left: -20px;">

                                                    <label class="selectgroup-item">
                                                        <input type="radio" name="traitement_chirurgical_radio" id="traitement_chirurgical_radio" value="1" class="selectgroup-input group-tcradio-options" onclick="traitementChirurgicalShowInterfaceInput(this.value);">
                                                        <span class="selectgroup-button selectgroup-button-icon group-tc-options-oui" style="font-size: 12px;">Oui</span>
                                                    </label>
                                                    <label class="selectgroup-item">
                                                        <input type="radio" name="traitement_chirurgical_radio" id="traitement_chirurgical_radio" value="-1" class="selectgroup-input group-tcradio-options" onclick="traitementChirurgicalShowInterfaceInput(this.value);">
                                                        <span class="selectgroup-button selectgroup-button-icon group-tc-options-non" style="font-size: 12px;">Non</span>
                                                    </label>

                                                </div>
                                            </div>

                                            <div class="input-group col-md-10 traitementChirurgicalTextarea group-tcradio-interface" style="display: none;">

                                                <textarea class="form-control style-historique-antecedent-input group-tcr-inputs" id="traitement_chirurgical_textarea" name="traitement_chirurgical_textarea" ></textarea>

                                            </div>

                                        </li>
                                    </ol>
                                </nav>
                            </div>

                            <div class="boutons btn-traitement-chirurgical  boutonsValiderDesactiverDansHistorique">
                                <button class="btn btn-danger btn-icon" onclick="validerTraitementChirurgical()" >Valider</button>
                            </div>

                        </div>

                        <div class="tab-pane fade form-row" id="traitement-instrumental" role="tabpanel" aria-labelledby="traitement-instrumental-tab">

                            <div class="col-md-12 text-left" style="margin-top: 10px;">

                                <nav aria-label="breadcrumb">
                                    <ol class="breadcrumb">
                                        <li class="breadcrumb-item form-row col-md-12" style="border:1px solid re;">

                                            <div class="col-md-2 text-left title-contenu-simple" style="border: 1px solid gree;">

                                                <div class="selectgroup selectgroup-pills svg-picture" style="margin-left: -20px;">

                                                    <label class="selectgroup-item">
                                                        <input type="radio" name="traitement_instrumental_radio" id="traitement_instrumental_radio" value="1" class="selectgroup-input group-tiradio-options" onclick="traitementInstrumentalShowInterfaceInput(this.value);">
                                                        <span class="selectgroup-button selectgroup-button-icon group-tir-options" style="font-size: 12px;">Oui</span>
                                                    </label>
                                                    <label class="selectgroup-item">
                                                        <input type="radio" name="traitement_instrumental_radio" id="traitement_instrumental_radio" value="-1" class="selectgroup-input group-tiradio-options" onclick="traitementInstrumentalShowInterfaceInput(this.value);">
                                                        <span class="selectgroup-button selectgroup-button-icon group-tir-options" style="font-size: 12px;">Non</span>
                                                    </label>

                                                </div>
                                            </div>

                                            <div class="input-group col-md-10 traitementInstrumentalTextarea group-tiradio-interface" style="display: none;">

                                                <textarea class="form-control style-historique-antecedent-input group-tir-inputs" id="traitement_instrumental_textarea" name="traitement_instrumental_textarea" ></textarea>

                                            </div>

                                        </li>
                                    </ol>
                                </nav>

                            </div>

                            <div class="boutons btn-traitement-instrumental  boutonsValiderDesactiverDansHistorique">
                                <button class="btn btn-danger btn-icon" onclick="validerTraitementInstrumental()" >Valider</button>
                            </div>

                        </div>

                    </div>


                </div>

            </div>
          </div>


          <!-- SUIVI ULTERIEUR - TRANSFERT - HOSPITALISATION -->
          <!-- SUIVI ULTERIEUR - TRANSFERT - HOSPITALISATION -->
          <!-- SUIVI ULTERIEUR - TRANSFERT - HOSPITALISATION -->
          <div class="col-12 col-md-6 col-lg-12 view-infos-dossier-patient-zone">
            <div class="card card-primary mb-2">
                <div class="card-header suivi-transfert-hospitalisation-head">
                    <div class="title-header"  onclick="titleHeadSuiviTransfertHospitalisation();">
                        <h4><span>Suivi / Rendez-vous / Transfert / Hospitalisation </span></h4>
                    </div>

                    <div class="icon-pm-container container card-header-action">
                        <a data-collapse="#suivi-transfert-hospitalisation-collapse" class="btn btn-icon btn-primary suivi-transfert-hospitalisation-class" onclick="btnIconSuiviTransfertHospitalisation();">
                            <i class="fas fa-plus pull-right"></i>
                        </a>
                    </div>
                </div>
                <div class="card-body collapse" id="suivi-transfert-hospitalisation-collapse" >

                <ul class="nav nav-pills" id="myTab2" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" id="suivi-patient-tab" data-toggle="tab" href="#suivi-patient" role="tab"
                        aria-controls="suivi-patient" aria-selected="true">Suivi du patient</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="suivi-ulterieur-tab" data-toggle="tab" href="#suivi-ulterieur" role="tab"
                        aria-controls="suivi-ulterieur" aria-selected="true">Rendez-vous</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="transfert-tab" data-toggle="tab" href="#transfert" role="tab"
                        aria-controls="transfert" aria-selected="false">Transfert</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="hospitalisation-tab" data-toggle="tab" href="#hospitalisation" role="tab"
                        aria-controls="hospitalisation" aria-selected="false">Hospitalisation</a>
                    </li>
                </ul>
                <div class="tab-content tab-bordered" id="myTab3Content">
                    
                    <div class="tab-pane fade show active" id="suivi-patient" role="tabpanel" aria-labelledby="suivi-patient-tab">

                        <div class="form-row input-suivi-patient">

                            <div class="form-group col-md-3 empty-input">
                                <label>Dur&eacute;e d'hospitalisation (jours) </label>
                                <input class="form-control input_suivi_patient_xyz number-size" id="duree_hospitalisation_suivi_patient_xyz" name="duree_hospitalisation_suivi_patient_xyz" type="number" min=1 max=100 step=any style="text-align: right; font-size: 25px !important; font-weight: bold !important;" required>
                            </div>

                            <div class="form-group col-md-2 empty-input">
                                <label>D&eacute;c&egrave;s </label>
                                <select id="deces_suivi_patient_xyz" name="deces_suivi_patient_xyz" class="form-control input_suivi_patient_xyz" style="text-align: right; !important; font-weight: bold !important;">
                                    <option></option>
                                    <option value="1">Oui</option>
                                    <option value="2">Non</option>
                                </select>
                            </div>
                            
                            <div class="form-group col-md-3 empty-input">
                                <label>Complications post/op&eacute;ratoire </label>
                                <select id="complication_po_suivi_patient_xyz" name="complication_po_suivi_patient_xyz" class="form-control input_suivi_patient_xyz" style="text-align: right; !important; font-weight: bold !important;">
                                    <option></option>
                                    <option value="1">Oui</option>
                                    <option value="2">Non</option>
                                </select>
                                
                            </div>

                            <div class="form-group col-md-4 empty-input">
                                <label>Précisions</label>
                                <textarea id="precisions_suivi_patient_xyz" name="precisions_suivi_patient_xyz" class="form-control input_suivi_patient_xyz" required> </textarea>
                            </div>


                        </div>

                        <div class="row-btn">
                            
                            <div class="boutons block-btn btn-suivi-patient-xyz  boutonsValiderDesactiverDansHistorique" style="margin-top: 25px;">
                                <button class="btn btn-danger btn-icon" onclick="validerSuiviPatientXYZ()" >Valider</button>
                            </div>
                        </div>

                    </div>


                    <div class="tab-pane fade" id="suivi-ulterieur" role="tabpanel" aria-labelledby="suivi-ulterieur-tab">

                        <div class="form-row input-suivi-ulterieur">

                            <div class="form-group col-md-6 empty-input">
                                <label>Motif du rendez-vous</label>
                                <textarea id="motif_rendez_vous" class="form-control" required> </textarea>
                            </div>

                            <div class="form-group col-md-3">
                                <label>Délais du rendez-vous</label>

                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text">
                                            <i class="fas fa-list-ol"></i>
                                        </div>
                                    </div>
                                    <select  id="delais_rdv" name="delais_rdv" class="form-control">

                                    </select>
                                </div>
                            </div>

                            <div class="form-group col-md-3 text-center svg-picture">

                                <svg width="135.666px" height="135.666px" x="0px" y="0px" viewBox="0 0 465 465" style="enable-background:new 0 0 465 465;" xml:space="preserve">
                                    <path class="st1" d="M142.5,35H345v47.5c0,4.143,3.358,7.5,7.5,7.5s7.5-3.357,7.5-7.5V27.51l0-0.01l0-0.01V7.5c0-4.143-3.358-7.5-7.5-7.5
                                        S345,3.357,345,7.5V20H142.5c-4.142,0-7.5,3.357-7.5,7.5S138.358,35,142.5,35z"/>
                                    <path class="st1" d="M432.5,20h-50c-4.142,0-7.5,3.357-7.5,7.5s3.358,7.5,7.5,7.5H425v95H40V35h65v47.5c0,4.143,3.358,7.5,7.5,7.5
                                        s7.5-3.357,7.5-7.5v-75c0-4.143-3.358-7.5-7.5-7.5S105,3.357,105,7.5V20H32.5c-4.142,0-7.5,3.357-7.5,7.5v370
                                        c0,4.143,3.358,7.5,7.5,7.5h330c0.251,0,0.501-0.013,0.749-0.038c0.186-0.019,0.368-0.05,0.549-0.082
                                        c0.059-0.01,0.119-0.015,0.178-0.026c0.214-0.043,0.423-0.099,0.63-0.158c0.026-0.008,0.054-0.013,0.08-0.021
                                        c0.208-0.063,0.41-0.138,0.609-0.218c0.027-0.011,0.054-0.019,0.081-0.029c0.189-0.079,0.371-0.168,0.552-0.261
                                        c0.037-0.02,0.076-0.035,0.112-0.055c0.165-0.088,0.323-0.187,0.48-0.287c0.05-0.031,0.102-0.059,0.151-0.092
                                        c0.146-0.098,0.285-0.205,0.423-0.313c0.055-0.043,0.113-0.081,0.167-0.125c0.169-0.139,0.33-0.287,0.486-0.439
                                        c0.018-0.019,0.039-0.033,0.057-0.052l70-70c0.015-0.015,0.027-0.031,0.042-0.046c0.157-0.16,0.308-0.324,0.451-0.498
                                        c0.039-0.047,0.071-0.098,0.109-0.145c0.114-0.146,0.227-0.292,0.33-0.446c0.028-0.041,0.05-0.085,0.077-0.127
                                        c0.106-0.164,0.209-0.331,0.301-0.504c0.017-0.03,0.029-0.063,0.045-0.094c0.096-0.187,0.188-0.375,0.269-0.569
                                        c0.009-0.022,0.015-0.045,0.024-0.066c0.082-0.204,0.159-0.411,0.223-0.623c0.008-0.025,0.012-0.052,0.02-0.077
                                        c0.061-0.208,0.116-0.418,0.159-0.632c0.012-0.061,0.017-0.122,0.028-0.183c0.031-0.181,0.063-0.36,0.081-0.545
                                        c0.025-0.248,0.038-0.498,0.038-0.749v-300C440,23.357,436.642,20,432.5,20z M40,145h385v175h-62.5c-4.142,0-7.5,3.357-7.5,7.5V390
                                        H40V145z M414.394,335L370,379.394V335H414.394z"/>
                                    <path class="st1" d="M432.5,450h-400c-4.142,0-7.5,3.357-7.5,7.5s3.358,7.5,7.5,7.5h400c4.142,0,7.5-3.357,7.5-7.5S436.642,450,432.5,450z"/>
                                    <path class="st1" d="M432.5,350c-4.142,0-7.5,3.357-7.5,7.5V420H40v-2.5c0-4.143-3.358-7.5-7.5-7.5s-7.5,3.357-7.5,7.5v10
                                        c0,4.143,3.358,7.5,7.5,7.5h400c4.142,0,7.5-3.357,7.5-7.5v-70C440,353.357,436.642,350,432.5,350z"/>
                                    <path class="st1" d="M288.954,207.071c-2.801-1.16-6.028-0.521-8.173,1.625l-21.4,21.399c-2.929,2.93-2.929,7.678,0,10.607
                                        c2.929,2.928,7.678,2.928,10.606,0l8.597-8.597V321c0,4.143,3.358,7.5,7.5,7.5s7.5-3.357,7.5-7.5V214
                                        C293.583,210.967,291.756,208.231,288.954,207.071z"/>
                                    <path class="st1" d="M206.8,206.5c-19.511,0-35.384,15.873-35.384,35.384c0,4.143,3.358,7.5,7.5,7.5s7.5-3.357,7.5-7.5
                                        c0-11.239,9.144-20.384,20.384-20.384c11.239,0,20.383,9.145,20.383,20.384c0,8.15-4.839,15.502-12.329,18.729
                                        c-2.751,1.185-4.533,3.893-4.533,6.888s1.782,5.703,4.533,6.888c7.489,3.227,12.329,10.578,12.329,18.729
                                        c0,11.239-9.144,20.384-20.383,20.384c-11.24,0-20.384-9.145-20.384-20.384c0-4.143-3.358-7.5-7.5-7.5s-7.5,3.357-7.5,7.5
                                        c0,19.511,15.873,35.384,35.384,35.384c19.51,0,35.383-15.873,35.383-35.384c0-9.866-4.085-19.058-10.966-25.616
                                        c6.881-6.559,10.966-15.75,10.966-25.616C242.184,222.373,226.311,206.5,206.8,206.5z"/>
                                </svg>

                            </div>




                            <!--div class="form-group col-md-3">
                                <label>Date du rendez-vous</label>
                                <div class="input-group empty-input">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text">
                                            <i class="fas fa-calendar-plus"></i>
                                        </div>
                                    </div>
                                    <input type="text" id="date_rdv_consultation" name="date_rdv_consultation" class="form-control" onchange="getHeureRendezvous()" autocomplete=off required>
                                </div>
                            </div>

                            <div class="form-group col-md-2">
                                <label>Heure</label>
                                <div class="input-group empty-input">
                                    <div class="input-group-prepend">
                                    <div class="input-group-text">
                                        <i class="far fa-clock"></i>
                                    </div>
                                    </div>

                                    <select id="heure_rdv_consultation" name="heure_rdv_consultation" class="form-control" disabled required>
                                        <option value=''></option>
                                        <option value='08:30'>08:30</option>
                                        <option value='09:00'>09:00</option>
                                        <option value='09:30'>09:30</option>
                                        <option value='10:00'>10:00</option>
                                        <option value='10:30'>10:30</option>
                                        <option value='11:00'>11:00</option>
                                        <option value='11:30'>11:30</option>
                                        <option value='12:00'>12:00</option>
                                        <option value='12:30'>12:30</option>
                                        <option value='13:00'>13:00</option>
                                        <option value='13:30'>13:30</option>
                                        <option value='14:00'>14:00</option>
                                        <option value='14:30'>14:30</option>
                                        <option value='15:00'>15:00</option>
                                        <option value='15:30'>15:30</option>
                                        <option value='16:00'>16:00</option>
                                        <option value='16:30'>16:30</option>
                                    </select>
                                </div>
                            </div-->



                        </div>

                        <div class="row-btn">
                            <div class="boutons block-btn btn-suivi-ulterieur-recharger" style="margin-top: 25px; display: none; color: white;">
                                <a class="btn btn-warning icon-left btn-icon" onclick="rechargerValeurSuiviUlterieur()">
                                    <i class="fas fa-redo"></i> Retour
                                </a>
                            </div>
                            <div class="boutons block-btn btn-suivi-ulterieur  boutonsValiderDesactiverDansHistorique" style="margin-top: 25px;">
                                <button class="btn btn-danger btn-icon" onclick="validerSuiviUlterieur()" >Valider</button>
                            </div>
                        </div>

                    </div>

                    <div class="tab-pane fade" id="transfert" role="tabpanel" aria-labelledby="transfert-tab">

                        <div class="form-row input-transfert">
                            <div class="form-group col-md-6 empty-input">
                                <label>Motif du transfert</label>
                                <textarea id="motif_transfert" class="form-control" required> </textarea>
                            </div>

                            <div class="form-group col-md-3 empty-input">
                                <label>Structure d'accueil</label>
                                <select id="structure_transfert" class="form-control" required onchange="getListeServicesStructureTransfert(value)"> </select>
                            </div>

                            <div class="form-group col-md-3 empty-input">
                                <label>Service d'accueil</label>
                                <select id="service_transfert" class="form-control" disabled required> </select>
                            </div>


                        </div>

                        <div class="row-btn" style="height: 50px;">
                            <div class="boutons block-btn btn-transfert-recharger" style="margin-top: 10px; display: none; color: white;">
                                <a class="btn btn-warning icon-left btn-icon" onclick="rechargerValeurTransfert()">
                                    <i class="fas fa-redo"></i> Retour
                                </a>
                            </div>
                            <div class="boutons block-btn btn-transfert  boutonsValiderDesactiverDansHistorique" style="margin-top: 10px;">
                                <button class="btn btn-danger btn-icon" onclick="validerTransfert()" >Valider</button>
                            </div>

                            <div class="float-lg-right mb-lg-0 mb-3 bouton-imprimer-transfert-route" style="margin-top: 10px;">
                                <!-- EMPLACEMENT DU BOUTON D'IMPRESSION-->
                            </div>
                        </div>


                    </div>

                    <div class="tab-pane fade" id="hospitalisation" role="tabpanel" aria-labelledby="hospitalisation-tab">

                        <div class="form-row input-hospitalisation">
                            <div class="form-group col-md-6 empty-input">
                                <label>Motif de l'hospitalisation</label>
                                <textarea id="motif_hospitalisation" class="form-control" required> </textarea>
                            </div>

                            <div class="form-group col-md-6 empty-input">
                                <label>Histoire de la maladie</label>
                                <textarea id="histoire_maladie_hospitalisation" class="form-control" required> </textarea>
                            </div>


                        </div>


                        <div class="form-row input-hospitalisation">


                            <div class="form-group col-md-6 empty-input">
                                <label>Examen du malade</label>
                                <textarea id="examen_malade_hospitalisation" class="form-control" required> </textarea>
                            </div>

                            <div class="form-group col-md-4">
                                <label>Date de sortie prévue</label>
                                <div class="input-group empty-input">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text">
                                            <i class="fas fa-calendar-plus"></i>
                                        </div>
                                    </div>
                                    <input type="text" id="date_hospitalisation" name="date_hospitalisation" class="form-control" autocomplete=off equired>
                                </div>
                            </div>

                        </div>



                        <div class="row-btn">
                            <div class="boutons block-btn btn-hospitalisation-recharger" style="margin-top: 25px; display: none; color: white;">
                                <a class="btn btn-warning icon-left btn-icon" onclick="rechargerValeurHospitalisation()">
                                    <i class="fas fa-redo"></i> Retour
                                </a>
                            </div>
                            <div class="boutons block-btn btn-hospitalisation  boutonsValiderDesactiverDansHistorique" style="margin-top: 25px;">
                                <button class="btn btn-danger btn-icon" onclick="validerHospitalisation()" >Valider</button>
                            </div>
                        </div>

                    </div>

                </div>
              </div>


            </div>
          </div>




        </div>

        <div class="form-group text-center view-infos-dossier-patient-zone" style="margin-top: 25px;">
          <button onclick="closeView(event)" class="btn btn-lg btn-round btn-success btn-fermer-dossier-patient" style="display: none;">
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
<script type="text/javascript" src="{{ asset('asset/js/consultations/ajouterMedicaments.js') }}"></script>
<script type="text/javascript" src="{{ asset('asset/js/consultations/ajouterAnalysesBiologiques.js') }}"></script>
<script type="text/javascript" src="{{ asset('asset/js/consultations/ajouterExamenImagerie.js') }}"></script>
<script type="text/javascript" src="{{ asset('asset/js/consultations/ajouterEndoscopie.js') }}"></script>

<script type="text/javascript" src="{{ asset('asset/js/consultations/index.js') }}"></script>

<script type="text/javascript" src="{{ asset('bootstrap-otika/bundles/sweetalert/sweetalert.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('bootstrap-otika/bundles/izitoast/js/iziToast.min.js') }}"></script>








<script>
    setTimeout(function(){
       $(".sidebar-menu .dropdown-menu .menu-li-a").removeClass("active");
       $(".sidebar-menu .dropdown-menu .menu-li-b").addClass("active");
    });
</script>



<!--************** CHARGEMENT DES DONNEES --- TRAITEMENT MEDICAMENTEUX *****************-->
<!--************** CHARGEMENT DES DONNEES --- TRAITEMENT MEDICAMENTEUX *****************-->
<!--************** CHARGEMENT DES DONNEES --- TRAITEMENT MEDICAMENTEUX *****************-->

<script>

    //APPLICATION DU SCRIPT DE CALENDRIER
    setTimeout(function(){
        getCalendarRdvConsultation();
        getCalendarTransfert();
        getCalendarHospitalisation();
    });

    //ANALYSE BIOLOGIQUE
    //initListeExamenComplementaire();
    
    var arrayTypeAnalysesBiologiques = [''];
    arrayTypeAnalysesBiologiques[1] = 'HEMATOLOGIE';
    arrayTypeAnalysesBiologiques[2] = 'BIOCHIMIE';
    arrayTypeAnalysesBiologiques[3] = 'PARASITOLOGIE';
    arrayTypeAnalysesBiologiques[4] = 'BACTERIOLOGIE';
    arrayTypeAnalysesBiologiques[5] = 'IMMUNO-ENZYMOLOGIE';
    //setTimeout(function(){ partDefautAnalysesBiologiques(arrayTypeAnalysesBiologiques, 5); },1000);

    //EXAMEN IMAGERIE
    //initListeExamenImagerieComplementaire();
    var arrayTypeImagerie = [''];
    arrayTypeImagerie[1] = 'IMAGERIE';
    //setTimeout(function(){ partDefautExamenImagerie(arrayTypeImagerie, 1); },1000);

    //ENDOSCOPIE
    //initListeExamenEndoscopieComplementaire();
    var arrayTypeEndoscopie = [''];
    arrayTypeEndoscopie[1] = 'ENDOSCOPIE';
    //setTimeout(function(){ partDefautEndoscopie(arrayTypeEndoscopie, 1); },1000);

    //TRAITEMENT MEDICAMENTEUX
    //initListesParametresTraitementMedicamenteux();
    var arrayMedicament = [''];
    var arrayForme = ['Orale', 'Injectable', 'Dermique', 'Inhalée', 'Rectale', 'Vaginale', 'Collyre', 'Solution nasale', 'Solution auriculaire'];
    var arrayTypeQuantiteMedicament = ['tablettes', 'comprimés', 'boites', 'piqûres'];
    setTimeout(function(){ partDefautMedicament(arrayMedicament, arrayForme, arrayTypeQuantiteMedicament, 1); },2000);

    //RENDEZ-VOUS
    //getListeDelaisRendezVous();

    //STRUCTURES SANITAIRES
    //getListeStructuresSanitaires();


    // setTimeout(function(){
    //     // tooltip
    //     $("[data-toggle='tooltip']").tooltip();

    //     // popover
    //     $('[data-toggle="popover"]').popover({
    //         container: "body"
    //     });
    // },1000);

</script>




@endsection

