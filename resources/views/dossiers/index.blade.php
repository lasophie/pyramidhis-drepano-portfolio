<!-- Specific CSS Files -->
<link rel="stylesheet" href="{{ asset('asset/css/dossier-patient/index.css') }}">
<!-- General CSS Files -->
<link rel="stylesheet" href="{{ asset('bootstrap-otika/bundles/datatables/datatables.min.css') }}">
<link rel="stylesheet" href="{{ asset('bootstrap-otika/bundles/datatables/DataTables-1.10.16/css/dataTables.bootstrap4.min.css') }}">

<link rel="stylesheet" href="{{ asset('bootstrap-otika/bundles/select2/dist/css/select2.min.css') }}">
<link rel="stylesheet" href="{{ asset('bootstrap-otika/bundles/jquery-selectric/selectric.css') }}">

<link rel="stylesheet" href="{{ asset('bootstrap-otika/bundles/izitoast/css/iziToast.min.css') }}">

@extends('layouts.layout')


@section('content')

<!-- Main Content -->
<div class="main-content">
    <section class="section" style="margin-top: -40px;">
      <div class="section-body">
        <div class="row">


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
                <!-- a class="btn btn-success" href="javascript:void(0)" id="createNewBook"> Créer un nouveau dossier</a-->
                <div class="table-responsive">
                  <table class="table table-striped table-hover data-table table-bordered table-sm-2" style="width:100%;">
                    <thead>
                      <tr>
                        <th>N° Dossier</th>
                        <th>Nom</th>
                        <th>Prénom</th>
                        <th>Age (année)</th>
                        <th>Téléphone Personel</th>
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



          <!-- INTERFACE DE MODIFICATION DU DOSSIER PATIENT -->
          <!-- INTERFACE DE MODIFICATION DU DOSSIER PATIENT -->
          <div class="col-12 col-md-6 col-lg-12" id="create-dossiers-patients-zone">
            <div class="card">

                <div class="card-header-div">
                    <div class="icon-container row">
                        <div class="icon-preview">
                            <i class="fas fa-edit"></i>
                        </div>
                        <div class="icon-class">MODIFIER LES INFOS DU PATIENT</div>
                    </div>
                </div>

                <div class="card-body">

                  <form id="form-edit-infos-patient">
                    @csrf
                    <input type="hidden" id="personne_id">
                    <input type="hidden" name="numero_dossier" id="numero_dossier">
                    <input type="hidden" name="sexe_old" id="sexe_old">
                    <input type="hidden" name="patient_id" id="patient_id">
                    <!-- Première ligne -->
                    <div class="form-row">
                        <div class="form-group col-md-3">
                            <label>Prénom </label>
                            <input type="text" name="prenom" id="prenom" class="form-control" required>
                        </div>

                        <div class="form-group col-md-3">
                            <label>Nom </label>
                            <input type="text" name="nom" id="nom" class="form-control" required>
                        </div>

                        <div class="form-group col-md-3">
                            <label class="form-label">Sexe </label>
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
                        </div>

                        <div class="form-group col-md-3">
                            <label>Nationalité actuelle</label>
                            <div class="selectgroup w-100">
                                <div class="input-group-prepend">
                                    <div class="input-group-text">
                                        <i class="fas fa-flag"></i>
                                    </div>
                                </div>
                                <select class="form-control select2" id="nationalite_actuelle_id" name="nationalite_actuelle_id"></select>
                            </div>
                        </div>

                    </div>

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

                        <div class="form-group col-md-1">
                            <label>Age </label>
                            <input type="number" name="age" id="age" class="form-control" required>
                        </div>
                        
                        <div class="form-group col-md-2">
                            <label>Age en mois</label>
                            <input type="number" name="age_en_mois" id="age_en_mois" class="form-control">
                        </div>

                        <div class="form-group col-md-4">
                            <label>Origine Géographique</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                <div class="input-group-text">
                                    <i class="fas fa-home"></i>
                                </div>
                                </div>
                                <input type="text" name="origine_geographique" id="origine_geographique" class="form-control">
                            </div>
                        </div>
                        <div class="form-group col-md-2">
                            <label>Ethenie</label>
                            <div class="selectgroup w-100">
                                <select class="form-control select2" id="ethnie_id" name="ethnie_id">
                                </select>
                            </div>
                        </div>

                    </div>








                        <!-- Troisième ligne -->
                        <!-- Troisième ligne -->
                        <div class="form-row">


                            <div class="form-group col-md-3">
                                <label>Numéro dossier source</label>
                                <input type="text" name="numero_dossier_source" id="numero_dossier_source" class="form-control">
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
                                    <select class="form-control select2" id="type_sdm_id" name="type_sdm_id">
                                </select>

                                </div>
                            </div>

                        </div>






                    <!-- Quatri�ma ligne -->
                    <div class="form-row">

                        <div class="form-group col-md-2">
                            <label>Téléphone personnel </label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                <div class="input-group-text">
                                    <i class="fas fa-phone"></i>
                                </div>
                                </div>
                                <input type="text" name="telephone_personnel" id="telephone_personnel" class="form-control phone-number" required>
                            </div>
                        </div>

                        <div class="form-group col-md-2">
                            <label>Téléphone secondaire</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                <div class="input-group-text">
                                    <i class="fas fa-phone"></i>
                                </div>
                                </div>
                                <input type="text" name="telephone_secondaire" id="telephone_secondaire" class="form-control phone-number">
                            </div>
                        </div>
                        <div class="form-group col-md-3">
                            <label>Email </label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                <div class="input-group-text">
                                    <i class="fas fa-at"></i>
                                </div>
                                </div>
                                <input type="text" name="email" id="email" class="form-control">
                            </div>
                        </div>
                        <div class="form-group col-md-3">
                            <label>Numéro d'Identité Nationale (NIN) </label>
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
                                <select class="form-control select2" id="groupe_sanguin_id" name="groupe_sanguin_id">
                                </select>
                            </div>
                        </div>

                    </div>
 
                    <!-- Cinqui�me ligne -->
                    <div class="form-row">

                        <div class="form-group col-md-3">
                            <label>Profession</label>
                            <div class="selectgroup w-100">
                                <select class="form-control select2" id="profession_id" name="profession_id">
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
                            <label>Régime matrimoniale</label>
                            <div class="selectgroup w-100">
                                <select class="form-control select2" id="regime_matrimoniale_id" name="regime_matrimoniale_id">
                                </select>
                            </div>
                        </div>
                        <div class="form-group col-md-3">
                            <label>Scolarite</label>
                            <div class="selectgroup w-100">
                                <select class="form-control select2" id="scolarite_id" name="scolarite_id">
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
                                                                <select class="form-control select2" id="centre_suivi_id" name="centre_suivi_id">
                                                            </select>
                            
                                                            </div>
                                                        </div>
        

                                                    </div>
                                                    
    
                                            </div>
                                        </div>
                                    </div>
                                </div>


                    <!-- septi�me ligne -->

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
                                                <input type="text" id="precision_adresse" name="precision_adresse" class="form-control" >
                                            </div>
                                            <div class="form-group col-md-2">
                                                <label>Quartier</label>
                                                <input type="text" id="quartier" name="quartier" class="form-control" >
                                            </div>
                                            <div class="form-group col-md-2">
                                                <label>Ville ou Village</label>
                                                <input type="text" id="village_ville" name="village_ville" class="form-control" >
                                            </div>
                                            <div class="form-group col-md-2">
                                                <label>Commune</label>
                                                <input type="text" id="commune" name="commune" class="form-control" >
                                            </div>
                                            <div class="form-group col-md-2">
                                                <label>Région</label>
                                                <input type="text" id="region" name="region" class="form-control" >
                                            </div>
                                        </div>
                                        

                                </div>
                            </div>
                        </div>
                    </div>



                        <!-- Huiti�me ligne INFOS-PARENTALES -->
                        <!-- Huiti�me ligne INFOS-PARENTALES -->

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
                                                <select class="form-control select2" id="lien_familial_id_parent_1" name="lien_familial_id_parent_1">
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group col-md-3">
                                            <label><span style="font-size: 14px;">Prénom </span></label>
                                            <input type="text" id="prenom_parent_1" name="prenom_parent_1" class="form-control infos_parents infos_parents_1" >
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label><span style="font-size: 14px;">Nom </span></label>
                                            <input type="text" id="nom_parent_1" name="nom_parent_1" class="form-control infos_parents infos_parents_1" >
                                        </div>

                                        <div class="form-group col-md-2">
                                            <label class="form-label"><span style="font-size: 14px;">Sexe </span></label>
                                            <div class="selectgroup w-100">
                                                <label class="selectgroup-item">
                                                <input type="radio" id="sexe_parent_1" name="sexe_parent_1" value="1" class="selectgroup-input-radio sexe_parent1-m">
                                                <span class="selectgroup-button">Masculin</span>
                                                </label>
                                                <label class="selectgroup-item">
                                                <input type="radio" id="sexe_parent_1" name="sexe_parent_1" value="2" class="selectgroup-input-radio sexe_parent1-f">
                                                <span class="selectgroup-button">Féminin</span>
                                                </label>
                                            </div>
                                        </div>
                                        
                                        <div class="form-group col-md-3">
                                            <label><span style="font-size: 14px;">N° Téléphone</span></label>
                                            <input type="text" id="telephone_personnel_parent_1" name="telephone_personnel_parent_1" class="form-control infos_parents infos_parents_1" onKeyPress="if(this.value.length==9) return false;" >
                                        </div>
                                        
                                    </div>

                                    <div class="form-row" style="padding-top: 0px;">
                                        <div class="form-group col-md-2">
                                            <label><span style="font-size: 14px;">Lien Familial</span></label>
                                            <div class="selectgroup w-100">
                                                <select class="form-control select2" id="lien_familial_id_parent_2" name="lien_familial_id_parent_2">
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group col-md-3">
                                            <label><span style="font-size: 14px;">Prénom </span></label>
                                            <input type="text" id="prenom_parent_2" name="prenom_parent_2" class="form-control infos_parents" >
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label><span style="font-size: 14px;">Nom </span></label>
                                            <input type="text" id="nom_parent_2" name="nom_parent_2" class="form-control infos_parents" >
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label class="form-label"><span style="font-size: 14px;">Sexe</span></label>
                                            <div class="selectgroup w-100">
                                                <label class="selectgroup-item">
                                                <input type="radio" id="sexe_parent_2" name="sexe_parent_2" value="1" class="selectgroup-input-radio sexe_parent2-m">
                                                <span class="selectgroup-button">Masculin</span>
                                                </label>
                                                <label class="selectgroup-item">
                                                <input type="radio" id="sexe_parent_2" name="sexe_parent_2" value="2" class="selectgroup-input-radio sexe_parent2-f">
                                                <span class="selectgroup-button">Féminin</span>
                                                </label>
                                            </div>
                                        </div>
                                        <div class="form-group col-md-3">
                                            <label><span style="font-size: 14px;">N° Téléphone</span></label>
                                            <input type="text" id="telephone_personnel_parent_2" name="telephone_personnel_parent_2" class="form-control infos_parents" onKeyPress="if(this.value.length==9) return false;" >
                                        </div>
                                        
                                    </div>
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <input type="hidden" id="adresse_id">
                    <input type="hidden" id="personne_id">
                    <input type="hidden" id="personne_id_parent_1">
                    <input type="hidden" id="personne_id_parent_2">
                    
                    <div class="form-group text-center">
                        <button type="submit" class="btn btn-round btn-success">Valider</button>
                        <button onclick="cancelEdit(event)" class="btn  btn-round btn-warning">Annuler</button>
                    </div>

                  </form>


                </div>

            </div>

          </div>




          <!-- INTERFACE D'AFFICHAGE DES INFOS DU PATIENT -->
          <!-- INTERFACE D'AFFICHAGE DES INFOS DU PATIENT -->

          <div class="col-12 col-md-6 col-lg-12 align-center" id="image_load_wainting" >
               <img alt="image_load" src="{{ asset('bootstrap-otika/img/loading.gif') }}" style="margin-top: 100px;">
          </div>

          <div class="col-12 col-md-6 col-lg-12" id="view-infos-patients-zone">
            <div class="card">

                <div class="card-header-div">
                    <div class="icon-container row">
                        <div class="icon-preview">
                            <i class="far fa-address-card"></i>
                        </div>
                        <div class="icon-class">INFOS D'ETAT CIVIL DU PATIENT</div>
                    </div>
                </div>


                <div class="row mt-sm-4">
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

                </div>
                <div class="card-body">

                    <div class="form-row" style="margin-top:0px;">
                        <div class="form-group col-md-12" >
                            <div class="p-1 rounded border mb-10" >
                                <span class="p-1 px-2 rounded text-white bold" style="background:rgb(14, 133, 133); top: -10px; font-size: 12px; position: absolute; margin-left: 5px;">
                                    <i class="fa fa-home mr-2"></i>Adresse Personelle
                                </span>
                                <div class="p-2 rounded border">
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


                <div class="form-group text-center">
                    <button onclick="closeView(event)" class="btn  btn-round btn-primary">
                    Terminer
                    </button>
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
<script type="text/javascript" src="{{ asset('asset/js/dossier-patient/index.js') }}"></script>



<script type="text/javascript" src="{{ asset('bootstrap-otika/bundles/sweetalert/sweetalert.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('bootstrap-otika/bundles/izitoast/js/iziToast.min.js') }}"></script>


<script>
    setTimeout(function(){
        $(".sidebar-menu .dossier-patient, .sidebar-menu .dossier-patient .menu-li-b").addClass("active");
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

