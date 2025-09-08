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

            <div class="form-row">
                
                <div class="col-12 col-md-6 col-lg-12">

                    <div class="card card-primary mb-2">
        
                        <div class="card-header">
                            <div class="icon-preview color-primary">
                                <i class="fas fa-table"></i>
                            </div>
                            <div class="title-header">
                                <h4><span>Tables à paramétrer</span></h4>
                            </div>
                        </div>
    
                        <div class="card-body">

                            <div class="form-row">
                                <div class="col-12 col-sm-12 col-md-3">
                                  <ul class="nav nav-pills flex-column" id="myTab4" role="tablist">
                                    <li class="nav-item">
                                      <a class="nav-link active" id="motifsconsultation-tab4" data-toggle="tab" href="#motifsconsultation4" role="tab"
                                        aria-controls="motifsconsultation" aria-selected="true" onclick="showListeParam('motifs-consultation-Datatable', 1);" >Motifs de consultation</a>
                                    </li>
                                    <li class="nav-item">
                                      <a class="nav-link" id="diagnostic-tab4" data-toggle="tab" href="#diagnostic4" role="tab"
                                        aria-controls="diagnostic" aria-selected="false" onclick="showListeParam('diagnostics-Datatable', 2);">Diagnostics</a>
                                    </li>
                                    <li class="nav-item">
                                      <a class="nav-link" id="analysesradiologiques-tab4" data-toggle="tab" href="#analysesradiologiques4" role="tab"
                                        aria-controls="contact" aria-selected="false">Analyses radiologiques</a>
                                    </li>
                                  </ul>
                                </div>
                                <div class="col-12 col-sm-12 col-md-9">
                                    <div class="tab-content no-padding" id="myTab2Content">
                                        <div class="tab-pane fade show active" id="motifsconsultation4" role="tabpanel" aria-labelledby="motifsconsultation-tab4">
                                            <div class="form-row">

                                                <div class="col-5">
                                                    <div class="form-group col-md-12">
                                                        <label>Nouveau motif</label>
                    
                                                        <div class="input-group">
                                                            <input class="form-control" id="inputNouvelElement1" type="text">
                                                        </div>

                                                        <div style="cursor: pointer; margin-top: 10px;">
                                                            <button class="btn btn-success add_button"
                                                                    onclick="ajouterNouvelElement('motifs-consultation-Datatable', 1);" title="Ajouter un champ">
                                                                Ajouter
                                                            </button>
                                                        </div>

                                                    </div>

                                                </div>

                                                <div class="col-7">
                                                    <div class="table-responsive" id="motifs-consultation-Datatable">
                                                        <table class="table table-striped table-hover data-table table-bordered table-sm-2 align-top" style="width:100%;">
                                                          <thead style="width: 100%">
                                                            <tr>
                                                                <th style="width: 90%">Désignation</th>
                                                                <th style="width: 10%">Options</th>
                                                            </tr>
                                                          </thead>
                                                          <tbody class="table-sm">
                                      
                                                          </tbody>
                                                        </table>
                                                      </div>
                                                </div>

                                            </div>
                                        </div>
                                        <div class="tab-pane fade" id="diagnostic4" role="tabpanel" aria-labelledby="diagnostic-tab4">
                                            <div class="form-row">

                                                <div class="col-5">
                                                    <div class="form-group col-md-12">
                                                        <label>Nouveau diagnostic</label>
                    
                                                        <div class="input-group">
                                                            <input class="form-control" id="inputNouvelElement2" type="text">
                                                        </div>

                                                        <div style="cursor: pointer; margin-top: 10px;">
                                                            <button class="btn btn-success add_button"
                                                                    onclick="ajouterNouvelElement('diagnostics-Datatable', 2);" title="Ajouter un champ">
                                                                Ajouter
                                                            </button>
                                                        </div>

                                                    </div>

                                                </div>

                                                <div class="col-7">
                                                    <div class="table-responsive" id="diagnostics-Datatable">
                                                        <table class="table table-striped table-hover data-table table-bordered table-sm-2 align-top" style="width:100%;">
                                                            <thead style="width: 100%">
                                                                <tr>
                                                                    <th style="width: 90%">Désignation</th>
                                                                    <th style="width: 10%">Options</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody class="table-sm">
                                        
                                                            </tbody>
                                                        </table>
                                                      </div>
                                                </div>

                                            </div>
                                        </div>
                                        <div class="tab-pane fade" id="analysesradiologiques4" role="tabpanel" aria-labelledby="analysesradiologiques-tab4">
                                            analyses - radiologiques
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
        $(".sidebar-menu .dropdown-menu .menu-li-c, .sidebar-menu .dropdown-muenu-b").addClass("active");

        //Affichage par défaut
        $('#motifsconsultation-tab4').trigger('click');
    });

    function showListeParam($idDiv, $id) {
        scriptAppelListeTable($idDiv, $id);
    }

    function ajouterNouvelElement($idDiv, $id){

        newElement = $.trim($('#inputNouvelElement'+$id).val());

        if(newElement){   

            swal({
                title: 'Etes vous sûr ?',
                text: "L'option de modification n'est pas encore dispo. Donc assurez-vous que les informations sont bien saisies !",
                icon: 'warning',
                buttons: true,
                dangerMode: true,
            })
            .then((willDelete) => {
                if (willDelete) {

                    $.ajax({
                        type: "GET",
                        url: route('parametrage.ajouterElementTable', $id),
                        data: {newElement: newElement, id: $id},
                        dataType: 'json',
                        success: function (data) {
                            console.log(data['param']);

                            $('#inputNouvelElement'+$id).val("");

                            //Raffraichir la liste
                            scriptAppelListeTable($idDiv, $id);

                            //Message de confirmation
                            settingIziToast();
                            iziToast.success({
                                title: 'Enregistrement réussi !',
                                message: "Element enregistré avec succès !",
                                position: 'topCenter',
                                icon: 'fas fa-check',
                            });
                        },
                        error: function (data) {
                            console.log('Error:', data.responseText);

                            //Message d'erreur d'enregistrement
                            settingIziToast();
                            iziToast.error({
                                title: "Echec de l'enregistrement !",
                                message: "L' élément n'a pas pu être enregistré !",
                                position: 'topCenter',
                                icon: 'fas fa-exclamation-triangle',
                            });
                        }
                    });

                } else {
                    swal('Enregistrement annulé !');
                }
            });

        }
    }

    function modifierElement(row){
        alert('modification non encore disponible');
        console.log(row);
    }


    function scriptAppelListeTable($idDiv, $id){
        $(function () { 
            $('.view-infos-dossier-patient-zone').toggle(false);
            $('#image_load_wainting').toggle(false);
            table = $('#'+$idDiv+' table').DataTable({
                language: {
                    processing:     "Traitement en cours...",
                    search:         "Rechercher&nbsp;:",
                    lengthMenu:    "_MENU_",
                    info:           "_START_ &agrave; _END_ sur _TOTAL_",
                    infoEmpty:      "0 &agrave; 0 sur 0",
                    infoFiltered:   "(filtr&eacute; de _MAX_ au total)",
                    infoPostFix:    "",
                    loadingRecords: "Chargement en cours...",
                    zeroRecords:    "Aucun patient &agrave; afficher",
                    emptyTable:     "Aucune donnée disponible",
                    paginate: {
                        first:      "Premier",
                        previous:   "<",
                        next:       ">",
                        last:       "Dernier"
                    },
                    aria: {
                        sortAscending:  ": activer pour trier la colonne par ordre croissant",
                        sortDescending: ": activer pour trier la colonne par ordre décroissant"
                    }
                },

                processing: true,
                serverSide: true,
                destroy: true, //Détruit l'objet pour qu'on puisse le recréer à nouveau
                ajax: route('parametrage.listeTables', $id),
                columns: [
                    {data: 'designation', name: 'designation'},
                    {data: 'action', name: 'action', orderable: false, searchable: false},
                ],
                columnDefs: [
                    { orderable: false, targets: 0 } //Ne pas ordonner
                ],

                bFilter: false, //Cacher le champ rechercher 
                bLengthChange : false,
                
            });
        });

    }

    function settingIziToast() {
        iziToast.settings({
            timeout: 4000, // default timeout
            resetOnHover: true,
            // icon: '', // icon class
            transitionIn: 'flipInY', //flipInX, flipInY
            transitionOut: 'fadeOutUp', // fadeOutUp, flipOutX, fadeOutDown
            position: 'topRight', // bottomRight, bottomLeft, topRight, topLeft, topCenter, bottomCenter, center
            //progressBarColor: 'rgb(0, 255, 184)',
            onOpen: function () {
            console.log('callback abriu!');
            },
            onClose: function () {
            console.log("callback fechou!");
            }
        });
    }


</script>


@endsection
