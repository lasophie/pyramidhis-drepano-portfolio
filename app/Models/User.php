<?php

namespace App\Models;

use App\Models\GenodrepTable\GenoCommentaires;
use App\Models\GenodrepTable\Q1;
use App\Models\GenodrepTable\Q2AgentsInfectieux;
use App\Models\GenodrepTable\Q2AnemiesAigues;
use App\Models\GenodrepTable\Q2AntecedentsInfectionsGraves;
use App\Models\GenodrepTable\Q2AutresAnomaliesCliniques;
use App\Models\GenodrepTable\Q2Cardiomyopathies;
use App\Models\GenodrepTable\Q2CrisesVasoOcclusives;
use App\Models\GenodrepTable\Q2Dactylites;
use App\Models\GenodrepTable\Q2Grossesses;
use App\Models\GenodrepTable\Q2GroupesSanguins;
use App\Models\GenodrepTable\Q2Hospitalisations;
use App\Models\GenodrepTable\Q2HypertensionsArterielles;
use App\Models\GenodrepTable\Q2MaladiesFoies;
use App\Models\GenodrepTable\Q2MaladiesVesiculaires;
use App\Models\GenodrepTable\Q2Nephropathies;
use App\Models\GenodrepTable\Q2Osteonecroses;
use App\Models\GenodrepTable\Q2Priapismes;
use App\Models\GenodrepTable\Q2RetardsCroissances;
use App\Models\GenodrepTable\Q2Retinopathies;
use App\Models\GenodrepTable\Q2SyndromesThoraciquesAigus;
use App\Models\GenodrepTable\Q2UlceresJambe;
use App\Models\GenodrepTable\Q2VasculopathiesCerebrales;
use App\Models\GenodrepTable\Q3DonneesBiologiques;
use App\Models\GenodrepTable\Q3Vaccins;
use App\Models\GenodrepTable\Q4Traitements;
use App\Models\GenodrepTable\Q4Vaccins;
use App\Models\GenodrepTable\Q5Traitements;
use App\Models\GenodrepTable\Q6;
use App\Models\GenodrepTable\Q7;
use App\Models\GenodrepTable\Q8;
use App\Models\ParametrableTable\Acte;
use App\Models\ParametrableTable\Adresse;
use App\Models\ParametrableTable\AnalyseBiologique;
use App\Models\ParametrableTable\AnalyseRadiologique;
use App\Models\ParametrableTable\Endoscopie;
use App\Models\ParametrableTable\Ethnie;
use App\Models\ParametrableTable\ExplorationFonctionnelle;
use App\Models\ParametrableTable\GroupeSanguin;
use App\Models\ParametrableTable\NationaliteActuelle;
use App\Models\ParametrableTable\Profession;
use App\Models\ParametrableTable\Race;
use App\Models\ParametrableTable\regimeMatrimoniale;
use App\Models\ParametrableTable\RvMotif;
use App\Models\ParametrableTable\SituationMatrimoniale;
use App\Models\ParametrableTable\HabitudeVie;
use App\Models\ParametrableTable\MedicauxAntecedent;
use App\Models\ParametrableTable\Batiment;
use App\Models\ParametrableTable\Salle;
use App\Models\ParametrableTable\TypeEmploye;
use App\Models\ParametrableTable\Departement;
use App\Models\ParametrableTable\EndoscopieDelai;
use App\Models\ParametrableTable\GynecoObstetriqueAntecedent;
use App\Models\ParametrableTable\ListeDiagnostic;
use App\Models\ParametrableTable\Scolarite;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

//use Laravel\Passport\HasApiTokens;

class User extends Authenticatable
{
    //use HasFactory, Notifiable, HasApiTokens;
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'personne_id',
        'name',
        'email',
        'password',
        'type',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function personnes()
    {
        return $this->hasMany(Personne::class);
    }
    public function personne()
    {
        return $this->belongsTo(Personne::class);
    }


    public function demandeHospitalisations()
    {
        return $this->hasMany(DemandeHospitalisation::class);
    }

    public function historiqueAffectations()
    {
        return $this->hasMany(HistoriqueAffectation::class);
    }

    public function diagnostics()
    {
        return $this->hasMany(Diagnostic::class);
    }

    public function deces()
    {
        return $this->hasMany(Dece::class);
    }

    public function communes()
    {
        return $this->hasMany(Commune::class);
    }

    public function motifAdmissions()
    {
        return $this->hasMany(MotifAdmission::class);
    }
    public function typeConsultations()
    {
        return $this->hasMany(TypeConsultation::class);
    }

    public function examenPhysiques()
    {
        return $this->hasMany(ExamenPhysique::class);
    }

