<?php

namespace App\Http\Controllers;

use App\Models\Admission;
use App\Models\Bandelette;
use App\Models\CirconstanceDiagnostic;
use App\Models\Constante;
use App\Models\Consultation;
use App\Models\ConsultationDiagnostic;
use App\Models\AntecedentMedicalPersonnel;
use App\Models\AntecedentMedicalfamilial;
use App\Models\AntecedentGynecoObstetrical;
use App\Models\PatientVaccin;
use App\Models\GroupeSanguin;
use App\Models\Medicament;
use App\Models\Personne;
use App\Models\ParentDrepano;
use App\Models\OrdonnancesMedicament;
use App\Models\Patient;
use App\Models\CategorieAllergie;
use App\Models\Allergie;
use App\Models\AntecedentChirurgie;
use App\Models\AntecedentComplication;
use App\Models\AntecedentCvo;
use App\Models\AntecedentHospitalisation;
use App\Models\AntecedentTraitement;
use App\Models\AntecedentTransfusion;
use App\Models\Electrophorese;
use App\Models\EtatGeneral;
use App\Models\ExamenOphtalmo;
use App\Models\ExamenPhysique;
use App\Models\ExamenRadio;
use App\Models\Ferritinemie;
use App\Models\Grsh;
use App\Models\Hemogramme;
use App\Models\Microalbuminurie;
use App\Models\PatientAllergie;
use App\Models\Transaminase;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;


use Illuminate\Support\Facades\Auth;
use Illuminate\Http\JsonResponse;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use DataTables;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Exceptions\HttpResponseException;

class ConsultationController extends Controller
{

    public function dateFrench($date)
    {
        if ($date) {
            return substr($date, 8, 2) . '/' . substr($date, 5, 2) . '/' . substr($date, 0, 4);
        } else {
            return '';
        }
    }
    public function dateEnglish($date)
    {
        if ($date) {
            $nouv_date = substr($date, 6, 4) . '-' . substr($date, 3, 2) . '-' . substr($date, 0, 2);
            return $nouv_date;
        } else {
            return '';
        }
    }
    public function decouperTimeHm($time)
    {
        $time = substr($time, 0, 5);
        return $time;
    }
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $date = Date('Y-m-d');
            $patientsAdmis = auth()->user()->patients()
                ->join('personnes', 'personnes.id', '=', 'patients.personne_id')
                ->join('adresses', 'adresses.id', '=', 'personnes.adresse_id')
                ->join('admissions', 'admissions.patient_id', '=', 'patients.id')
                ->join('consultations', 'consultations.admission_id', '=', 'admissions.id')
                // ->leftJoin('constantes', 'constantes.consultation_id', '=', 'consultations.id')
                // ->leftJoin('consultation_diagnostics', 'consultation_diagnostics.consultation_id', '=', 'consultations.id')

                // ->leftJoin('constantes','constantes.consultation_id', '=', 'consultations.id')
                // ->leftJoin('bandelettes','bandelettes.consultation_id', '=', 'consultations.id')


                ->select('patients.id as patient_id', 'patients.*', 'personnes.*', 'adresses.*', 'admissions.*', 'admissions.id as admission_id', 'admissions.motif as admission_motif', 'admissions.date as admission_date', 'admissions.heure as admission_heure', 'consultations.id as consultation_id', 'consultations.fait as fait',)
                // ->select('patients.id as patient_id', 'patients.*', 'personnes.*', 'admissions.*', 'admissions.id as admission_id', 'admissions.motif as admission_motif', 'admissions.date as admission_date', 'admissions.heure as admission_heure' /*, 'consultations.id as consultation_id', 'consultations.fait as fait', 'constantes.*'*/)


                ->where('admissions.date', '=', $date)
                ->orWhere(function ($query) {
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
                ->addColumn('numero_dossier', function ($row) {
                    return '<div class="col-numero_dossier">' . $row->numero_dossier . ' </div>';
                })
                ->addColumn('nom', function ($row) {
                    return '<div class="col-nom"> ' . $row->nom . ' </div>';
                })
                ->addColumn('prenom', function ($row) {
                    return '<div class="col-prenom"> ' . $row->prenom . ' </div>';
                })
                ->addColumn('age', function ($row) {
                    return '<div class="col-age"> ' . $row->age . ' </div>';
                })
                ->addColumn('telephone_personnel', function ($row) {
                    return '<div class="col-telephone_personnel"> ' . $row->telephone_personnel . ' </div>';
                })
                ->addColumn('adresse', function ($row) {
                    return '<div class="col-adresse"> ' . $row->village_ville . ' </div>';
                })
                ->addColumn('action', function ($row) {

                    //&#39; pour les appostrophe en utf8
                    $row->adresse = str_replace("'", "&#39;", $row->adresse);
                    $row->duree_evolution_signes = str_replace("'", "&#39;", $row->duree_evolution_signes);
                    $fait = property_exists($row, 'fait') ? $row->fait : 0;
                    $btn  = "<div>";
                    $btn .= "<button type='button' class='btn btn-success btn-sm' onclick='ouvrirDossier(" . json_encode($row) . ")' data-toggle='tooltip' data-placement='top' title='Ouvrir dossier' style='margin-right: 15px;'><i class='fas fa-folder-open'></i></button>";

                    // if($fait != 1){
                    //     $btn .= "<button type='button' class='btn btn-danger btn-sm' onclick='deleteAdmission(".json_encode($row).")' data-toggle='tooltip' title='Supprimer admission' style='margin-left: 15px;'><i class='fas fa-trash'></i></button>";
                    // }

                    if ($fait == 1) {
                        $btn .= "<button type='button' class='btn btn-warning btn-sm' data-toggle='tooltip' data-placement='top' title='DÃƒÂ©jÃƒÂ  consultÃƒÂ©' style='margin-left: 15px;'><i class='fas fa-check'></i></button>";
                    }

                    $btn .= "</div>";

                    return $btn;
                })
                ->rawColumns(['numero_dossier', 'nom', 'prenom', 'age', 'telephone_personnel', 'adresse', 'action'])
                ->make(true);
        }

        $groupesSanguins = GroupeSanguin::all();
        $liensFamiliaux = \App\Models\LienFamilial::all();
        // Charger le patient si un patient_id est fourni (après redirection)
        $patient = $request->query('patient_id') ? Patient::with('allergies.allergie.categorieAllergie')->find($request->query('patient_id')) : null;
        $categories = CategorieAllergie::all();
        // Récupérer la valeur stockée en session
        $antecedents_allergiques_personnels = session('antecedents_allergiques_personnels');




        return view('consultations.index', compact('liensFamiliaux', 'groupesSanguins', 'patient', 'categories', 'antecedents_allergiques_personnels'));
    }
    public function show(Request $request)
    {
        if ($request->ajax()) {
            $date = Date('Y-m-d');
            $patientsAdmis = auth()->user()->patients()
                ->join('personnes', 'personnes.id', '=', 'patients.personne_id')
                ->join('adresses', 'adresses.id', '=', 'personnes.adresse_id')
                ->join('admissions', 'admissions.patient_id', '=', 'patients.id')
                ->join('consultations', 'consultations.admission_id', '=', 'admissions.id')
                // ->join('constantes','constantes.consultation_id', '=', 'consultations.id')

                ->select('patients.id as patient_id', 'patients.*', 'personnes.*', 'adresses.*', 'admissions.*', 'admissions.id as admission_id', 'admissions.motif as admission_motif', 'admissions.date as admission_date', 'admissions.heure as admission_heure', 'consultations.id as consultation_id', 'consultations.fait as fait')
                // ->select('patients.id as patient_id', 'patients.*', 'personnes.*', 'admissions.*', 'admissions.id as admission_id', 'admissions.motif as admission_motif', 'admissions.date as admission_date', 'admissions.heure as admission_heure' /*, 'consultations.id as consultation_id', 'consultations.fait as fait', 'constantes.*'*/)


                ->where('admissions.date', '=', $date)
                ->orWhere(function ($query) {
                    $date = Date('Y-m-d');
                    // $query->where('admissions.date', '=', $date);
                    $query->where('patients.user_id', '!=', null);
                    $query->where('personnes.user_id', '!=', null);
                })
                //->orderByRaw('fait ASC, admission_id ASC')
                ->orderByRaw('admission_id ASC')
                ->get();

            return Datatables::of($patientsAdmis)
                ->addIndexColumn()
                ->addColumn('numero_dossier', function ($row) {
                    return '<div class="col-numero_dossier">' . $row->numero_dossier . ' </div>';
                })
                ->addColumn('nom', function ($row) {
                    return '<div class="col-nom"> ' . $row->nom . ' </div>';
                })
                ->addColumn('prenom', function ($row) {
                    return '<div class="col-prenom"> ' . $row->prenom . ' </div>';
                })
                ->addColumn('date_naissance', function ($row) {
                    return '<div class="col-date-naissance"> ' . $this->dateFrench($row->date_naissance) . ' </div>';
                })
                ->addColumn('adresse', function ($row) {
                    return '<div class="col-adresse"> ' . $row->village_ville . ' </div>';
                })
                ->addColumn('action', function ($row) {

                    //&#39; pour les appostrophe en utf8
                    $row->adresse = str_replace("'", "&#39;", $row->adresse);
                    $row->duree_evolution_signes = str_replace("'", "&#39;", $row->duree_evolution_signes);
                    $fait = property_exists($row, 'fait') ? $row->fait : 0;
                    $btn  = "<div>";
                    $btn .= "<button type='button' class='btn btn-success btn-sm' onclick='ouvrirDossier(" . json_encode($row) . ")' data-toggle='tooltip' data-placement='top' title='Ouvrir dossier' style='margin-right: 15px;'><i class='fas fa-folder-open'></i></button>";

                    // if($fait != 1){
                    //     $btn .= "<button type='button' class='btn btn-danger btn-sm' onclick='deleteAdmission(".json_encode($row).")' data-toggle='tooltip' title='Supprimer admission' style='margin-left: 15px;'><i class='fas fa-trash'></i></button>";
                    // }

                    if ($fait == 1) {
                        $btn .= "<button type='button' class='btn btn-warning btn-sm' data-toggle='tooltip' data-placement='top' title='DÃƒÂ©jÃƒÂ  consultÃƒÂ©' style='margin-left: 15px;'><i class='fas fa-check'></i></button>";
                    }

                    $btn .= "</div>";

                    return $btn;
                })
                ->rawColumns(['numero_dossier', 'nom', 'prenom', 'date_naissance', 'adresse', 'action'])
                ->make(true);
        }
        return view('consultations.show');
    }

