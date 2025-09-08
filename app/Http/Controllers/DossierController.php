<?php

namespace App\Http\Controllers;

use App\Models\CirconstanceDiagnostic;
use App\Models\LienFamilial;
use App\Models\ParametrableTable\Adresse;
use App\Models\ParametrableTable\Ethnie;
use App\Models\ParametrableTable\GroupeSanguin;
use App\Models\ParametrableTable\NationaliteActuelle;
use App\Models\ParametrableTable\Profession;
use App\Models\ParametrableTable\RegimeMatrimoniale;
use App\Models\ParametrableTable\Scolarite;
use App\Models\ParametrableTable\SituationMatrimoniale;
use App\Models\ParentPatient;
use App\Models\Patient;
use App\Models\personne;
use App\Models\Siege;
use App\Models\TypeConsultation;
use App\Models\TypeManifestationHemoragique;
use App\Models\TypeSdm;
use App\Models\CentreSuivi;
use App\Models\Maladie;
use App\Models\Chirurgie;
use App\Models\Traitement;
use App\Models\Vaccin;
use App\Models\CategorieAllergie;
use App\Models\Allergie;
use App\Models\Complication;
use App\Models\User;
use Illuminate\Http\Request;
// use GuzzleHttp\Client;
use DataTables;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Facade;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;


class DossierController extends Controller
{
    public function dateFrench($date)
    {
        if ($date) {
            return substr($date, 8, 2) . '/' . substr($date, 5, 2) . '/' . substr($date, 0, 4);
        } else {
            return '';
        }
    }

    /**
     * Liste des dossiers patients
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {

            $patients = auth()->user()->patients()->join('personnes', 'personnes.id', '=', 'patients.personne_id')
                ->join('adresses', 'adresses.id', '=', 'personnes.adresse_id')
                ->orWhere(function ($query) {
                    $query->where('personnes.user_id', '!=', null);
                })
                ->select('patients.id as patient_id', 'patients.*', 'personnes.*', 'adresses.*')
                ->orderByRaw('patient_id DESC')
                ->get();
            // dd($patients);
            return Datatables::of($patients)
                ->addIndexColumn()
                ->addColumn('numero_dossier', function ($row) {
                    return '<div class="col-numero_dossier "> ' . $row->numero_dossier . ' </div>';
                })
                ->addColumn('nom', function ($row) {
                    return '<div class="col-nom "> ' . $row->nom . ' </div>';
                })
                ->addColumn('prenom', function ($row) {
                    return '<div class="col-prenom "> ' . $row->prenom . ' </div>';
                })
                ->addColumn('age', function ($row) {
                    return '<div class="col-age "> ' . $row->age . ' </div>';
                })
                ->addColumn('adresse', function ($row) {
                    return '<div class="col-adresse "> ' . $row->village_ville . ' </div>';
                })
                ->addColumn('action', function ($row) {

                    //&#39; pour les appostrophe en utf8
                    $row->village_ville = str_replace("'", "&#39;", $row->village_ville);

                    $btn  = '<div>';
                    $btn .= "<button type='button' class='btn btn-success btn-sm' onclick='detail(" . json_encode($row) . ")' data-toggle='tooltip' data-placement='top' title='Détail' style='margin-right: 10px;'><i class='far fa-eye'></i></button>";
                    $btn .= "<button type='button' class='btn btn-warning btn-sm' onclick='edit(" . json_encode($row) . ")' data-toggle='tooltip' title='Modifier' style='margin-right: 5px;'><i class='far fa-edit'></i></button>";
                    // $btn .= "<button type='button' class='btn btn-success btn-sm' onclick='window.location.href=\"".route('dossiers.membreDeSaFamilles', ['code_famille' => $row->code_famille,'patient_id' =>$row->patient_id])."\"' data-placement='top' style='margin-right: 10px;'><i class='fas fa-users'></i></button>";

                    // $btn .= "<a href='".route('dossiers.membreDeSaFamilles', ['code_famille' => $row->code_famille, 'patient_id' => $row->id])."' class='btn btn-success btn-sm'><i class='fas fa-users'></i></a>";

                    //$btn .= "<button type='button' class='btn btn-danger btn-sm deletePatient' data-id='".$row->id."' data-toggle='tooltip' title='Supprimer' ><i class='far fa-trash-alt'></i></button>";
                    $btn .= '</div>';

                    //$btn .= '<script>$(".mt-height").parent().css({"background-color":"red", "margin-bottom":"125"});</script>';
                    return $btn;
                })
                ->rawColumns(['numero_dossier', 'nom', 'prenom', 'age', 'adresse', 'action'])
                ->make(true);
        }

        return view('dossiers.index');
    }

    /**
     * Créer un dossier patient
     */
    public function create()
    {
        // $types_sdm = TypeSdm::all();
        // return view('dossiers.create', compact('types_sdm'));

        return view('dossiers.create');
    }

