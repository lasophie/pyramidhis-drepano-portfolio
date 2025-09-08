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
                                                <tr><td colspan="5" class="text-center">Aucun parent à  afficher</td></tr>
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
                <div class="card-body row collapse show" id="motif-collapse"> <!-- mettre 'show' dans la class pour ouvrir par dÃ©faut-->

                    <form id="form-infos-admission">
                        @csrf


                        <input type="hidden" id="patient_id" name="patient_id">
                        <input type="hidden" id="admission_id" name="admission_id">
                        <input type="hidden" id="consultation_id" name="consultation_id">

                        <div class="card-body">

                            <div class="row">


                            <div class="row col-md-4" style="z-index: 0; margin-left: 15px; margin-right: -10px; background: yello;">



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

                            <div class="row col-md-8">


                                <!-- PremiÃ¨re ligne -->
                                <div class="form-group col-md-4">
                                    <label>Température (À°C)</label>

                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <div class="input-group-text">
                                                <i class="wi wi-thermometer"></i>
                                            </div>
                                        </div>

                                        <input class="form-control number-size " id="temperature" name="temperature" type="number"  min=34 max=45 step=any>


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

                                <!-- DeuxiÃ¨me ligne -->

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

                                <!-- TroisiÃ¨me ligne -->

                                <div class="form-group col-md-5">
                                    <label>PA max/min (mmHg)</label>

                                    <div class="selectgroup w-100">
                                        <div class="input-group-prepend">
                                            <div class="input-group-text">
                                                <i class="fas fa-tachometer-alt"></i>
                                            </div>
                                        </div>

                                        <input class="form-control number-size" id="pression_arterielle_max" name="pression_arterielle_max" type="number" style="width: 80%;" min=1 max=200 >
                                        
                                        <input class="form-control number-size" id="pression_arterielle_min" name="pression_arterielle_min" type="number" style="width: 80%;" min=1 max=200 >

                                    </div>
                                </div>

                                <div class="form-group col-md-7">
                                    <label>Bandelette - Albumine | Sucre | Corps Cét.  </label>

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

                    <input type="hidden" id="id-to-edit">

                    <div class="form-group text-center">
                        <button type="submit" id="submit-form-motif-consultation" style="display: none;"></button>
                        <div class="boutons btn-motif-consultation validate-boutons boutonsValiderDesactiverDansHistorique">
                        <button type="submit" onclick="updateMotifConsultations(event)" class="btn btn-primary">Enregistrer</button>
                        </div>
                    </div>
                    </form>

                </div>

            </div>
          </div>





 <!--CONSULTATION INITIALE -->
                                        <!--CIRCONSTANCE DIAGNOSTIC -->
                                        <!--CIRCONSTANCE DIAGNOSTIC -->
                                        <!--CIRCONSTANCE DIAGNOSTIC -->

          


          <div class="col-12 col-md-6 col-lg-12 view-infos-dossier-patient-zone">
            <div class="card card-primary mb-2">
                <div class="card-header circonstance-diagnostic-head">

                    <div class="title-header" onclick="titleHeadCirconstanceDiagnostic();">
                        <h4><span> Circonstance diagnostic </span></h4>
                    </div>

                    <div class="icon-pm-container container card-header-action">
                        <a data-collapse="#circonstance-diagnostic-collapse" class="btn btn-icon btn-primary circonstance-diagnostic-class" onclick="btnIconCirconstanceDiagnostic();">
                            <i class="fas fa-plus pull-right"></i>
                        </a>
                    </div>

                </div>

              <div class="card-body collapse" id="circonstance-diagnostic-collapse" >
               


        <form id="form-circonstance-diagnostic">
            @csrf

            <input type="hidden" name="patient_id" id="patient_id">
            <input type="hidden" name="admission_id" id="admission_id">
            <input type="hidden" name="consultation_id" id="consultation_id">
        
            <div class="form-row">
                <div class="form-group col-md-3 empty-input">
                  <label>Choisir la circonstance du diagnostic</label>
                  <div class="selectgroup w-100">
                    <select class="form-control select2" id="circonstance_diagnostic_id" name="circonstance_diagnostic_id">
                    </select>
                </div>
                </div>

                <div class="form-group col-md-3"  id="autre_circonstance_group">
                    <label>Autre circonstance diagnostic</label>
                    <input type="text" name="autre_circonstance_diagnostic" id="autre_circonstance_diagnostic" class="form-control" >
                </div>

            </div>

            <div class="form-group text-center">
                <button type="button" class="btn btn-primary" onclick="saveCirconstanceDiagnostic(event)">Enregistrer</button>
            </div>

         </form>

              </div>
            </div>
          </div>


          <!-- ANTECEDENTS PERSONNELS -->
          <!-- ANTECEDENTS PERSONNELS -->
          <!-- ANTECEDENTS PERSONNELS -->
          <div class="col-12 col-md-6 col-lg-12 view-infos-dossier-patient-zone">
            <div class="card card-primary mb-2">
                <div class="card-header antecedent-perso-head">
                    <div class="title-header" onclick="titleHeadAntecedentPersonnel();">
                        <h4><span> Ant&eacute;c&eacute;dents personnels</span></h4>
                    </div>

                    <div class="icon-pm-container container card-header-action">
                        <a data-collapse="#antecedent-perso-collapse" class="btn btn-icon btn-primary antecedent-perso-class" onclick="btnIconAntecedentPersonnel();">
                            <i class="fas fa-plus pull-right"></i>
                        </a>
                    </div>
                </div>
                <div class="card-body collapse" id="antecedent-perso-collapse" >

                <ul class="nav nav-pills" id="myTab2" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" id="antecedents-personnels-tab" data-toggle="tab" href="#antecedents-personnels" role="tab"
                        aria-controls="antecedents-personnels" aria-selected="true">Ant&eacute;c&eacute;dents m&eacute;dicaux</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="antecedents-chirurgicaux-tab" data-toggle="tab" href="#antecedents-chirurgicaux" role="tab"
                        aria-controls="antecedents-chirurgicaux" aria-selected="false">Ant&eacute;c&eacute;dents chirurgicaux</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" id="antecedents-gyneco-tab" data-toggle="tab" href="#antecedents-gyneco" role="tab"
                        aria-controls="antecedents-gyneco" aria-selected="false">Ant&eacute;c&eacute;dents gyn&eacute;co-obst&eacute;trique</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" id="antecedents-cvo-tab" data-toggle="tab" href="#antecedents-cvo" role="tab"
                        aria-controls="antecedents-cvo" aria-selected="false">Ant&eacute;c&eacute;dents CVO</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" id="antecedents-transfusion-tab" data-toggle="tab" href="#antecedents-transfusion" role="tab"
                        aria-controls="antecedents-transfusion" aria-selected="false">Ant&eacute;c&eacute;dents transfusions</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" id="antecedents-traitements-tab" data-toggle="tab" href="#antecedents-traitements" role="tab"
                        aria-controls="antecedents-traitements" aria-selected="false">Ant&eacute;c&eacute;dents traitements</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" id="antecedents-vaccins-tab" data-toggle="tab" href="#antecedents-vaccins" role="tab"
                        aria-controls="antecedents-vaccins" aria-selected="false">Ant&eacute;c&eacute;dents vaccins</a>
                    </li>
                    
                    <li class="nav-item">
                        <a class="nav-link" id="antecedents-allergies-tab" data-toggle="tab" href="#antecedents-allergies" role="tab"
                        aria-controls="antecedents-allergies" aria-selected="false">Ant&eacute;c&eacute;dents allergiques</a>
                    </li>

                    <li class="nav-item">
                    <a class="nav-link" id="antecedents-hospitalisation-tab" data-toggle="tab" href="#antecedents-hospitalisation" role="tab"
                    aria-controls="antecedents-hospitalisation" aria-selected="false">Ant&eacute;c&eacute;dents hospitalisation</a>
                  </li>
                
                </ul>
                                     
                <div class="tab-content tab-bordered" id="myTab3Content">

                                    <!-- ANTECEDENT MEDICAL PERSONNEL  -->
                    <div class="tab-pane fade show active" id="antecedents-personnels" role="tabpanel" aria-labelledby="antecedents-personnels-tab">

                        <div class="card-body show" id="antecedents-medicaux-personnels-collapse">
                            <form id="form-antecedents-medicaux-personnels">
                                @csrf
                                <input type="hidden" name="patient_id" id="patient_id">
        
                   
        
                                
                                <div id="zone-formulaire-antecedents_medicaux_personnels" class="mt-3 ">
                                    <div id="zone-antecedents_medicaux_personnels"></div>
                                    <button type="button" class="btn btn-sm btn-secondary" onclick="ajouterAntecedentMedicalPersonnel()">Ajouter un antécédent</button>
                                </div>
        
                                <div class="form-group text-center mt-3">
                                    <button type="submit" class="btn btn-primary">Enregistrer</button>
                                </div>
                            </form>
                        </div>

                    </div>

                                        <!-- ANTECEDENT CHIRURGICAL  -->  

                    <div class="tab-pane fade" id="antecedents-chirurgicaux" role="tabpanel" aria-labelledby="antecedents-chirurgicaux-tab">

                        <form id="form-antecedents-chirurgicaux-personnels">
                            @csrf
                            <input type="hidden" name="patient_id" id="patient_id">
    
                            
                            <div id="zone-formulaire-antecedents_chirurgicaux_personnels" class="mt-3 ">
                                <div id="zone-antecedents_chirurgicaux_personnels"></div>
                                <button type="button" class="btn btn-sm btn-secondary" onclick="ajouterAntecedentChirurgiePersonnel()">Ajouter un ant&eacute;c&eacute;dent</button>
                            </div>
    
                            <div class="form-group text-center mt-3">
                                <button type="submit" class="btn btn-primary">Enregistrer</button>
                            </div>
                        </form>

                    </div>

                                        <!-- ANTECEDENT GYNECO OBSTRIQUE  -->

                <div class="tab-pane fade" id="antecedents-gyneco" role="tabpanel" aria-labelledby="antecedents-gyneco-tab">

                    <form id="form-antecedents-gyneco-obstricals">
                        @csrf
                        <input type="hidden" name="patient_id" id="gyneco_patient_id">
                        
                        <div class="form-row">
                        <div class="form-group col-md-2">
                            <label>Nombre de grossesses </label>
                            <input type="number" name="nb_grossesse" id="nb_grossesse" class="form-control" min="0">
                        </div>

                        <div class="form-group col-md-2">
                            <label>Parit&eacute;</label>
                            <input type="number" name="parite" id="parite" class="form-control" min="0">
                        </div>

                        <div class="form-group col-md-2">
                            <label>Enfants vivants</label>
                            <input type="number" name="nb_enfants_vivants" id="nb_enfants_vivants" class="form-control" min="0">
                        </div>

                        <div class="form-group col-md-2">
                            <label>Enfants d&eacute;c&eacute;d&eacute;s</label>
                            <input type="number" name="nb_enfants_decedes" id="nb_enfants_decedes" class="form-control" min="0">
                        </div>

                        <div class="form-group col-md-3">
                            <label>Nombre de fausses couches</label>
                            <input type="number" name="nb_fausses_couches" id="nb_fausses_couches" class="form-control" min="0">
                        </div>
                </div>


                <div class="form-row">

                        <div class="form-group col-md-2">
                            <label>Nombre d'avortements</label>
                            <input type="number" name="nb_avortements" id="nb_avortements" class="form-control" min="0">
                        </div>

                        <div class="form-group col-md-2">
                            <label>Age &agrave; la m&eacute;narche</label>
                            <input type="number" name="age_menarche" id="age_menarche" class="form-control" min="0">
                        </div>

                </div>
                
                <div class="form-group text-center mt-3">
                    <button type="submit" class="btn btn-primary">Enregistrer</button>
                </div>
            </form>

             </div>
  


                                              <!-- ANTECEDENT CVO  -->

             <div class="tab-pane fade" id="antecedents-cvo" role="tabpanel" aria-labelledby="antecedents-cvo-tab">

                <form id="form-antecedents-cvos">
                    @csrf
                    <input type="hidden" name="patient_id" id="cvo_patient_id">   
                   <div class="form-row">
                        <div class="form-group col-md-3">
                            <label>Nombre CVO </label>
                            <input type="number" name="nb_cvo" id="nb_cvo" class="form-control" min="0">
                        </div>

                        <div class="form-group col-md-3">
                            <label>Date derni&eacute;re CVO</label>
                            <input type="date" name="date_derniere_cvo" id="date_derniere_cvo" class="form-control">
                        </div>

                        <div class="form-group col-md-4 empty-input">
                            <label>Note ant&eacute;c&eacute;dents CVO</label>
                            <textarea name="note_antecedent_cvo" id="note_antecedent_cvo" class="form-control" required> </textarea>
                        </div>
          
                </div>

                <div class="form-group text-center mt-3">
                    <button type="submit" class="btn btn-primary">Enregistrer</button>
                </div>
             </form>
             </div>
             
             
             
             
             
                                    <!-- ANTECEDENT TRANSFUSION  -->

             <div class="tab-pane fade" id="antecedents-transfusion" role="tabpanel" aria-labelledby="antecedents-transfusion-tab">

            <form id="form-antecedents-transfusion">
                    @csrf
                    <input type="hidden" name="patient_id" id="transfusion_patient_id"> 
                  <div class="form-row">
                        <div class="form-group col-md-3">
                            <label>Nombre de transfusions </label>
                            <input type="number" name="nb_transfusion" id="nb_transfusion" class="form-control" min="0">
                        </div>

                        <div class="form-group col-md-3">
                            <label>Date derni&eacute;re transfusion</label>
                            <input type="date" name="date_derniere_transfusion" id="date_derniere_transfusion" class="form-control">
                        </div>


                        <div class="form-group col-md-3">
                            <label>Transfusion globules rouges</label>
                            <select name="transfusion_globules_rouges" id="transfusion_globules_rouges" class="form-control" required>
                                <option value="">-- Sélectionner --</option>
                                <option value="1">Oui</option>
                                <option value="0">Non</option>
                            </select>
                        </div>


                        <div class="form-group col-md-3">
                            <label>Transfusion plasma</label>
                            <select name="transfusion_plasma" id="transfusion_plasma" class="form-control" required>
                                <option value="">-- Sélectionner --</option>
                                <option value="1">Oui</option>
                                <option value="0">Non</option>
                            </select>
                        </div>

                        <div class="form-group col-md-3">
                            <label>Transfusion plaquettes</label>
                            <select name="transfusion_plaquettes" id="transfusion_plaquettes" class="form-control" required>
                                <option value="">-- Sélectionner --</option>
                                <option value="1">Oui</option>
                                <option value="0">Non</option>
                            </select>
                        </div>

                        <div class="form-group col-md-3">
                            <label>Transfusion sang total</label>
                            <select name="transfusion_sang_total" id="transfusion_sang_total" class="form-control" required>
                                <option value="">-- Sélectionner --</option>
                                <option value="1">Oui</option>
                                <option value="0">Non</option>
                            </select>
                        </div>

                        <div class="form-group col-md-3">
                            <label>Transfusion cryoprecipite</label>
                            <select name="transfusion_cryoprecipite" id="transfusion_cryoprecipite" class="form-control" required>
                                <option value="">-- Sélectionner --</option>
                                <option value="1">Oui</option>
                                <option value="0">Non</option>
                            </select>
                        </div>

                        <div class="form-group col-md-4 empty-input">
                            <label>Note ant&eacute;c&eacute;dents transfusion</label>
                            <textarea name="note_antecedent_transfusion" id="note_antecedent_transfusion" class="form-control" required> </textarea>
                        </div>
          
                </div>

                <div class="form-group text-center mt-3">
                    <button type="submit" class="btn btn-primary">Enregistrer</button>
                </div>
            </form>   
             </div>

                                     
             
             
             
             
                                    <!-- ANTECEDENT TRAITEMENTS  -->
                <div class="tab-pane fade" id="antecedents-traitements" role="tabpanel" aria-labelledby="antecedents-traitements-tab">

                    <form id="form-antecedents-traitements-personnels">
                        @csrf
                        <input type="hidden" name="patient_id" id="patient_id">

                        <!-- Section conditionnelle (cachÃ©e par dÃ©faut) -->
                        <div id="zone-formulaire-antecedents_traitements_personnels" class="mt-3 ">
                            <div class="row" id="zone-antecedents_traitements_personnels">
                                <!-- Blocs d'antÃ©cÃ©dents ajoutÃ©s dynamiquement ici -->
                            </div>

                            <div class="mt-2">
                                <button type="button" class="btn btn-sm btn-secondary" onclick="ajouterAntecedentTraitementPersonnel()">
                                    Ajouter un antécédent
                                </button>
                            </div>
                        </div>

                        <div class="form-group text-center mt-4">
                            <button type="submit" class="btn btn-primary">Enregistrer</button>
                        </div>

                    </form>



                </div>

                         <!--  Contenu tab antécédents vaccins -->
                <div class="tab-pane fade" id="antecedents-vaccins" role="tabpanel" aria-labelledby="antecedents-vaccins-tab">
                    <form id="form-antecedents-vaccins-personnels">
                        @csrf
                        <input type="hidden" name="patient_id" id="patient_id">



                        <!-- Bloc mis Ã  jour -->
                        <div id="zone-formulaire-antecedents_vaccins_personnels" class="mt-3 ">
                            <div class="row" id="zone-antecedents_vaccins_personnels"></div>


                            <div class="mt-2">
                                <button type="button" class="btn btn-sm btn-secondary" onclick="ajouterAntecedentVaccinPersonnel()">
                                    Ajouter un vaccin
                                </button>
                            </div>

                        
                        </div>

                        <div class="form-group text-center mt-3">
                            <button type="submit" class="btn btn-primary">Enregistrer</button>
                        </div>
                    </form>

                </div>

                                                   <!-- ALLERGIES  -->

                <div class="tab-pane fade" id="antecedents-allergies" role="tabpanel" aria-labelledby="antecedents-allergies-tab">
                <form id="form-antecedents-allergiques-personnels" method="POST" action="{{ route('allergies.store') }}" >
                    @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    @csrf
                    <input type="hidden" name="patient_id" id="allergie_patient_id">
            

            
                    <!-- Bloc pour ajouter des ant�c�dents allergiques -->
                    <div id="zone-formulaire-antecedents_allergiques_personnels" class="mt-3">
                        <div id="zone-antecedents_allergiques_personnels"></div>
                        <button type="button" class="btn btn-sm btn-secondary" onclick="ajouterAntecedentAllergiePersonnel()">Ajouter un ant&eacute;c&eacute;dent</button>
                    </div>
            
                    <div class="form-group text-center mt-3">
                        <button type="submit" class="btn btn-primary">Enregistrer</button>
                    </div>
                </form>
            </div>



                                                <!-- ANTECEDENT HOSPITALISATION  -->

             <div class="tab-pane fade" id="antecedents-hospitalisation" role="tabpanel" aria-labelledby="antecedents-hospitalisation-tab">

                <form id="form-antecedents-hospitalisation">
                    @csrf
                    <input type="hidden" name="patient_id" id="hospitalisation_patient_id">  
                   <div class="form-row">
                        <div class="form-group col-md-3">
                            <label>Nombre hospitalisation </label>
                            <input type="number" name="nb_hospitalisation" id="nb_hospitalisation" class="form-control" min="0">
                        </div>

                        <div class="form-group col-md-3">
                            <label>Date derni&eacute;re hospitalisation</label>
                            <input type="date" name="date_derniere_hospitalisation" id="date_derniere_hospitalisation" class="form-control">
                        </div>

                        <div class="form-group col-md-4 empty-input">
                            <label>Note ant&eacute;c&eacute;dents hospitalisation</label>
                            <textarea name="note_antecedent_hospitalisation" id="note_antecedent_hospitalisation" class="form-control" required> </textarea>
                        </div>
          
                </div>

                <div class="form-group text-center mt-3">
                    <button type="submit" class="btn btn-primary">Enregistrer</button>
                </div>
            </form>
             </div>



                </div>
              </div>


            </div>
          </div>


          <!-- ANTECEDENTS FAMILIAUX -->
          <!-- ANTECEDENTS FAMILIAUX -->
          <!-- ANTECEDENTS FAMILIAUX -->
          <div class="col-12 col-md-6 col-lg-12 view-infos-dossier-patient-zone">
            <div class="card card-primary mb-2">
                <div class="card-header antecedent-family-head">
                    <div class="title-header" onclick="titleHeadAntecedentFamily();">
                        <h4><span> Ant&eacute;c&eacute;dents familiaux</span></h4>
                    </div>

                    <div class="icon-pm-container container card-header-action">
                        <a data-collapse="#antecedent-family-collapse" class="btn btn-icon btn-primary antecedent-family-class" onclick="btnIconAntecedentFamily();">
                            <i class="fas fa-plus pull-right"></i>
                        </a>
                    </div>
                </div>
                <div class="card-body collapse" id="antecedent-family-collapse" >

                    <form id="form-antecedents-medicaux-familial">
                        @csrf
                        <input type="hidden" name="patient_id" id="patient_id">

                        <!-- Section conditionnelle (cachÃ©e par dÃ©faut) -->
                        <div id="zone-formulaire-antecedents_medicaux_familial" class="mt-3">
                            <div class="row" id="zone-antecedents_medicaux_familial">
                                <!-- Blocs d'antÃ©cÃ©dents ajoutÃ©s dynamiquement ici -->
                            </div>

                            <div class="mt-2">
                                <button type="button" class="btn btn-sm btn-secondary" onclick="ajouterAntecedentMedicalfamilial()">
                                    Ajouter un antécédent
                                </button>
                            </div>
                        </div>

                        <div class="form-group text-center mt-4">
                            <button type="submit" class="btn btn-primary">Enregistrer</button>
                        </div>
                    </form>

              </div>


            </div>
          </div>







          <!--Drépanocytose dans la famille -->
          <!--Drépanocytose dans la famille -->
          <!--Drépanocytose dans la famille-->

          <div id="bloc-drepano-famille" class="col-12 col-md-6 col-lg-12 view-infos-dossier-patient-zone">
            <div class="card card-primary mb-2">
                <div class="card-header drepano-family-head">

                    <div class="title-header" onclick="titleHeadDrepanoFamily();">
                        <h4><span> Dr&eacute;panocytose dans la famille</span></h4>
                    </div>

                    <div class="icon-pm-container container card-header-action">
                        <a data-collapse="#drepano-family-collapse" class="btn btn-icon btn-primary drepano-family-class" onclick="btnIconDrepanoFamily();">
                            <i class="fas fa-plus pull-right"></i>
                        </a>
                    </div>

                </div>

              <div class="card-body collapse" id="drepano-family-collapse" >

                <input type="hidden" id="drepano_patient_id" value="{{ $patient->id ?? '' }}">

                <div class="mb-3 d-flex justify-content-between align-items-center">
                    <button type="button" class="btn btn-sm btn-primary" onclick="ouvrirModalParentDrepano()">
                        <i class="fas fa-plus mr-1"></i>
                        Ajouter un parent drépanocytaire
                    </button>
                </div>

                <div id="liste-parents-drepano">

                    {{-- Tableau des parents --}}
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover">
                            <thead class="thead-light">
                                <tr>
                                    <th>
                                        <i class="fas fa-users mr-1"></i>
                                        Lien familial
                                    </th>
                                    <th>
                                        <i class="fas fa-user mr-1"></i>
                                        Prénom
                                    </th>
                                    <th>
                                        <i class="fas fa-user-tag mr-1"></i>
                                        Nom
                                    </th>
                                    <th>
                                        <i class="fas fa-birthday-cake mr-1"></i>
                                        Âge (années)
                                    </th>
                                    <th>
                                        <i class="fas fa-dna mr-1"></i>
                                        Type SDM
                                    </th>
                                    <th width="150">
                                        <i class="fas fa-cogs mr-1"></i>
                                        Options
                                    </th>
                                </tr>
                            </thead>
                            <tbody id="tableau-parents">
                            </tbody>
                        </table>
                    </div>

                    <div id="no-parents-message" class="text-center py-5 d-none ">
                        <i class="fas fa-inbox fa-3x mb-3 text-muted"></i>
                        <p class="text-muted">Aucun parent drépanocytaire enregistré</p>
                        <button type="button" class="btn btn-outline-primary btn-sm" onclick="ouvrirModalParentDrepano()">
                            <i class="fas fa-plus mr-1"></i>
                            Ajouter le premier parent
                        </button>
                    </div>
                </div>

            

              </div>
            </div>
          </div>



          

      
                                        <!--ETAT GENERAL -->
                                        <!--ETAT GENERAL -->
                                        <!--ETAT GENERAL-->

          <div class="col-12 col-md-6 col-lg-12 view-infos-dossier-patient-zone">
            <div class="card card-primary mb-2">
                <div class="card-header etat-general-head">

                    <div class="title-header" onclick="titleHeadEtatGeneral();">
                        <h4><span> Etat g&eacute;n&eacute;ral</span></h4>
                    </div>

                    <div class="icon-pm-container container card-header-action">
                        <a data-collapse="#etat-general-collapse" class="btn btn-icon btn-primary etat-general-class" onclick="btnIconEtatGeneral();">
                            <i class="fas fa-plus pull-right"></i>
                        </a>
                    </div>

                </div>

              <div class="card-body collapse" id="etat-general-collapse" >

                <form id="form-etat-general">
                    @csrf
        
                    <input type="hidden" id="consultation_id" name="consultation_id">
                 
                    <div class="form-row">

                    <div class="form-group col-md-2">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" id="paleur" name="paleur" value="oui">
                            <label class="form-check-label" for="paleur">Pâleur</label>
                        </div>
                    </div>
                
                    <div class="form-group col-md-2">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" id="icteur" name="icteur" value="oui">
                            <label class="form-check-label" for="icteur">Icteur</label>
                        </div>
                    </div>
                
                    <div class="form-group col-md-2">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" id="cvo" name="cvo" value="oui">
                            <label class="form-check-label" for="cvo">CVO</label>
                        </div>
                    </div>
                
                    <div class="form-group col-md-2">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" id="fievre" name="fievre" value="oui">
                            <label class="form-check-label" for="fievre">Fièvre</label>
                        </div>
                    </div>
                
                    <div class="form-group col-md-2">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" id="splenomegalie" name="splenomegalie" value="oui">
                            <label class="form-check-label" for="splenomegalie">Splénomégalie</label>
                        </div>
                    </div>
                
                    <div class="form-group col-md-2">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" id="hepatomegalie" name="hepatomegalie" value="oui">
                            <label class="form-check-label" for="hepatomegalie">Hépatomégalie</label>
                        </div>
                    </div>
                
                </div>
                

                <div class="form-group text-center mt-4">
                    <button type="submit" class="btn btn-primary">Enregistrer</button>
                </div>
            </form>

              </div>
            </div>
          </div>

                                <!--EXAMEN PHYSIQUE -->
                                <!--EXAMEN PHYSIQUE -->
                                <!--EXAMEN PHYSIQUE-->

          <div class="col-12 col-md-6 col-lg-12 view-infos-dossier-patient-zone">
            <div class="card card-primary mb-2">
                <div class="card-header examen-physique-head">

                    <div class="title-header" onclick="titleHeadExamenPhysique();">
                        <h4><span> Examen physique</span></h4>
                    </div>

                    <div class="icon-pm-container container card-header-action">
                        <a data-collapse="#examen-physique-collapse" class="btn btn-icon btn-primary examen-physique-class" onclick="btnIconExamenPhysique();">
                            <i class="fas fa-plus pull-right"></i>
                        </a>
                    </div>

                </div>

              <div class="card-body collapse" id="examen-physique-collapse" >

                <form id="form-examen-physique">
                    @csrf
        
                    <input type="hidden" id="consultation_id" name="consultation_id">

                <div class="form-group col-md-12 empty-input">
                  <label>Saisir les informations sur l'examen physique</label>
                  <textarea class="form-control" name="libelle" id="libelle"> </textarea>
                </div>

                <div class="form-group text-center mt-4">
                    <button type="submit" class="btn btn-primary">Enregistrer</button>
                </div>
               
               </form>

              </div>
            </div>
          </div>
                                                    <!--COMPLICATIONS -->
                                                    <!--COMPLICATIONS -->
                                                    <!--COMPLICATIONS-->

          <div class="col-12 col-md-6 col-lg-12 view-infos-dossier-patient-zone">
            <div class="card card-primary mb-2">
                <div class="card-header complication-head">

                    <div class="title-header" onclick="titleHeadComplication();">
                        <h4><span> Complications</span></h4>
                    </div>

                    <div class="icon-pm-container container card-header-action">
                        <a data-collapse="#complication-collapse" class="btn btn-icon btn-primary complication-class" onclick="btnIconComplication();">
                            <i class="fas fa-plus pull-right"></i>
                        </a>
                    </div>

                </div>

              <div class="card-body collapse" id="complication-collapse" >

                <form id="form-antecedents-complications-personnels">
                    @csrf
                    <input type="hidden" id="consultation_id" name="consultation_id">

                    
                    <div id="zone-formulaire-antecedents_complications_personnels" class="mt-3 ">
                        <div id="zone-antecedents_complications_personnels"></div>
                        <button type="button" class="btn btn-sm btn-secondary" onclick="ajouterAntecedentComplicationPersonnel()">Ajouter une complication</button>
                    </div>

                    <div class="form-group text-center mt-3">
                        <button type="submit" class="btn btn-primary">Enregistrer</button>
                    </div>
                </form>

              </div>
            </div>
          </div>

                        <!-- Rubrique principale : Examens paracliniques -->
                        <!-- Rubrique principale : Examens paracliniques -->
                        <!-- Rubrique principale : Examens paracliniques -->

        

          <div class="col-12 col-md-6 col-lg-12 view-infos-dossier-patient-zone">
            <div class="card card-primary mb-2">
                <div class="card-header examen-para-clinique-head">

                    <div class="title-header" onclick="titleHeadExamenParaclinique();">
                        <h4><span> Examens paracliniques</span></h4>
                    </div>

                    <div class="icon-pm-container container card-header-action">
                        <a data-collapse="#examen-para-clinique-collapse" class="btn btn-icon btn-primary examen-para-clinique-class" onclick="btnIconExamenParaclinique();">
                            <i class="fas fa-plus pull-right"></i>
                        </a>
                    </div>

                </div>

              <div class="card-body collapse" id="examen-para-clinique-collapse" >

                        <!-- Sous Rubrique : Examens biologiques -->
                        <!-- Sous Rubrique : Examens biologiques -->
                        <!-- Sous Rubrique : Examens biologiques -->
          

          <div class="col-12 col-md-6 col-lg-12 view-infos-dossier-patient-zone">
            <div class="card card-primary mb-2">
                <div class="card-header examen-biologie-head">

                    <div class="title-header" onclick="titleHeadExamenBiologique();">
                        <h4><span> Biologie</span></h4>
                    </div>

                    <div class="icon-pm-container container card-header-action">
                        <a data-collapse="#examen-biologie-collapse" class="btn btn-icon btn-primary examen-biologie-class" onclick="btnIconExamenBiologique();">
                            <i class="fas fa-plus pull-right"></i>
                        </a>
                    </div>

                </div>

              <div class="card-body collapse" id="examen-biologie-collapse" >

                      <!-- Contenu : Examens biologiques -->
                <ul class="nav nav-pills" id="myTab2" role="tablist">
                    <li class="nav-item">
                      <a class="nav-link active" id="analyse-hemogramme-tab" data-toggle="tab" href="#analyse-hemogramme" role="tab"
                        aria-controls="analyse-hemogramme" aria-selected="true">H&eacute;mogramme</a>
                    </li>
                    <li class="nav-item">
                      <a class="nav-link" id="examen-electrophorese-tab" data-toggle="tab" href="#examen-electrophorese" role="tab"
                        aria-controls="examen-electrophorese" aria-selected="false">Electrophor&egrave;se</a>
                    </li>
                    <li class="nav-item">
                      <a class="nav-link" id="gsrh-tab" data-toggle="tab" href="#gsrh" role="tab"
                        aria-controls="gsrh" aria-selected="false">GsRh </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="transaminase-tab" data-toggle="tab" href="#transaminase" role="tab"
                          aria-controls="transaminase" aria-selected="false">Transaminase</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="microalbuminurie-tab" data-toggle="tab" href="#microalbuminurie" role="tab"
                          aria-controls="microalbuminurie" aria-selected="false">Microalbuminurie</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="ferritinemie-tab" data-toggle="tab" href="#ferritinemie" role="tab"
                          aria-controls="ferritinemie" aria-selected="false">Ferritinemie</a>
                    </li>
                  </ul>
                  <div class="tab-content tab-bordered" id="myTab3Content">
  
                      <div class="tab-pane fade show active" id="analyse-hemogramme" role="tabpanel" aria-labelledby="analyse-hemogramme-tab">
  
                          <!-- Contenu Hémogramme -->
                          <!-- Contenu Hémogramme  -->
  
                          <form id="form-hemogramme">
                            @csrf
                            <input type="hidden" id="consultation_id" name="consultation_id">
                            <div class="row">
                                <div class="form-group col-md-3"><label>Date</label><input type="date" name="date_hemogramme" id="date_hemogramme" class="form-control"></div>
                                <div class="form-group col-md-2"><label>Hb(g/dl)</label><input type="number" step="0.01" name="hb" id="hb" class="form-control"></div>
                                <div class="form-group col-md-2"><label>CCMH(%)</label><input type="number" step="0.01" name="ccmh" id="ccmh" class="form-control"></div>
                                <div class="form-group col-md-2"><label>TCMH(pg)</label><input type="number" step="0.01" name="tcmh" id="tcmh" class="form-control"></div>
                                <div class="form-group col-md-2"><label>GR(10^6/mm3)</label><input type="number" step="0.01" name="gr" id="gr" class="form-control"></div>
                                <div class="form-group col-md-2"><label>GB(10^3/mm3)</label><input type="number" step="0.01" name="gb" id="gb" class="form-control"></div>
                                <div class="form-group col-md-2"><label>PNN en VA</label><input type="number" step="0.01" name="pnnva" id="pnnva" class="form-control"></div>
                                <div class="form-group col-md-2"><label>PNN(%)</label><input type="number" step="0.01" name="pnn" id="pnn" class="form-control"></div>
                                <div class="form-group col-md-2"><label>VGM(fl)</label><input type="number" step="0.01" name="vgm" id="vgm" class="form-control"></div>
                                <div class="form-group col-md-3"><label>Taux de réticylocytes</label><input type="number" step="0.01" name="taux_reticylocytes" id="taux_reticylocytes" class="form-control"></div>
                                <div class="form-group col-md-2"><label>PL(10°/L)</label><input type="number" step="0.01" name="pl" id="pl" class="form-control"></div>
                            </div>
                            <div class="form-group text-center mt-3">
                                <button type="submit" class="btn btn-primary">Enregistrer</button>
                            </div>
                        </form>
  

  
                      </div>
  
  
                    <div class="tab-pane fade" id="examen-electrophorese" role="tabpanel" aria-labelledby="examen-electrophorese-tab">
  
                         <!-- Contenu  Electrophorèse de l’hémoglobine  -->
                         <!-- Contenu  Electrophorèse de l’hémoglobine  -->
  
                         <form id="form-electrophorese">
                            @csrf
                            <input type="hidden" id="consultation_id" name="consultation_id">
                            <div class="row">
                                <div class="form-group col-md-3"><label>Date</label><input type="date" name="date_electrophorese" id="date_electrophorese" class="form-control"></div>
                                <div class="form-group col-md-2"><label>HbS</label><input type="number" step="0.01" name="hbs" id="hbs" class="form-control"></div>
                                <div class="form-group col-md-2"><label>HbC</label><input type="number" step="0.01" name="hbc" id="hbc" class="form-control"></div>
                                <div class="form-group col-md-2"><label>HbA1</label><input type="number" step="0.01" name="hba1" id="hba1" class="form-control"></div>
                                <div class="form-group col-md-2"><label>HbA2</label><input type="number" step="0.01" name="hba2" id="hba2" class="form-control"></div>
                                <div class="form-group col-md-2"><label>HbF</label><input type="number" step="0.01" name="hbf" id="hbf" class="form-control"></div>
                                <div class="form-group col-md-6"><label>Conclusion</label><textarea name="conclusion_electrophorese" id="conclusion_electrophorese" class="form-control"></textarea></div>
                            </div>
                            <div class="form-group text-center mt-3">
                                <button type="submit" class="btn btn-primary">Enregistrer</button>
                            </div>
                        </form>
  

  
                    </div>
                    <div class="tab-pane fade" id="gsrh" role="tabpanel" aria-labelledby="gsrh-tab">
  
  
                      <!-- Contenu GsRh phénotype érythrocytaire -->
                      <!-- Contenu GsRh phénotype érythrocytaire -->
  
                      <form id="form-gsrh">
                        @csrf
                        <input type="hidden" name="patient_id" id="gsrh_patient_id">
                        <input type="hidden" id="consultation_id" name="consultation_id">
                        <div class="row">
                        <div class="form-group col-md-3"><label>Date</label><input type="date" name="date_gsrh" id="date_gsrh" class="form-control"></div>

                        <div class="form-group col-md-3">
                            <label for="groupe_sanguin_id">Groupe sanguin</label>
                            <select id="groupe_sanguin_id" name="groupe_sanguin_id" class="form-control">
                                <option value="">-- Sélectionner --</option>
                                @foreach($groupesSanguins as $groupe)
                                    <option value="{{ $groupe->id }}">
                                        {{ $groupe->designation }} {{-- ou $groupe->groupe . $groupe->rhesus --}}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                       </div>
                        <div class="form-group text-center mt-3">
                            <button type="submit" class="btn btn-primary">Enregistrer</button>
                        </div>
                    </form>
  

  
                    </div>



                    <div class="tab-pane fade" id="transaminase" role="tabpanel" aria-labelledby="transaminase-tab">
  
                        <!-- Contenu  Transaminase  -->
                        <!-- Contenu  Transaminase  -->
 
                        <form id="form-transaminase">
                           @csrf
                           <input type="hidden" id="consultation_id" name="consultation_id">
                           <div class="row">
                               <div class="form-group col-md-3"><label>Date</label><input type="date" name="date_transaminase" id="date_transaminase" class="form-control"></div>
                               <div class="form-group col-md-2"><label>Asat</label><input type="number" step="0.01" name="asat" id="asat" class="form-control"></div>
                               <div class="form-group col-md-2"><label>Alat</label><input type="number" step="0.01" name="alat" id="alat" class="form-control"></div>
                               
                           </div>
                           <div class="form-group text-center mt-3">
                               <button type="submit" class="btn btn-primary">Enregistrer</button>
                           </div>
                       </form>
 
                   </div>

                   <div class="tab-pane fade" id="microalbuminurie" role="tabpanel" aria-labelledby="microalbuminurie-tab">
  
                    <!-- Contenu  Microalbuminuries  -->
                    <!-- Contenu  Microalbuminuries  -->

                    <form id="form-microalbuminurie">
                       @csrf
                       <input type="hidden" id="consultation_id" name="consultation_id">
                       <div class="row">
                           <div class="form-group col-md-3"><label>Date</label><input type="date" name="date_microalbuminurie" id="date_microalbuminurie" class="form-control"></div>
                           <div class="form-group col-md-2"><label>Urée</label><input type="number" step="0.01" name="uree" id="uree" class="form-control"></div>
                           <div class="form-group col-md-2"><label>Créatine</label><input type="number" step="0.01" name="creatine" id="creatine" class="form-control"></div>
                           
                       </div>
                       <div class="form-group text-center mt-3">
                           <button type="submit" class="btn btn-primary">Enregistrer</button>
                       </div>
                   </form>

               </div>


               <div class="tab-pane fade" id="ferritinemie" role="tabpanel" aria-labelledby="ferritinemie-tab">
  
                <!-- Contenu  Ferritinemies  -->
                <!-- Contenu  Ferritinemies  -->

                <form id="form-ferritinemie">
                   @csrf
                   <input type="hidden" id="consultation_id" name="consultation_id">
                   <div class="row">
                       <div class="form-group col-md-3"><label>Date</label><input type="date" name="date_ferritinemie" id="date_ferritinemie" class="form-control"></div>
                       <div class="form-group col-md-2"><label>Ferritine</label><input type="number" step="0.01" name="ferritine" id="ferritine" class="form-control"></div>                       
                   </div>
                   <div class="form-group text-center mt-3">
                       <button type="submit" class="btn btn-primary">Enregistrer</button>
                   </div>
               </form>

           </div>



  
        </div>
    </div>