    public function editInfosConsultation($id)
    {
        try {
            $consultation = Consultation::with([
                'constante',
                'bandelette',
                'admission.typeConsultation',
                'patient',
                'etatGeneral',
                'examenPhysique',
                'hemogramme',
                'electrophorese',
                'transaminase',
                'microalbuminurie',
                'ferritinemie',
                'grsh',
                'examenophtalmo'
            ])->findOrFail($id);

            $diagnostic = $consultation->diagnostic;

            return response()->json([
                'success' => true,
                'consultation_id' => $consultation->id,
                'patient_id' => optional($consultation->patient)->id,
                'admission_id' => $consultation->admission_id,
                'constante_id' => optional($consultation->constante)->id,
                'bandelette_id' => optional($consultation->bandelette)->id,
                'type_consultation_id' => optional($consultation->admission->typeConsultation)->id,
                'circonstance_diagnostic_id' => $consultation->circonstance_diagnostic_id,
                'autre_circonstance_diagnostic' => $consultation->autre_circonstance_diagnostic,

                'constante' => [
                    'poids' => optional($consultation->constante)->poids,
                    'taille' => optional($consultation->constante)->taille,
                    'temperature' => optional($consultation->constante)->temperature,
                    'pression_arterielle_max' => optional($consultation->constante)->pression_arterielle_max,
                    'pression_arterielle_min' => optional($consultation->constante)->pression_arterielle_min,
                    'pouls' => optional($consultation->constante)->pouls,
                    'frequence_respiratoire' => optional($consultation->constante)->frequence_respiratoire,
                    'glycemie_capillaire' => optional($consultation->constante)->glycemie_capillaire,
                ],

                'bandelette' => [
                    'sucre' => optional($consultation->bandelette)->sucre,
                    'albumine' => optional($consultation->bandelette)->albumine,
                    'corps_cetonique' => optional($consultation->bandelette)->corps_cetonique,
                ],

                'typeConsultation' => optional($consultation->admission->typeConsultation) ? [
                    'id' => optional($consultation->admission->typeConsultation)->id,
                    'libelle' => optional($consultation->admission->typeConsultation)->libelle,
                ] : null,
                'etat_general'  => [
                    'paleur'        => optional($consultation->etatGeneral)->paleur,
                    'icteur'        => optional($consultation->etatGeneral)->icteur,
                    'cvo'           => optional($consultation->etatGeneral)->cvo,
                    'fievre'        => optional($consultation->etatGeneral)->fievre,
                    'splenomegalie' => optional($consultation->etatGeneral)->splenomegalie,
                    'hepatomegalie' => optional($consultation->etatGeneral)->hepatomegalie,
                ],
                'examen_physique'  => [
                    'libelle'        => optional($consultation->examenPhysique)->libelle,
                ],
                'hemogramme'  => [
                    'date_hemogramme'        => optional($consultation->hemogramme)->date_hemogramme,
                    'hb'                     => optional($consultation->hemogramme)->hb,
                    'ccmh'                   => optional($consultation->hemogramme)->ccmh,
                    'tcmh'                   => optional($consultation->hemogramme)->tcmh,
                    'gr'                     => optional($consultation->hemogramme)->gr,
                    'gb'                     => optional($consultation->hemogramme)->gb,
                    'pnnva'                  => optional($consultation->hemogramme)->pnnva,
                    'pnn'                    => optional($consultation->hemogramme)->pnn,
                    'vgm'                    => optional($consultation->hemogramme)->vgm,
                    'taux_reticylocytes'     => optional($consultation->hemogramme)->taux_reticylocytes,
                    'pl'                     => optional($consultation->hemogramme)->pl,
                ],

                'electrophorese'  => [
                    'date_electrophorese'        => optional($consultation->electrophorese)->date_electrophorese,
                    'hbs'                        => optional($consultation->electrophorese)->hbs,
                    'hbc'                        => optional($consultation->electrophorese)->hbc,
                    'hba1'                       => optional($consultation->electrophorese)->hba1,
                    'hba2'                       => optional($consultation->electrophorese)->hba2,
                    'hbf'                        => optional($consultation->electrophorese)->hbf,
                    'conclusion_electrophorese'  => optional($consultation->electrophorese)->conclusion_electrophorese,
                ],

                'transaminase'  => [
                    'date_transaminase'        => optional($consultation->transaminase)->date_transaminase,
                    'asat'                        => optional($consultation->transaminase)->asat,
                    'alat'                        => optional($consultation->transaminase)->alat,

                ],

                'microalbuminurie'  => [
                    'date_microalbuminurie'        => optional($consultation->microalbuminurie)->date_microalbuminurie,
                    'uree'                        => optional($consultation->microalbuminurie)->uree,
                    'creatine'                        => optional($consultation->microalbuminurie)->creatine,

                ],

                'ferritinemie'  => [
                    'date_ferritinemie'        => optional($consultation->ferritinemie)->date_ferritinemie,
                    'ferritine'                => optional($consultation->ferritinemie)->ferritine,

                ],

                'grsh'  => [
                    'date_gsrh'                 => optional($consultation->grsh)->date_gsrh,
                    //'groupe_sanguin_id'         => optional($consultation->grsh)->groupe_sanguin_id,

                ],

                'examenophtalmo'  => [
                    'date_ophtalmo'              => optional($consultation->examenophtalmo)->date_ophtalmo,
                    'resultat_ophtalmo'          => optional($consultation->examenophtalmo)->resultat_ophtalmo,
                    'conclusion_ophtalmo'        => optional($consultation->examenophtalmo)->conclusion_ophtalmo,

                ],

            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du chargement des informations.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }



    public function updateMotifConsultations(Request $request, $id)
    {
        try {
            // 1. Validation de base


            // 2. RÃƒÂ©cupÃƒÂ©ration de la consultation
            $param = request()->all();

            $infosConstante = $param['infosConstante'];
            $infosBandelette = $param['infosBandelette'];
            $infosAdmission = $param['infosAdmission'];

            $consultation = Consultation::with(['constante', 'bandelette', 'admission'])->findOrFail($id);
            $consultation->save();

            // Mise ÃƒÂ  jour des constantes
            if ($consultation->constante) {
                $consultation->constante->update($infosConstante);
            }

            // Mise ÃƒÂ  jour de la bandelette
            if ($consultation->bandelette) {
                $consultation->bandelette->update($infosBandelette);
            }

            // // Mise ÃƒÂ  jour de lÃ¢â‚¬â„¢admission (depuis consultation)
            if ($consultation->admission) {
                $consultation->admission->update($infosAdmission);
            }

            // 7. Enregistrement

            return response()->json([
                'message' => 'Mise ÃƒÂ  jour rÃƒÂ©ussie.',
                'param' => $param
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erreur lors de la mise ÃƒÂ  jour.',
                'error' => $e->getMessage()
            ], 500);
        }
    }




    /**
     * Enregistrement des circonstances de diagnostics.
     */
    public function storeCirconstanceDiagnostic(Request $request)
    {
        $validated = $request->validate([
            'patient_id' => 'required|integer|exists:patients,id',
            'admission_id' => 'required|integer|exists:admissions,id',
            'consultation_id' => 'nullable|integer|exists:consultations,id',
            'circonstance_diagnostic_id' => 'nullable|integer',

            'autre_circonstance_diagnostic' => 'nullable|string',
        ]);

        // dd($request->all());
        $validated['user_id'] = auth()->id();


        $consultation = \App\Models\Consultation::updateOrCreate(
            ['id' => $request->input('consultation_id')],
            $validated
        );


        return response()->json([
            'success' => true,
            'message' => 'DonnÃƒÂ©es enregistrÃƒÂ©es',
            'data' =>  $consultation,
        ]);
    }

    //  Enregistrement des antécédents médicaux personnels 

    public function storeAntecedentMedicalpersonnel(Request $request)
    {
        $donnees = $request->input('antecedents', []);
        $patientId = $request->input('patient_id');

        foreach ($donnees as $data) {
            $data['patient_id'] = $data['patient_id'] ?? $patientId;

            $validator = Validator::make($data, [
                'maladie_id' => 'required|exists:maladies,id',
                'date_diagnostic' => 'nullable|date',
                'annee_diagnostic' => 'nullable|digits:4|integer',
                'age_diagnostic' => 'nullable|integer|min:0',
                'preuve' => 'nullable|boolean',
                'patient_id' => 'required|exists:patients,id',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Erreur de validation',
                    'errors' => $validator->errors()
                ], 422);
            }

            AntecedentMedicalPersonnel::updateOrCreate(
                ['id' => $data['id'] ?? null],
                [
                    'patient_id'       => $data['patient_id'],
                    'maladie_id'       => $data['maladie_id'],
                    'date_diagnostic'  => $data['date_diagnostic'] ?? null,
                    'annee_diagnostic' => $data['annee_diagnostic'] ?? null,
                    'age_diagnostic'   => $data['age_diagnostic'] ?? null,
                    'preuve'           => filter_var($data['preuve'] ?? false, FILTER_VALIDATE_BOOLEAN),
                    'user_id'          => auth()->id(),
                ]
            );
        }

        return response()->json([
            'success' => true,
            'message' => 'Antécédents médicaux enregistrés avec succès.'
        ]);
    }

    public function getAntecedentsMedicauxPersonnels(Request $request, $patientId)
    {
        $antecedents = AntecedentMedicalPersonnel::where('patient_id', $patientId)->with('maladie')->get();

        return response()->json([
            'success' => true,
            'data' => $antecedents
        ]);
    }

    public function deleteAntecedentMedicalPersonnel($id)
    {
        $antecedent = AntecedentMedicalPersonnel::findOrFail($id);
        $antecedent->delete();

        return response()->json([
            'success' => true,
            'message' => 'Antécédent supprimé avec succès.'
        ]);
    }


    public function storeAntecedentMedicalfamilial(Request $request)
    {
        $donnees = $request->input('antecedents', []);
        $patientId = $request->input('patient_id');

        foreach ($donnees as $data) {
            $data['patient_id'] = $data['patient_id'] ?? $patientId;

            $validator = Validator::make($data, [
                'maladie_id' => 'required|exists:maladies,id',
                'patient_id' => 'required|exists:patients,id',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Erreur de validation',
                    'errors' => $validator->errors()
                ], 422);
            }

            AntecedentMedicalfamilial::updateOrCreate(
                ['id' => $data['id'] ?? null],
                [
                    'maladie_id' => $data['maladie_id'],
                    'patient_id' => $data['patient_id'],
                    'user_id' => auth()->id(),


                ]
            );
        }

        return response()->json([
            'success' => true,
            'message' => 'Ant&eacute;c&eacute;ents familiaux enregistr&eacute;s avec succ&egrave;s.'
        ]);
    }
    public function getAntecedentsMedicauxFamiliaux(Request $request, $patientId)
    {
        $antecedents = AntecedentMedicalfamilial::where('patient_id', $patientId)->with('maladie')->get();

        return response()->json([
            'success' => true,
            'data' => $antecedents
        ]);
    }

    public function deleteAntecedentMedicalfamilial($id)
    {
        $antecedent = AntecedentMedicalfamilial::findOrFail($id);
        $antecedent->delete();

        return response()->json([
            'success' => true,
            'message' => 'Antécédent familial supprimé avec succès.'
        ]);
    }


    //  Enregistrement des antécédents vaccins 

    public function storeAntecedentVaccin(Request $request)
    {
        $donnees = $request->input('antecedentsvac', []);
        $patientId = $request->input('patient_id');
        Log::info('Payload reçu', $donnees);

        foreach ($donnees as $data) {
            $data['patient_id'] = $data['patient_id'] ?? $patientId;

            $validator = Validator::make($data, [
                'id'         => 'nullable|exists:patient_vaccins,id',
                'vaccin_id'  => 'required|exists:vaccins,id',
                'a_jour'     => 'nullable|boolean',
                'patient_id' => 'required|exists:patients,id',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Erreur de validation',
                    'errors'  => $validator->errors()
                ], 422);
            }


            PatientVaccin::updateOrCreate(
                [
                    'id' => $data['id'] ?? null,
                ],
                [
                    'patient_id' => $data['patient_id'],
                    'vaccin_id'  => $data['vaccin_id'],
                    'a_jour'     => filter_var($data['a_jour'] ?? false, FILTER_VALIDATE_BOOLEAN),
                    'user_id'    => auth()->id(),
                ]
            );
        }

        return response()->json([
            'success' => true,
            'message' => 'Vaccins enregistrés avec succès.'
        ]);
    }




