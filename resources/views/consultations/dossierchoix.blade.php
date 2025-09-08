<!-- Specific CSS Files -->
<link rel="stylesheet" href="{{ asset('asset/css/consultations/index.css') }}">
<!-- General CSS Files -->
<link rel="stylesheet" href="{{ asset('bootstrap-otika/bundles/datatables/datatables.min.css') }}">
<link rel="stylesheet" href="{{ asset('bootstrap-otika/bundles/datatables/DataTables-1.10.16/css/dataTables.bootstrap4.min.css') }}">

<link rel="stylesheet" href="{{ asset('bootstrap-otika/bundles/select2/dist/css/select2.min.css') }}">
<link rel="stylesheet" href="{{ asset('bootstrap-otika/bundles/jquery-selectric/selectric.css') }}">


@extends('dossiers.layout')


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

          

          <div class="col-12 col-md-6 col-lg-12">
                <div class="card">
                  <div class="card-header">
                        <div class="icon-preview">
                            <i class="fas fa-folder-open"></i>
                        </div>
                        <div class="icon-class">DOSSIER DU PATIENT</div>
                  </div>         


                  <div class="card-body">
                    <div id="accordion">
                        <div class="accordion">


                            <div class="accordion-header" role="button" data-toggle="collapse" data-target="#panel-body-1" aria-expanded="true">
                                <div class="title-header">
                                    <h4 style="font-size: 17px;"><i class="far fa-address-card"></i> Infos d'état civil</h4>
                                </div>                          
                            </div>


                            <div class="accordion-body collapse show" id="panel-body-1" data-parent="#accordion" style="border: 2px solid #eeeeee;">

                                <div class="row mt-sm-4">
                                    <div class="author-box col-lg-3" >

                                        <div class="author-box-center">
                                            <img alt="image" src="{{ asset('asset/img/People-Patient-Female-icon-2.png') }}" class="rounded-circle author-box-picture patient-Female-icon">
                                            <img alt="image" src="{{ asset('asset/img/People-Patient-Male-icon-2.png') }}" class="rounded-circle author-box-picture patient-Male-icon" style="display: none;">
                                            <div class="clearfix" style="padding-top: 10px;"></div>
                                            <div class="author-box-name">
                                            <a class="view_prenom_nom" id="view_all_prenom_nom"></a>
                                            </div>
                                            <div class="author-box-job">Groupe sanguin : AB+</div>
                                        </div>

                                        <div class="text-center">
                                            <div class="author-box-description">
                                            <p>
                                                AGE: 23 ans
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
                                                    <p class="view_telephone_personnel" >-</p>
                                                </div>
                                                <div class="col-md-3 col-6 b-r">
                                                    <strong>Téléphone second.</strong>
                                                    <br>
                                                    <p class="view_telephone_secondaire">-</p>
                                                </div>
                                                <div class="col-md-3 col-6 b-r">
                                                    <strong>Email</strong>
                                                    <br>
                                                    <p class="view_email">-</p>
                                                </div>
                                                <div class="col-md-3 col-6">
                                                    <strong>Fax</strong>
                                                    <br>
                                                    <p class="view_fax" >-</p>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-md-3 col-6 b-r">
                                                <strong>Profession</strong>
                                                <br>
                                                <p class="view_profession" >-</p>
                                                </div>
                                                <div class="col-md-3 col-6 b-r">
                                                <strong>Ethnie</strong>
                                                <br>
                                                <p class="view_ethnie">-</p>
                                                </div>
                                                <div class="col-md-6 col-12">
                                                <strong>Situation matrimoniale</strong>
                                                <br>
                                                <p class="view_situation_matrimoniale">-</p>
                                                </div>

                                            </div>

                                            <div class="row">
                                                <div class="col-md-3 col-6 b-r">
                                                <strong>Date de naissance</strong>
                                                <br>
                                                <p class="view_date_naissance" >-</p>
                                                </div>
                                                <div class="col-md-3 col-6 b-r">
                                                <strong>Race</strong>
                                                <br>
                                                <p class="view_race">-</p>
                                                </div>
                                                <div class="col-md-6 col-12">
                                                <strong>Régime matrimoniale</strong>
                                                <br>
                                                <p class="view_regime_matrimoniale">-</p>
                                                </div>

                                            </div>

                                            <div class="row">

                                                <div class="col-md-3 col-6">
                                                    <strong>Nationalité</strong>
                                                    <br>
                                                    <p class="view_nationalite_actuelle">-</p>
                                                </div>

                                                <div class="col-md-9 col-18 b-r">
                                                    <strong>Adresse</strong>
                                                    <br>
                                                    <p class="view_adresse" >-</p>
                                                </div>

                                            </div>



                                            </div>

                                        </div>
                                        </div>
                                    </div>

                                </div>

                            </div>


                        </div>





                        <div class="accordion">
                            <div class="accordion-header" role="button" data-toggle="collapse" data-target="#panel-body-2">     
                                <div class="title-header">
                                    <h4 style="font-size: 17px;"><i class="far fa-question-circle"></i> Motifs d'admission</h4>
                                </div> 
                            </div>

                            <div class="accordion-body collapse" id="panel-body-2" data-parent="#accordion" style="border: 2px solid #eeeeee;">
                                <div class="form-group">
                                    <label  style="font-size: 17px;" >Sélectionnez les motifs </label>
                                    <select class="form-control selectric" multiple="">
                                        <option></option>
                                        <option>Fièvre</option>
                                        <option>Douleur</option>
                                        <option>Accident de circulation</option>
                                        <option>Option suivante</option>
                                        <option>Dernière option </option>
                                    </select>
                                </div>
                            </div>

                        </div>

                      <div class="accordion">
                        <div class="accordion-header" role="button" data-toggle="collapse" data-target="#panel-body-3">
                            <div class="title-header">
                                <h4 style="font-size: 17px;"><i class="fas fa-th-large"></i> Constantes</h4>
                            </div> 
                        </div>
                        <div class="accordion-body collapse" id="panel-body-3" data-parent="#accordion" style="border: 2px solid #eeeeee;">
                            <div class="col-12 col-md-6 col-lg-12">

                            <!-- Première ligne -->
                            <div class="form-row">
                                <div class="form-group col-md-2">
                                    <label  style="font-size: 17px; font-weight: bold;" >Poids (kg)</label>
                                    <input type="number" name="poids" class="form-control" style="font-size: 28px; font-weight: bold;" required>
                                </div>

                                <div class="form-group col-md-2">
                                    <label style="font-size: 17px; font-weight: bold;">Taille (cm)</label>
                                    <input type="number" name="taille" class="form-control" style="font-size: 28px; font-weight: bold;"  required>
                                </div>

                                <div class="form-group col-md-2">
                                    <label style="font-size: 17px; font-weight: bold;">Températ (°C)</label>
                                    <input type="number" name="temperature" class="form-control" style="font-size: 28px; font-weight: bold;"  required>
                                </div>

                                <div class="form-group col-md-2">
                                    <label style="font-size: 17px; font-weight: bold;">P.A (mmHg)</label>
                                    <input type="number" name="pression_arterielle" class="form-control"  style="font-size: 28px; font-weight: bold;" >
                                </div>

                                <div class="form-group col-md-2">
                                    <label style="font-size: 17px; font-weight: bold;">Fréq Cardiaq.</label>
                                    <input type="number" name="frequence_cardiaque" class="form-control"  style="font-size: 28px; font-weight: bold;" >
                                </div>

                                <div class="form-group col-md-2">
                                    <label style="font-size: 17px; font-weight: bold;">Pouls</label>
                                    <input type="number" name="pouls" class="form-control"  style="font-size: 28px; font-weight: bold;" >
                                </div>


                            </div>

                        </div>


                    </div>
                  </div>
                </div>
              </div>








        </div>
      </div>
    </section>
</div>













<script>
    setTimeout(function(){
       $(".sidebar-menu .dropdown-menu .menu-li-a").removeClass("active");
       $(".sidebar-menu .dropdown-menu .menu-li-b").addClass("active");
    });
</script>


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
<script type="text/javascript" src="{{ asset('asset/js/consultations/index.js') }}"></script>


@endsection

