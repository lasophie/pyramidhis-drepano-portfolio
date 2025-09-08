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
function titleHeadMotif(){ $('.motif-class')[0].click(); }

function toggleDiagnosticButtons() {
    const id = $('#id-to-edit').val();

    if (id) {
        $('#btn-create-diagnostic').hide(); // cacher "valider"
        $('#btn-update-diagnostic').show(); // montrer "metre à jour"
    } else {
        $('#btn-create-diagnostic').show(); // montrer "validr"
        $('#btn-update-diagnostic').hide(); // cacher "mtre à jour"
    }
}


$(function () {

    $('.view-infos-dossier-patient-zone, #etat-civil-all-detail').toggle(false);
    $('#image_load_waiting').toggle(false);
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
            // aria: {
            //     sortAscending:  ": activer pour trier la colonne par ordre croissant",
            //     sortDescending: ": activer pour trier la colonne par ordre décroissant"
            // }
        },
        ordering: false, //Desactiver le tri (l'ordronnement) de la liste

        processing: true, //cacher ou afficher l'image indiquant le chargement de la liste
        serverSide: true, //rafraichir à nouveau
        destroy: true, //Détruit l'objet pour qu'on puisse le recréer à nouveau
        ajax: route('consultations.show', 0),
        columns: [
            {data: 'numero_dossier', name: 'numero_dossier'},
            {data: 'nom', name: 'nom'},
            {data: 'prenom', name: 'prenom'},
            {data: 'age', name: 'age'},
            {data: 'telephone_personnel', name: 'telephone_personnel'},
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

    $("#type_consultation_id").attr('disabled', false);
    $("#circonstance_diagnostic_id").attr('disabled', false);
    $("#type_manifestation_id").attr('disabled', false);
    $("#siege_id").attr('disabled', false);

    /**
     * type consultation  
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

    /**
     * type circonstance diagnostic  
     */
     $.ajax({
        type:"GET",
        url: route('dossiers.listCirconstanceDiagnostics', 0),
        success: function (data) {
            if(data){
                $("#circonstance_diagnostic_id").attr('disabled', false);
                console.log(data.listCirconstanceDiagnostics);
                var list = data.listCirconstanceDiagnostics;
                $("#circonstance_diagnostic_id").append("<option></option>");
                $.each(list, function(key,value){
                    $("#circonstance_diagnostic_id").append("<option value='"+value.id+"'>"+value.libelle+"</option>");
                });

                isListInit = 1;
            }else{
                $("#circonstance_diagnostic_id").attr('disabled', false);
                alert(0);
            }
        },
        error: function (data) {
            console.log('Error:', data);
            $("#circonstance_diagnostic_id").attr('disabled', false);
            alert('Echec listCirconstanceDiagnostics');
        }
    });
    /**
     * type consultation
     */
     $.ajax({
        type:"GET",
        url: route('dossiers.listManifestationHemoragiques', 0),
        success: function (data) {
            if(data){
                $("#type_manifestation_id").attr('disabled', false);
                console.log(data.listManifestationHemoragiques);
                var list = data.listManifestationHemoragiques;
                $("#type_manifestation_id").append("<option></option>");
                $.each(list, function(key,value){
                    $("#type_manifestation_id").append("<option value='"+value.id+"'>"+value.libelle+"</option>");
                });

                isListInit = 1;
            }else{
                $("#type_manifestation_id").attr('disabled', false);
                alert(0);
            }
        },
        error: function (data) {
            console.log('Error:', data);
            $("#type_manifestation_id").attr('disabled', false);
            alert('Echec listManifestationHemoragiques');
        }
    });

    /**
     * type consultation  
     */
     $.ajax({
        type:"GET",
        url: route('dossiers.listSieges', 0),
        success: function (data) {
            if(data){
                $("#siege_id").attr('disabled', false);
                console.log(data.listSieges);
                var list = data.listSieges;
                $("#siege_id").append("<option></option>");
                $.each(list, function(key,value){
                    $("#siege_id").append("<option value='"+value.id+"'>"+value.libelle+"</option>");
                });

                isListInit = 1;
            }else{
                $("#siege_id").attr('disabled', false);
                alert(0);
            }
        },
        error: function (data) {
            console.log('Error:', data);
            $("#siege_id").attr('disabled', false);
            alert('Echec listSieges');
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

function chargerInfosConsultation(id) {
    $.get(route('consultations.editInfosConsultation', id), function(response) {
        if (response.success) {
            // Champs généraux
            $('#consultation_id').val(response.consultation_id);
            $('#patient_id').val(response.patient_id);
            $('#admission_id').val(response.admission_id);
            $('#id-to-edit').val(response.diagnostic?.id ?? '');
            $('#diagnostic_id').val(response.diagnostic_id);
            toggleDiagnosticButtons();
            
            // type consultation
            var select = $('#type_consultation_id');
            // select.empty();
            if (response.typeConsultation && response.typeConsultation.id) {
                select.append(
                    "<option value='" + response.typeConsultation.id + "'>" +
                    response.typeConsultation.libelle + "</option>"
                );
                select.val(response.type_consultation_id).trigger('change');
            }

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


     }
   });
}


function ouvrirDossier(request)
{

    var patient = request;
    console.log(patient);

    $('#submit-form-admission-event').attr('disabled', false);


    $('#image_load_wainting').toggle(true);
    $('#list-dossiers-patients-zone').toggle(false);

    $('.patient-Male-icon, .patient-Female-icon').toggle(false);
    if(patient.sexe == 1){
        $('.patient-Male-icon').toggle(true);
    }else{
        $('.patient-Female-icon').toggle(true);
    }

    //charger le patient_id
    $("#patient_id").val(patient.patient_id);

    //Affichage data
    $('#view_prenom_nom').html(patient.prenom+' '+patient.nom);
    $('.view_prenom_nom_some').html(patient.prenom+' '+patient.nom);
    $('#view_numero_dossier').html('<span style="font-size: 16px;">'+patient.numero_dossier+'</span>');
    $('.view_groupe_sanguin_some').html('');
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
    $('#view_ethnie').html('');
    $('#view_scolarite').html('');
    $('#view_commune').html(patient.commune);
    $('#view_quartier').html(patient.quartier);
    $('#view_village_ville').html(patient.village_ville);
    $('.view_adresse_some').html(patient.village_ville);
    $('#view_precision_adresse').html(patient.precision_adresse);
    $('#view_region').html(patient.region);

    $('#motif_admission').val(patient.admission_motif);
    $('#consultation_id').val(patient.consultation_id);
    $('#patient_id').val(patient.patient_id);


    appelOneOnly = patient.patient_id;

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

    var admission_id = patient.admission_id;
    var consultation_id = patient.consultation_id;
    var patient_id = patient.patient_id;

    $('#patient_id').val(patient_id);
    $('#admission_id').val(admission_id);
    $('#consultation_id').val(consultation_id);
    // $('#diagnostic_id').val(diagnostic_id);

    chargerInfosConsultation(patient.consultation_id);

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


function settingIziToast()
{
    iziToast.settings({
        timeout: 4000, // default timeout
        resetOnHover: true,
        // icon: '', // icon class
        transitionIn: 'flipInY', //flipInX, flipInY
        transitionOut: 'fadeOutUp', // fadeOutUp, flipOutX, fadeOutDown
        position: 'topRight', // bottomRight, bottomLeft, topRight, topLeft, topCenter, bottomCenter, center
        //progressBarColor: 'rgb(0, 255, 184)',
        onOpen: function () {
          console.log('callback abriu!');
        },
        onClose: function () {
          console.log("callback fechou!");
        }
    });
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
        var taille = $("#taille").val() ? $('#taille').val() : '';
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



function editMotifConsultations(request) {
        var request = request;

    console.log("Contenu de la requête :", request);

    $('#list-dossiers-patients-zone').fadeOut(function () {
        $('#create-dossiers-patients-zone').fadeIn(true);
        
        $("#id-to-edit").val(request.id);

        $("#consultation_id").val(request.consultation_id);
        
        $("#poids").val(request.poids);
        $("#taille").val(request.taille );
        $("#temperature").val(request.temperature );
        $("#pression_arterielle_max").val(request.pression_arterielle_max );
        $("#pression_arterielle_min").val(request.pression_arterielle_min );
        $("#pouls").val(request.pouls );
        $("#frequence_respiratoire").val(request.frequence_respiratoire );
        $("#glycemie_capillaire").val(request.glycemie_capillaire );
        $("#bandelette_type").val(request.bandelette_type );
        $("#bandelette_croix").val(request.bandelette_croix );
        $("#type_consultation_id").val(request.type_consultation_id );
    });
}


function cancelEdit(e)
{
    e.preventDefault();
    $('#create-dossiers-patients-zone').fadeOut(function(){
        $('#list-dossiers-patients-zone').fadeIn(true);
    });
}


$(function(){
    $(".btn-fermer-dossier-patient").on('click', function(){
        setTimeout(function(){
            $(".btn-fermer-dossier-patient").toggle(false);

            //Fermer les dépliants
            $(".collapse").removeClass('show');
            $("#motif-collapse").addClass('show');

            //Metter les icones à +
            $(".view-infos-dossier-patient-zone .card-header-action a i").replaceWith("<i class='fas fa-plus pull-right'></i>");
            $(".view-infos-dossier-patient-zone .motif-container a i").replaceWith("<i class='fas fa-minus pull-right'></i>");
        },1000);
    });
});
function closeView(e)
{
    e.preventDefault();
    $('#image_load_waiting').toggle(false);
    $('.view-infos-dossier-patient-zone').fadeOut(function(){
        $('#list-dossiers-patients-zone').fadeIn(function() {
            console.log(table);
            table.draw();
            setTimeout(function(){
                location.reload();
            }, 0); 
        });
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


/**
 * ---- recharger les données du dossier patient -----
 * ---- recharger les données du dossier patient -----
 * ---- recharger les données du dossier patient -----
 */
$(function(){
    $(".btn-fermer-dossier-patient").on('click', function(){
        setTimeout(function(){
            $(".btn-fermer-dossier-patient").toggle(false);

            //Fermer les dépliants
            $(".collapse").removeClass('show');
            $("#motif-collapse").addClass('show');

            //Metter les icones à +
            $(".view-infos-dossier-patient-zone .card-header-action a i").replaceWith("<i class='fas fa-plus pull-right'></i>");
            $(".view-infos-dossier-patient-zone .motif-container a i").replaceWith("<i class='fas fa-minus pull-right'></i>");
        },1000);
    });
});
