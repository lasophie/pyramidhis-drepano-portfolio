<?php

namespace App\Http\Controllers;

use App\Models\Admission;
use App\Models\Constante;
use App\Models\Consultation;
use App\Models\Motif;
use App\Models\ParametrableTable\Acte;
use GuzzleHttp\Client;
use Illuminate\Http\Request;
use DataTables;
use Illuminate\Support\Arr;
use App\Http\Resources\ConstanteResource;
use App\Http\Requests\ConstantePostRequest;
use App\Http\Requests\ConstantePatchRequest;
use App\Models\Bandelette;
use Illuminate\Support\Facades\DB;

class AdmissionController extends Controller
{
    public function dateFrench($date){
        if($date){
            return substr($date, 8, 2).'/'.substr($date, 5, 2).'/'.substr($date, 0, 4);
        }else{
            return '';
        }
	}

    /**
     * ===============================================
     * -----------------------------------------------
     * ===============================================
     */
    /**
     * Liste des dossiers patients
     */
    public function index(Request $request)
    {

        if ($request->ajax()) {
            $patientsNonAdmis = auth()->user()->patients()
            ->join('personnes','personnes.id', '=', 'patients.personne_id')
            ->join('adresses','adresses.id', '=', 'personnes.adresse_id')
            ->where('patients.user_id', '!=', null)
            ->where('personnes.user_id', '!=', null)
            ->whereNotIn('patients.id', function($q){
                $date = Date('Y-m-d');
                $q->select('patient_id')->from('admissions')->orWhere('date', '=', $date)
                ->where('user_id', '!=', null);
                //ajouter la clause dateRV >= dateActu
            })
            ->orWhereNotIn('patients.id', function($q){
                $date = Date('Y-m-d');
                $q->select('patient_id')->from('admissions')->orWhere('date', '=', $date)
                ->where('user_id', '!=', null);
                //ajouter la clause dateRV >= dateActu
            })
            ->select('patients.id as patient_id','personnes.id as personne_id', 'patients.*', 'personnes.*', 'adresses.*')
            ->orderByRaw('patient_id DESC')
            ->get();

            return Datatables::of($patientsNonAdmis)
                    ->addIndexColumn()
                    ->addColumn('numero_dossier', function($row){
                        return '<div class="col-numero_dossier">'.$row->numero_dossier.' </div>';
                    })
                    ->addColumn('nom', function($row){
                        return '<div class="col-nom"> '.$row->nom.' </div>';
                    })
                    ->addColumn('prenom', function($row){
                        return '<div class="col-prenom"> '.$row->prenom.' </div>';
                    })
                    ->addColumn('telephone_personnel', function($row){
                        return '<div class="col-telephone_personnel"> '.$row->telephone_personnel.' </div>';
                    })
                    ->addColumn('adresse', function($row){
                        return '<div class="col-adresse"> '.$row->village_ville.' </div>';
                    })
                    ->addColumn('action', function($row){

                            //&#39; pour les appostrophe en utf8
                            $row->adresse = str_replace("'", "&#39;", $row->adresse);

                            $btn  ="<div>";
                            $btn .= "<button type='button' class='btn btn-warning btn-sm' onclick='admettrePatient(".json_encode($row).")' data-toggle='tooltip' title='Admettre patient' style='margin-right: 5px;'><i class='fas fa-user'></i></button>";
                            //$btn .= "<button type='button' class='btn btn-warning btn-sm' onclick='edit(".json_encode($row).")' data-toggle='tooltip' title='Modifier' style='margin-right: 5px;'><i class='far fa-edit'></i></button>";
                            //$btn .= "<button type='button' class='btn btn-danger btn-sm deletePatient' data-id='".$row->id."' data-toggle='tooltip' title='Supprimer' ><i class='far fa-trash-alt'></i></button>";
                            $btn .="</div>";

                            //$btn .= '<script>$(".mt-height").parent().css({"background-color":"red", "margin-bottom":"125"});</script>';
                            return $btn;
                    })
                    ->rawColumns(['numero_dossier', 'nom', 'prenom', 'telephone_personnel', 'adresse','action'])
                    ->make(true);
        }

            return view('admissions.index');

    }

    /**
     * Liste des motifs de consultation
     */
    public function getListeMotifsConsultation()
    {

        $listMotifs = Motif::all();

        return response()->json([
            'isSuccess' => true,
            'listMotifs' => $listMotifs
        ]);
    }

    /**
     * Liste des actes
     */
    public function listActes()
    {
        $listActes = Acte::all();

        return response()->json([
            'isSuccess' => true,
            'listActes' => $listActes
        ]);
    }



    /**
     * Save données de l'adimission
     */

