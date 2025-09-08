/**
 * Contient les scripts JS de la liste des dossiers patients
 */


// AFFICHAGE DE LA LISTE DES DOSSIERS PATIENTS
var table;
var isListInit = 0;

var classe = $('.sidebar-menu .dossier-patient').hasClass('active');
if(classe){
    $('.sidebar-menu .dossier-patient').removeClass('active');
    $('.sidebar-menu .dossier-patient ul li').removeClass('active');

    $('.sidebar-menu .consultation').addClass('active');
    $('.sidebar-menu .consultation .menu-li-c').addClass('active');
}
$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});
$(function () {
    $("#nationaliteActuelle").attr('disabled', true);
    $("#profession").attr('disabled', false);
    $("#ethnie").attr('disabled', false);
    $("#groupeSanguin").attr('disabled', false);
    $("#situation_matrimoniale").attr('disabled', false);
    $("#scolarite").attr('disabled', false);
    $("#lien_familial, #lien_familiala").attr('disabled', false);

    /**
     * NationaliteActuelle
     */
    $.ajax({
        type:"GET",
        url: route('dossiers.listNationaliteActuelles', 0),
        success: function (data) {
            if(data){
                $("#nationaliteActuelle").attr('disabled', false);
                var list = data.listNationaliteActuelles;
                $.each(list, function(key,value){
                    $("#nationaliteActuelle").append("<option value='"+value.id+"'>"+value.designation+"</option>");
                });
            }else{
                $("#nationaliteActuelle").attr('disabled', true);
            }
        },
        error: function (data) {
            console.log('Error:', data);
            $("#nationaliteActuelle").attr('disabled', true);
            alert('Echec listeNationaliteActuelle');
        }
    });

    /**
     * Profession
     */
     $.ajax({
        type:"GET",
        url: route('dossiers.listProfessions', 0),
        success: function (data) {
            if(data){
                $("#profession").attr('disabled', false);
                console.log(data.listProfessions);
                var list = data.listProfessions;
                $("#profession").append("<option></option>");
                $.each(list, function(key,value){
                    $("#profession").append("<option value='"+value.id+"'>"+value.designation+"</option>");
                });
            }else{
                $("#profession").attr('disabled', false);
                alert(0);
            }
        },
        error: function (data) {
            console.log('Error:', data);
            $("#profession").attr('disabled', false);
            alert('Echec listProfessions');
        }
    });
    
    /**
     * Groupe Sanguin
     */
     $.ajax({
        type:"GET",
        url: route('dossiers.listGroupeSanguins', 0),
        success: function (data) {
            if(data){
                $("#groupeSanguin").attr('disabled', false);
                console.log(data.listGroupeSanguins);
                var list = data.listGroupeSanguins;
                $("#groupeSanguin").append("<option></option>");
                $.each(list, function(key,value){
                    $("#groupeSanguin").append("<option value='"+value.id+"'>"+value.designation+"</option>");
                });
            }else{
                $("#groupeSanguin").attr('disabled', false);
                alert(0);
            }
        },
        error: function (data) {
            console.log('Error:', data);
            $("#groupeSanguin").attr('disabled', false);
            alert('Echec listGroupeSanguins');
        }
    });
    /**
     * Ethnies
     */
     $.ajax({
        type:"GET",
        url: route('dossiers.listEthnies', 0),
        success: function (data) {
            if(data){
                $("#ethnie").attr('disabled', false);
                console.log(data.listEthnies);
                var list = data.listEthnies;
                $("#ethnie").append("<option></option>");
                $.each(list, function(key,value){
                    $("#ethnie").append("<option value='"+value.id+"'>"+value.designation+"</option>");
                });
            }else{
                $("#ethnie").attr('disabled', false);
                alert(0);
            }
        },
        error: function (data) {
            console.log('Error:', data);
            $("#ethnie").attr('disabled', false);
            alert('Echec listEthnies');
        }
    });
    /**
     * adresse
     */
     $.ajax({
        type:"GET",
        url: route('dossiers.listLienFamilials', 0),
        success: function (data) {
            if(data){
                $("#lien_familial, #lien_familiala").attr('disabled', false);
                console.log(data.listLienFamilials);
                var list = data.listLienFamilials;
                $("#lien_familial, #lien_familiala").append("<option></option>");
                $.each(list, function(key,value){
                    $("#lien_familial, #lien_familiala").append("<option value='"+value.id+"'>"+value.libelle+"</option>");
                });
            }else{
                $("#lien_familial, #lien_familiala").attr('disabled', false);
                alert(0);
            }
        },
        error: function (data) {
            console.log('Error:', data);
            $("#lien_familial, #lien_familiala").attr('disabled', false);
            alert('Echec listLienFamilials');
        }
    });
    /**
     * Scolarite
     */
     $.ajax({
        type:"GET",
        url: route('dossiers.listScolarites', 0),
        success: function (data) {
            if(data){
                $("#scolarite").attr('disabled', false);
                console.log(data.listScolarites);
                var list = data.listScolarites;
                $("#scolarite").append("<option></option>");
                $.each(list, function(key,value){
                    $("#scolarite").append("<option value='"+value.id+"'>"+value.niveau_etude+"</option>");
                });
            }else{
                $("#scolarite").attr('disabled', false);
                alert(0);
            }
        },
        error: function (data) {
            console.log('Error:', data);
            $("#scolarite").attr('disabled', false);
            alert('Echec listScolarites');
        }
    });

//situation matrimoniale
     $.ajax({
        type:"GET",
        url: route('dossiers.listSituationMatrimoniales', 0),
        success: function (data) {
            if(data){
                $("#situation_matrimoniale").attr('disabled', false);
                console.log(data.listSituationMatrimoniales);
                var list = data.listSituationMatrimoniales;
                $("#situation_matrimoniale").append("<option></option>");
                $.each(list, function(key,value){
                    $("#situation_matrimoniale").append("<option value='"+value.id+"'>"+value.designation+"</option>");
                });
            }else{
                $("#situation_matrimoniale").attr('disabled', false);
                alert(0);
            }
        },
        error: function (data) {
            console.log('Error:', data);
            $("#situation_matrimoniale").attr('disabled', false);
            alert('Echec listSituationMatrimoniales');
        }
    });

});
$(function () {
    $('.view-infos-dossier-patient-zone, #etat-civil-all-detail').toggle(false);
    $('#image_load_wainting').toggle(false);
    table = $('.data-table').DataTable({
        language: {
            processing:     "Traitement en cours...",
            search:         "Rechercher&nbsp;:",
            lengthMenu:    "Afficher _MENU_ patients",
            info:           "Affichage du patient _START_ &agrave; _END_ sur _TOTAL_ patients",
            infoEmpty:      "Affichage du patient 0 &agrave; 0 sur 0 patients",
            infoFiltered:   "(filtr&eacute; de _MAX_ patients au total)",
            infoPostFix:    "",
            loadingRecords: "Chargement en cours...",
            zeroRecords:    "Aucun patient &agrave; afficher",
            emptyTable:     "Aucune donnée disponible",
            paginate: {
                first:      "Premier",
                previous:   "Pr&eacute;c&eacute;dent",
                next:       "Suivant",
                last:       "Dernier"
            },
            aria: {
                sortAscending:  ": activer pour trier la colonne par ordre croissant",
                sortDescending: ": activer pour trier la colonne par ordre décroissant"
            }
        },
        ordering: false, //Desactiver le tri (l'ordronnement) de la liste

        processing: true,
        serverSide: true,
        ajax: route('admissions.show'),
        columns: [
            {data: 'numero_dossier', name: 'numero_dossier'},
            {data: 'nom', name: 'nom'},
            {data: 'prenom', name: 'prenom'},
            {data: 'telephone_personnel', name: 'telephone_personnel'},
            {data: 'age', name: 'age'},
            {data: 'adresse', name: 'adresse'},
            {data: 'action', name: 'action', orderable: false, searchable: false},
        ]
    });


    setTimeout(function(){
        intialisationListesParametrables();
    },1500);
});
function intialisationListesParametrables()
{
    $("#nationalite_actuelle_id").attr('disabled', true);
    $("#profession_id").attr('disabled', false);
    $("#ethnie_id").attr('disabled', false);
    $("#groupeSanguin").attr('disabled', false);
    $("#situation_matrimoniale_id").attr('disabled', false);
    $("#type_consultation_id").attr('disabled', false);

    /**
     * NationaliteActuelle
     */
    $.ajax({
        type:"GET",
        url: route('dossiers.listNationaliteActuelles', 0),
        success: function (data) {
            if(data){
                $("#nationalite_actuelle_id").attr('disabled', false);
                var list = data.listNationaliteActuelles;
                $("#nationalite_actuelle_id").append("<option></option>");
                $.each(list, function(key,value){
                    $("#nationalite_actuelle_id").append("<option value='"+value.id+"'>"+value.designation+"</option>");
                });
            }else{
                $("#nationalite_actuelle_id").attr('disabled', true);
            }
        },
        error: function (data) {
            console.log('Error:', data);
            $("#nationalite_actuelle_id").attr('disabled', true);
            alert('Echec listeNationaliteActuelle');
        }
    });
    
    /**
     * Groupe Sanguin
     */
     $.ajax({
        type:"GET",
        url: route('dossiers.listGroupeSanguins', 0),
        success: function (data) {
            if(data){
                $("#groupe_sanguin_id").attr('disabled', false);
                console.log(data.listGroupeSanguins);
                var list = data.listGroupeSanguins;
                $("#groupe_sanguin_id").append("<option></option>");
                $.each(list, function(key,value){
                    $("#groupe_sanguin_id").append("<option value='"+value.id+"'>"+value.designation+"</option>");
                });
            }else{
                $("#groupe_sanguin_id").attr('disabled', false);
                alert(0);
            }
        },
        error: function (data) {
            console.log('Error:', data);
            $("#groupe_sanguin_id").attr('disabled', false);
            alert('Echec listGroupeSanguins');
        }
    });

    /**
     * Profession
     */
     $.ajax({
        type:"GET",
        url: route('dossiers.listProfessions', 0),
        success: function (data) {
            if(data){
                $("#profession_id").attr('disabled', false);
                console.log(data.listProfessions);
                var list = data.listProfessions;
                $("#profession_id").append("<option></option>");
                $.each(list, function(key,value){
                    $("#profession_id").append("<option value='"+value.id+"'>"+value.designation+"</option>");
                });
            }else{
                $("#profession_id").attr('disabled', false);
                alert(0);
            }
        },
        error: function (data) {
            console.log('Error:', data);
            $("#profession_id").attr('disabled', false);
            alert('Echec listProfessions');
        }
    });

    /**
     * Ethnies
     */
     $.ajax({
        type:"GET",
        url: route('dossiers.listEthnies', 0),
        success: function (data) {
            if(data){
                $("#ethnie_id").attr('disabled', false);
                console.log(data.listEthnies);
                var list = data.listEthnies;
                $("#ethnie_id").append("<option></option>");
                $.each(list, function(key,value){
                    $("#ethnie_id").append("<option value='"+value.id+"'>"+value.designation+"</option>");
                });

            }else{
                $("#ethnie_id").attr('disabled', false);
                alert(0);
            }
        },
        error: function (data) {
            console.log('Error:', data);
            $("#ethnie_id").attr('disabled', false);
            alert('Echec listEthnies');
        }
    });








    /**
     * Situation matrimoniale
     */
     $.ajax({
        type:"GET",
        url: route('dossiers.listSituationMatrimoniales', 0),
        success: function (data) {
            if(data){
                $("#situation_matrimoniale_id").attr('disabled', false);
                console.log(data.listSituationMatrimoniales);
                var list = data.listSituationMatrimoniales;
                $("#situation_matrimoniale_id").append("<option></option>");
                $.each(list, function(key,value){
                    $("#situation_matrimoniale_id").append("<option value='"+value.id+"'>"+value.designation+"</option>");
                });

                isListInit = 1;
            }else{
                $("#situation_matrimoniale_id").attr('disabled', false);
                alert(0);
            }
        },
        error: function (data) {
            console.log('Error:', data);
            $("#situation_matrimoniale_id").attr('disabled', false);
            alert('Echec listSituationMatrimoniale');
        }
    });

    /**
     * Situation matrimoniale
     */
     $.ajax({
        type:"GET",
        url: route('dossiers.listTypeConsultations', 0),
        success: function (data) {
            if(data){
                $("#type_consultation_id").attr('disabled', false);
                console.log(data.listTypeConsultations);
                var list = data.listTypeConsultations;
                $("#type_consultation_id").append("<option></option>");
                $.each(list, function(key,value){
                    $("#type_consultation_id").append("<option value='"+value.id+"'>"+value.libelle+"</option>");
                });

                isListInit = 1;
            }else{
                $("#type_consultation_id").attr('disabled', false);
                alert(0);
            }
        },
        error: function (data) {
            console.log('Error:', data);
            $("#type_consultation_id").attr('disabled', false);
            alert('Echec listTypeConsultations');
        }
    });
}

