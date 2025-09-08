<!-- Specific CSS Files -->
<link rel="stylesheet" href="{{ asset('asset/css/dossier-patient/index.css') }}">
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


          <!-- LISTE DES DOSSIERS PATIENTS -->
          <!-- LISTE DES DOSSIERS PATIENTS -->
          <div class="col-12" id="list-dossiers-patients-zone">
            <div class="card">
              <div class="card-header-div">
                <div class="icon-container row">
                    <div class="icon-preview">
                        <i class="fas fa-list"></i>
                    </div>
                    <div class="icon-class">LISTE DES UTILISATEURS</div>
                </div>
              </div>
              <div class="card-body">
                <div class="table-responsive">
                  <table class="table table-striped table-hover data-table table-bordered table-sm-2" style="width:100%;">
                    <thead>
                      <tr>
                        <th>Prénom</th>
                        <th>Nom</th>
                        <th>Téléphone</th>
                        <th>Type (Rôle)</th>
                        <th>Login</th>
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

          <div class="col-12 col-md-6 col-lg-12" id="view-infos-patients-zone">
            <div class="card">

                <div class="card-header-div">
                    <div class="icon-container row">
                        <div class="icon-preview">
                            <i class="far fa-address-card"></i>
                        </div>
                        <div class="icon-class">INFOS DE L'UTILISATEUR</div>
                    </div>
                </div>


                <div class="row mt-sm-4">
                    <div class="author-box col-lg-3" >
                        <div class="author-box-center">
                            <img alt="image" src="{{ asset('asset/img/People-Doctor-Female-icon-1.png') }}" class="rounded-circle author-box-picture doctor-Female-icon" style="display: none;">
                            <img alt="image" src="{{ asset('asset/img/People-Doctor-Male-icon-1.png') }}" class="rounded-circle author-box-picture doctor-Male-icon" style="display: none;">
                            <img alt="image" src="{{ asset('asset/img/People-User-Female-icon-1.png') }}" class="rounded-circle author-box-picture user-Female-icon" style="display: none;">
                            <img alt="image" src="{{ asset('asset/img/People-User-Male-icon-1.png') }}" class="rounded-circle author-box-picture user-Male-icon" style="display: none;">

                            <div class="clearfix" style="padding-top: 10px;"></div>

                            <div class="author-box-name">
                                <a id="view_prenom_nom"></a>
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
                                    <p id="view_telephone_personnel" >Emily Smith</p>
                                </div>
                                <div class="col-md-3 col-6 b-r">
                                    <strong>Téléphone second.</strong>
                                    <br>
                                    <p id="view_telephone_secondaire">(123) 456 7890</p>
                                </div>

                                <div class="col-md-3 col-6  b-r">
                                    <strong>Date enregistrement</strong>
                                    <br>
                                    <p id="view_date_enregistrement"></p>
                                </div>

                                <div class="col-md-3 col-6 b-r">
                                    <strong>Date modification</strong>
                                    <br>
                                    <p id="view_date_modification" ></p>
                                </div>

                            </div>

                            <div class="row">

                                <div class="col-md-3 col-6 b-r">
                                    <strong>Login*</strong>
                                    <br>
                                    <p id="view_login">johndeo@example.com</p>
                                </div>
                                <div class="col-md-3 col-6">
                                    <strong>Type (Rôle)</strong>
                                    <br>
                                    <p id="view_type" ></p>
                                </div>

                            </div>



                            </div>

                        </div>
                        </div>
                    </div>

                </div>


                <div class="form-group text-center">
                    <button onclick="closeView(event)" class="btn  btn-round btn-success">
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
<script type="text/javascript" src="{{ asset('asset/js/accueil/show.js') }}"></script>



<script type="text/javascript" src="{{ asset('bootstrap-otika/bundles/sweetalert/sweetalert.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('bootstrap-otika/bundles/izitoast/js/iziToast.min.js') }}"></script>


<script>
    setTimeout(function(){
        $(".sidebar-menu .menu-li-b").addClass("active");
    });
</script>

{{-- <script>
    $(document).ready(function () {
        $('.data-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('accueil.show') }}",
            columns: [
                { data: 'prenom', name: 'prenom' },
                { data: 'nom', name: 'nom' },
                {
                    data: 'personne.telephone_personnel',
                    name: 'personne.telephone_personnel',
                    render: function(data, type, row) {
                        console.log('Telephone data:', data, row);
                        return data ? '<div class="col-telephone">' + data + '</div>' : '';
                    }
                },
                { data: 'type', name: 'type' },
                { data: 'email', name: 'email' },
                { data: 'action', name: 'action', orderable: false, searchable: false }
            ]
        });
    });
</script> --}}


@endsection