</div>
</div>


                        <!-- Sous Rubrique : Examens radiologiques -->
                        <!-- Sous Rubrique : Examens radiologiques -->
                        <!-- Sous Rubrique : Examens radiologiques -->



          <div class="col-12 col-md-6 col-lg-12 view-infos-dossier-patient-zone">
            <div class="card card-primary mb-2">
                <div class="card-header examen-radiologie-head">

                    <div class="title-header" onclick="titleHeadExamenRadiologique();">
                        <h4><span> Radiologie</span></h4>
                    </div>

                    <div class="icon-pm-container container card-header-action">
                        <a data-collapse="#examen-radiologie-collapse" class="btn btn-icon btn-primary examen-radiologie-class" onclick="btnIconExamenRadiologique();">
                            <i class="fas fa-plus pull-right"></i>
                        </a>
                    </div>

                </div>

              <div class="card-body collapse" id="examen-radiologie-collapse" >

                <form id="form-examen-radio">
                    @csrf
                    <input type="hidden" id="consultation_id" name="consultation_id">
                    <div class="table-responsive">
                        <table class="table table-bordered" id="table-examens-radiologiques">
                          <thead class="thead-light">
                            <tr>
                              <th>N°</th>
                              <th>Nom</th>
                              <th>Siège</th>
                              <th>Date</th>
                              <th>Résultat</th>
                              <th>Conclusion</th>
                              <th>Action</th>
                            </tr>
                          </thead>
                          <tbody>
                            <!-- Les lignes vont être ajoutées dynamiquement ici -->
                          </tbody>
                        </table>
                      
                        <div class="text-center mt-2">
                          <button type="button" class="btn btn-sm btn-success" onclick="ajouterLigneExamen()">➕ Ajouter un examen</button>
                        </div>
                      </div>
                      
                       
                      <div class="form-group text-center mt-3">
                        <button type="submit" class="btn btn-primary">Enregistrer</button>
                    </div>

                    </form>
            </div>
            </div>
          </div>
                                <!-- Sous Rubrique : Examens ophtalmologiques -->
                                <!-- Sous Rubrique : Examens ophtalmologiques -->
                                <!-- Sous Rubrique : Examens ophtalmologiques -->


          <div class="col-12 col-md-6 col-lg-12 view-infos-dossier-patient-zone">
            <div class="card card-primary mb-2">
                <div class="card-header examen-ophtalmo-head">

                    <div class="title-header" onclick="titleHeadExamenOphtalmo();">
                        <h4><span> Ophtalmologie</span></h4>
                    </div>

                    <div class="icon-pm-container container card-header-action">
                        <a data-collapse="#examen-ophtalmo-collapse" class="btn btn-icon btn-primary examen-ophtalmo-class" onclick="btnIconExamenOphtalmo();">
                            <i class="fas fa-plus pull-right"></i>
                        </a>
                    </div>

                </div>

              <div class="card-body collapse" id="examen-ophtalmo-collapse" >

                <form id="form-examen-ophtalmos">
                    @csrf
                    <input type="hidden" id="consultation_id" name="consultation_id">

                            <div class="form-row">
                            

                                <div class="form-group col-md-3"><label>Date</label><input type="date" name="date_ophtalmo" id="date_ophtalmo" class="form-control"></div>
                                <div class="form-group col-md-6"><label>Résultat</label><textarea name="resultat_ophtalmo" id="resultat_ophtalmo" class="form-control"></textarea></div>
                                <div class="form-group col-md-6"><label>Conclusion</label><textarea name="conclusion_ophtalmo" id="conclusion_ophtalmo" class="form-control"></textarea></div>  

                            </div>
                       
                            <div class="form-group text-center mt-3">
                                <button type="submit" class="btn btn-primary">Enregistrer</button>
                            </div>

                    </form>

              </div>
            </div>
          </div>

                        <!-- Sous Rubrique : Echographie abdominopelvienne -->
                        <!-- Sous Rubrique : Echographie abdominopelvienne -->
                        <!-- Sous Rubrique : Echographie abdominopelvienne -->
         

          {{-- <div class="col-12 col-md-6 col-lg-12 view-infos-dossier-patient-zone">
            <div class="card card-primary mb-2">
                <div class="card-header examen-abdomino-head">

                    <div class="title-header" onclick="titleHeadExamenAbdomino();">
                        <h4><span> Echographie abdominopelvienne</span></h4>
                    </div>

                    <div class="icon-pm-container container card-header-action">
                        <a data-collapse="#examen-abdomino-collapse" class="btn btn-icon btn-primary examen-abdomino-class" onclick="btnIconExamenAbdomino();">
                            <i class="fas fa-plus pull-right"></i>
                        </a>
                    </div>

                </div>

              <div class="card-body collapse" id="examen-abdomino-collapse" >

                <form id="form-infos-biologies">
                    @csrf
                    <input type="hidden" name="patient_id" id="gsrh_patient_id">

                            <div class="form-row">
                                
                                <div class="form-group col-md-6 empty-input">
                                    <label>Saisir les informations sur l'examen abdominopelvien</label>
                                    <textarea class="form-control" id="examen_abdominopelvienne"> </textarea>
                                  </div>

                            </div>
                       
                            <div class="form-group text-center">
                                <button type="button" class="btn btn-primary" onclick="saveExamenBiologique(event)">Enregistrer</button>
                            </div>

                    </form>

              </div>
            </div>
          </div> --}}

          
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
                        <h4><span> Traitements m&eacute;dicamenteux </span></h4>
                    </div>

                    <div class="icon-pm-container container card-header-action">
                        <a data-collapse="#traitement-medicamenteux-collapse" class="btn btn-icon btn-primary traitement-medicamenteux-class" onclick="btnIconTraitementMedicamenteux();">
                            <i class="fas fa-plus"></i>
                        </a>
                    </div>
                </div>

                <div class="card-body collapse" id="traitement-medicamenteux-collapse" >

                    <form id="formMedicaments" method="POST">
                        @csrf
                        <input type="hidden" id="consultation_id" name="consultation_id">
                   
                        <div id="listeMedicaments" style="float:left; width: 100%; margin-bottom: 30px; ">

                  <table class="table table-sm entete-table" style="width: 100%; margin-bottom: 0px; margin-left: 0px;">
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


                <div class="text-md-right" style="background: re;">
                    <!--div class="float-lg-left mb-lg-0 mb-3 boutons btn-prescription-medicamenteux" style="display: none; margin-top: -15px;">
                        <button class="btn btn-danger btn-icon" onclick="validerPrescriptionMedicamenteux()" >Valider</button>
                    </div-->

                    <div class="float-lg-left mb-lg-0 mb-3 boutons btn-recharger-prescription-medicamenteux" style="display: none; color: white; margin-top: -15px;">
                        <a class="btn btn-warning icon-left btn-icon" onclick="rechargerPrescriptionMedicamenteux()">
                            <i class="fas fa-redo"></i> Retour
                        </a>
                    </div>
                    <div class="float-lg-left mb-lg-0 mb-3 boutons btn-prescription-medicamenteux" style="margin-top: -15px;">
                        <button type="button" class="btn btn-primary btn-icon" onclick="validerPrescriptionMedicamenteux()">Enregistrer</button>
                    </div>


                    <div class="float-lg-right mb-lg-0 mb-3  bouton-imprimer-prescription-medicamenteux-route" style="margin-top: -15px;">
                        <!-- EMPLACEMENT DU BOUTON D'IMPRESSION-->
                        <a id="btnImprimerOrdonnance" class="btn btn-primary btn-icon" target="_blank">
                            <i class="fas fa-print"></i> Imprimer
                        </a>
                    </div>
                    
                </div>
            </form>
              </div>
            </div>
          </div>

        <!--Fin de div Traitements Prescrits-->
        <!--Fin de div Traitements Prescrits-->




        </div>


            <div class="form-group text-center view-infos-dossier-patient-zone" style="margin-top: 25px;">
                <button onclick="closeView(event)" class="btn btn-lg btn-round btn-warning btn-fermer-dossier-patient">
                    Fermer
                </button>
            </div>    
      </div>

    </section>


                    <!-- Modal pour ajouter un parent -->

    <div class="modal fade" id="modal-parent-drepano" tabindex="-1" role="dialog" aria-labelledby="modalParentTitle" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <form id="form-parent-drepano">
                <input type="hidden" id="drepano_patient_id" value="">
                <input type="hidden" name="_token" value="{{ csrf_token() }}">

                <div class="modal-content">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title" id="modalParentTitle">
                            <i class="fas fa-user-plus mr-2"></i>
                            <span id="modal-title-text">Ajouter un parent drépanocytaire</span>
                        </h5>
                        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Fermer">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    
                    <div class="modal-body">
                        <input type="hidden" name="patient_id" value="{{ $patient->id ?? '' }}">
                        <input type="hidden" name="parent_id" id="parent_id" value="">

                        <div class="row">
                            <div class="form-group col-md-4">
                                <label for="lien_familial_id">
                                    Lien familial <span class="text-danger">*</span>
                                </label>
                                <select name="lien_familial_id" id="lien_familial_id" class="form-control" required>
                                    <option value="">-- Sélectionner --</option>
                                    @foreach($liensFamiliaux as $lien)
                                        <option value="{{ $lien->id }}">{{ $lien->libelle }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group col-md-4">
                                <label for="prenom">
                                    Prénom <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="prenom" id="prenom" class="form-control" placeholder="Prénom du parent" required>
                            </div>

                            <div class="form-group col-md-4">
                                <label for="nom">
                                    Nom <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="nom" id="nom" class="form-control" placeholder="Nom du parent" required>
                            </div>

                            <div class="form-group col-md-2">
                                <label for="sexe">Sexe</label>
                                <select name="sexe" id="sexe" class="form-control">
                                    <option value="">--</option>
                                    <option value="M">M</option>
                                    <option value="F">F</option>
                                </select>
                            </div>

                            <div class="form-group col-md-3">
                                <label for="date_naissance">Date naissance</label>
                                <input type="date" name="date_naissance" id="date_naissance" class="form-control" max="{{ date('Y-m-d') }}">
                                <small class="form-text text-muted">
                                    
                                </small>
                            </div>
                            <div class="form-group col-md-2">
                                <label>Age</label>
                                <input type="number" name="age" id="age" class="form-control" required>
                            </div>
                            <div class="form-group col-md-3">
                                <label for="telephone">Téléphone</label>
                                <input type="tel" name="telephone_personnel" id="telephone_personnel" class="form-control" maxlength="12" placeholder="numero">
                            </div>

                            <div class="form-group col-md-2">
                                <label for="type_sdm_id" >Type SDM</label>
                                <div class="selectgroup w-100">
                                    <select class="form-control select2" id="type_sdm_id" name="type_sdm_id">
                                </select>

                                </div>
                            </div>

                            {{-- <div class="form-group col-md-2 d-none" id="champ-nb-saignements">
                                <label for="nombre_saignement">Nb saignements</label>
                                <input type="number" name="nombre_saignement" id="nombre_saignement" class="form-control" min="0" max="999" placeholder="0">
                            </div> --}}
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <div class="form-group">
                                    <label for="observations">
                                        <i class="fas fa-notes-medical mr-1"></i>
                                        Observations médicales
                                    </label>
                                    <textarea name="observations" id="observations" class="form-control" rows="3" maxlength="500" placeholder="Informations complémentaires sur la drépanocytose..."></textarea>
                                    <small class="form-text text-muted">
                                        <span id="char-count">0</span>/500 caractères
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary" id="btn-enregistrer">
                            <i class="fas fa-save mr-1"></i>
                            <span id="btn-text">Enregistrer</span>
                        </button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">
                            <i class="fas fa-times mr-1"></i>
                            Fermer
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>


                <!-- Modal pour voir les dÃ©tails d'un parent -->
    <div class="modal fade" id="detailParentModal" tabindex="-1" role="dialog" aria-labelledby="detailParentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="detailParentModalLabel">
                        <i class="fas fa-eye"></i> Détails du Parent
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div id="detailParentContent">
                        <!-- Le contenu sera chargÃ© dynamiquement -->
                        <div class="text-center">
                            <i class="fas fa-spinner fa-spin"></i> Chargement...
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        <i class="fas fa-times"></i> Fermer
                    </button>
                </div>
            </div>
        </div>
    </div>

                                <!-- Modal pour modifier un parent -->
    <div class="modal fade" id="editParentModal" tabindex="-1" role="dialog" aria-labelledby="editParentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <form id="editParentForm">
            @csrf

            <input type="hidden" name="_token" value="{{ csrf_token() }}">
            <input type="hidden" id="edit_patient_id" name="patient_id">
            <input type="hidden" id="edit_parent_id" name="edit_parent_id">
            <input type="hidden" id="edit_personne_id" name="edit_personne_id">

            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="editParentModalLabel">
                        <i class="fas fa-edit"></i> Modifier un parent drépanocytaire
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Fermer">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body">
                    <div class="row">
                        <div class="form-group col-md-4">
                            <label for="edit_lien_familial_id">Lien familial <span class="text-danger">*</span></label>
                            <select name="edit_lien_familial_id" id="edit_lien_familial_id" class="form-control" required>
                                <option value="">-- Sélectionner --</option>
                                @foreach($liensFamiliaux as $lien)
                                    <option value={{ $lien->id }}>{{ $lien->libelle }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group col-md-4">
                            <label for="edit_prenom">Prénom <span class="text-danger">*</span></label>
                            <input type="text" name="edit_prenom" id="edit_prenom" class="form-control" required>
                        </div>

                        <div class="form-group col-md-4">
                            <label for="edit_nom">Nom <span class="text-danger">*</span></label>
                            <input type="text" name="edit_nom" id="edit_nom" class="form-control" required>
                        </div>

                        <div class="form-group col-md-2">
                            <label for="edit_sexe">Sexe</label>
                            <select name="edit_sexe" id="edit_sexe" class="form-control">
                                <option value="">--</option>
                                <option value=1>M</option>
                                <option value=2>F</option>
                            </select>
                        </div>

                        <div class="form-group col-md-3">
                            <label for="edit_date_naissance">Date naissance</label>
                            <input type="date" name="edit_date_naissance" id="edit_date_naissance" class="form-control" max="{{ date('Y-m-d') }}">
                        </div>
                        <div class="form-group col-md-2">
                            <label>Age</label>
                            <input type="number" name="edit_age" id="edit_age" class="form-control" required>
                        </div>
                        <div class="form-group col-md-3">
                            <label for="edit_telephone_personnel">Téléphone</label>
                            <input type="tel" name="edit_telephone_personnel" id="edit_telephone_personnel" class="form-control" maxlength="12">
                        </div>

                        <div class="form-group col-md-2">
                            <label for="type_sdm_id" >Type SDM</label>
                            <div class="selectgroup w-100">
                                <select class="form-control select2" id="edit_type_sdm_id" name="edit_type_sdm_id">
                            </select>

                            </div>
                        </div>
                        
                    </div>

                    <div class="row">
                        <div class="col-12">
                            <div class="form-group">
                                <label for="edit_observations">
                                    <i class="fas fa-notes-medical mr-1"></i> Observations médicales
                                </label>
                                <textarea name="observations" id="edit_observations" class="form-control" rows="3" maxlength="500"></textarea>
                                <small class="form-text text-muted">
                                    <span id="edit_char_count">0</span>/500 caractères
                                </small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save mr-1"></i> Enregistrer les modifications
                    </button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        <i class="fas fa-times mr-1"></i> Fermer
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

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
<script>
    const ROUTE_CIRCONSTANCE_STORE = "{{ route('consultation.circonstance.store') }}";
    const ROUTE_ANTECEDENT_STORE = "{{ route('antecedent.store.medicalpersonel') }}";
    const routeAntecedents = "{{ route('antecedent.get.medicalpersonel', ':id') }}";
    const routeDeleteAntecedent = "{{ route('antecedent.delete.medicalpersonel', ':id') }}";
    const ROUTE_ANTECEDENTFAMILIAL_STORE = "{{ route('antecedent.store.medicalfamilial') }}";
    const routeAntecedentsF = "{{ route('antecedent.get.medicalfamilial', ':id') }}";
    const routeDeleteAntecedentF = "{{ route('antecedent.delete.medicalfamilial', ':id') }}";
    const ROUTE_ANTECEDENTVACCIN_STORE = "{{ route('antecedent.store.medicalvaccin') }}";
    const ROUTE_ANTECEDENTVACCIN_GET = "{{ route('vaccins.get', ':patientId') }}";
    const ROUTE_ANTECEDENTVACCIN_DELETE = "{{ route('vaccins.delete', ':id') }}";

    const ROUTE_ANTECEDENTCHIRURGIE_STORE = "{{ route('antecedent.store.medicalchirurgie') }}";
    const routeAntecedentsCh = "{{ route('antecedent.get.medicalchirurgie', ':id') }}";
    const routeDeleteAntecedentch = "{{ route('antecedent.delete.medicalchirurgie', ':id') }}";

    const ROUTE_ANTECEDENTGYNECO_STORE = "{{ route('antecedent.store.medicalgyneco') }}";
    const ROUTE_ANTECEDENTCVO_STORE = "{{ route('antecedent.store.medicalcvo') }}";
    const ROUTE_ANTECEDENTTRANSFUSION_STORE = "{{ route('antecedent.store.medicaltransfusion') }}";
    const ROUTE_ANTECEDENTHOSPITALISATION_STORE = "{{ route('antecedent.store.medicalhospitalisation') }}";
    const routeAntecedentsm = "{{ route('antecedent.get.medicalantecedentmultiple', ':id') }}";
    
    const ROUTE_ANTECEDENTTRAITEMENT_STORE = "{{ route('antecedent.store.medicaltraitement') }}";
    const routeAntecedentsTr = "{{ route('antecedent.get.medicaltraitement', ':id') }}";
    const routeDeleteAntecedenttrai = "{{ route('antecedent.delete.medicaltraitement', ':id') }}";

    const ROUTE_ANTECEDENTCOMPLICATION_STORE = "{{ route('antecedent.store.medicalcomplication') }}";
    const routeAntecedentsComp = "{{ route('antecedent.get.medicalcomplication', ':id') }}";
    const routeDeleteAntecedentcomp = "{{ route('antecedent.delete.medicalcomplication', ':id') }}";

    const ROUTE_ETATGENERAL_STORE = "{{ route('consultation.store.medicaletat') }}";
    const ROUTE_EXAMENPHYSIQUE_STORE = "{{ route('consultation.store.medicalexamenphysique') }}";
    const ROUTE_HEMOGRAMME_STORE = "{{ route('consultation.store.medicalhemogramme') }}";
    const ROUTE_ELECTROPHORESE_STORE = "{{ route('consultation.store.medicalelectrophorese') }}";
    const ROUTE_TRANSAMINASE_STORE = "{{ route('consultation.store.medicaltransaminase') }}";
    const ROUTE_MICROALBUMINURIE_STORE = "{{ route('consultation.store.medicalmicroalbuminurie') }}";
    const ROUTE_FERRITINEMIE_STORE = "{{ route('consultation.store.medicalferritinemie') }}";
    const ROUTE_GSRH_STORE = "{{ route('consultation.store.medicalgsrh') }}";
    const ROUTE_OPHTALMO_STORE = "{{ route('consultation.store.medicalophtalmo') }}";

    const ROUTE_EXAMEN_RADIO_GET = "{{ route('examens.radio.get', ':consultationId') }}";
    const ROUTE_EXAMEN_RADIO_STORE = "{{ route('examens.radio.store') }}";
    const ROUTE_EXAMEN_RADIO_DELETE = "{{ route('examens.radio.delete', ':id') }}";

    const routeGetMedicaments = "{{ route('consultations.getMedicaments', ':id') }}";
    const ROUTE_SAVE_MEDICAMENTS = "{{ route('consultations.saveMedicaments') }}";
    const BASE_URL = "{{ url('') }}";
    const routeListCategorieAllergies = "{{ route('dossiers.listCategorieAllergies', 0) }}";
    const routeListAllergies = "{{ route('dossiers.listAllergies', ':id') }}";
    const routeAllergiesPatient = "{{ route('patients.allergies', ':id') }}";

     const routeParentDrepanoStore = "{{ route('parent-drepano.store') }}";
     const routeParentDrepanoListe = "{{ route('parent-drepano.liste') }}";
     const routeParentDrepanoShow = "{{ route('parent-drepano.showParentDrepano', ':id') }}";
     const routeListTypeSdm = "{{ route('dossiers.listTypeSdm', 0) }}";
     const routeParentDrepanoGet = "{{ route('parent-drepano.getParentDrepano', ':id') }}";
     const routeParentDrepanoUpdate = "{{ route('parent-drepano.updateParentDrepano', ':id') }}";
     const csrfToken = "{{ csrf_token() }}";
     const deleteRoute = "{{ route('parent-drepano.destroy', ':id') }}";

    
</script>

<script type="text/javascript" src="{{ asset('asset/js/consultations/index.js') }}"></script>

<script type="text/javascript" src="{{ asset('bootstrap-otika/bundles/sweetalert/sweetalert.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('bootstrap-otika/bundles/izitoast/js/iziToast.min.js') }}"></script>








<script>
    setTimeout(function(){
       $(".sidebar-menu .dropdown-menu .menu-li-a").removeClass("active");
       $(".sidebar-menu .dropdown-menu .menu-li-b").addClass("active");
    });

    //TRAITEMENT MEDICAMENTEUX
    initListesParametresTraitementMedicamenteux();
    var arrayMedicament = ['paracetamol', 'ibuprofene', 'acide folique', 'penicilline', 'hydroxyuree'];
    var arrayForme = ['Orale', 'Injectable', 'Dermique', 'Inhalée', 'Rectale', 'Vaginale', 'Collyre', 'Solution nasale', 'Solution auriculaire'];
    var arrayTypeQuantiteMedicament = ['tablettes', 'comprimés', 'boites', 'piqures'];
    setTimeout(function(){ partDefautMedicament(arrayMedicament, arrayForme, arrayTypeQuantiteMedicament, 1); },1000);
</script>





@endsection