function chargerInfosConsultation(id) {
    $.get(route('consultations.editInfosConsultation', id), function(response) {
        if (response.success) {
            // Champs généraux
            $('#consultation_id').val(response.consultation_id);
            $('#patient_id').val(response.patient_id);
            $('#admission_id').val(response.admission_id);

            var select = $('#type_consultation_id');
            select.empty();
            if (response.typeConsultation && response.typeConsultation.id) {
                select.append(
                    "<option value='" + response.typeConsultation.id + "'>" +
                    response.typeConsultation.libelle + "</option>"
                );
                select.val(response.type_consultation_id).trigger('change');
            }

            $('#id-to-edit').val(response.diagnostic?.id ?? '');
            // $('#type_consultation_id').val(response.typeConsultation?.libelle ?? '');
            // $('#diagnostic_id').val(response.diagnostic_id);
            // toggleDiagnosticButtons();
            // $("#type_consultation_id").append("<option value='"+value.id+"'>"+value.libelle+"</option>");


            // Constantes
            $('#poids').val(response.constante?.poids);
            $('#taille').val(response.constante?.taille);
            $('#temperature').val(response.constante?.temperature);
            $('#pression_arterielle_max').val(response.constante?.pression_arterielle_max);
            $('#pression_arterielle_min').val(response.constante?.pression_arterielle_min);
            $('#pouls').val(response.constante?.pouls);
            $('#frequence_respiratoire').val(response.constante?.frequence_respiratoire);
            $('#glycemie_capillaire').val(response.constante?.glycemie_capillaire);

            // Bandelette
            $('#sucre').val(response.bandelette?.sucre);
            $('#albumine').val(response.bandelette?.albumine);
            $('#corps_cetonique').val(response.bandelette?.corps_cetonique);
            // $('#corps_cetonique').val(response.bandelette?.corps_cetonique);

            // Diagnostic
            // if (response.diagnostic) {
            //     $('#specialiste_premiere_contact').val(response.diagnostic.specialiste_premiere_contact);
            //     $('#age_au_diagnostic').val(response.diagnostic.age_au_diagnostic);
            //     $('#date_premiere_consultation').val(response.diagnostic.date_premiere_consultation);
            //     $('#date_confirmation_diagnotic').val(response.diagnostic.date_confirmation_diagnotic);
            //     $('#delais_confirmation_diagnostic').val(response.diagnostic.delais_confirmation_diagnostic);
            //     $('#type_maladie_hereditaire').val(response.diagnostic.type_maladie_hereditaire);
            //     $('#taux_facteur_residuel').val(response.diagnostic.taux_facteur_residuel);
            //     $('#severite_hemophilie').val(response.diagnostic.severite_hemophilie);
            //     $('#severite_MvW').val(response.diagnostic.severite_MvW);
            //     $('#date_bilan_de_confirmation').val(response.diagnostic.date_bilan_de_confirmation);
            //     $('#circonstance_diagnostic_id').val(response.diagnostic.circonstance_diagnostic_id);
            //     $('#autre_circonstance_diagnostic').val(response.diagnostic.autre_circonstance_diagnostic);
            // }


        }
    });
}

