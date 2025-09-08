<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthCheck
{
    /**
     * Liste des acc�s autoris�s selon le type d'utilisateur
     */
    protected array $accessMap = [
        // Secr�taire (type 1), M�decin (2), Admin (3)
        'dossiers' => [1, 2],
        'consultations' => [2],
        'accueil/show' => [3],
        'auth/register' => [3],
        'auth/save' => [3],
        // ajouter d'autres routes ici...
    ];

    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        // 1. Non connect� ? redirection vers login
        if (!$user && !$request->is('login')) {
            return redirect()->route('login')->with('error', 'Vous devez vous authentifier !');
        }

        // 2. Connect� mais sur la page login ? redirection vers la page d�accueil selon type
        if ($user && $request->is('login')) {
            return match ($user->type) {
                1 => redirect('/dossiers'),
                2 => redirect('/consultations'),
                //3 => redirect('/accueil/show'),
                3 => redirect()->route('accueil.show'),
                default => redirect('/'),
            };
        }

        // 3. V�rification des droits d'acc�s
        if ($user) {
            $path = $request->path(); // Ex: dossiers/create
            $routeKey = $this->getRouteKey($path);

            if (array_key_exists($routeKey, $this->accessMap)) {
                if (!in_array($user->type, $this->accessMap[$routeKey])) {
                    abort(403, "Acc�s refus� : vous n�avez pas les droits pour cette ressource.");
                }
            }
        }

        return $next($request)
            ->header('Cache-Control', 'no-cache, no-store, max-age=0, must-revalidate')
            ->header('Pragma', 'no-cache')
            ->header('Expires', 'Sat, 01 Jan 1990 00:00:00 GMT');
    }

    /**
     * Retourne une version normalis�e de la route pour la correspondance dans accessMap.
     */
    private function getRouteKey(string $path): string
    {
        $segments = explode('/', $path);
        return count($segments) > 1 ? "{$segments[0]}/{$segments[1]}" : $segments[0];
    }

    private function VerifyAccessToUser($route, $user_type, $request)
    {

        /* 1 = Secretaire ; 2 = Médecin ; 3 = Administrateur */
        $type_List = array(1, 2, 3); //A récupérer niveau de la BD
        $path_List_Access_Users = array(

            //Ressources du profil secrétaire
            //Ressources du profil secrétaire
            'accueil' => array(1, 2, 3),

            'dossiers' => array(1, 2),
            'dossiers/create' => array(1, 2),
            'dossiers/indexParent' => array(1, 2),
            'dossiers/save' => array(1, 2),
            'dossiers/edit' => array(1, 2),
            'dossiers/update' => array(1, 2),
            'dossiers/delete' => array(1, 2),
            'dossiers/listNationaliteActuelles' => array(1, 2),
            'dossiers/listProfessions' => array(1, 2),
            'dossiers/listEthnies' => array(1, 2),
            'dossiers/listSituationMatrimoniales' => array(1, 2),
            'dossiers/getListeInfosParametrables' => array(1, 2),

            'admissions' => array(1, 2),
            'admissions/show' => array(1, 2),
            'admissions/listActes' => array(1, 2),
            'admissions/save' => array(1, 2),
            'admissions/update' => array(1, 2),
            'admissions/listeActesAdmission' => array(1, 2),
            'admissions/suppressionAdmission' => array(1, 2),

            'rendezvous' => array(1, 2),
            'rendezvous/save' => array(1, 2),
            'rendezvous/create' => array(1, 2),
            'rendezvous/show' => array(1, 2),
            'rendezvous/update' => array(1, 2),
            'rendezvous/delete' => array(1, 2),
            'rendezvous/listeHeuresPrisesPourUneDate' => array(1, 2),
            'rendezvous/getListePatientsAyantEndoscopiesAvecDelais' => array(1, 2),
            'rendezvous/getListeDelaisEndoscopies' => array(1, 2),
            'rendezvous/setDelaisEndoscopieVue' => array(1, 2),
            'rendezvous/getListePatientsAyantEndoscopiesAvecDelaisNonEncoreVue' => array(1, 2),
            'rendezvous/saveFixeRdvEndoscopies' => array(1, 2),
            'rendezvous/setDelaisRendezVousVue' => array(1, 2),
            'rendezvous/saveFixeRdvConsultations' => array(1, 2),

            'auth' => array(1, 3),

            //Ressources du profil administrateur
            'auth/register' => array(3),
            'auth/save' => array(3),
            'accueil/show' => array(3),
            'accueil/modifier' => array(3),
            'accueil/saveEditEtatCivilUser' => array(3),
            'accueil/saveEditAuthUser' => array(3),


            //Ressources du profil médecin
            //Ressources du profil médecin
            'consultations' => array(2),
            'consultations/listAnalysesBiologiques' => array(2),
            'consultations/listAnalysesRadiologiques' => array(2),
            'consultations/listExamensEndoscopiques' => array(2),

            'consultations/rechargerDonneesDossierPatient' => array(2),
            'consultations/rechargerDonneesAnalyseBiologiquesConsultations' => array(2),
            'consultations/rechargerDonneesSuiviTransfertHospitalisation' => array(2),
            'consultations/rechargerDonneesExamensImageriesConsultations' => array(2),
            'consultations/rechargerDonneesEndoscopiesConsultations' => array(2),

            'consultations/saveMotifsConsultation' => array(2),
            'consultations/saveAntecedentsPersonnels' => array(2),
            'consultations/saveAntecedentsFamiliaux' => array(2),
            'consultations/saveHistoireMaladie' => array(2),
            'consultations/saveResumeMedical' => array(2),
            'consultations/saveSuiviUlterieur' => array(2),
            'consultations/saveTransfert' => array(2),
            'consultations/saveHospitalisation' => array(2),
            'consultations/saveAnalysesBiologiques' => array(2),
            'consultations/saveExamensImageries' => array(2),
            'consultations/saveEndoscopies' => array(2),
            'consultations/saveMedicamentsOrdonnancePrescrit' => array(2),
            'consultations/saveNouveauxMedicaments' => array(2),

            'consultations/imprimeDemandeAnalysesBiologiquesPDF' => array(2),
            'consultations/imprimeTraitementMedicamenteuxPDF' => array(2),
            'consultations/imprimeDemandeExamenImageriePDF' => array(2),
            'consultations/imprimeDemandeEndoscopiePDF' => array(2),

            'consultations/listesParametresTraitementMedicamenteux' => array(2),
            'consultations/getMedicamentsOrdonnancePrescrit' => array(2),
            'consultations/getListeStructuresSanitaires' => array(2),
            'consultations/getListeServicesStructureSanitaire' => array(2),
            'consultations/imprimeDemandeTransfertPDF' => array(2),
            'consultations/saveExamenPhysique' => array(2),
            'consultations/show' => array(2),
            'consultations/listeHistoriqueConsultationDuPatient' => array(2),
            'consultations/imprimeHistoriqueConsultationPatientPDF' => array(2),
            'consultations/editMotifConsultations' => array(2),
            'consultations/{$id}/editInfos' => array(2),
            'consultations/updateMotifConsultations' => array(2),

        );



        //formatage de la route
        $routeExplode = explode('/', $route);
        if (count($routeExplode) > 2) {
            $route = $routeExplode[0] . '/' . $routeExplode[1];
        }

        //Verifications des accès à l'utilisateur
        if (in_array($user_type, $type_List)) {
            if (array_key_exists($route, $path_List_Access_Users)) {
                if (in_array($user_type, $path_List_Access_Users[$route])) {
                    return true;
                } else {

                    $url = $request->url();
                    $path = $request->path();
                    $href = str_replace($path, 'auth/login', $url);

                    echo ("<span style='color: black; font-size: 20px;'> Vous n'avez pas accès à cette ressource => <a href='" . $href . "'>Cliquez !</a></span>");
                    exit();
                }
            } else {
                echo ("<span style='color: black; font-size: 20px;'> Cette ressource n'est pas définie </span>");
                exit();
            }
        } else {
            echo ("<span style='color: black; font-size: 20px;'> Cet utilisateur (n'existe pas) n'a pas accès à cette ressource </span>");
            exit();
        }
    }
}