    public function structureSanitairesServices()
    {
        return $this->hasMany(StructureSanitairesService::class);
    }


    public function soinsHospitalisations()
    {
        return $this->hasMany(SoinsHospitalisation::class);
    }

    public function demandeVpas()
    {
        return $this->hasMany(DemandeVpa::class);
    }

    public function resultatVpas()
    {
        return $this->hasMany(ResultatVpa::class);
    }

    public function histoireMaladies()
    {
        return $this->hasMany(HistoireMaladie::class);
    }

    public function majors()
    {
        return $this->hasMany(Major::class);
    }

    public function patients()
    {
        return $this->hasMany(Patient::class);
    }

    public function iparents()
    {
        return $this->hasMany(Iparent::class);
    }

    public function rendezVous()
    {
        return $this->hasMany(RendezVou::class);
    }

    public function admissionActes()
    {
        return $this->hasMany(AdmissionsActe::class);
    }

    public function employes()
    {
        return $this->hasMany(Employe::class);
    }

    public function typeEmployes()
    {
        return $this->hasMany(TypeEmploye::class);
    }

    public function services()
    {
        return $this->hasMany(Service::class);
    }

    public function servicesEmployes()
    {
        return $this->hasMany(ServicesEmploye::class);
    }


    public function patients_habitudeVies()
    {
        return $this->hasMany(PatientsHabitudeVie::class);
    }

    public function analyseBiologiques_consultations()
    {
        return $this->hasMany(AnalyseBiologiquesConsultation::class);
    }

    public function analyseRadiologiques_consultations()
    {
        return $this->hasMany(AnalyseRadiologiquesConsultation::class);
    }

    public function bandelettes()
    {
        return $this->hasMany(Bandelette::class);
    }

    public function sortieHospitalisations()
    {
        return $this->hasMany(SortieHospitalisation::class);
    }

    public function medecins()
    {
        return $this->hasMany(Medecin::class);
    }

    public function admissions()
    {
        return $this->hasMany(Admission::class);
    }

    public function typeAdmissions()
    {
        return $this->hasMany(TypeAdmission::class);
    }

    public function consultations()
    {
        return $this->hasMany(Consultation::class);
    }

    public function patientsMedicauxAntecedents()
    {
        return $this->hasMany(PatientsMedicauxAntecedent::class);
    }

    public function patientsChirurgicauxAntecedents()
    {
        return $this->hasMany(PatientsChirurgicauxAntecedent::class);
    }
    public function patientsFamiliauxAntecedents()
    {
        return $this->hasMany(PatientsFamiliauxAntecedent::class);
    }

    public function instrumentauxTraitements()
    {
        return $this->hasMany(InstrumentauxTraitement::class);
    }


    //ParametrableTable
    public function ethnies()
    {
        return $this->hasMany(Ethnie::class);
    }

    public function nationaliteActuelles()
    {
        return $this->hasMany(NationaliteActuelle::class);
    }

    public function professions()
    {
        return $this->hasMany(Profession::class);
    }    
    public function circonstanceDiagnostics()
    {
        return $this->hasMany(CirconstanceDiagnostic::class);
    }
    public function sieges()
    {
        return $this->hasMany(Siege::class);
    }
    public function groupeSanguins()
    {
        return $this->hasMany(GroupeSanguin::class);
    }

    public function races()
    {
        return $this->hasMany(Race::class);
    }

    public function regimeMatrimoniales()
    {
        return $this->hasMany(regimeMatrimoniale::class);
    }

    public function situationMatrimoniales()
    {
        return $this->hasMany(SituationMatrimoniale::class);
    }

    public function rvMotifs()
    {
        return $this->hasMany(RvMotif::class);
    }
    public function scolarites()
    {
        return $this->hasMany(Scolarite::class);
    }
        public function adresses()
    {
        return $this->hasMany(Adresse::class);
    }
    public function actes()
    {
        return $this->hasMany(Acte::class);
    }

    public function analyseBiologiques()
    {
        return $this->hasMany(AnalyseBiologique::class);
    }
    public function analyseRadiologiques()
    {
        return $this->hasMany(AnalyseRadiologique::class);
    }

    public function motifs()
    {
        return $this->hasMany(Motif::class);
    }

    public function infirmiers()
    {
        return $this->hasMany(Infirmier::class);
    }

    public function constantes()
    {
        return $this->hasMany(Constante::class);
    }

    public function motifs_consultations()
    {
        return $this->hasMany(MotifsConsultation::class);
    }

    public function medicaments()
    {
        return $this->hasMany(Medicament::class);
    }