function formatDateFrench(date){
    if(date){
        var index = date.indexOf("-");

        if(index !== -1){
            var elem = date.split('-');
            jour = elem[0];
            mois=elem[1];
            annee=elem[2];
            var date_ok= annee+"/"+mois+"/"+jour;
            return date_ok;
        }else{
            return '';
        }
    }else{
        return '';
    }
}

function updateAdmissionPatient(request)
{
    var patient = request;
    console.log(patient);

    $('#image_load_wainting').toggle(true);
    $('#list-dossiers-patients-zone').toggle(false);

    $('.patient-Male-icon, .patient-Female-icon').toggle(false);
    if(patient.sexe == 1){
        $('.patient-Male-icon').toggle(true);
    }else{
        $('.patient-Female-icon').toggle(true);
    }
    $('.btn-fermer-dossier-patient').show();
    $('.view_infos_perso').html('-');

    //charger le patient_id
    $("#patient_id").val(patient.patient_id);

    //Affichage data
    $('#view_prenom_nom').html(patient.prenom+' '+patient.nom);
    $('.view_prenom_nom_some').html(patient.prenom+' '+patient.nom);
    $('#view_numero_dossier').html('<span style="font-size: 16px;">'+patient.numero_dossier+'</span>');
    $('#view_telephone_personnel').html(patient.telephone_personnel);
    $('.view_telephone_personnel_some').html(patient.telephone_personnel);
    $('#view_telephone_secondaire').html(patient.telephone_secondaire);
    $('#view_email').html(patient.email);
    var date = formatDateFrench(patient.date_naissance);
    $('#view_date_naissance').html(date);
    $('#view_adresse').html(patient.origine_geographique);
    $('#view_age').html(patient.age);
    $('.view_age_some').html(patient.age);
    $('#view_age_en_mois').html(patient.age_en_mois);
    $('#view_numero_identite_nationale').html(patient.cni);
    $("#personne_id").val(patient.personne_id);

    $('#view_nationalite_actuelle').html('');
    $('#view_profession').html('');
    $('#view_groupe_sanguin').html('');
    $('#view_groupe_sanguin_some').html('');
    $('#view_ethnie').html('');
    $('#view_scolarite').html('');
    $('#view_commune').html(patient.commune);
    $('#view_quartier').html(patient.quartier);
    $('#view_village_ville').html(patient.village_ville);
    $('.view_adresse_some').html(patient.village_ville);
    $('#view_precision_adresse').html(patient.precision_adresse);
    $('#view_region').html(patient.region);

    $('#admission_id').val(admission_id);
    $('#consultation_id').val(consultation_id);
    setTimeout(function(){
        //Affichage de l'interface'
        $('#image_load_wainting').toggle(false);
        $('.view-infos-dossier-patient-zone').toggle(true);
    },500);

    var nat_act_id = patient.nationalite_actuelle_id;
    var profession_id = patient.profession_id;
    var groupe_sanguin_id = patient.groupe_sanguin_id;
    var ethnie_id = patient.ethnie_id;
    var sit_mat_id = patient.situation_matrimoniale_id;
    var reg_mat_id = patient.regime_matrimoniale_id;
    var scolarite_id = patient.scolarite_id;
    //Vider les champs du dossier
    $('.empty-input textarea, .empty-input input, .empty-input select').val("");


    //Recuperer la liste des actes de l'admission
    //Recuperer la liste des actes de l'admission
    var admission_id = patient.admission_id;
    var consultation_id = patient.consultation_id;
    var patient_id = patient.patient_id;


    // $('#diagnostic_id').val(diagnostic_id);

    //console.log(nat_act_id);


    //Chargement des données de la consultation
    chargerInfosConsultation(patient.consultation_id);
    intialisationListesParametrables();
    //Chargement des données d'état-civil
    $.ajax({
        type:"GET",
        url: route('dossiers.getListeInfosParametrables', 0),
        data: {nat_act_id: nat_act_id, profession_id: profession_id, ethnie_id: ethnie_id, scolarite_id:scolarite_id,
            sit_mat_id: sit_mat_id,  groupe_sanguin_id: groupe_sanguin_id, reg_mat_id: reg_mat_id
        },
        success: function (data) {
            if(nat_act_id){
                var designation = data.tabInfosParametrables.nat_act_id.designation;
                $('#view_nationalite_actuelle').html(designation);
            }
            if(profession_id){
                var designation = data.tabInfosParametrables.profession_id.designation;
                $('#view_profession').html(designation);
            }
            if(ethnie_id){
                var designation = data.tabInfosParametrables.ethnie_id.designation;
                $('#view_ethnie').html(designation);
            }
            if(sit_mat_id){
                var designation = data.tabInfosParametrables.sit_mat_id.designation;
                $('#view_situation_matrimoniale').html(designation);
                console.log(designation);
            }
            if(reg_mat_id){
                var designation = data.tabInfosParametrables.reg_mat_id.designation;
                $('#view_regime_matrimoniale').html(designation);
                console.log(designation);
            }
            if(groupe_sanguin_id){
                var designation = data.tabInfosParametrables.groupe_sanguin_id.designation;
                $('#view_groupe_sanguin').html(designation);
                $('.view_groupe_sanguin_some').html(designation);
                console.log(designation);
            }
            if(scolarite_id){
                var niveau_etude = data.tabInfosParametrables.scolarite_id.niveau_etude;
                $('#view_scolarite').html(niveau_etude);
                console.log(niveau_etude);
            }
            //Affichage de l'interface'
            $('#image_load_wainting').toggle(false);
            $('#view-infos-patients-zone').toggle(true);

        },
        error: function (data) {
            console.log('Error:', data);
            alert('Echec delete');

            //Affichage de l'interface'
            $('#image_load_wainting').toggle(false);
            $('#view-infos-patients-zone').toggle(true);
        }
    });
            // var patient_id = patient.id;

    $.ajax({
        url: route('dossiers.indexParent', { patient_id: patient.patient_id }),
        success: function(response) {
            let html = '';

            if (!response.parents || response.parents.length === 0) {
                html = '<p>Aucun parent trouvé pour ce patient.</p>';
            } else {
                html = `<table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Lien Famillial</th>
                                    <th>Sexe</th>
                                    <th>Nom</th>
                                    <th>Prénom</th>
                                    <th>Téléphone personnel</th>
                                </tr>
                            </thead>
                            <tbody>`;

                response.parents.forEach(parent => {
                    const libelle = parent.libelle || 'Inconnu';
                    const nom = parent.nom || 'N/A';
                    const prenom = parent.prenom || 'N/A';
                    const telephone = parent.telephone_personnel || 'N/A';
                    const sexe = (parent.sexe === 1) ? 'Homme' : (parent.sexe === 2) ? 'Femme' : 'Indéfini';

                    html += `<tr>
                        <td>${libelle}</td>
                        <td>${sexe}</td>
                        <td>${nom}</td>
                        <td>${prenom}</td>
                        <td>${telephone}</td>
                    </tr>`;
                });

                html += `</tbody></table>`;
            }

            $('#parentPatientsContainer').html(html);
        },
        error: function(xhr, status, error) {
            console.error('Erreur récupération parents:', error);
            $('#parentPatientsContainer').html('<p>Erreur lors de la récupération des parents.</p>');
        }
    });


}
function titleHeadMotif(){ $('.motif-class')[0].click(); }
/**
 * click sur l'icon d'ouverture du dépliant pour le motif
 * click sur l'icon d'ouverture du dépliant pour le motif
 */
 function btnIconMotif(){
    var consultation_id = $('#consultation_id').val();
    var patient_id = $('#patient_id').val();

    //Si le dépliant n'est pas encore ouvert
    //Si le dépliant n'est pas encore ouvert
    if(!$('#motif-collapse').hasClass('show')){

        //Défiler automatiquement pour positionner la div selectionner
        setTimeout(function () {
            window.scrollTo({
                top: 0,
                left: 0,
                behavior: 'smooth'
            });

        }, 500);

    }

}
function updateMotifConsultations(e) {
    e.preventDefault();

    const form = document.getElementById('form-infos-admission');

    if (!form.checkValidity()) {
        form.reportValidity();
        return;
    }

    const consultationId = $('#consultation_id').val();
    const patientId = $('#patient_id').val();



    // Données des constantes vitales
       var poids = $("#poids").val() ? $('#poids').val() : '';
        var taille = $("#taille").val() ? $('#temperature').val() : '';
        var temperature = $('#temperature').val() ? $('#temperature').val() : '';
        var pression_arterielle_max = $("#pression_arterielle_max").val() ? $('#pression_arterielle_max').val() : '';
        var pression_arterielle_min = $("#pression_arterielle_min").val() ? $('#pression_arterielle_min').val() : '';
        var pouls = $("#pouls").val() ? $('#pouls').val() : '';
        var frequence_respiratoire = $("#frequence_respiratoire").val() ? $('#frequence_respiratoire').val() : '';
        var glycemie_capillaire = $("#glycemie_capillaire").val() ? $('#glycemie_capillaire').val() : '';
        var albumine = $("#albumine").val() ? $('#albumine').val() : '';
        var sucre = $("#sucre").val() ? $('#sucre').val() : '';
        var corps_cetonique = $("#corps_cetonique").val() ? $('#corps_cetonique').val() : '';
        var type_consultation_id = $("#type_consultation_id").val() ? $('#type_consultation_id').val() : '';


        var infosConstante = {
                poids: poids, taille: taille, pression_arterielle_max: pression_arterielle_max, pression_arterielle_min: pression_arterielle_min,
                pouls: pouls, frequence_respiratoire: frequence_respiratoire, glycemie_capillaire: glycemie_capillaire, temperature: temperature,
        };

        var infosBandelette = {
            albumine: albumine, sucre: sucre, corps_cetonique : corps_cetonique,
        };
        var infosAdmission = { type_consultation_id: type_consultation_id,}

    $.ajax({
        type: 'PUT',
        url: route('consultations.updateMotifConsultations', consultationId),
            data: { infosConstante: infosConstante, infosBandelette: infosBandelette, infosAdmission: infosAdmission, },

        success: function (response) {
            console.log(response.param);
            $('.btn-motif-consultation').hide();

            settingIziToast();
            iziToast.success({
                title: 'Enregistrement réussi !',
                message: 'Motifs et constantes enregistrés avec succès !',
                position: 'topCenter',
                icon: 'fas fa-check',
            });
        },
        error: function (xhr) {
            console.error('Erreur :', xhr.responseText);
            $('#submit-form-motif-consultation').prop('disabled', false);

            settingIziToast();
            iziToast.error({
                title: "Echec de l'enregistrement !",
                message: "Motifs et constantes n'ont pas pu être enregistrés !",
                position: 'topCenter',
                icon: 'fas fa-exclamation-triangle',
            });
        }
    });
}