    public function save(Request $request)
{
    // Validation initiale
    $request->validate([
        'patient_id' => 'required',
        // 'duree_evolution_signes' => 'required',
        // 'type_consultation' => 'required',
    ]);

    $date = date('Y-m-d');
    $heure = date('H:i:s');

    // Crer ladmission
    $admission = new Admission();
    $admission->patient_id = $request->patient_id;
    $admission->type_consultation_id = $request->type_consultation_id;
    $admission->date = $date;
    $admission->heure = $heure;
    $admission->service_id = 1;
    $admission->type_admission_id = 1;

    if (!auth()->user()->admissions()->save($admission)) {
        return response()->json([
            'success' => false,
            'message' => 'Admission not added'
        ], 500);
    }

    // Créer la consultation
    $consultation = new Consultation();
    $consultation->admission_id = $admission->id;
    $consultation->medecin_id = auth()->id(); // je remplace la methode session('userData')->user_id;
    $consultation->date = $date;
    $consultation->heure = $heure;
    $consultation->fait = 0;

    if (!auth()->user()->consultations()->save($consultation)) {
        return response()->json([
            'success' => false,
            'message' => 'Consultation not added'
        ], 500);
    }

    // ajout constante
    if ($request->has('constantes')) {
        $constante = new Constante($request->constantes);
        $constante->consultation_id = $consultation->id;
        $constante->infirmier_id = auth()->id();

        if (!auth()->user()->constantes()->save($constante)) {
            return response()->json([
                'success' => false,
                'message' => "Impossible d'ajouter les constantes"
            ], 500);
        }
    }

    // ajou bandelette
    if ($request->has('bandelettes')) {
        $bandelette = new Bandelette($request->bandelettes);
        $bandelette->consultation_id = $consultation->id;

        if (!auth()->user()->bandelettes()->save($bandelette)) {
            return response()->json([
                'success' => false,
                'message' => "Impossible d'ajouter les bandelettes"
            ], 500);
        }
    }


    // Réponse finale
    return redirect()->route('admissions.index');

}

    /**
     * Liste des dossiers des patients déjà admis le jour-j
     */
    public function show(Request $request)
{
        if ($request->ajax()) {
        $date = Date('Y-m-d');
        $patientsAdmis = auth()->user()->patients()
        ->join('personnes','personnes.id', '=', 'patients.personne_id')
        ->join('adresses','adresses.id', '=', 'personnes.adresse_id')
        ->join('admissions','admissions.patient_id', '=', 'patients.id')
        ->join('consultations','consultations.admission_id', '=', 'admissions.id')
        // ->join('constantes','constantes.consultation_id', '=', 'consultations.id')

        ->select('patients.id as patient_id', 'patients.*', 'personnes.*', 'adresses.*', 'admissions.*', 'admissions.id as admission_id', 'admissions.motif as admission_motif', 'admissions.date as admission_date', 'admissions.heure as admission_heure', 'consultations.id as consultation_id', 'consultations.fait as fait')
        // ->select('patients.id as patient_id', 'patients.*', 'personnes.*', 'admissions.*', 'admissions.id as admission_id', 'admissions.motif as admission_motif', 'admissions.date as admission_date', 'admissions.heure as admission_heure' /*, 'consultations.id as consultation_id', 'consultations.fait as fait', 'constantes.*'*/)


        ->where('admissions.date', '=', $date)
        ->orWhere(function($query)
        {
            $date = Date('Y-m-d');
            $query->where('admissions.date', '=', $date);
            $query->where('patients.user_id', '!=', null);
            $query->where('personnes.user_id', '!=', null);
        })
        //->orderByRaw('fait ASC, admission_id ASC')
        ->orderByRaw('admission_id ASC')
        ->get();

            return Datatables::of($patientsAdmis)
                    ->addIndexColumn()
                    ->addColumn('numero_dossier', function($row){
                        return '<div class="col-numero_dossier">'.$row->numero_dossier.' </div>';
                    })
                    ->addColumn('nom', function($row){
                        return '<div class="col-nom"> '.$row->nom.' </div>';
                    })
                    ->addColumn('prenom', function($row){
                        return '<div class="col-prenom"> '.$row->prenom.' </div>';
                    })
                    ->addColumn('telephone_personnel', function($row){
                        return '<div class="col-telephone_personnel"> '.$row->telephone_personnel.' </div>';
                    })
                    ->addColumn('adresse', function($row){
                        return '<div class="col-adresse"> '.$row->village_ville.' </div>';
                    })
                    ->addColumn('action', function($row){

                        //&#39; pour les appostrophe en utf8
                        $row->adresse = str_replace("'", "&#39;", $row->adresse);
                        $row->duree_evolution_signes = str_replace("'", "&#39;", $row->duree_evolution_signes);
                        $fait = property_exists($row, 'fait') ? $row->fait : 0;
                        $btn  ="<div>";
                        $btn .= "<button type='button' class='btn btn-success btn-sm' onclick='updateAdmissionPatient(".json_encode($row).")' data-toggle='tooltip' title='Admettre patient' style='margin-right: 5px;'><i class='fas fa-user'></i></button>";
                        
                        if($fait != 1){
                            $btn .= "<button type='button' class='btn btn-danger btn-sm' onclick='deleteAdmission(".json_encode($row).")' data-toggle='tooltip' title='Supprimer admission' style='margin-left: 15px;'><i class='fas fa-trash'></i></button>";
                        }
                        
                        if($fait == 1){
                            $btn .= "<button type='button' class='btn btn-warning btn-sm' data-toggle='tooltip' data-placement='top' title='Déjà consulté' style='margin-left: 15px;'><i class='fas fa-check'></i></button>";
                        }
                        
                        $btn .="</div>";

                        return $btn;
                    })
                    ->rawColumns(['numero_dossier', 'nom', 'prenom', 'telephone_personnel', 'adresse','action'])
                    ->make(true);
        }
            return view('admissions.show');

    }