    public function ordonnances()
    {
        return $this->hasMany(Ordonnance::class);
    }

    public function ordonnances_medicaments()
    {
        return $this->hasMany(OrdonnancesMedicament::class);
    }

    public function endoscopies()
    {
        return $this->hasMany(Endoscopie::class);
    }

    public function endoscopies_consultations()
    {
        return $this->hasMany(EndoscopiesConsultation::class);
    }

    public function explorationFonctionnelles()
    {
        return $this->hasMany(ExplorationFonctionnelle::class);
    }

    public function explorationFonctionnelles_consultations()
    {
        return $this->hasMany(ExplorationFonctionnellesConsultation::class);
    }

    public function habitudevie()
    {
        return $this->hasMany(HabitudeVie::class);
    }


    public function secretaires()
    {
        return $this->hasMany(Secretaire::class);
    }

    public function batiments()
    {
        return $this->hasMany(Batiment::class);
    }

    public function salles()
    {
        return $this->hasMany(Salle::class);
    }

    public function lits()
    {
        return $this->hasMany(Lit::class);
    }

    public function hospitalisations()
    {
        return $this->hasMany(Hospitalisation::class);
    }

    public function hospitalisations_lits()
    {
        return $this->hasMany(HospitalisationsLit::class);
    }

    public function consultationMotifs()
    {
        return $this->hasMany(ConsultationMotif::class);
    }

    public function medicauxAntecedents()
    {
        return $this->hasMany(MedicauxAntecedent::class);
    }

    public function departements()
    {
        return $this->hasMany(Departement::class);
    }

    public function structures_sanitaires()
    {
        return $this->hasMany(StructureSanitaire::class);
    }

    public function transferts()
    {
        return $this->hasMany(Transfert::class);
    }

    public function gyneco_obstetrique_antecedents()
    {
        return $this->hasMany(GynecoObstetriqueAntecedent::class);
    }

    public function patients_gyneco_obstetrique_antecedents()
    {
        return $this->hasMany(PatientsGynecoObstetriqueAntecedent::class);
    }

    public function protocole_operatoires()
    {
        return $this->hasMany(ProtocoleOperatoire::class);
    }

    public function resumeMedicals()
    {
        return $this->hasMany(ResumeMedical::class);
    }

    public function rendezVousConsultations()
    {
        return $this->hasMany(RendezVousConsultation::class);
    }

    public function transfertConsultations()
    {
        return $this->hasMany(TransfertConsultation::class);
    }

    public function hospitalisationConsultations()
    {
        return $this->hasMany(HospitalisationConsultation::class);
    }

    public function endoscopieDelais()
    {
        return $this->hasMany(EndoscopieDelai::class);
    }

    public function endoscopieDelaiVues()
    {
        return $this->hasMany(EndoscopieDelaiVue::class);
    }

    public function instrumentalTraitements()
    {
        return $this->hasMany(InstrumentalTraitement::class);
    }

    public function chirurgicalTraitements()
    {
        return $this->hasMany(ChirurgicalTraitement::class);
    }

    public function listeDiagnostics()
    {
        return $this->hasMany(ListeDiagnostic::class);
    }

    public function resultatHemogrammes()
    {
        return $this->hasMany(ResultatHemogramme::class);
    }

    public function resultatIonogrammes()
    {
        return $this->hasMany(ResultatIonogramme::class);
    }

    public function resultatTps()
    {
        return $this->hasMany(ResultatTp::class);
    }

    public function resultatAutreAnalyseBiologiques()
    {
        return $this->hasMany(ResultatAutreAnalyseBiologique::class);
    }

    public function resultatEndoscopies()
    {
        return $this->hasMany(ResultatEndoscopie::class);
    }

    public function resultatExamenImageries()
    {
        return $this->hasMany(ResultatExamenImagerie::class);
    }

    public function resultatGroupages()
    {
        return $this->hasMany(ResultatGroupage::class);
    }

    public function resultatAutreExamenImageries()
    {
        return $this->hasMany(ResultatAutreExamenImagerie::class);
    }

    public function resultatAutreEndoscopies()
    {
        return $this->hasMany(ResultatAutreEndoscopie::class);
    }

    public function suiviPatients()
    {
        return $this->hasMany(SuiviPatient::class);
    }
    public function lienFamilials()
    {
        return $this->hasMany(LienFamilial::class);
    }
    public function parentPatients()
    {
        return $this->hasMany(ParentPatient::class);
    }
    public function consultationDiagnostics()
    {
        return $this->hasMany(ConsultationDiagnostic::class);
    }
        public function diagnosticHemorragiques()
    {
        return $this->hasMany(DiagnosticHemorragique::class);
    }
}