function settingIziToast()
{
    iziToast.settings({
        timeout: 4000, // default timeout
        resetOnHover: true,
        // icon: '', // icon class
        transitionIn: 'flipInY', //flipInX, flipInY
        transitionOut: 'fadeOutUp', // fadeOutUp, flipOutX, fadeOutDown
        position: 'topCenter', // bottomRight, bottomLeft, topRight, topLeft, topCenter, bottomCenter, center
        //progressBarColor: 'rgb(0, 255, 184)',
        onOpen: function () {
          console.log('callback abriu!');
        },
        onClose: function () {
          console.log("callback fechou!");
        }
    });
}

function closeView(e)
{
    e.preventDefault();
    $('#image_load_wainting').toggle(false);
    $('.view-infos-dossier-patient-zone').fadeOut(function(){
        $('#list-dossiers-patients-zone').fadeIn(true);
    });
}

function getEtatCivilAllDetail()
{
    $('#etat-civil-some-detail, .fa-plus-icon').toggle(false);
    $('#etat-civil-all-detail, .fa-minus-icon').toggle(true);
}

function getEtatCivilSomeDetail()
{
    $('#etat-civil-some-detail, .fa-plus-icon').toggle(true);
    $('#etat-civil-all-detail, .fa-minus-icon').toggle(false);
}
/** Suppression de l'admission */
function deleteAdmission($row){

    console.log($row.admission_id);
    var admission_id = $row.admission_id

    swal({
        title: 'Etes vous sûr ?',
        text: 'Une fois supprimé, vous ne pourrez pas récupérer ces informations !',
        icon: 'warning',
        buttons: true,
        dangerMode: true,
    })
    .then((willDelete) => {
        if (willDelete) {

            $.ajax({
                type:"DELETE",
                url: route('admissions.suppressionAdmission', admission_id),
                data: {},
                success: function (data) {
                    console.log(data);
                    table.draw();
                    swal("L'admission a été supprimée !", {
                        icon: 'success',
                    });
                },
                error: function (data) {
                    console.log('Error:', data);
                    swal("Impossible de supprimer l'admission - Patient déjà consulté !");
                }
            });

        } else {
            swal('Suppression annulée !');
        }
    });
}



