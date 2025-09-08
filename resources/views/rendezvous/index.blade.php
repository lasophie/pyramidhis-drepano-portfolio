
@extends('layouts.layout')


<!-- Specific CSS Files -->
<link rel="stylesheet" href="{{ asset('asset/css/rendezvous/index.css') }}">
<!-- General CSS Files -->
<link rel="stylesheet" href="{{ asset('bootstrap-otika/bundles/datatables/datatables.min.css') }}">
<link rel="stylesheet" href="{{ asset('bootstrap-otika/bundles/datatables/DataTables-1.10.16/css/dataTables.bootstrap4.min.css') }}">

<link rel="stylesheet" href="{{ asset('bootstrap-otika/bundles/select2/dist/css/select2.min.css') }}">
<link rel="stylesheet" href="{{ asset('bootstrap-otika/bundles/jquery-selectric/selectric.css') }}">

<link rel="stylesheet" href="{{ asset('bootstrap-otika/bundles/jquery1.12.1/jquery-ui-1.12.1/jquery-ui.css') }}">

<link rel="stylesheet" href="{{ asset('bootstrap-otika/bundles/izitoast/css/iziToast.min.css') }}">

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
                        <th>N° dossier</th>
                        <th>Nom</th>
                        <th>Prénom</th>
                        <th>Date rendez-vous</th>
                        <th>Heure</th>
                        <th>Motif</th>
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


          <!-- INTERFACE D'AFFICHAGE DES INFOS DU PATIENT -->
          <!-- INTERFACE D'AFFICHAGE DES INFOS DU PATIENT -->

          <div class="col-12 col-md-6 col-lg-12 align-center" id="image_load_wainting" >
               <img alt="image_load" src="{{ asset('bootstrap-otika/img/loading.gif') }}" style="margin-top: 100px;">
          </div>

          
          <!-- EN-TETE DU DOSSIER PATIENT -->
          <!-- EN-TETE DU DOSSIER PATIENT -->

          <div class="col-12 col-md-6 col-lg-12 view-infos-dossier-patient-zone">

            <div class="card mb-2">
                <div class="card-body">
                    <div class="icon-container row">
                        <div class="icon-preview">
                            <i class="fas fa-user"></i>
                        </div>
                        <div class="icon-class">PRENDRE UN RENDEZ-VOUS</div>
                    </div>
                </div>
            </div>

          </div>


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
                                    <td><a class="view_prenom_nom" id="view_all_prenom_nom"></a></td>
                                    <td><a class="view_age"></a>23 ans</td>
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



        <!-- INFOS D'ADMISSION DU PATIENT -->
        <!-- INFOS D'ADMISSION DU PATIENT -->

        <div class="col-12 col-md-6 col-lg-12 view-infos-dossier-patient-zone">
            <div class="card card-primary mb-2">


                <div class="card-header">
                    <div class="icon-preview color-primary">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <div class="title-header">
                        <h4><span>Infos sur la prise du rendez-vous</span></h4>
                    </div>
                    
                </div>

                <form id="form-edit-rendez-vous">
                    @csrf

                    <input type="hidden" id="rendez_vous_id" name="rendez_vous_id">

                    <div class="row mt-sm-4">
                        <div class="col-lg-12">

                            <div class="card-body">
                                
                                    <!-- Première ligne -->
                                    <div class="form-row">
                                        <div class="form-group col-md-4">
                                            <label>Motif du rendez-vous</label>

                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <div class="input-group-text">
                                                        <i class="fas fa-list-ol"></i>
                                                    </div>
                                                </div>

                                                <select onchange="getCalendarConf(this.value)" id="motif_rv" name="motif_rv" class="form-control" required>
                                                    <option></option>
                                                    <option value=1>Consultation</option>
                                                    <option value=2>Endoscopie digestive</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label>Date</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <div class="input-group-text">
                                                        <i class="fas fa-calendar-plus"></i>
                                                    </div>
                                                </div>
                                                <input type="text" id="date_rendezvous" name="date_rendezvous" class="form-control" onchange="getHeureRendezvous(this)" required>
                                            </div>
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label>Heure</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                <div class="input-group-text">
                                                    <i class="far fa-clock"></i>
                                                </div>
                                                </div>

                                                <select id="heure_rendezvous"  name="heure_rendezvous" class="form-control" required>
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
                                        </div>

                                    </div>
                                
                            </div>



                        </div>
                    </div>



                    <div class="form-group text-center buttonModification" style="display: none;">
                        <button onclick="closeView(event)" class="btn btn-lg btn-round btn-success">
                            Annuler
                        </button>
                        <button type="submit" id="submit-update-edit" style="display: none;"></button>
                        <button onclick="updateEdit(event)" class="btn btn-lg btn-round btn-warning">
                            Modifier 
                        </button>
                    </div>


                    <div class="form-group text-center buttonVisualisation">
                        <button onclick="closeView(event)" class="btn btn-lg btn-round btn-primary">
                            Terminer
                        </button>
                    </div>

                </form>
                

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
<script type="text/javascript" src="{{ asset('bootstrap-otika/bundles/jquery1.12.1/jquery-ui-1.12.1/jquery-ui.js') }}"></script>
<script type="text/javascript" src="{{ asset('bootstrap-otika/bundles/sweetalert/sweetalert.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('bootstrap-otika/bundles/izitoast/js/iziToast.min.js') }}"></script>



