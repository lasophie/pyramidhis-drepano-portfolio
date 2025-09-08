<!-- Specific CSS Files -->
<link rel="stylesheet" href="{{ asset('asset/css/nationalite/index.css') }}">
<!-- General CSS Files -->
<link rel="stylesheet" href="{{ asset('bootstrap-otika/bundles/datatables/datatables.min.css') }}">
<link rel="stylesheet" href="{{ asset('bootstrap-otika/bundles/datatables/DataTables-1.10.16/css/dataTables.bootstrap4.min.css') }}">

<link rel="stylesheet" href="{{ asset('bootstrap-otika/bundles/select2/dist/css/select2.min.css') }}">
<link rel="stylesheet" href="{{ asset('bootstrap-otika/bundles/jquery-selectric/selectric.css') }}">

<link rel="stylesheet" href="{{ asset('bootstrap-otika/bundles/izitoast/css/iziToast.min.css') }}">

@extends('accueil.layout')


@section('content')

<!-- Main Content -->
<div class="main-content">
    <section class="section" style="margin-top: -40px;">
      <div class="section-body">
        <div class="row">


          <!-- LISTE DES DOSSIERS NATIONALITES -->
          <!-- LISTE DES DOSSIERS NATIONALITES -->
          <div class="col-12" >
            <div class="card">
              <div class="card-header-div">
                <div class="icon-container row">
                    <div class="icon-preview">
                        <i class="fas fa-list"></i>
                    </div>
                    <div class="icon-class">LISTE DES NATIONALITÉS</div>
                </div>
              </div>
              <div class="card-body">
                    <a href="{{ route('nationalites.create') }}" style="position: absolute; right: 450px; z-index: 1000;">
                    <button class="btn btn-success btn-icon icon-left" style="cursor: pointer !important;">
                        <i class="far fa-folder"></i> Nouvealle nationalité
                    </button>
                </a>
                <!-- a class="btn btn-success" href="javascript:void(0)" id="createNewBook"> Créer un nouveau dossier</a-->
                <div class="table-responsive">
                  <table class="table table-striped table-hover data-table table-bordered table-sm-2" style="width:100%;">
                    <thead>
                      <tr>
                        <th>Désignation</th>
                        <th>Nom pays</th>
                        <th>Code pays</th>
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



          <!-- INTERFACE DE MODIFICATION DU DOSSIER nationalite -->
          <!-- INTERFACE DE MODIFICATION DU DOSSIER nationalite -->
          <div class="col-12 col-md-6 col-lg-12" id="create-dossiers-nationalites-zone">
            <div class="card">

                <div class="card-header-div">
                    <div class="icon-container row">
                        <div class="icon-preview">
                            <i class="fas fa-edit"></i>
                        </div>
                        <div class="icon-class">MODIFIER LES INFOS DU NATIONALITE</div>
                    </div>
                </div>

                <div class="card-body">

                  <form id="form-edit-infos-nationalite">
                    @csrf

                    <input type="hidden" name="nationalite_id" id="nationalite_id">
                    <!-- Première ligne -->
                    <div class="form-row">
                        <div class="form-group col-md-4">
                            <label>Designation</label>
                            <input type="text" name="designation" id="designation" class="form-control" required>
                        </div>
                        <div class="form-group col-md-4">
                            <label>Nom Pays</label>
                            <input type="text" name="nom_pays" id="nom_pays" class="form-control" required>
                        </div>
                        <div class="form-group col-md-4">
                            <label>Code Pays</label>
                            <input type="text" name="code_pays" id="code_pays" class="form-control" required>
                        </div>

                    </div>



                    <input type="hidden" id="id-to-edit">
                    <div class="form-group text-center">
                        <button onclick="cancelEdit(event)" class="btn  btn-round btn-success">
                           Annuler
                        </button>
                        <button onclick="updateEdit(event)" class="btn  btn-round btn-warning">
                          Valider
                        </button>
                        <button type="submit" id="submit-update-edit" style="display: none;"></button>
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

<!-- Specific JS Files -->
<script type="text/javascript" src="{{ asset('asset/js/nationalite/index.js') }}"></script>



<script type="text/javascript" src="{{ asset('bootstrap-otika/bundles/sweetalert/sweetalert.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('bootstrap-otika/bundles/izitoast/js/iziToast.min.js') }}"></script>


<script>
    setTimeout(function(){
        $(".sidebar-menu .nationalite, .sidebar-menu .nationalite .menu-li-b").addClass("active");
    });

</script>


@endsection

