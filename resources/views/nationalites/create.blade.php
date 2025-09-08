<!-- Specific CSS Files -->
<link rel="stylesheet" href="{{ asset('asset/css/nationalite/create.css') }}">

<link rel="stylesheet" href="{{ asset('bootstrap-otika/bundles/select2/dist/css/select2.min.css') }}">
<link rel="stylesheet" href="{{ asset('bootstrap-otika/bundles/jquery-selectric/selectric.css') }}">

@extends('accueil.layout')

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
                            <div class="icon-class">CREEZ UNE NOUVELLE NATIONALITE</div>
                        </div>
                    </div>

                    <div class="card-body">
                      <form action="{{ route('nationalites.save') }}" method="POST">
                        @csrf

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

                        <div class="form-group text-center">
                            <button onclick="cancelCreate(event)" class="btn  btn-round btn-success">
                               Annuler
                            </button>
                            <button type="submit" class="btn  btn-round btn-warning">
                              Valider
                            </button>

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
    <script type="text/javascript" src="{{ asset('asset/js/nationalite/create.js') }}"></script>

    <script>
        setTimeout(function(){
            $(".sidebar-menu .nationalite, .sidebar-menu .nationalite .menu-li-a").addClass("active");
        });

    </script>

@endsection