<!-- Page Specific JS File -->
<script type="text/javascript" src="{{ asset('bootstrap-otika/js/page/datatables.js') }}"></script>

<script type="text/javascript" src="{{ asset('bootstrap-otika/bundles/select2/dist/js/select2.full.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('bootstrap-otika/bundles/jquery-selectric/jquery.selectric.min.js') }}"></script>


<!-- Specific JS Files -->
<script type="text/javascript" src="{{ asset('asset/js/rendezvous/index.js') }}"></script>






<script>

    setTimeout(function(){
        $(".sidebar-menu .rendezvous-patient, .sidebar-menu .rendezvous-patient .menu-li-f").addClass("active");
        //Par défaut
        getRvConsultation();

        $('#date_rendezvous').attr('autocomplete', 'off'); 
    });

    function getRvConsultation(){
        datesToBeEnabled = [1, 4];

        $(function() {
            $.datepicker.setDefaults( $.datepicker.regional[ "fr" ] );
            
            $('#date_rendezvous').datepicker({
                closeText: "Fermer",
                prevText: "Précédent",
                nextText: "Suivant",
                currentText: "Aujourd'hui",
                monthNames: [ "Janvier", "Février", "Mars", "Avril", "Mai", "Juin",
                    "Juillet", "Août", "Septembre", "Octobre", "Novembre", "Décembre" ],
                monthNamesShort: [ "Janv.", "Févr.", "Mars", "Avr.", "Mai", "Juin",
                    "Juil.", "Août", "Sept.", "Oct.", "Nov.", "Méc." ],
                dayNames: [ "Dimanche", "Lundi", "Mardi", "Mercredi", "Jeudi", "Vendredi", "Samedi" ],
                dayNamesShort: [ "Dim.", "Lun.", "Mar.", "Mer.", "Jeu.", "Ven.", "Sam." ],
                dayNamesMin: [ "D","L","M","M","J","V","S" ],
                weekHeader: "Sem.",
                dateFormat: "DD - dd/mm/yy",
                firstDay: 1,
                isRTL: false,
                showMonthAfterYear: false,
                minDate: 1,
                maxDate: 90,
                showAnim : 'slide',
                changeMonth: false,
                changeYear: false, 

                beforeShowDay: function(date){
                    var day = date.getDay();
                    return [(datesToBeEnabled.indexOf(day) != -1)];
                },

            });
        });

    }

    function getRvEndoscopieDigestive(){
        datesToBeEnabled = [2, 3, 5];

        $(function() {
            $.datepicker.setDefaults( $.datepicker.regional[ "fr" ] );
            
            $('#date_rendezvous').datepicker({
                closeText: "Fermer",
                prevText: "Précédent",
                nextText: "Suivant",
                currentText: "Aujourd'hui",
                monthNames: [ "janvier", "février", "mars", "avril", "mai", "juin",
                    "juillet", "août", "septembre", "octobre", "novembre", "décembre" ],
                monthNamesShort: [ "janv.", "févr.", "mars", "avr.", "mai", "juin",
                    "juil.", "août", "sept.", "oct.", "nov.", "déc." ],
                dayNames: [ "dimanche", "lundi", "mardi", "mercredi", "jeudi", "vendredi", "samedi" ],
                dayNamesShort: [ "dim.", "lun.", "mar.", "mer.", "jeu.", "ven.", "sam." ],
                dayNamesMin: [ "D","L","M","M","J","V","S" ],
                weekHeader: "Sem.",
                dateFormat: "dd/mm/yy",
                firstDay: 1,
                isRTL: false,
                showMonthAfterYear: false,
                minDate: 1,
                maxDate: 90,
                showAnim : 'slide',
                changeMonth: true,
                changeYear: true,

                beforeShowDay: function(date){
                    var day = date.getDay();
                    return [(datesToBeEnabled.indexOf(day) != -1)];
                },

            });
        });

    }

    function getCalendarConf(id){
        $('#date_rendezvous').val("");
        if(id == 1){
            getRvConsultation();
        }else{
            getRvEndoscopieDigestive();
        }
    }

</script>

@endsection

