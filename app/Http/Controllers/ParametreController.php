<?php

namespace App\Http\Controllers;

use App\Models\CirconstanceDiagnostic;
use App\Models\Siege;
use App\Models\ParametrableTable\Adresse;
use App\Models\ParametrableTable\Ethnie;
use App\Models\ParametrableTable\GroupeSanguin;
use App\Models\ParametrableTable\NationaliteActuelle;
use App\Models\ParametrableTable\Profession;
use App\Models\ParametrableTable\Scolarite;
use App\Models\ParametrableTable\SituationMatrimoniale;
use App\Models\User;
use Illuminate\Http\Request;
// use GuzzleHttp\Client;
use DataTables;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Facade;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;


class ParametreController extends Controller
{


    /**
     * Liste des nationalites nationalites
     */
    public function indexNationalite(Request $request)
    {
        if ($request->ajax()) {
        $nationalites = auth()->user()->nationaliteActuelles()
        ->orWhere(function($query)
        {
            $query->where('nationalite_actuelles.user_id', '!=', null);
        })
        ->select('nationalite_actuelles.id as nationalite_id', 'nationalite_actuelles.*')
        ->orderByRaw('nationalite_id DESC')
        ->get();
        return Datatables::of($nationalites)
                ->addIndexColumn()
                ->addColumn('designation', function($row){
                    return '<div class="col-designation"> '.$row->designation.' </div>';
                })
                ->addColumn('nom_pays', function($row){
                    return '<div class="col-nom_pays"> '.$row->nom_pays.' </div>';
                })
                ->addColumn('code_pays', function($row){
                    return '<div class="col-code_pays"> '.$row->code_pays.' </div>';
                })
                ->addColumn('action', function($row){

                        //&#39; pour les appostrophe en utf8
                        // $row->adresse = str_replace(search: "'", "&#39;", $row->adresse);

                        $btn  ='<div>';
                        $btn .= "<button type='button' class='btn btn-warning btn-sm' onclick='editNationalite(".json_encode($row).")' data-toggle='tooltip' title='Modifier' style='margin-right: 5px;'><i class='far fa-edit'></i></button>";
                        // $btn .= "<button type='button' class='btn btn-success btn-sm' onclick='window.location.href=\"".route('nationalites.membreDeSaFamilles', ['code_famille' => $row->code_famille,'nationalite_id' =>$row->nationalite_id])."\"' data-placement='top' style='margin-right: 10px;'><i class='fas fa-users'></i></button>";

                        // $btn .= "<a href='".route('nationalites.membreDeSaFamilles', ['code_famille' => $row->code_famille, 'nationalite_id' => $row->id])."' class='btn btn-success btn-sm'><i class='fas fa-users'></i></a>";

                        //$btn .= "<button type='button' class='btn btn-danger btn-sm deletenationalite' data-id='".$row->id."' data-toggle='tooltip' title='Supprimer'><i class='far fa-trash-alt'></i></button>";
                        $btn .='</div>';

                        //$btn .= '<script>$(".mt-height").parent().css({"background-color":"red", "margin-bottom":"125"});</script>';
                        return $btn;
                })
                ->rawColumns(['designation', 'nom_pays', 'code_pays', 'action'])
                ->make(true);
        }

            return view('nationalites.index');
    }
    public function indexProfession(Request $request)
    {
        if ($request->ajax()) {
        $professions = auth()->user()->professions()
        ->orWhere(function($query)
        {
            $query->where('professions.user_id', '!=', null);
        })
        ->select('professions.id as profession_id', 'professions.*')
        ->orderByRaw('profession_id DESC')
        ->get();
        return Datatables::of($professions)
                ->addIndexColumn()
                ->addColumn('designation', function($row){
                    return '<div class="col-designation"> '.$row->designation.' </div>';
                })
                ->addColumn('action', function($row){

                        //&#39; pour les appostrophe en utf8
                        // $row->adresse = str_replace(search: "'", "&#39;", $row->adresse);

                        $btn  ='<div>';
                        $btn .= "<button type='button' class='btn btn-warning btn-sm' onclick='editProfession(".json_encode($row).")' data-toggle='tooltip' title='Modifier' style='margin-right: 5px;'><i class='far fa-edit'></i></button>";
                        // $btn .= "<button type='button' class='btn btn-success btn-sm' onclick='window.location.href=\"".route('nationalites.membreDeSaFamilles', ['code_famille' => $row->code_famille,'nationalite_id' =>$row->nationalite_id])."\"' data-placement='top' style='margin-right: 10px;'><i class='fas fa-users'></i></button>";

                        // $btn .= "<a href='".route('nationalites.membreDeSaFamilles', ['code_famille' => $row->code_famille, 'nationalite_id' => $row->id])."' class='btn btn-success btn-sm'><i class='fas fa-users'></i></a>";

                        $btn .= "<button type='button' class='btn btn-danger btn-sm deleteProfession' data-id='".$row->id."' data-toggle='tooltip' title='Supprimer'><i class='far fa-trash-alt'></i></button>";
                        $btn .='</div>';

                        //$btn .= '<script>$(".mt-height").parent().css({"background-color":"red", "margin-bottom":"125"});</script>';
                        return $btn;
                })
                ->rawColumns(['designation', 'action'])
                ->make(true);
        }

            return view('professions.index');
    }
    public function indexcirconstanceDiagnostic(Request $request)
    {
        if ($request->ajax()) {
        $circonstanceDiagnostics = auth()->user()->circonstanceDiagnostics()
        ->orWhere(function($query)
        {
            $query->where('circonstance_diagnostics.user_id', '!=', null);
        })
        ->select('circonstance_diagnostics.id as circonstanceDiagnostic_id', 'circonstance_diagnostics.*')
        ->orderByRaw('circonstanceDiagnostic_id DESC')
        ->get();
        return Datatables::of($circonstanceDiagnostics)
                ->addIndexColumn()
                ->addColumn('libelle', function($row){
                    return '<div class="col-libelle"> '.$row->libelle.' </div>';
                })
                ->addColumn('action', function($row){

                        //&#39; pour les appostrophe en utf8
                        // $row->adresse = str_replace(search: "'", "&#39;", $row->adresse);

                        $btn  ='<div>';
                        $btn .= "<button type='button' class='btn btn-warning btn-sm' onclick='editcirconstanceDiagnostic(".json_encode($row).")' data-toggle='tooltip' title='Modifier' style='margin-right: 5px;'><i class='far fa-edit'></i></button>";
                        // $btn .= "<button type='button' class='btn btn-success btn-sm' onclick='window.location.href=\"".route('nationalites.membreDeSaFamilles', ['code_famille' => $row->code_famille,'nationalite_id' =>$row->nationalite_id])."\"' data-placement='top' style='margin-right: 10px;'><i class='fas fa-users'></i></button>";

                        // $btn .= "<a href='".route('nationalites.membreDeSaFamilles', ['code_famille' => $row->code_famille, 'nationalite_id' => $row->id])."' class='btn btn-success btn-sm'><i class='fas fa-users'></i></a>";

                        $btn .= "<button type='button' class='btn btn-danger btn-sm deletecirconstanceDiagnostic' data-id='".$row->id."' data-toggle='tooltip' title='Supprimer'><i class='far fa-trash-alt'></i></button>";
                        $btn .='</div>';

                        //$btn .= '<script>$(".mt-height").parent().css({"background-color":"red", "margin-bottom":"125"});</script>';
                        return $btn;
                })
                ->rawColumns(['libelle', 'action'])
                ->make(true);
        }

            return view('circonstanceDiagnostics.index');
    }
        public function indexsiege(Request $request)
    {
        if ($request->ajax()) {
        $sieges = auth()->user()->sieges()
        ->orWhere(function($query)
        {
            $query->where('sieges.user_id', '!=', null);
        })
        ->select('sieges.id as siege_id', 'sieges.*')
        ->orderByRaw('siege_id DESC')
        ->get();
        return Datatables::of($sieges)
                ->addIndexColumn()
                ->addColumn('libelle', function($row){
                    return '<div class="col-libelle"> '.$row->libelle.' </div>';
                })
                ->addColumn('action', function($row){

                        //&#39; pour les appostrophe en utf8
                        // $row->adresse = str_replace(search: "'", "&#39;", $row->adresse);

                        $btn  ='<div>';
                        $btn .= "<button type='button' class='btn btn-warning btn-sm' onclick='editsiege(".json_encode($row).")' data-toggle='tooltip' title='Modifier' style='margin-right: 5px;'><i class='far fa-edit'></i></button>";
                        // $btn .= "<button type='button' class='btn btn-success btn-sm' onclick='window.location.href=\"".route('nationalites.membreDeSaFamilles', ['code_famille' => $row->code_famille,'nationalite_id' =>$row->nationalite_id])."\"' data-placement='top' style='margin-right: 10px;'><i class='fas fa-users'></i></button>";

                        // $btn .= "<a href='".route('nationalites.membreDeSaFamilles', ['code_famille' => $row->code_famille, 'nationalite_id' => $row->id])."' class='btn btn-success btn-sm'><i class='fas fa-users'></i></a>";

                        $btn .= "<button type='button' class='btn btn-danger btn-sm deletesiege' data-id='".$row->id."' data-toggle='tooltip' title='Supprimer'><i class='far fa-trash-alt'></i></button>";
                        $btn .='</div>';

                        //$btn .= '<script>$(".mt-height").parent().css({"background-color":"red", "margin-bottom":"125"});</script>';
                        return $btn;
                })
                ->rawColumns(['libelle', 'action'])
                ->make(true);
        }

            return view('sieges.index');
    }

