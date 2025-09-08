@extends('accueil.layout')

@section('content')

<a href="{{ route('auth.logout') }}">Déconnexion</a>
<div class="row">
    <div class="col-lg-12 margin-tb">
        <div class="pull-left">
            <h2>Page d'accueil</h2>
        </div>
    </div> <br>
    {{ $token[0] }}
</div>

@endsection