    public function getAntecedentsVaccins(Request $request, $patientId)
    {
        $vaccins = PatientVaccin::where('patient_id', $patientId)->with('vaccin')->get();

        return response()->json([
            'success' => true,
            'data' => $vaccins
        ]);
    }

    public function deleteAntecedentVaccin($id)
    {
        try {
            $vaccin = PatientVaccin::findOrFail($id);
            $vaccin->delete();

            return response()->json([
                'success' => true,
                'message' => 'Vaccin supprimé avec succès.'
            ]);
        } catch (\Exception $e) {
            Log::error('Erreur dans deleteAntecedentVaccin', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue lors de la suppression.'
            ], 500);
        }
    }

    public function storeAntecedentChirurgie(Request $request)
    {
        $donnees = $request->input('antecedentschirurgie', []);
        $patientId = $request->input('patient_id');

        foreach ($donnees as $data) {
            $data['patient_id'] = $data['patient_id'] ?? $patientId;

            $validator = Validator::make($data, [
                'chirurgie_id' => 'required|exists:chirurgies,id',
                'date_chirurgie' => 'nullable|date',
                'patient_id' => 'required|exists:patients,id',
                'autre_antecedent_chirurgie' => 'nullable|string',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Erreur de validation',
                    'errors' => $validator->errors()
                ], 422);
            }

            AntecedentChirurgie::updateOrCreate(
                ['id' => $data['id'] ?? null],
                [
                    'patient_id' => $data['patient_id'],
                    'chirurgie_id' => $data['chirurgie_id'],
                    'date_chirurgie' => $data['date_chirurgie'] ?? null,
                    'autre_antecedent_chirurgie' => $data['autre_antecedent_chirurgie'] ?? null,
                    'user_id' => auth()->id(),
                ]
            );
        }

        return response()->json([
            'success' => true,
            'message' => 'Antécédents chirurgicaux enregistrés avec succès.'
        ]);
    }

    public function getAntecedentsChirurgies(Request $request, $patientId)
    {
        $chirurgies = AntecedentChirurgie::where('patient_id', $patientId)->with('chirurgie')->get();

        return response()->json([
            'success' => true,
            'data' => $chirurgies
        ]);
    }

    public function deleteAntecedentChirurgie($id)
    {
        $chirurgies = AntecedentChirurgie::findOrFail($id);
        $chirurgies->delete();

        return response()->json([
            'success' => true,
            'message' => 'Antécédent supprimé avec succès.'
        ]);
    }

    public function storeAntecedentGyneco(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'patient_id'          => 'required|exists:patients,id',
            'nb_grossesse'        => 'nullable|integer|min:0',
            'parite'              => 'nullable|integer|min:0',
            'nb_enfants_vivants'  => 'nullable|integer|min:0',
            'nb_enfants_decedes'  => 'nullable|integer|min:0',
            'nb_fausses_couches'  => 'nullable|integer|min:0',
            'nb_avortements'      => 'nullable|integer|min:0',
            'age_menarche'        => 'nullable|integer|min:0',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors'  => $validator->errors()
            ], 422);
        }


        AntecedentGynecoObstetrical::updateOrCreate(
            ['patient_id' => $request->patient_id],
            [
                'nb_grossesse'       => $request->nb_grossesse,
                'parite'             => $request->parite,
                'nb_enfants_vivants' => $request->nb_enfants_vivants,
                'nb_enfants_decedes' => $request->nb_enfants_decedes,
                'nb_fausses_couches' => $request->nb_fausses_couches,
                'nb_avortements'     => $request->nb_avortements,
                'age_menarche'       => $request->age_menarche,
                'user_id'            => auth()->id(),
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'Antécédent gynéco obstérical enregistré avec succès.'
        ]);
    }

    public function storeAntecedentCvo(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'patient_id'          => 'required|exists:patients,id',
            'nb_cvo'              => 'nullable|integer|min:0',
            'date_derniere_cvo'   => 'nullable|date',
            'note_antecedent_cvo'  => 'nullable|string',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors'  => $validator->errors()
            ], 422);
        }


        AntecedentCvo::updateOrCreate(
            ['patient_id' => $request->patient_id],
            [
                'nb_cvo'             => $request->nb_cvo,
                'date_derniere_cvo'  => $request->date_derniere_cvo,
                'note_antecedent_cvo' => $request->note_antecedent_cvo,
                'user_id'            => auth()->id(),
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'Antécédent cvo enregistré avec succès.'
        ]);
    }

    public function storeAntecedentTransfusion(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'patient_id'                  => 'required|exists:patients,id',
            'nb_transfusion'              => 'nullable|integer|min:0',
            'date_derniere_transfusion'   => 'nullable|date',
            'transfusion_globules_rouges' => 'nullable|boolean',
            'transfusion_plasma'          => 'nullable|boolean',
            'transfusion_plaquettes'      => 'nullable|boolean',
            'transfusion_sang_total'      => 'nullable|boolean',
            'transfusion_cryoprecipite'   => 'nullable|boolean',
            'note_antecedent_transfusion' => 'nullable|string',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors'  => $validator->errors()
            ], 422);
        }


        AntecedentTransfusion::updateOrCreate(
            ['patient_id' => $request->patient_id],
            [
                'nb_transfusion'                  => $request->nb_transfusion,
                'date_derniere_transfusion'       => $request->date_derniere_transfusion,
                'transfusion_globules_rouges'     => $request->transfusion_globules_rouges,
                'transfusion_plasma'              => $request->transfusion_plasma,
                'transfusion_plaquettes'          => $request->transfusion_plaquettes,
                'transfusion_sang_total'          => $request->transfusion_sang_total,
                'transfusion_cryoprecipite'       => $request->transfusion_cryoprecipite,
                'note_antecedent_transfusion'     => $request->note_antecedent_transfusion,
                'user_id'                         => auth()->id(),
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'Antécédent Transfusion enregistré avec succès.'
        ]);
    }


    public function storeAntecedentHospitalisation(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'patient_id'                      => 'required|exists:patients,id',
            'nb_hospitalisation'              => 'nullable|integer|min:0',
            'date_derniere_hospitalisation'   => 'nullable|date',
            'note_antecedent_hospitalisation' => 'nullable|string',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors'  => $validator->errors()
            ], 422);
        }


        AntecedentHospitalisation::updateOrCreate(
            ['patient_id' => $request->patient_id],
            [
                'nb_hospitalisation'              => $request->nb_hospitalisation,
                'date_derniere_hospitalisation'   => $request->date_derniere_hospitalisation,
                'note_antecedent_hospitalisation' => $request->note_antecedent_hospitalisation,
                'user_id'                         => auth()->id(),
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'Antécédent hospitalisation enregistré avec succès.'
        ]);
    }

    public function getAntecedents($patient_id)
    {
        $patient = Patient::find($patient_id);
        if (!$patient) {
            return response()->json([
                'success' => false,
                'message' => 'Patient introuvable.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'gyneco'         => AntecedentGynecoObstetrical::where('patient_id', $patient_id)->first(),
            'cvo'            => AntecedentCvo::where('patient_id', $patient_id)->first(),
            'transfusion'    => AntecedentTransfusion::where('patient_id', $patient_id)->first(),
            'hospitalisation' => AntecedentHospitalisation::where('patient_id', $patient_id)->first(),
        ]);
    }



    public function storeAntecedentTraitement(Request $request)
    {
        $donnees = $request->input('antecedentstraitement', []);
        $patientId = $request->input('patient_id');

        foreach ($donnees as $data) {
            $data['patient_id'] = $data['patient_id'] ?? $patientId;

            $validator = Validator::make($data, [
                'traitement_id' => 'required|exists:traitements,id',
                'patient_id' => 'required|exists:patients,id',
                'autre_antecedent_traitement' => 'nullable|string',

            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Erreur de validation',
                    'errors' => $validator->errors()
                ], 422);
            }

            AntecedentTraitement::updateOrCreate(
                ['id' => $data['id'] ?? null],
                [
                    'traitement_id' => $data['traitement_id'],
                    'patient_id' => $data['patient_id'],
                    'autre_antecedent_traitement' => $data['autre_antecedent_traitement'] ?? null,
                    'user_id' => auth()->id(),


                ]
            );
        }

        return response()->json([
            'success' => true,
            'message' => 'Ant&eacute;c&eacute;ents traitements enregistr&eacute;s avec succ&egrave;s.'
        ]);
    }
    public function getAntecedentsTraitements(Request $request, $patientId)
    {
        $chirurgies = AntecedentTraitement::where('patient_id', $patientId)->with('traitement')->get();

        return response()->json([
            'success' => true,
            'data' => $chirurgies
        ]);
    }

    public function deleteAntecedentTraitement($id)
    {
        $chirurgies = AntecedentTraitement::findOrFail($id);
        $chirurgies->delete();

        return response()->json([
            'success' => true,
            'message' => 'Antécédent supprimé avec succès.'
        ]);
    }

    public function storeAntecedentComplication(Request $request)
    {
        $donnees = $request->input('antecedentscomplication', []);
        $consultationId = $request->input('consultation_id');

        foreach ($donnees as $data) {
            $data['consultation_id'] = $data['consultation_id'] ?? $consultationId;

            $validator = Validator::make($data, [
                'complication_id' => 'required|exists:complications,id',
                'date_complication' => 'nullable|date',
                'consultation_id' => 'required|exists:consultations,id',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Erreur de validation',
                    'errors' => $validator->errors()
                ], 422);
            }

            AntecedentComplication::updateOrCreate(
                ['id' => $data['id'] ?? null],
                [
                    'consultation_id' => $data['consultation_id'],
                    'complication_id' => $data['complication_id'],
                    'date_complication' => $data['date_complication'] ?? null,
                    'user_id' => auth()->id(),
                ]
            );
        }

        return response()->json([
            'success' => true,
            'message' => 'Antécédents complications enregistrés avec succès.'
        ]);
    }


    public function getAntecedentsComplications(Request $request, $consultationId)
    {
        $complications = AntecedentComplication::where('consultation_id', $consultationId)->with('complication')->get();

        return response()->json([
            'success' => true,
            'data' => $complications
        ]);
    }

    public function deleteAntecedentComplication($id)
    {
        $chirurgies = AntecedentComplication::findOrFail($id);
        $chirurgies->delete();

        return response()->json([
            'success' => true,
            'message' => 'Antécédent supprimé avec succès.'
        ]);
    }


    /**
     * Gestion de l'ajout,mise Ã  jour, suppression et affichage de la liste des parents drepanocytaires
     */

    public function storeParentDrepano(Request $request)
    {
        try {
            $request->validate([
                'patient_id' => 'required|exists:patients,id',
                'lien_familial_id' => 'required|exists:lien_familials,id',
                'prenom' => 'required|string|max:255',
                'nom' => 'required|string|max:255',
                'sexe' => 'nullable|in:M,F',
                'date_naissance' => 'nullable|date',
                'telephone_personnel' => 'nullable|string|max:20',
                'type_sdm_id' => 'required|exists:type_sdms,id',
                'observations' => 'nullable|string|max:500',
            ]);

            // Conversion M/F vers 1/2 pour la base de donnÃƒÂ©es
            $sexe = null;
            if ($request->sexe === 'M') {
                $sexe = 1;
            } elseif ($request->sexe === 'F') {
                $sexe = 2;
            }

            // CrÃƒÂ©ation de la personne
            $personne = Personne::create([
                'prenom' => $request->prenom,
                'nom' => $request->nom,
                'sexe' => $sexe,
                'date_naissance' => $request->date_naissance,
                'age' => $request->age,
                'telephone_personnel' => $request->telephone_personnel,
            ]);

            // CrÃƒÂ©ation du parent drÃ©panocytaire
            ParentDrepano::create([
                'personne_id' => $personne->id,
                'patient_id' => $request->patient_id,
                'lien_familial_id' => $request->lien_familial_id,
                'type_sdm_id' => $request->type_sdm_id,
                'observations' => $request->observations,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Parent drÃƒÂ©panocytaire enregistrÃƒÂ© avec succÃƒÂ¨s.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'enregistrement: ' . $e->getMessage()
            ], 500);
        }
    }


    public function liste(Request $request)
    {
        try {
            $parents = ParentDrepano::with(['personne', 'lienFamilial', 'TypeSdm'])
                ->where('patient_id', $request->patient_id)
                ->get()
                ->map(function ($parent) {

                    return [
                        'id' => $parent->id,
                        'lien_familial' => $parent->lienFamilial->libelle ?? '',
                        'lien_familial_id' => $parent->lienFamilial->id ?? '',
                        'personne_id' => $parent->personne->id ?? '',
                        'prenom' => $parent->personne->prenom ?? '',
                        'nom' => $parent->personne->nom ?? '',
                        'sexe' => $parent->personne->sexe ?? '',
                        'date_naissance' => $parent->personne->date_naissance ?? '',
                        'age' => $parent->personne->age ?? '',
                        'telephone_personnel' => $parent->personne->telephone_personnel ?? '',
                        'type_sdm' => $parent->TypeSdm->nom_type_sdm ?? '',
                        'type_sdm_id' => $parent->TypeSdm->id ?? '',
                        'observations' => $parent->observations,
                    ];
                });

            return response()->json($parents);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du chargement: ' . $e->getMessage()
            ], 500);
        }
    }



    public function showParentDrepano($id): JsonResponse
    {
        try {
            if (!is_numeric($id) || $id <= 0) {
                return response()->json(['error' => 'ID invalide'], 400);
            }

            // Charger le parent avec les relations
            $parent = ParentDrepano::with(['personne', 'lienFamilial', 'TypeSdm'])->findOrFail($id);

            return response()->json([
                'id' => $parent->id,
                'lien_familial' => $parent->lienFamilial->libelle ?? '',
                'lien_familial_id' => $parent->lienFamilial->id ?? '',
                'personne_id' => $parent->personne->id ?? '',
                'prenom' => $parent->personne->prenom ?? '',
                'nom' => $parent->personne->nom ?? '',
                'sexe' => $parent->personne->sexe ?? '',
                'date_naissance' => $parent->personne->date_naissance ?? '',
                'age' => $parent->personne->age ?? '',
                'telephone_personnel' => $parent->personne->telephone_personnel ?? '',
                'type_sdm' => $parent->TypeSdm->nom_type_sdm ?? '',
                'type_sdm_id' => $parent->TypeSdm->id ?? '',
                'observations' => $parent->observations,
                'created_at' => $parent->created_at,
            ]);
        } catch (ModelNotFoundException $e) {
            return response()->json(['error' => 'Parent non trouvÃƒÂ©'], 404);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Erreur serveur'], 500);
        }
    }


    public function getParentDrepano($id)
    {
        $parent = ParentDrepano::with(['personne', 'lienFamilial', 'TypeSdm'])->findOrFail($id);

        return response()->json([
            'id' => $parent->id,
            'lien_familial_id' => $parent->lien_familial_id,
            'personne_id' => $parent->personne->id ?? '',
            'prenom' => $parent->personne->prenom ?? '',
            'nom' => $parent->personne->nom ?? '',
            'sexe' => $parent->personne->sexe ?? '',
            'date_naissance' => $parent->personne->date_naissance ?? '',
            'age' => $parent->personne->age ?? '',
            'telephone_personnel' => $parent->personne->telephone_personnel ?? '',
            'type_sdm_id' => $parent->type_sdm_id ?? '',
            'observations' => $parent->observations ?? '',
        ]);
    }
    public function updateParentDrepano($id)
    {
        try {
            $param = request()->all();
            $infosPersonne = $param['infosPersonne'];
            $infosParent = $param['infosParent'];

            // Mise Ã  jour Personne
            $personne = Personne::findOrFail($infosPersonne['personne_id']);
            $personne->update([
                'nom' => $infosPersonne['nom'],
                'prenom' => $infosPersonne['prenom'],
                'date_naissance' => $infosPersonne['date_naissance'],
                'age' => $infosPersonne['age'],
                'sexe' => $infosPersonne['sexe'],
                'telephone_personnel' => $infosPersonne['telephone_personnel'],
            ]);

            // Mise Ã  jour Parent
            $parent = ParentDrepano::findOrFail($id);
            $parent->update([
                'lien_familial_id' => $infosParent['lien_familial_id'],
                'type_sdm_id' => $infosParent['type_sdm_id'],
                'observations' => $infosParent['observations'],
            ]);

            return response()->json(['isSuccess' => true]);
        } catch (\Exception $e) {
            return response()->json([
                'isSuccess' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }




    public function destroy($id): JsonResponse
    {
        try {
            $parent = ParentDrepano::findOrFail($id);
            $parent->delete();

            return response()->json([
                'success' => true,
                'message' => 'Parent supprimÃƒÂ© avec succÃƒÂ¨s'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression du parent'
            ], 500);
        }
    }

    /**
     *Enregistrement des données de l'ÉTAT GENNERAL
     */
    public function storeEtatGeneral(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'consultation_id'      => 'required|exists:consultations,id',
            'paleur'               => 'nullable|boolean',
            'icteur'               => 'nullable|boolean',
            'cvo'                  => 'nullable|boolean',
            'fievre'               => 'nullable|boolean',
            'splenomegalie'        => 'nullable|boolean',
            'hepatomegalie'        => 'nullable|boolean',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors'  => $validator->errors()
            ], 422);
        }


        EtatGeneral::updateOrCreate(
            ['consultation_id' => $request->consultation_id],
            [
                'paleur'        => (bool) $request->paleur,
                'icteur'        => (bool) $request->icteur,
                'cvo'           => (bool) $request->cvo,
                'fievre'        => (bool) $request->fievre,
                'splenomegalie' => (bool) $request->splenomegalie,
                'hepatomegalie' => (bool) $request->hepatomegalie,
                'user_id'       => auth()->id(),
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'Etat Général enregistré avec succès.'
        ]);
    }


    /**
     *Enregistrement des données de l'ÉXAMEN PHYSIQUE
     */
    public function storeExamenPhysique(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'consultation_id'      => 'required|exists:consultations,id',
            'libelle'               => 'nullable|string',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors'  => $validator->errors()
            ], 422);
        }


        ExamenPhysique::updateOrCreate(
            ['consultation_id' => $request->consultation_id],
            [
                'libelle'        => $request->libelle,
                'user_id'       => auth()->id(),
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'Examen Physique enregistré avec succès.'
        ]);
    }

    /**
     *Enregistrement des données de HEMOGRAMMA
     */
    public function storeHemogramme(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'consultation_id'      => 'required|exists:consultations,id',
            'date_hemogramme'      => 'nullable|date',
            'hb'                   => 'nullable|numeric',
            'ccmh'                 => 'nullable|numeric',
            'tcmh'                 => 'nullable|numeric',
            'gr'                   => 'nullable|numeric',
            'gb'                   => 'nullable|numeric',
            'pnnva'                => 'nullable|numeric',
            'pnn'                  => 'nullable|numeric',
            'vgm'                  => 'nullable|numeric',
            'taux_reticylocytes'   => 'nullable|numeric',
            'pl'                   => 'nullable|numeric',

        ]);
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors'  => $validator->errors()
            ], 422);
        }

        Hemogramme::updateOrCreate(
            ['consultation_id' => $request->consultation_id],
            [
                'date_hemogramme'        => $request->date_hemogramme,
                'hb'                     => $request->hb,
                'ccmh'                   => $request->ccmh,
                'tcmh'                   => $request->tcmh,
                'gr'                     => $request->gr,
                'gb'                     => $request->gb,
                'pnnva'                  => $request->pnnva,
                'pnn'                    => $request->pnn,
                'vgm'                    => $request->vgm,
                'taux_reticylocytes'     => $request->taux_reticylocytes,
                'pl'                     => $request->pl,
                'user_id'                => auth()->id(),
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'Hémogramme enregistré avec succès.'
        ]);
    }

    /**
     *Enregistrement des données de ELECTROPHORESE
     */
    public function storeElectrophorese(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'consultation_id'            => 'required|exists:consultations,id',
            'date_electrophorese'        => 'nullable|date',
            'hbs'                        => 'nullable|numeric',
            'hbc'                        => 'nullable|numeric',
            'hba1'                       => 'nullable|numeric',
            'hba2'                       => 'nullable|numeric',
            'hbf'                        => 'nullable|numeric',
            'conclusion_electrophorese'  => 'nullable|string',

        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors'  => $validator->errors()
            ], 422);
        }

        Electrophorese::updateOrCreate(
            ['consultation_id' => $request->consultation_id],
            [
                'date_electrophorese'     => $request->date_electrophorese,
                'hbs'                     => $request->hbs,
                'hbc'                     => $request->hbc,
                'hba1'                    => $request->hba1,
                'hba2'                    => $request->hba2,
                'hbf'                     => $request->hbf,
                'conclusion_electrophorese' => $request->conclusion_electrophorese,
                'user_id'                  => auth()->id(),
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'Electrophorèse enregistré avec succès.'
        ]);
    }

    /**
     *Enregistrement des données de TRANSAMINASE
     */
    public function storeTransaminase(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'consultation_id'       => 'required|exists:consultations,id',
            'date_transaminase'     => 'nullable|date',
            'asat'                  => 'nullable|numeric',
            'alat'                  => 'nullable|numeric',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors'  => $validator->errors()
            ], 422);
        }

        Transaminase::updateOrCreate(
            ['consultation_id' => $request->consultation_id],
            [
                'date_transaminase'     => $request->date_transaminase,
                'asat'                     => $request->asat,
                'alat'                     => $request->alat,
                'user_id'                  => auth()->id(),
            ]
        );
        return response()->json([
            'success' => true,
            'message' => 'Transaminase enregistré avec succès.'
        ]);
    }



    /**
     *Enregistrement des données de MICROALBUMINURIE
     */
    public function storeMicroalbuminurie(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'consultation_id'           => 'required|exists:consultations,id',
            'date_microalbuminurie'     => 'nullable|date',
            'uree'                      => 'nullable|numeric',
            'creatine'                  => 'nullable|numeric',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors'  => $validator->errors()
            ], 422);
        }
        Microalbuminurie::updateOrCreate(
            ['consultation_id' => $request->consultation_id],
            [
                'date_microalbuminurie'     => $request->date_microalbuminurie,
                'uree'                     => $request->uree,
                'creatine'                     => $request->creatine,
                'user_id'                  => auth()->id(),
            ]
        );
        return response()->json([
            'success' => true,
            'message' => 'Microalbuminurie enregistré avec succès.'
        ]);
    }

    /**
     *Enregistrement des données de MICROALBUMINURIE
     */
    public function storeFerritinemie(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'consultation_id'           => 'required|exists:consultations,id',
            'date_ferritinemie'         => 'nullable|date',
            'ferritine'                 => 'nullable|numeric',

        ]);
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors'  => $validator->errors()
            ], 422);
        }

        Ferritinemie::updateOrCreate(
            ['consultation_id'          => $request->consultation_id],
            [
                'date_ferritinemie'     => $request->date_ferritinemie,
                'ferritine'                     => $request->ferritine,
                'user_id'                => auth()->id(),
            ]
        );
        return response()->json([
            'success' => true,
            'message' => 'Ferritinemie enregistré avec succès.'
        ]);
    }

    /**
     *Enregistrement des données de GsRh
     */
    public function storeGsrh(Request $request)
    {
        $validated = $request->validate([
            'date_gsrh' => 'nullable|date',
            'groupe_sanguin_id' => 'nullable|exists:groupe_sanguins,id',
            'consultation_id' => 'required|exists:consultations,id',
            'patient_id' => 'required|exists:patients,id',
        ]);

        // Mettre à jour ou créer l'entrée dans la table grshs
        Grsh::updateOrCreate(
            ['consultation_id' => $request->consultation_id],
            [
                'date_gsrh' => $request->date_gsrh,
                'groupe_sanguin_id' => $request->groupe_sanguin_id,
                'user_id' => auth()->id(),
            ]
        );

        // Mettre à jour le groupe sanguin dans la table personnes
        $patient = Patient::findOrFail($request->patient_id);
        $groupeSanguinDesignation = null;
        if ($patient->personne) {
            $patient->personne->update([
                'groupe_sanguin_id' => $request->groupe_sanguin_id,
            ]);
            // Récupérer la désignation du groupe sanguin
            if ($request->groupe_sanguin_id) {
                $groupeSanguin = GroupeSanguin::find($request->groupe_sanguin_id);
                $groupeSanguinDesignation = $groupeSanguin ? $groupeSanguin->designation : null;
            }
        }

        return response()->json([
            'isSuccess' => true,
            'message' => 'GsRH enregistré avec succès.',
            'groupe_sanguin_id' => $request->groupe_sanguin_id,
            'groupe_sanguin_designation' => $groupeSanguinDesignation,
        ]);
    }
    /**
     *Gestion de la rubrique Radiologie
     */

    public function getExamensRadios(Request $request, $consultationId)
    {
        $examens = ExamenRadio::where('consultation_id', $consultationId)->get();

        return response()->json([
            'success' => true,
            'data' => $examens
        ]);
    }

    public function storeExamenRadio(Request $request)
    {
        $donnees = $request->input('examens', []);
        $consultationId = $request->input('consultation_id');
        Log::info('Payload reçu pour examens radiologiques', ['donnees' => $donnees, 'consultation_id' => $consultationId]);

        foreach ($donnees as $data) {
            $data['consultation_id'] = $data['consultation_id'] ?? $consultationId;

            $validator = Validator::make($data, [
                'id' => 'nullable|exists:examen_radios,id',
                'nom_radio' => 'required|string|max:255',
                'siege_radio' => 'nullable|string|max:255',
                'date_radio' => 'nullable|date',
                'resultat_radio' => 'nullable|string',
                'conclusion_radio' => 'nullable|string',
                'consultation_id' => 'required|exists:consultations,id',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Erreur de validation',
                    'errors' => $validator->errors()
                ], 422);
            }

            ExamenRadio::updateOrCreate(
                [
                    'id' => $data['id'] ?? null,
                ],
                [
                    'nom_radio' => $data['nom_radio'],
                    'siege_radio' => $data['siege_radio'],
                    'date_radio' => $data['date_radio'],
                    'resultat_radio' => $data['resultat_radio'],
                    'conclusion_radio' => $data['conclusion_radio'],
                    'consultation_id' => $data['consultation_id'],
                    'user_id' => auth()->id(),
                ]
            );
        }

        return response()->json([
            'success' => true,
            'message' => 'Examens radiologiques enregistrés avec succès.'
        ]);
    }

    // public function storeExamenRadio(Request $request)
    // {
    //     $donnees = $request->input('examens', []);
    //     $consultationId = $request->input('consultation_id');
    //     Log::info('Payload reçu pour examens radiologiques', ['donnees' => $donnees, 'consultation_id' => $consultationId]);

    //     foreach ($donnees as $data) {
    //         $data['consultation_id'] = $data['consultation_id'] ?? $consultationId;

    //         $validator = Validator::make($data, [
    //             'id' => 'nullable|exists:examen_radios,id',
    //             'nom' => 'required|string|max:255',
    //             'siege' => 'nullable|string|max:255',
    //             'date' => 'nullable|date',
    //             'resultat' => 'nullable|string',
    //             'conclusion' => 'nullable|string',
    //             'consultation_id' => 'required|exists:consultations,id',
    //         ]);

    //         if ($validator->fails()) {
    //             return response()->json([
    //                 'success' => false,
    //                 'message' => 'Erreur de validation',
    //                 'errors' => $validator->errors()
    //             ], 422);
    //         }

    //         ExamenRadio::updateOrCreate(
    //             [
    //                 'id' => $data['id'] ?? null,
    //             ],
    //             [
    //                 'nom_radio' => $data['nom'],
    //                 'siege_radio' => $data['siege'],
    //                 'date_radio' => $data['date'],
    //                 'resultat_radio' => $data['resultat'],
    //                 'conclusion_radio' => $data['conclusion'],
    //                 'consultation_id' => $data['consultation_id'],
    //                 'user_id' => auth()->id(),
    //             ]
    //         );
    //     }

    //     return response()->json([
    //         'success' => true,
    //         'message' => 'Examens radiologiques enregistrés avec succès.'
    //     ]);
    // }

    // public function deleteExamenRadio($id)
    // {
    //     try {
    //         $examen = ExamenRadio::findOrFail($id);
    //         $examen->delete();

    //         return response()->json([
    //             'success' => true,
    //             'message' => 'Examen radiologique supprimé avec succès.'
    //         ]);
    //     } catch (\Exception $e) {
    //         Log::error('Erreur dans deleteExamenRadio', [
    //             'message' => $e->getMessage(),
    //             'trace' => $e->getTraceAsString(),
    //         ]);

    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Une erreur est survenue lors de la suppression.'
    //         ], 500);
    //     }
    // }


    public function deleteExamenRadio($id)
    {
        try {
            $examen = ExamenRadio::findOrFail($id);
            $examen->delete();
            return response()->json([
                'success' => true,
                'message' => 'Examen radiologique supprimé avec succès.'
            ]);
        } catch (\Exception $e) {
            Log::error('Erreur dans deleteExamenRadio', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue lors de la suppression.'
            ], 500);
        }
    }

    /**
     *Enregistrement des données de Ophtalmologie
     */
    public function storeOphtalmo(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'consultation_id'      => 'required|exists:consultations,id',
            'date_ophtalmo'        => 'nullable|date',
            'resultat_ophtalmo'    => 'nullable|string',
            'conclusion_ophtalmo'  => 'nullable|string',

        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors'  => $validator->errors()
            ], 422);
        }

        ExamenOphtalmo::updateOrCreate(
            ['consultation_id' => $request->consultation_id],
            [
                'date_ophtalmo'              => $request->date_ophtalmo,
                'resultat_ophtalmo'          => $request->resultat_ophtalmo,
                'conclusion_ophtalmo'        => $request->conclusion_ophtalmo,
                'user_id'                    => auth()->id(),
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'Examen Ophtalmologie enregistré avec succès.'
        ]);
    }

    /**
     * Liste des mÃƒÂ©dicaments de la base de donnÃƒÂ©es
     */
    public function listesParametresTraitementMedicamenteux($id)
    {
        $medicaments = Medicament::all(); // RÃ©cupÃ¨re tous les mÃ©dicaments

        return response()->json([
            'isSuccess' => true,
            'listesParametresTraitementMedicamenteux' => $medicaments,
            'response' => 1
        ]);
    }



    public function saveMedicaments(Request $request)
    {
        Log::info('saveMedicaments called', ['request' => $request->all()]);

        try {
            // Valider les donnÃ©es
            $validated = $request->validate([
                'consultation_id' => 'required|integer|exists:consultations,id',
                'medicaments.*.medicament' => 'required|string|max:255',
                'medicaments.*.forme' => 'required|string|max:100',
                'medicaments.*.nb_medicament' => 'required|integer|min:1',
                'medicaments.*.quantite' => 'required|string|max:100',
                'medicaments.*.posologie' => 'required|string|max:255',
            ]);

            Log::info('Validation passed', ['validated' => $validated]);

            // Supprimer les anciens mÃ©dicaments de cette consultation
            OrdonnancesMedicament::where('consultation_id', $request->consultation_id)->delete();


            // Parcourir les mÃ©dicaments soumis
            foreach ($request->medicaments as $medicament) {
                OrdonnancesMedicament::create([
                    'consultation_id' => $request->consultation_id,
                    'medicament' => $medicament['medicament'],
                    'forme' => $medicament['forme'],
                    'quantite' => $medicament['nb_medicament'] . ' ' . $medicament['quantite'],
                    'posologie' => $medicament['posologie'],
                    'user_id' => Auth::id(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            Log::info('Medicaments inserted successfully');

            return response()->json([
                'message' => 'Prescription enregistr&eacute;e avec succ&egrave;s !'
            ], 200, [], JSON_UNESCAPED_UNICODE);
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Validation failed', ['errors' => $e->errors()]);
            return response()->json(['errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            Log::error('Error in saveMedicaments', ['error' => $e->getMessage()]);
            return response()->json(['error' => 'Erreur lors de l\'enregistrement : ' . $e->getMessage()], 500);
        }
    }

    public function getMedicaments($consultation_id)
    {
        $medicaments = \App\Models\OrdonnancesMedicament::where('consultation_id', $consultation_id)->get();

        return response()->json([
            'success' => true,
            'medicaments' => $medicaments,
        ]);
    }



    /**
     * Afficher la vue HTML de l'ordonnance
     */
    public function afficherOrdonnance($id)
    {
        $consultation = Consultation::findOrFail($id);
        $medicaments = OrdonnancesMedicament::where('consultation_id', $id)->get();
        $patient = $consultation->patient ?? new \App\Models\Patient();
        $user = User::find($consultation->medecin_id) ?? (object)['personne' => (object)['prenom' => 'Non spÃ©cifiÃ©', 'nom' => 'Non spÃ©cifiÃ©']];
        $date = $consultation->date ? Carbon::parse($consultation->date)->format('d/m/Y') : now()->format('d/m/Y');

        $pdf = Pdf::loadView('consultations.ordonnance', compact('consultation', 'medicaments', 'patient', 'user', 'date'))
            ->setPaper('a4', 'portrait');
        return $pdf->stream('ordonnance_consultation_' . $consultation->id . '.pdf');
    }

    /**
     * TÃ©lÃ©charger le PDF de l'ordonnance
     */
    // public function telechargerOrdonnance($id)
    // {
    //     $consultation = Consultation::findOrFail($id);
    //     $medicaments = OrdonnancesMedicament::where('consultation_id', $id)->get();
    //     $patient = $consultation->patient ?? new \App\Models\Patient();
    //     $user = User::find($consultation->medecin_id) ?? (object)['personne' => (object)['prenom' => 'Non spÃ©cifiÃ©', 'nom' => 'Non spÃ©cifiÃ©']];
    //     $date = $consultation->date ? Carbon::parse($consultation->date)->format('d/m/Y') : now()->format('d/m/Y');

    //     $pdf = Pdf::loadView('consultations.ordonnance', compact('consultation', 'medicaments', 'patient', 'user', 'date'))
    //         ->setPaper('a4', 'portrait');
    //     return $pdf->download('ordonnance_consultation_' . $consultation->id . '.pdf');
    // }


    public function store(Request $request)
    {
        Log::info('Début de ConsultationController::storeAntecedentAllergie', ['input' => $request->all()]);

        try {
            $validated = $request->validate([
                'patient_id' => 'required|integer|exists:patients,id',
                'antecedentsallergie' => 'nullable|array',
                'antecedentsallergie.*.categorie_allergies_id' => 'required|exists:categorie_allergies,id',
                'antecedentsallergie.*.allergies' => 'required|array|min:1',
                'antecedentsallergie.*.allergies.*' => 'exists:allergies,id',
                'antecedentsallergie.*.details' => 'nullable|string|max:255',
            ]);

            $patientId = $request->patient_id;

            // Suppression des anciens antécédents pour éviter les doublons
            PatientAllergie::where('patient_id', $patientId)->delete();

            foreach ($request->antecedentsallergie as $allergieData) {
                foreach ($allergieData['allergies'] as $allergieId) {
                    $allergie = Allergie::find($allergieId);
                    if ($allergie) {
                        PatientAllergie::create([
                            'patient_id' => $patientId,
                            'allergie_id' => $allergieId,
                            'details' => $allergie->est_autre ? ($allergieData['details'] ?? null) : null,
                            'user_id' => auth()->id(),
                        ]);
                    }
                }
            }

            // Charger les allergies enregistrées pour le patient
            $patient = Patient::with('allergies.allergie.categorieAllergie')->findOrFail($patientId);
            $allergies = $patient->allergies->map(function ($patientAllergie) {
                return [
                    'categorie' => $patientAllergie->allergie->categorieAllergie->nom_categorie,
                    'allergie' => $patientAllergie->allergie->nom_allergie,
                    'details' => $patientAllergie->details ?? null,
                ];
            })->toArray();

            return response()->json([
                'status' => 'success',
                'message' => 'Enregistrement réussi avec succès.',
                'allergies' => $allergies,
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::warning('Validation échouée dans storeAntecedentAllergie:', $e->errors());
            return response()->json([
                'status' => 'error',
                'message' => 'Erreurs de validation : ' . implode(', ', $e->errors()[array_key_first($e->errors())]),
            ], 422);
        } catch (\Exception $e) {
            Log::error('Erreur dans storeAntecedentAllergie', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'status' => 'error',
                'message' => 'Une erreur est survenue lors de l\'enregistrement.',
            ], 500);
        }
    }


    public function getAllergies(Patient $patient)
    {
        $allergies = $patient->allergies()
            ->with(['allergie.categorieAllergie'])
            ->get()
            ->map(function ($item) {
                return [
                    'categorie' => $item->allergie->categorieAllergie->nom_categorie ?? '',
                    'allergie'  => $item->allergie->nom_allergie ?? '',
                    'details'   => $item->details,
                ];
            });

        return response()->json([
            'status' => 'success',
            'data'   => $allergies
        ]);
    }
}