    /**
     * Suppression de l'admission
     */
    public function suppressionAdmission($id)
    {
        $admission = Admission::find($id);

        if (!$admission) {
            return response()->json(['isSuccess' => false, 'message' => 'Admission non trouvée'], 404);
        }

        $admission->delete();

        return response()->json(['isSuccess' => true, 'message' => 'Admission supprimée avec succès']);
    }


    /**
     * Liste des motifs de consultation && des bandelettes urinaires
     */
    public function listeMotifsConsultation($consultation_id)
    {
        $client = new Client();

        $response = $client->request('GET', env('APP_URL')."motifs_consultations/getListMotifsConsultationsEtBandelettes/".$consultation_id, [
            'headers' => $this->getHeaders()
        ]);

        $result = json_decode($response->getBody()->getContents());

        return response()->json(['isSuccess'=> 'true', 'result' => $result]);
    }


    public function update(Request $request)
    {
        $client = new Client();

        $consultation_id = $request['consultation_id'];
        $user_id = session('userData')->user_id;
        $type = session('userData')->type;

        
        //Profil secretaire
        //On ne modifie que le type de consultation 
        if($type == 1){
            $typeConsultation = array(); 
            $typeConsultation['type_consultation'] = $request['type_consultation'];
            $typeConsultation['admission_id'] = $request['admission_id'];
            
            $response = $client->request('POST', env('APP_URL')."motifs_consultations/updateTypeConsultationAdmission", [
                'form_params' => $typeConsultation,
                'headers' => $this->getHeaders()
            ]);
        }
        //Les autres profils modifie tous
        else{

            /* Modifier les constantes */
            /* Modifier les constantes */
            $dataConstantes = $request['constantes'];
            $dataConstantes ['infirmier_id'] = $user_id;

            $client->request('PUT', env('APP_URL')."constantes/".$consultation_id, [
                'form_params' => $dataConstantes,
                'headers' => $this->getHeaders()
            ]);

            /* Modifier les motifs de consultations - les bandelettes urinaires - durée des signe et le type de consultation */
            /* Modifier les motifs de consultations - les bandelettes urinaires - durée des signe et le type de consultation */
            $donnesMotifsEtBandelettes = array(
                'consultation_id' => $consultation_id,
                'list_motif_admissions' => $request['list_motif_admissions'],
                'bandelettes' => $request['bandelettes'],

                'duree_evolution_signes' => $request['duree_evolution_signes'],
                'type_consultation' => $request['type_consultation'],
                'admission_id' => $request['admission_id'],
            );

            $response = $client->request('POST', env('APP_URL')."motifs_consultations/updateMotifsConsultationsEtBandelettes/".$consultation_id, [
                'form_params' => $donnesMotifsEtBandelettes,
                'headers' => $this->getHeaders()
            ]);
            $response = json_decode($response->getBody()->getContents());


            if($type == 2){
                $medecin_id = session('userData')->user_id;
                //Ajouter que la consultation est effectuée au moins pour la prise des motifs de consultation
                $client->request('PUT', env('APP_URL')."consultations/".$consultation_id, [
                'form_params' => array('fait' => 1, 'medecin_id' => $medecin_id),
                    'headers' => $this->getHeaders()
                ]);
            }

        }

        

        return response()->json(['isSuccess'=> 'true', 'param' => $response]);
    }


}
