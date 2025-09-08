<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DossierController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\AdmissionController;
use App\Http\Controllers\ConsultationController;
use App\Http\Controllers\AccueilController;
use App\Http\Controllers\ParametreController;
use App\Http\Controllers\RendezvousController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});
//Connexion et déconnexion
//Route::get('/auth/logout', [AccueilController::class, 'logout'])->name('auth.logout');
Route::post('/auth/check', [AccueilController::class, 'check'])->name('auth.check');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
Route::get('/consultations/{id}/ordonnance', [ConsultationController::class, 'afficherOrdonnance'])->name('consultations.ordonnance');
Route::get('/consultations/{id}/edit-motif', [ConsultationController::class, 'editMotifConsultations']);
Route::get('/consultations/{id}/edit-Infos', [ConsultationController::class, 'editInfos']);

Route::group(['middleware' => ['AuthCheck']], function () {
    Route::get('/auth/login', [AccueilController::class, 'login'])->name('auth.login');
    Route::get('/auth/register', [AccueilController::class, 'register'])->name('auth.register');
    Route::post('/auth/save', [AccueilController::class, 'save'])->name('auth.save');

    Route::resource('accueil', AccueilController::class);
    Route::prefix('accueil')->group(function () {
        //Route::get('/index', [AccueilController::class, 'index'])->name('accueil.index');
        //Route::get('/accueil/show', [AccueilController::class, 'show'])->name('accueil.show');
        Route::get('/show', [AccueilController::class, 'show'])->name('accueil.show');
        //Route::get('/show', [AccueilController::class, 'show'])->name('accueil.show');
        Route::get('/modifier/{id}', [AccueilController::class, 'modifier'])->name('accueil.modifier');
        Route::post('/saveEditEtatCivilUser', [AccueilController::class, 'saveEditEtatCivilUser'])->name('accueil.saveEditEtatCivilUser');
        Route::post('/saveEditAuthUser', [AccueilController::class, 'saveEditAuthUser'])->name('accueil.saveEditAuthUser');
        Route::get('/parametrage/listeTables/{id}', [AccueilController::class, 'listeTables'])->name('parametrage.listeTables');
        Route::get('/parametrage/ajouterElementTable/{id}', [AccueilController::class, 'ajouterElementTable'])->name('parametrage.ajouterElementTable');
    });


    /** Fin module Post de test */



    Route::resource('dossiers', DossierController::class);
    Route::prefix('dossiers')->group(function () {
        Route::get('/create', [DossierController::class, 'create'])->name('dossiers.create');
        Route::get('/indexParent/{patient_id}', [DossierController::class, 'indexParent'])->name('dossiers.indexParent');

        Route::post('/save', [DossierController::class, 'save'])->name('dossiers.save');
        Route::get('/edit/{id}', [DossierController::class, 'edit'])->name('dossiers.edit');
        Route::put('/update/{id}', [DossierController::class, 'update'])->name('dossiers.update');
        Route::get('/delete/{id}', [DossierController::class, 'delete'])->name('dossiers.delete');
        Route::get('/listNationaliteActuelles/{id}', [DossierController::class, 'listNationaliteActuelles'])->name('dossiers.listNationaliteActuelles');
        Route::get('/listProfessions/{id}', [DossierController::class, 'listProfessions'])->name('dossiers.listProfessions');
        Route::get('/listEthnies/{id}', [DossierController::class, 'listEthnies'])->name('dossiers.listEthnies');
        Route::get('/listGroupeSanguins/{id}', [DossierController::class, 'listGroupeSanguins'])->name('dossiers.listGroupeSanguins');
        Route::get('/listSituationMatrimoniales/{id}', [DossierController::class, 'listSituationMatrimoniales'])->name('dossiers.listSituationMatrimoniales');
        Route::get('/listRegimeMatrimoniales/{id}', [DossierController::class, 'listRegimeMatrimoniales'])->name('dossiers.listRegimeMatrimoniales');
        Route::get('/listAdresses/{id}', [DossierController::class, 'listAdresses'])->name('dossiers.listAdresses');
        Route::get('/listScolarites/{id}', [DossierController::class, 'listScolarites'])->name('dossiers.listScolarites');
        Route::get('/listLienFamilials/{id}', [DossierController::class, 'listLienFamilials'])->name('dossiers.listLienFamilials');
        Route::get('/listTypeConsultations/{id}', [DossierController::class, 'listTypeConsultations'])->name('dossiers.listTypeConsultations');
        Route::get('/listCirconstanceDiagnostics/{id}', [DossierController::class, 'listCirconstanceDiagnostics'])->name('dossiers.listCirconstanceDiagnostics');
        Route::get('/listMaladies/{id}', [DossierController::class, 'listMaladies'])->name('dossiers.listMaladies');
        Route::get('/listManifestationHemoragiques/{id}', [DossierController::class, 'listManifestationHemoragiques'])->name('dossiers.listManifestationHemoragiques');
        Route::get('/listSieges/{id}', [DossierController::class, 'listSieges'])->name('dossiers.listSieges');
        Route::get('/getListeInfosParametrables/{id}', [DossierController::class, 'getListeInfosParametrables'])->name('dossiers.getListeInfosParametrables');
        Route::get('/listTypeSdm/{id}', [DossierController::class, 'listTypeSdm'])->name('dossiers.listTypeSdm');
        Route::get('/listCentreSuivi/{id}', [DossierController::class, 'listCentreSuivi'])->name('dossiers.listCentreSuivi');
        Route::get('/listChirurgies/{id}', [DossierController::class, 'listChirurgies'])->name('dossiers.listChirurgies');
        Route::get('/listTraitements/{id}', [DossierController::class, 'listTraitements'])->name('dossiers.listTraitements');
        Route::get('/listVaccins/{id}', [DossierController::class, 'listVaccins'])->name('dossiers.listVaccins');
        Route::get('listCategorieAllergies/{id}', [DossierController::class, 'listCategorieAllergies'])->name('dossiers.listCategorieAllergies');
        Route::get('listAllergies/{categoryId}', [DossierController::class, 'listAllergies'])->name('dossiers.listAllergies');
        Route::get('/listComplications/{id}', [DossierController::class, 'listComplications'])->name('dossiers.listComplications');
    });

    Route::prefix('nationalites')->group(function () {
        Route::get('/', action: [ParametreController::class, 'indexNationalite'])->name('nationalites.index');
        Route::get('/create', action: [ParametreController::class, 'createProfession'])->name('nationalites.create');
        Route::post('/save', [ParametreController::class, 'saveProfession'])->name('nationalites.save');
        Route::get('/edit/{id}', [ParametreController::class, 'editProfession'])->name('nationalites.edit');
        Route::get('/update/{id}', [ParametreController::class, 'updateProfession'])->name('nationalites.update');
        Route::get('/delete/{id}', [ParametreController::class, 'deletePtofession'])->name('nationalites.delete');
    });

    Route::prefix('professions')->group(function () {
        Route::get('/', action: [ParametreController::class, 'indexProfession'])->name('professions.index');
        Route::get('/create', action: [ParametreController::class, 'createProfession'])->name('professions.create');
        Route::post('/save', [ParametreController::class, 'saveProfession'])->name('professions.save');
        Route::get('/edit/{id}', [ParametreController::class, 'editProfession'])->name('professions.edit');
        Route::get('/update/{id}', [ParametreController::class, 'updateProfession'])->name('professions.update');
        Route::get('/delete/{id}', [ParametreController::class, 'deleteProfession'])->name('professions.delete');
    });
    Route::prefix('circonstanceDiagnostics')->group(function () {
        Route::get('/', action: [ParametreController::class, 'indexcirconstanceDiagnostic'])->name('circonstanceDiagnostics.index');
        Route::get('/create', action: [ParametreController::class, 'createcirconstanceDiagnostic'])->name('circonstanceDiagnostics.create');
        Route::post('/save', [ParametreController::class, 'savecirconstanceDiagnostic'])->name('circonstanceDiagnostics.save');
        Route::get('/edit/{id}', [ParametreController::class, 'editcirconstanceDiagnostic'])->name('circonstanceDiagnostics.edit');
        Route::get('/update/{id}', [ParametreController::class, 'updatecirconstanceDiagnostic'])->name('circonstanceDiagnostics.update');
        Route::get('/delete/{id}', [ParametreController::class, 'deletecirconstanceDiagnostic'])->name('circonstanceDiagnostics.delete');
    });
    Route::prefix('sieges')->group(function () {
        Route::get('/', action: [ParametreController::class, 'indexsiege'])->name('sieges.index');
        Route::get('/create', action: [ParametreController::class, 'createsiege'])->name('sieges.create');
        Route::post('/save', [ParametreController::class, 'savesiege'])->name('sieges.save');
        Route::get('/edit/{id}', [ParametreController::class, 'editsiege'])->name('sieges.edit');
        Route::get('/update/{id}', [ParametreController::class, 'updatesiege'])->name('sieges.update');
        Route::get('/delete/{id}', [ParametreController::class, 'deletesiege'])->name('sieges.delete');
    });
    // Route::post('/consultation/{id}/constantes/update', [ConsultationController::class, 'updateConstante'])->name('consultations.constantes.update');
    Route::get('/consultations/{id}/edit-motif', [ConsultationController::class, 'editMotifConsultations']);

    Route::resource('consultations', ConsultationController::class);
    Route::prefix('consultations')->group(function () {
        Route::get('/show', [ConsultationController::class, 'show'])->name('consultations.show');

        Route::get('/listAnalysesBiologiques/{id}', [ConsultationController::class, 'listAnalysesBiologiques'])->name('consultations.listAnalysesBiologiques');
        Route::get('/listAnalysesRadiologiques/{id}', [ConsultationController::class, 'listAnalysesRadiologiques'])->name('consultations.listAnalysesRadiologiques');
        Route::get('/listExamensEndoscopiques/{id}', [ConsultationController::class, 'listExamensEndoscopiques'])->name('consultations.listExamensEndoscopiques');

        Route::get('/rechargerDonneesDossierPatient/{id}', [ConsultationController::class, 'rechargerDonneesDossierPatient'])->name('consultations.rechargerDonneesDossierPatient');
        Route::get('/rechargerDonneesAnalyseBiologiquesConsultations/{id}', [ConsultationController::class, 'rechargerDonneesAnalyseBiologiquesConsultations'])->name('consultations.rechargerDonneesAnalyseBiologiquesConsultations');
        Route::get('/rechargerDonneesSuiviTransfertHospitalisation/{id}', [ConsultationController::class, 'rechargerDonneesSuiviTransfertHospitalisation'])->name('consultations.rechargerDonneesSuiviTransfertHospitalisation');
        Route::get('/rechargerDonneesExamensImageriesConsultations/{id}', [ConsultationController::class, 'rechargerDonneesExamensImageriesConsultations'])->name('consultations.rechargerDonneesExamensImageriesConsultations');
        Route::get('/rechargerDonneesEndoscopiesConsultations/{id}', [ConsultationController::class, 'rechargerDonneesEndoscopiesConsultations'])->name('consultations.rechargerDonneesEndoscopiesConsultations');

        Route::get('/saveMotifsConsultation/{id}', [ConsultationController::class, 'saveMotifsConsultation'])->name('consultations.saveMotifsConsultation');
        Route::get('/saveAntecedentsPersonnels/{id}', [ConsultationController::class, 'saveAntecedentsPersonnels'])->name('consultations.saveAntecedentsPersonnels');
        Route::get('/saveAntecedentsFamiliaux/{id}', [ConsultationController::class, 'saveAntecedentsFamiliaux'])->name('consultations.saveAntecedentsFamiliaux');
        Route::get('/saveHistoireMaladie/{id}', [ConsultationController::class, 'saveHistoireMaladie'])->name('consultations.saveHistoireMaladie');
        Route::get('/saveResumeMedical/{id}', [ConsultationController::class, 'saveResumeMedical'])->name('consultations.saveResumeMedical');
        Route::get('/saveExamenPhysique/{id}', [ConsultationController::class, 'saveExamenPhysique'])->name('consultations.saveExamenPhysique');
        Route::get('/saveSuiviUlterieur/{id}', [ConsultationController::class, 'saveSuiviUlterieur'])->name('consultations.saveSuiviUlterieur');
        Route::get('/saveTransfert/{id}', [ConsultationController::class, 'saveTransfert'])->name('consultations.saveTransfert');
        Route::get('/saveHospitalisation/{id}', [ConsultationController::class, 'saveHospitalisation'])->name('consultations.saveHospitalisation');

        Route::get('/saveAnalysesBiologiques/{id}', [ConsultationController::class, 'saveAnalysesBiologiques'])->name('consultations.saveAnalysesBiologiques');
        Route::get('/imprimeDemandeAnalysesBiologiquesPDF/{id}', [ConsultationController::class, 'imprimeDemandeAnalysesBiologiquesPDF'])->name('consultations.imprimeDemandeAnalysesBiologiquesPDF');
        Route::get('/imprimeTraitementMedicamenteuxPDF/{id}', [ConsultationController::class, 'imprimeTraitementMedicamenteuxPDF'])->name('consultations.imprimeTraitementMedicamenteuxPDF');

        Route::get('/saveExamensImageries/{id}', [ConsultationController::class, 'saveExamensImageries'])->name('consultations.saveExamensImageries');
        Route::get('/imprimeDemandeExamenImageriePDF/{id}', [ConsultationController::class, 'imprimeDemandeExamenImageriePDF'])->name('consultations.imprimeDemandeExamenImageriePDF');

        Route::get('/saveEndoscopies/{id}', [ConsultationController::class, 'saveEndoscopies'])->name('consultations.saveEndoscopies');
        Route::get('/imprimeDemandeEndoscopiePDF/{id}', [ConsultationController::class, 'imprimeDemandeEndoscopiePDF'])->name('consultations.imprimeDemandeEndoscopiePDF');

        Route::post('/saveMedicaments', [ConsultationController::class, 'saveMedicaments'])->name('consultations.saveMedicaments');
        Route::get('/listesParametresTraitementMedicamenteux/{id}', [ConsultationController::class, 'listesParametresTraitementMedicamenteux'])->name('consultations.listesParametresTraitementMedicamenteux');
        Route::get('/saveMedicamentsOrdonnancePrescrit/{id}', [ConsultationController::class, 'saveMedicamentsOrdonnancePrescrit'])->name('consultations.saveMedicamentsOrdonnancePrescrit');
        Route::get('/getMedicamentsOrdonnancePrescrit/{id}', [ConsultationController::class, 'getMedicamentsOrdonnancePrescrit'])->name('consultations.getMedicamentsOrdonnancePrescrit');
        Route::get('/saveNouveauxMedicaments/{id}', [ConsultationController::class, 'saveNouveauxMedicaments'])->name('consultations.saveNouveauxMedicaments');
        Route::get('/getListeStructuresSanitaires/{id}', [ConsultationController::class, 'getListeStructuresSanitaires'])->name('consultations.getListeStructuresSanitaires');
        Route::get('/getListeServicesStructureSanitaire/{id}', [ConsultationController::class, 'getListeServicesStructureSanitaire'])->name('consultations.getListeServicesStructureSanitaire');
        Route::get('/imprimeDemandeTransfertPDF/{id}', [ConsultationController::class, 'imprimeDemandeTransfertPDF'])->name('consultations.imprimeDemandeTransfertPDF');
        // Route::put('/consultations.updateMotifConsultations/{id}', [ConsultationController::class, 'updateMotifConsultations'])->name('consultations.updateMotifConsultations');
        // Route::put('/consultations/updateMotifConsultations/{id}', [ConsultationController::class, 'updateMotifConsultations'])->name('consultations.updateMotifConsultations');

        Route::get('/{id}/editInfosConsultation', [ConsultationController::class, 'editInfosConsultation'])->name('consultations.editInfosConsultation');
        Route::get('/editInfosConsultation/{id}', [ConsultationController::class, 'editInfosConsultation'])->name('consultations.editInfosConsultation');
        Route::get('/editMotifConsultations/{id}', [ConsultationController::class, 'editMotifConsultations'])->name('consultations.editMotifConsultations');
        Route::put('/updateMotifConsultations/{consultation_id}', [ConsultationController::class, 'updateMotifConsultations'])->name('consultations.updateMotifConsultations');
        Route::post('/saveInfosDiagnostic/{consultation_id}', [ConsultationController::class, 'saveInfosDiagnostic'])->name('consultations.saveInfosDiagnostic');
        Route::put('/updateInfosDiagnostic/{diagnostic_id}', [ConsultationController::class, 'updateInfosDiagnostic'])->name('consultations.updateInfosDiagnostic');

        Route::get('/listeHistoriqueConsultationDuPatient/{id}', [ConsultationController::class, 'listeHistoriqueConsultationDuPatient'])->name('consultations.listeHistoriqueConsultationDuPatient');
        Route::get('/imprimeHistoriqueConsultationPatientPDF/{id}', [ConsultationController::class, 'imprimeHistoriqueConsultationPatientPDF'])->name('consultations.imprimeHistoriqueConsultationPatientPDF');




        Route::post('/consultation', [ConsultationController::class, 'storeCirconstanceDiagnostic'])->name('consultation.circonstance.store');
        Route::post('/antecedents', [ConsultationController::class, 'storeAntecedentMedicalpersonnel'])->name('antecedent.store.medicalpersonel');
        Route::get('/antecedents/{patientId}', [ConsultationController::class, 'getAntecedentsMedicauxPersonnels'])->name('antecedent.get.medicalpersonel');
        Route::delete('/antecedents/{id}', [ConsultationController::class, 'deleteAntecedentMedicalPersonnel'])->name('antecedent.delete.medicalpersonel');
        Route::post('/antecedentfs', [ConsultationController::class, 'storeAntecedentMedicalfamilial'])->name('antecedent.store.medicalfamilial');
        Route::get('/antecedentfs/{patientId}', [ConsultationController::class, 'getAntecedentsMedicauxFamiliaux'])->name('antecedent.get.medicalfamilial');
        Route::delete('/antecedentfs/{id}', [ConsultationController::class, 'deleteAntecedentMedicalfamilial'])->name('antecedent.delete.medicalfamilial');

        Route::post('/antecedentvs', [ConsultationController::class, 'storeAntecedentVaccin'])->name('antecedent.store.medicalvaccin');
        Route::get('/vaccins/{patientId}', [ConsultationController::class, 'getAntecedentsVaccins'])->name('vaccins.get');
        Route::delete('/vaccins/{id}', [ConsultationController::class, 'deleteAntecedentVaccin'])->name('vaccins.delete');

        Route::post('/antecedentchs', [ConsultationController::class, 'storeAntecedentChirurgie'])->name('antecedent.store.medicalchirurgie');
        Route::get('/antecedentschs/{patientId}', [ConsultationController::class, 'getAntecedentsChirurgies'])->name('antecedent.get.medicalchirurgie');
        Route::delete('/antecedentchs/{id}', [ConsultationController::class, 'deleteAntecedentChirurgie'])->name('antecedent.delete.medicalchirurgie');

        Route::post('/antecedentgs', [ConsultationController::class, 'storeAntecedentGyneco'])->name('antecedent.store.medicalgyneco');
        Route::post('/antecedentcvos', [ConsultationController::class, 'storeAntecedentCvo'])->name('antecedent.store.medicalcvo');
        Route::post('/antecedenttrans', [ConsultationController::class, 'storeAntecedentTransfusion'])->name('antecedent.store.medicaltransfusion');
        Route::post('/antecedenthospi', [ConsultationController::class, 'storeAntecedentHospitalisation'])->name('antecedent.store.medicalhospitalisation');
        Route::get('/antecedentsms/{patientId}', [ConsultationController::class, 'getAntecedents'])->name('antecedent.get.medicalantecedentmultiple');


        Route::post('/antecedenttrait', [ConsultationController::class, 'storeAntecedentTraitement'])->name('antecedent.store.medicaltraitement');
        Route::get('/antecedentstrait/{patientId}', [ConsultationController::class, 'getAntecedentsTraitements'])->name('antecedent.get.medicaltraitement');
        Route::delete('/antecedenttrait/{id}', [ConsultationController::class, 'deleteAntecedentTraitement'])->name('antecedent.delete.medicaltraitement');

        Route::post('/antecedentcos', [ConsultationController::class, 'storeAntecedentComplication'])->name('antecedent.store.medicalcomplication');
        Route::get('/antecedentscos/{consultationId}', [ConsultationController::class, 'getAntecedentsComplications'])->name('antecedent.get.medicalcomplication');
        Route::delete('/antecedentcos/{id}', [ConsultationController::class, 'deleteAntecedentComplication'])->name('antecedent.delete.medicalcomplication');


        //Route::get('/parents-drepano', [ConsultationController::class, 'liste'])->name('parent-drepano.liste');
        Route::get('/parent-drepano/liste', [ConsultationController::class, 'liste'])->name('parent-drepano.liste');
        Route::post('/parents-drepano', [ConsultationController::class, 'storeParentDrepano'])->name('parent-drepano.store');
        Route::delete('/parents-drepano/{id}', [ConsultationController::class, 'destroy'])->name('parent-drepano.destroy');
        Route::get('/parents-drepano/{id}', [ConsultationController::class, 'showParentDrepano'])->name('parent-drepano.showParentDrepano');
        //Route::put('/parents-drepano/{id}', [ConsultationController::class, 'updateParentDrepano'])->name('parent-drepano.updateParentDrepano');
        //Route::get('/parent-drepano/edit/{id}', [ConsultationController::class, 'getParentDrepano'])->name('parent-drepano.getParentDrepano');
        //Route::get('/parent-drepano/edit/{id}', [ConsultationController::class, 'getParentDrepano'])->name('parent-drepano.getParentDrepano');
        Route::get('/consultations/parent-drepano/edit/{id}', [ConsultationController::class, 'getParentDrepano'])->name('parent-drepano.getParentDrepano');
        Route::post('/consultations/parent-drepano/update/{id}', [ConsultationController::class, 'updateParentDrepano'])->name('parent-drepano.updateParentDrepano');

        Route::post('/consultationet', [ConsultationController::class, 'storeEtatGeneral'])->name('consultation.store.medicaletat');
        Route::post('/consultationex', [ConsultationController::class, 'storeExamenphysique'])->name('consultation.store.medicalexamenphysique');
        Route::post('/consultationhm', [ConsultationController::class, 'storeHemogramme'])->name('consultation.store.medicalhemogramme');
        Route::post('/consultationel', [ConsultationController::class, 'storeElectrophorese'])->name('consultation.store.medicalelectrophorese');
        Route::post('/consultationtrans', [ConsultationController::class, 'storeTransaminase'])->name('consultation.store.medicaltransaminase');
        Route::post('/consultationmc', [ConsultationController::class, 'storeMicroalbuminurie'])->name('consultation.store.medicalmicroalbuminurie');
        Route::post('/consultationfe', [ConsultationController::class, 'storeFerritinemie'])->name('consultation.store.medicalferritinemie');
        Route::post('/consultationgr', [ConsultationController::class, 'storeGsrh'])->name('consultation.store.medicalgsrh');
        Route::post('/consultationoph', [ConsultationController::class, 'storeOphtalmo'])->name('consultation.store.medicalophtalmo');

        Route::get('/examens/radio/{consultationId}', [ConsultationController::class, 'getExamensRadios'])->name('examens.radio.get');
        Route::post('/examens/radio', [ConsultationController::class, 'storeExamenRadio'])->name('examens.radio.store');
        Route::delete('/examens/radio/{id}', [ConsultationController::class, 'deleteExamenRadio'])->name('examens.radio.delete');

        Route::get('/consultations/medicaments/{consultation_id}', [ConsultationController::class, 'getMedicaments'])->name('consultations.getMedicaments');
        // Route::get('/consultations/{id}/ordonnance', [ConsultationController::class, 'afficherOrdonnance'])->name('consultations.ordonnance');
        Route::post('/allergies', [ConsultationController::class, 'store'])->name('allergies.store');
        Route::get('/patients/allergie/{patientId}', [ConsultationController::class, 'showAllergie'])->name('patients.showAllergie');
        Route::get('/patients/{patient}/allergies', [ConsultationController::class, 'getAllergies']);
        Route::get('/patients/{id}/allergies', [ConsultationController::class, 'listAllergiesPatient'])->name('patients.allergies');





        //Route::post('/parent-drepano/update/{id}', [ConsultationController::class, 'updateParentDrepano'])->name('parent-drepano.updateParentDrepano');
    });



    Route::resource('admissions', AdmissionController::class);
    Route::prefix('admissions')->group(function () {
        Route::get('/listActes/{id}', [AdmissionController::class, 'listActes'])->name('admissions.listActes');
        Route::post('/save/{id}', [AdmissionController::class, 'save'])->name('admissions.save');
        Route::get('/show', [AdmissionController::class, 'show'])->name('admissions.show');
        Route::get('/update/{id}', [AdmissionController::class, 'update'])->name('admissions.update');
        Route::get('/listeActesAdmission/{id}', [AdmissionController::class, 'listeActesAdmission'])->name('admissions.listeActesAdmission');
        Route::delete('/suppressionAdmission/{id}', [AdmissionController::class, 'suppressionAdmission'])->name('admissions.suppressionAdmission');
    });



    Route::resource('rendezvous', RendezvousController::class);
    Route::prefix('rendezvous')->group(function () {
        Route::post('/save', [RendezvousController::class, 'save'])->name('rendezvous.save');
        Route::post('/show', [RendezvousController::class, 'show'])->name('rendezvous.show');
        Route::get('/update/{id}', [RendezvousController::class, 'update'])->name('rendezvous.update');
        Route::get('/delete/{id}', [RendezvousController::class, 'delete'])->name('rendezvous.delete');
        Route::get('/listeHeuresPrisesPourUneDate/{id}', [RendezvousController::class, 'listeHeuresPrisesPourUneDate'])->name('rendezvous.listeHeuresPrisesPourUneDate');
        Route::get('/getListePatientsAyantEndoscopiesAvecDelaisNonEncoreVue/{id}', [RendezvousController::class, 'getListePatientsAyantEndoscopiesAvecDelaisNonEncoreVue'])->name('rendezvous.getListePatientsAyantEndoscopiesAvecDelaisNonEncoreVue');
        Route::get('/getListeDelaisEndoscopies/{id}', [RendezvousController::class, 'getListeDelaisEndoscopies'])->name('rendezvous.getListeDelaisEndoscopies');
        Route::get('/setDelaisEndoscopieVue/{id}', [RendezvousController::class, 'setDelaisEndoscopieVue'])->name('rendezvous.setDelaisEndoscopieVue');
        Route::get('/saveFixeRdvEndoscopies/{id}', [RendezvousController::class, 'saveFixeRdvEndoscopies'])->name('rendezvous.saveFixeRdvEndoscopies');
        Route::get('/setDelaisRendezVousVue/{id}', [RendezvousController::class, 'setDelaisRendezVousVue'])->name('rendezvous.setDelaisRendezVousVue');
        Route::get('/saveFixeRdvConsultations/{id}', [RendezvousController::class, 'saveFixeRdvConsultations'])->name('rendezvous.saveFixeRdvConsultations');
    });
});


// Route::middleware(['AuthCheck'])->group(function () {
//     Route::get('/dossiers', [DossierController::class, 'index']);
//     Route::get('/consultations', [ConsultationController::class, 'index']);
//     Route::get('/accueil/show', [AccueilController::class, 'show']);
//     //Route::resource('rendezvous', RendezvousController::class);
//     //Route::get('/rendezvous/{id}', [RendezvousController::class, 'show'])->name('rendezvous.show');


// });


require __DIR__ . '/auth.php';