    /**
     * Créer un nationalite nationalite
     */
    public function createNationalite()
    {

        return view('nationalites.create');
    }
        public function createProfession()
    {

        return view('professions.create');
    }

    /**
     * Funtion utile
     */
    public function fonctionsUtiles($type, $texte=null, $chaine=null)
    {
        /**
         * Pour les TEXTES
         */
        // Premières lettres des mots en Majuscule
        if($type == 1){
            return ucwords($texte);
        }

        // Toutes les lettres des mots en MAJUSCULE
        if($type == 2){
            return strtoupper($texte);
        }

        // Toutes les lettres des mots en minuscule
        if($type == 3){
            return strtolower($texte);
        }

    }


    public function saveNationalite(Request $request)
    {
        // 1. Validation
        $validator = Validator::make($request->all(), [
            'designation' => 'required',
            'nom_pays' => 'required',
            'code_pays' => 'required',
        ], [
            'designation.required' => 'La designation est obligatoire',
            'nom_pays.required' => 'Le nom du pays est obligatoire',
            'code_pays.required' => 'Le code du pays est obligatoire',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }



            // 3. Création du nationalite
            $nationalite = new NationaliteActuelle();

            $nationalite->designation = $request->designation;
            $nationalite->nom_pays = $request->nom_pays;
            $nationalite->code_pays = $request->code_pays;

            auth()->user()->nationaliteActuelles()->save($nationalite);

        // 4. Redirection avec succèeee
        return redirect()->route('nationalites.index')->with('success', 'nationalite créé avec succès.');
    }

public function updateNationalite($id)
{
    $param = request()->all();
    $infosnationalite = $param['infosnationalite'];

    // 2. Mise à jour du nationalite
    $nationalite = NationaliteActuelle::findOrFail($infosnationalite['nationalite_id']);

    $nationalite->save();

    return response()->json([
        'isSuccess' => true,
        'param' => $param,
    ]);
}

public function editNationalite($id)
{
    // On récupère la personne avec ses relations (ex: nationalite)
    $nationalite = NationaliteActuelle::findOrFail($id);

    return response()->json([
        'success' => true,
        'designation' => $nationalite->designation,
        'nom_pays' => $nationalite->nom_pays,
        'code_pays' => $nationalite->code_pays,
    ]);
}


public function updateProfession($id)
{
    $param = request()->all();
    $infosprofession = $param['infosprofession'];

    // 2. Mise à jour du nationalite
    $profession = Profession::findOrFail($infosprofession['profession_id']);

    $profession->save();

    return response()->json([
        'isSuccess' => true,
        'param' => $param,
    ]);
}
    public function savecirconstanceDiagnostic(Request $request)
    {
        // 1. Validation
        $validator = Validator::make($request->all(), [
            'libelle' => 'required',
        ], [
            'libelle.required' => 'Le libelle est obligatoire',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }



            // 3. Création du nationalite
            $circonstanceDiagnostic = new CirconstanceDiagnostic();

            $circonstanceDiagnostic->libelle = $request->libelle;

            auth()->user()->circonstanceDiagnostics()->save($circonstanceDiagnostic);

        // 4. Redirection avec succèeee
        return redirect()->route('circonstanceDiagnostics.index')->with('success', 'circonstanceDiagnostic créé avec succès.');
    }
public function editcirconstanceDiagnostic($id)
{
    // On récupère la personne avec ses relations (ex: nationalite)
$circonstanceDiagnostic = CirconstanceDiagnostic::findOrFail($id);

    return response()->json([
        'success' => true,
        'libelle' => $circonstanceDiagnostic->libelle,
    ]);
}
public function updatecirconstanceDiagnostic($id)
{
    $param = request()->all();
    $infoscirconstanceDiagnostic = $param['infoscirconstanceDiagnostic'];

    // 2. Mise à jour du nationalite
    $circonstanceDiagnostic = CirconstanceDiagnostic::findOrFail($infoscirconstanceDiagnostic['circonstanceDiagnostic_id']);

    $circonstanceDiagnostic->save();

    return response()->json([
        'isSuccess' => true,
        'param' => $param,
    ]);
}
    public function createcirconstanceDiagnostic()
    {

        return view('circonstanceDiagnostics.create');
    }





    public function saveProfession(Request $request)
    {
        // 1. Validation
        $validator = Validator::make($request->all(), [
            'designation' => 'required',
        ], [
            'designation.required' => 'La designation est obligatoire',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }



            // 3. Création du nationalite
            $profession = new Profession();

            $profession->designation = $request->designation;

            auth()->user()->professions()->save($profession);

        // 4. Redirection avec succèeee
        return redirect()->route('professions.index')->with('success', 'profession créé avec succès.');
    }
public function editProfession($id)
{
    // On récupère la personne avec ses relations (ex: nationalite)
$profession = Profession::findOrFail($id);

    return response()->json([
        'success' => true,
        'designation' => $profession->designation,
    ]);
}

    public function savesiege(Request $request)
    {
        // 1. Validation
        $validator = Validator::make($request->all(), [
            'libelle' => 'required',
        ], [
            'libelle.required' => 'Le libelle est obligatoire',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }



            // 3. Création du nationalite
            $siege = new Siege();

            $siege->libelle = $request->libelle;

            auth()->user()->sieges()->save($siege);

        // 4. Redirection avec succèeee
        return redirect()->route('sieges.index')->with('success', 'siege créé avec succès.');
    }
public function editsiege($id)
{
    // On récupère la personne avec ses relations (ex: nationalite)
$siege = Siege::findOrFail($id);

    return response()->json([
        'success' => true,
        'libelle' => $siege->libelle,
    ]);
}
public function updatesiege($id)
{
    $param = request()->all();
    $infossiege = $param['infossiege'];

    // 2. Mise à jour du nationalite
    $siege = Siege::findOrFail($infossiege['siege_id']);

    $siege->save();

    return response()->json([
        'isSuccess' => true,
        'param' => $param,
    ]);
}
    public function createsiege()
    {

        return view('sieges.create');
    }
    // public function delete($nationalite_id)
    // {
    //     $client = new Client();

    //     $client->request('DELETE', env('APP_URL')."personnes/".$nationalite_id, [
    //         'headers' => $this->getHeaders()
    //     ]);
    //     // $client->request('DELETE', env('APP_URL')."socioDemographies/".$nationalite_id, [
    //     //     'headers' => $this->getHeaders()
    //     // ]);

    //     return response()->json(['isSuccess'=> 'true', 'nationalite_id' => $nationalite_id]);
    // }

    /**
     * GESTION DES LISTES PARAMETRABLES
     *
     */


 

}