    /**
     * Funtion utile
     */
    public function fonctionsUtiles($type, $texte = null, $chaine = null)
    {
        /**
         * Pour les TEXTES
         */
        // Premières lettres des mots en Majuscule
        if ($type == 1) {
            return ucwords($texte);
        }

        // Toutes les lettres des mots en MAJUSCULE
        if ($type == 2) {
            return strtoupper($texte);
        }

        // Toutes les lettres des mots en minuscule
        if ($type == 3) {
            return strtolower($texte);
        }
    }


    public function save(Request $request)
    {
        // 1. Validation
        $validator = Validator::make($request->all(), [
            'prenom' => 'required',
            'nom' => 'required',
            'sexe' => 'required',
            'age' => 'required',
            'telephone_personnel' => 'required',
        ], [
            'prenom.required' => 'Le prénom est obligatoire',
            'nom.required' => 'Le nom est obligatoire',
            'sexe.required' => 'Le sexe est obligatoire',
            'age.required' => "L'âge est obligatoire",
            'telephone_personnel.required' => 'Le téléphone est obligatoire',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // 2. Création de l'adresse
        $adresse = new Adresse();
        $adresse->precision_adresse = $request->precision_adresse;
        $adresse->quartier = $request->quartier;
        $adresse->village_ville = $request->village_ville;
        $adresse->commune = $request->commune;
        $adresse->region = $request->region;

        // Enregistrement lié à l'utilisateur connecté
        auth()->user()->adresses()->save($adresse);

        // 2. Création de la personne
        $personne = new Personne();
        $personne->nom = $this->fonctionsUtiles(2, $request->nom);
        $personne->prenom = $this->fonctionsUtiles(2, $request->prenom);
        $personne->sexe = $request->sexe;
        $personne->age = $request->age;
        $personne->email = $request->email;
        $personne->date_naissance = $request->date_naissance;
        $personne->telephone_personnel = $request->telephone_personnel;
        $personne->telephone_secondaire = $request->telephone_secondaire;
        $personne->nationalite_actuelle_id = $request->nationalite_actuelle_id;
        $personne->profession_id = $request->profession_id;
        $personne->groupe_sanguin_id = $request->groupe_sanguin_id;
        $personne->ethnie_id = $request->ethnie_id;
        $personne->adresse_id = $adresse->id;
        $personne->scolarite_id = $request->scolarite_id;
        $personne->cni = $request->numero_identite_nationale;
        $personne->situation_matrimoniale_id = $request->situation_matrimoniale_id;
        $personne->regime_matrimoniale_id = $request->regime_matrimoniale_id;

        // Enregistrement lié à l'utilisateur connecté
        auth()->user()->personnes()->save($personne);

        // 3. Création du patient
        $patient = new Patient();
        $numeroInfos = $this->creerNouveauNumeroDossier($request->sexe);

        $patient->numero_dossier = $numeroInfos['numero_dossier'];
        $patient->ordre = $numeroInfos['ordre'];
        $patient->mois = $numeroInfos['mois'];
        $patient->annee = $numeroInfos['annee'];
        $patient->personne_id = $personne->id;
        $patient->age_en_mois = $request->age_en_mois;
        $patient->origine_geographique = $request->origine_geographique;
        $patient->numero_dossier_source = $request->numero_dossier_source;
        $patient->date_inclusion = $request->date_inclusion;
        $patient->type_sdm_id = $request->type_sdm_id;
        $patient->centre_suivi_id = $request->centre_suivi_id;

        auth()->user()->patients()->save(model: $patient);

        // 2. Création parent1
        $personne1 = new Personne();
        $personne1->nom = $this->fonctionsUtiles(2, $request->nom_parent_1);
        $personne1->prenom = $this->fonctionsUtiles(2, $request->prenom_parent_1);
        $personne1->sexe = $request->sexe_parent_1;
        $personne1->telephone_personnel = $request->telephone_parent_1;

        auth()->user()->personnes()->save($personne1);

        // 2. Création parent2

        $personne2 = new Personne();
        $personne2->nom = $this->fonctionsUtiles(2, $request->nom_parent_2);
        $personne2->prenom = $this->fonctionsUtiles(2, $request->prenom_parent_2);
        $personne2->sexe = $request->sexe_parent_2;
        $personne2->telephone_personnel = $request->telephone_parent_2;
        auth()->user()->personnes()->save($personne2);

        // 2. Création parent1
        $parent1 = new ParentPatient();
        $parent1->patient_id = $patient->id;
        $parent1->personne_id = $personne1->id;
        $parent1->lien_familial_id = $request->lien_familial_parent1_id;

        auth()->user()->parentPatients()->save(model: $parent1);


        // 2. Création parent2

        $parent2 = new ParentPatient();
        $parent2->patient_id = $patient->id;
        $parent2->personne_id = $personne2->id;
        $parent2->lien_familial_id = $request->lien_familial_parent2_id;

        auth()->user()->parentPatients()->save(model: $parent2);

        // 4. Redirection avec succèeee
        return redirect()->route('dossiers.index')->with('success', 'Patient créé avec succès.');
    }


    public function edit($id)
    {
        try {
            $personne = Personne::with('patient', 'adresse')->findOrFail($id);

            if ($personne->patient) {
                $parentPatients = ParentPatient::with(['personne', 'lienFamilial'])
                    ->where('patient_id', $personne->patient->id)
                    ->get();
                $parent1 = $parentPatients->first();
                $parent2 = $parentPatients->last();
            } else {
                $parent1 = [];
                $parent2 = [];
            }

            return response()->json([
                'success' => true,
                'personne_id' => $personne->id,
                'nom' => $personne->nom,
                'prenom' => $personne->prenom,
                'telephone_personnel' => $personne->telephone_personnel,
                'telephone_secondaire' => $personne->telephone_secondaire ?? null,
                'nationalite_actuelle_id' => $personne->nationalite_actuelle_id,
                'profession_id' => $personne->profession_id,
                'groupe_sanguin_id' => $personne->groupe_sanguin_id,
                'ethnie_id' => $personne->ethnie_id,
                'date_naissance' => $personne->date_naissance ?? null,
                'age' => $personne->age,
                'origine_geographique' => $personne->patient->origine_geographique ?? null,
                'numero_dossier_source' => $personne->patient->numero_dossier_source ?? null,
                'date_inclusion' => $personne->patient->date_inclusion ?? null,
                'type_sdm_id' => $personne->patient->type_sdm_id ?? null,
                'centre_suivi_id' => $personne->patient->centre_suivi_id ?? null,
                'cni' => $personne->cni ?? null,
                'email' => $personne->email ?? null,
                'situation_matrimoniale_id' => $personne->situation_matrimoniale_id ?? null,
                'scolarite_id' => $personne->scolarite_id,
                'adresse_id' => $personne->adresse_id,
                'regime_matrimoniale_id' => $personne->regime_matrimoniale_id,
                'sexe' => $personne->sexe,
                'patient_id' => $personne->patient->id ?? null,
                'numero_dossier' => $personne->patient->numero_dossier ?? null,
                'village_ville' => $personne->adresse->village_ville ?? null,
                'precision_adresse' => $personne->adresse->precision_adresse ?? null,
                'commune' => $personne->adresse->commune ?? null,
                'region' => $personne->adresse->region ?? null,
                'quartier' => $personne->adresse->quartier ?? null,
                'age_en_mois' => $personne->patient->age_en_mois ?? null,

                // infos parent patient
                'personne_id_parent_1' => $parent1->personne_id ?? null,
                'lien_familial_id_parent_1' => $parent1->lien_familial_id ?? null,
                'nom_parent_1' => $parent1->personne->nom ?? null,
                'prenom_parent_1' => $parent1->personne->prenom ?? null,
                'sexe_parent_1' => $parent1->personne->sexe ?? null,
                'telephone_personnel_parent_1' => $parent1->personne->telephone_personnel ?? null,
                'libelle_parent_1' => $parent1->lienFamilial->libelle ?? null,

                'personne_id_parent_2' => $parent2->personne_id ?? null,
                'lien_familial_id_parent_2' => $parent2->lien_familial_id ?? null,
                'nom_parent_2' => $parent2->personne->nom ?? null,
                'prenom_parent_2' => $parent2->personne->prenom ?? null,
                'sexe_parent_2' => $parent2->personne->sexe ?? null,
                'telephone_personnel_parent_2' => $parent2->personne->telephone_personnel ?? null,
                'libelle_parent_2' => $parent2->lienFamilial->libelle ?? null,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du chargement des informations.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function update($id)
    {
        $param = request()->all();

        $infosAdresse = $param['infosAdresse'];
        $infosPersonne = $param['infosPersonne'];
        $infosPatient = $param['infosPatient'];
        $infosParent1 = $param['infosParent1'];
        $infosParent2 = $param['infosParent2'];

        // 1. Mise à jour de la personne
        $personne = Personne::findOrFail($id);
        $personne->nom = $infosPersonne['nom'];
        $personne->prenom = $infosPersonne['prenom'];
        $personne->telephone_personnel = $infosPersonne['telephone_personnel'];
        $personne->telephone_secondaire = $infosPersonne['telephone_secondaire'];
        $personne->profession_id = $infosPersonne['profession_id'];
        $personne->groupe_sanguin_id = $infosPersonne['groupe_sanguin_id'];
        $personne->ethnie_id = $infosPersonne['ethnie_id'];
        $personne->date_naissance = $infosPersonne['date_naissance'];
        $personne->age = $infosPersonne['age'];
        $personne->situation_matrimoniale_id = $infosPersonne['situation_matrimoniale_id'];
        $personne->regime_matrimoniale_id = $infosPersonne['regime_matrimoniale_id'];
        $personne->scolarite_id = $infosPersonne['scolarite_id'];

        $personne->sexe = $infosPersonne['sexe'];
        $personne->nationalite_actuelle_id = $infosPersonne['nationalite_actuelle_id'];

        $personne->cni = $infosPersonne['cni'];
        $personne->email = $infosPersonne['email'];
        $personne->save();

        //parent 1
        $personne1 = Personne::findOrFail($infosParent1['personne_id_parent_1']);
        $personne1->nom = $infosParent1['nom_parent_1'];
        $personne1->prenom = $infosParent1['prenom_parent_1'];
        $personne1->telephone_personnel = $infosParent1['telephone_personnel_parent_1'];
        $personne1->sexe = $infosParent1['sexe_parent_1'];
        $personne1->save();

        ParentPatient::where('personne_id', $infosParent1['personne_id_parent_1'])
            ->where('patient_id', $infosParent1['patient_id'])
            ->update([
                'lien_familial_id' => $infosParent1['lien_familial_id_parent_1'],
            ]);

        //parent 2
        $personne2 = Personne::findOrFail($infosParent2['personne_id_parent_2']);
        $personne2->nom = $infosParent2['nom_parent_2'];
        $personne2->prenom = $infosParent2['prenom_parent_2'];
        $personne2->telephone_personnel = $infosParent2['telephone_personnel_parent_2'];
        $personne2->sexe = $infosParent2['sexe_parent_2'];
        $personne2->save();


        ParentPatient::where('personne_id', $infosParent2['personne_id_parent_2'])
            ->where('patient_id', $infosParent2['patient_id'])
            ->update([
                'lien_familial_id' => $infosParent2['lien_familial_id_parent_2'],
            ]);

        // 1. Mise à jour de la adresse

        $adresse = Adresse::findOrFail($infosAdresse['adresse_id']);
        $adresse->precision_adresse = $infosAdresse['precision_adresse'];
        $adresse->quartier = $infosAdresse['quartier'];
        $adresse->village_ville = $infosAdresse['village_ville'];
        $adresse->commune = $infosAdresse['commune'];
        $adresse->region = $infosAdresse['region'];
        $adresse->save();


        // 2. Mise à jour du patient
        $patient = Patient::findOrFail($infosPatient['patient_id']);
        $patient->origine_geographique = $infosPatient['origine_geographique'];
        $patient->numero_dossier_source = $infosPatient['numero_dossier_source'];
        $patient->date_inclusion = $infosPatient['date_inclusion'];
        $patient->type_sdm_id = $infosPatient['type_sdm_id'];
        $patient->centre_suivi_id = $infosPatient['centre_suivi_id'];
        $patient->age_en_mois = $infosPatient['age_en_mois'];

        if (!empty($infosPatient['sexe_new'])) {
            // Sexe modifié, on met à jour le numéro dossier
            $numero_dossier = $patient->numero_dossier;
            $nouveauPrefixe = $infosPatient['sexe'] == 1 ? '1' : '2';
            $numero_dossier = substr_replace($numero_dossier, $nouveauPrefixe, 0, 1);
            $patient->numero_dossier = $numero_dossier;
        }

        $patient->save();

        return response()->json([
            'isSuccess' => true,
            'param' => $param,
        ]);
    }




    /**
     * GESTION DES LISTES PARAMETRABLES
     *
     */


    public function getListeInfosParametrables($id)
    {
        $param = request()->all();

        $nat_act_id = $param['nat_act_id'] ?? null;
        $profession_id = $param['profession_id'] ?? null;
        $ethnie_id = $param['ethnie_id'] ?? null;
        $sit_mat_id = $param['sit_mat_id'] ?? null;
        $reg_mat_id = $param['reg_mat_id'] ?? null;
        $groupe_sanguin_id = $param['groupe_sanguin_id'] ?? null;
        $lien_familial_id = $param['lien_familial_id'] ?? null;
        $scolarite_id = $param['scolarite_id'] ?? null;
        $type_consultation_id = $param['type_consultation_id'] ?? null;
        $circonstance_diagnostic_id = $param['circonstance_diagnostic_id'] ?? null;
        $type_manifestation_id = $param['type_manifestation_id'] ?? null;
        $siege_id = $param['siege_id'] ?? null;

        $tabInfosParametrables = [
            'nat_act_id' => null,
            'profession_id' => null,
            'ethnie_id' => null,
            'sit_mat_id' => null,
            'reg_mat_id' => null,
            'groupe_sanguin_id' => null,
            'adresse_id' => null,
            'scolarite_id' => null,
            'lien_familial_id' => null,
            'type_consultation_id' => null,
            'circonstance_diagnostic_id' => null,
            'type_manifestation_id' => null,
            'siege_id' => null,
        ];

        if ($nat_act_id) {
            $tabInfosParametrables['nat_act_id'] = NationaliteActuelle::find($nat_act_id);
        }

        if ($profession_id) {
            $tabInfosParametrables['profession_id'] = Profession::find($profession_id);
        }

        if ($ethnie_id) {
            $tabInfosParametrables['ethnie_id'] = Ethnie::find($ethnie_id);
        }

        if ($reg_mat_id) {
            $tabInfosParametrables['reg_mat_id'] = RegimeMatrimoniale::find($reg_mat_id);
        }

        if ($sit_mat_id) {
            $tabInfosParametrables['sit_mat_id'] = SituationMatrimoniale::find($sit_mat_id);
        }

        if ($groupe_sanguin_id) {
            $tabInfosParametrables['groupe_sanguin_id'] = GroupeSanguin::find($groupe_sanguin_id);
        }
        if ($lien_familial_id) {
            $tabInfosParametrables['lien_familial_id'] = LienFamilial::find($lien_familial_id);
        }
        if ($scolarite_id) {
            $tabInfosParametrables['scolarite_id'] = Scolarite::find($scolarite_id);
        }
        if ($type_consultation_id) {
            $tabInfosParametrables['type_consultation_id'] = TypeConsultation::find($type_consultation_id);
        }
        if ($circonstance_diagnostic_id) {
            $tabInfosParametrables['circonstance_diagnostic_id'] = CirconstanceDiagnostic::find($circonstance_diagnostic_id);
        }
        if ($type_manifestation_id) {
            $tabInfosParametrables['type_manifestation_id'] = TypeManifestationHemoragique::find($type_manifestation_id);
        }
        if ($siege_id) {
            $tabInfosParametrables['siege_id'] = Siege::find($siege_id);
        }
        return response()->json([
            'isSuccess' => true,
            'tabInfosParametrables' => $tabInfosParametrables
        ]);
    }


    public function listNationaliteActuelles()
    {
        $listNationaliteActuelles = NationaliteActuelle::all();

        return response()->json([
            'isSuccess' => true,
            'listNationaliteActuelles' => $listNationaliteActuelles
        ]);
    }
    public function listLienFamilials()
    {
        $listLienFamilials = LienFamilial::all();

        return response()->json([
            'isSuccess' => true,
            'listLienFamilials' => $listLienFamilials
        ]);
    }
    public function listProfessions()
    {
        $listProfessions = Profession::all();

        return response()->json([
            'isSuccess' => true,
            'listProfessions' => $listProfessions
        ]);
    }
    public function listGroupeSanguins()
    {
        $listGroupeSanguins = GroupeSanguin::all();

        return response()->json([
            'isSuccess' => true,
            'listGroupeSanguins' => $listGroupeSanguins
        ]);
    }
    public function listEthnies()
    {
        $listEthnies = Ethnie::all();

        return response()->json([
            'isSuccess' => true,
            'listEthnies' => $listEthnies
        ]);
    }


    public function listTypeSdm()
    {
        $listTypeSdm = TypeSdm::all();

        return response()->json([
            'isSuccess' => true,
            'listTypeSdm' =>  $listTypeSdm
        ]);
    }

    public function listCentreSuivi()
    {
        $listCentreSuivi = CentreSuivi::all();

        return response()->json([
            'isSuccess' => true,
            'listCentreSuivi' =>  $listCentreSuivi
        ]);
    }


    public function listSituationMatrimoniales()
    {
        $listSituationMatrimoniales = SituationMatrimoniale::all();

        return response()->json([
            'isSuccess' => true,
            'listSituationMatrimoniales' => $listSituationMatrimoniales
        ]);
    }
    public function listRegimeMatrimoniales()
    {
        $listRegimeMatrimoniales = RegimeMatrimoniale::all();

        return response()->json([
            'isSuccess' => true,
            'listRegimeMatrimoniales' => $listRegimeMatrimoniales
        ]);
    }
    public function listAdresses()
    {
        $listAdresses = Adresse::all();

        return response()->json([
            'isSuccess' => true,
            'listAdresses' => $listAdresses
        ]);
    }
    public function listScolarites()
    {
        $listScolarites = Scolarite::all();

        return response()->json([
            'isSuccess' => true,
            'listScolarites' => $listScolarites
        ]);
    }
    public function listTypeConsultations()
    {
        $listTypeConsultations = TypeConsultation::all();

        return response()->json([
            'isSuccess' => true,
            'listTypeConsultations' => $listTypeConsultations
        ]);
    }

    public function listCirconstanceDiagnostics()
    {
        $listCirconstanceDiagnostics = CirconstanceDiagnostic::all();

        return response()->json([
            'isSuccess' => true,
            'listCirconstanceDiagnostics' => $listCirconstanceDiagnostics
        ]);
    }


    public function listMaladies()
    {
        $listMaladies = Maladie::all();

        return response()->json([
            'isSuccess' => true,
            'listMaladies' => $listMaladies
        ]);
    }

    public function listChirurgies()
    {
        $listChirurgies = Chirurgie::all();

        return response()->json([
            'isSuccess' => true,
            'listChirurgies' => $listChirurgies
        ]);
    }

    public function listTraitements()
    {
        $listTraitements = Traitement::all();

        return response()->json([
            'isSuccess' => true,
            'listTraitements' => $listTraitements
        ]);
    }

    public function listVaccins()
    {
        $listVaccins = Vaccin::all();

        return response()->json([
            'isSuccess' => true,
            'listVaccins' => $listVaccins
        ]);
    }



    public function listCategorieAllergies($id)
    {
        $categories = CategorieAllergie::select('id', 'nom_categorie')->get();
        return response()->json(['listCategorieAllergies' => $categories]);
    }


    public function listAllergies($categoryId)
    {
        $allergies = Allergie::where('categorie_allergie_id', $categoryId)
            ->select('id', 'nom_allergie', 'est_autre')
            ->get();
        return response()->json(['listAllergies' => $allergies]);
    }


    public function listComplications()
    {
        $listComplications = Complication::all();

        return response()->json([
            'isSuccess' => true,
            'listComplications' => $listComplications
        ]);
    }

    public function listManifestationHemoragiques()
    {
        $listManifestationHemoragiques = TypeManifestationHemoragique::all();

        return response()->json([
            'isSuccess' => true,
            'listManifestationHemoragiques' => $listManifestationHemoragiques
        ]);
    }

    public function listSieges()
    {
        $listSieges = Siege::all();

        return response()->json([
            'isSuccess' => true,
            'listSieges' => $listSieges
        ]);
    }

    public function creerNouveauNumeroDossier($sexe)
    {
        $date = new \DateTime();
        $mois = $date->format('m');
        $annee = $date->format('Y');
        $lastpatient = $this->getLastPatient();

        if ($lastpatient->isSuccess) {
            if ($lastpatient->data && $lastpatient->data->mois == $mois && $lastpatient->data->annee == $annee) {
                $suivant = $this->numeroOrdreTroisChiffre(((int)$lastpatient->data->ordre) + 1);
                $numero_dossier = $sexe . ' ' . $suivant . ' ' . $mois . '' . $annee;
                return ['numero_dossier' => $numero_dossier, 'ordre' => $suivant, 'mois' => $mois, 'annee' => $annee];
            } else {
                $ordre = $this->numeroOrdreTroisChiffre(1);
                $numero_dossier = $sexe . ' ' . $ordre . ' ' . $mois . '' . $annee;
                return ['numero_dossier' => $numero_dossier, 'ordre' => $ordre, 'mois' => $mois, 'annee' => $annee];
            }
        } else {
            $ordre = $this->numeroOrdreTroisChiffre(1);
            $numero_dossier = $sexe . ' ' . $ordre . ' ' . $mois . '' . $annee;
            return ['numero_dossier' => $numero_dossier, 'ordre' => $ordre, 'mois' => $mois, 'annee' => $annee];
        }
    }

    public function getLastPatient()
    {
        $patient = Patient::orderBy('id', 'desc')->first();

        if ($patient) {
            return (object)[
                'isSuccess' => true,
                'data' => (object)[
                    'mois' => $patient->mois,
                    'annee' => $patient->annee,
                    'ordre' => $patient->ordre,
                ]
            ];
        }

        return (object)['isSuccess' => false];
    }


    public function numeroOrdreTroisChiffre($ordre)
    {
        $nbCharNum = 3 - strlen($ordre);
        $chaine = "";
        for ($i = 1; $i <= $nbCharNum; $i++) {
            $chaine .= '0';
        }
        $chaine .= $ordre;
        return $chaine;
    }

    public function indexParent($id)
    {
        try {
            $patient = Patient::findOrFail($id);

            $parentPatients = ParentPatient::with(['personne', 'lienFamilial'])
                ->where('patient_id', $patient->id)
                ->get();

            // Transformation des données pour l'interface
            $parents = $parentPatients->map(function ($parent) {
                return [
                    'personne_id' => $parent->personne_id,
                    'patient_id' => $parent->patient_id,
                    'lien_familial_id' => $parent->lien_familial_id,

                    'nom' => $parent->personne->nom ?? '',
                    'prenom' => $parent->personne->prenom ?? '',
                    'sexe' => $parent->personne->sexe ?? '',
                    'telephone_personnel' => $parent->personne->telephone_personnel ?? '',
                    'libelle' => $parent->lienFamilial->libelle ?? '',
                ];
            });

            return response()->json([
                'success' => true,
                'parents' => $parents
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du chargement des informations.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
