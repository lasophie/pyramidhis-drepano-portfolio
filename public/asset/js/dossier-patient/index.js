/**
 * Contient les scripts JS de la liste des dossiers patients
 */


// AFFICHAGE DE LA LISTE DES DOSSIERS PATIENTS
var table;
var isListInit = 0;


$(function () {
    $('#create-dossiers-patients-zone, #view-infos-patients-zone').toggle(false);
    $('#image_load_wainting').toggle(false);
      $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
      });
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
        ajax: route('dossiers.index', 0),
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

    /**
 * Type SDM
 */
    $.ajax({
        type:"GET",
        url: route('dossiers.listTypeSdm', 0),
        success: function (data) {
            if(data){
                $("#type_sdm_id").attr('disabled', false);
                console.log(data.listTypeSdm);
                var list = data.listTypeSdm;
                $("#type_sdm_id").append("<option></option>");
                $.each(list, function(key,value){
                    $("#type_sdm_id").append("<option value='"+value.id+"'>"+value.nom_type_sdm+"</option>");
                });

            }else{
                $("#type_sdm_id").attr('disabled', false);
                alert(0);
            }
        },
        error: function (data) {
            console.log('Error:', data);
            $("#type_sdm_id").attr('disabled', false);
            alert('Echec listTypeSdm');
        }
    });

        /**
     * Centre Suivi
     */

        $.ajax({
            type:"GET",
            url: route('dossiers.listCentreSuivi', 0),
            success: function (data) {
                if(data){
                    $("#centre_suivi_id").attr('disabled', false);
                    console.log(data.listCentreSuivi);
                    var list = data.listCentreSuivi;
                    $("#centre_suivi_id").append("<option></option>");
                    $.each(list, function(key,value){
                        $("#centre_suivi_id").append("<option value='"+value.id+"'>"+value.nom_centre+"</option>");
                    });
    
                }else{
                    $("#centre_suivi_id").attr('disabled', false);
                    alert(0);
                }
            },
            error: function (data) {
                console.log('Error:', data);
                $("#centre_suivis_id").attr('disabled', false);
                alert('Echec listCentreSuivi');
            }
        });


function intialisationListesParametrables()
{
    $("#nationalite_actuelle_id").attr('disabled', true);
    $("#profession_id").attr('disabled', false);
    $("#ethnie_id").attr('disabled', false);
    $("#groupeSanguin").attr('disabled', false);
    $("#situation_matrimoniale_id").attr('disabled', false);
    $("#regime_matrimoniale_id").attr('disabled', false);
    $("#scolarite_id").attr('disabled', false);
    $("#lien_familial_id_parent_1, #lien_familial_id_parent_2").attr('disabled', false);


    /**
     * lien famillial
     */
     $.ajax({
        type:"GET",
        url: route('dossiers.listLienFamilials', 0),
        success: function (data) {
            if(data){
                $("#lien_familial_id_parent_1, #lien_familial_id_parent_2").attr('disabled', false);
                console.log(data.listLienFamilials);
                var list = data.listLienFamilials;
                $("#lien_familial_id_parent_1, #lien_familial_id_parent_2").append("<option></option>");
                $.each(list, function(key,value){
                    $("#lien_familial_id_parent_1, #lien_familial_id_parent_2").append("<option value='"+value.id+"'>"+value.libelle+"</option>");
                });
            }else{
                $("#lien_familial_id_parent_1, #lien_familial_id_parent_2").attr('disabled', false);
                alert(0);
            }
        },
        error: function (data) {
            console.log('Error:', data);
            $("#lien_familial_id_parent_1, #lien_familial_id_parent_2").attr('disabled', false);
            alert('Echec listLienFamilials');
        }
    });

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
     * Regime matrimoniale
     */
     $.ajax({
        type:"GET",
        url: route('dossiers.listRegimeMatrimoniales', 0),
        success: function (data) {
            if(data){
                $("#regime_matrimoniale_id").attr('disabled', false);
                console.log(data.listRegimeMatrimoniales);
                var list = data.listRegimeMatrimoniales;
                $("#regime_matrimoniale_id").append("<option></option>");
                $.each(list, function(key,value){
                    $("#regime_matrimoniale_id").append("<option value='"+value.id+"'>"+value.designation+"</option>");
                });

                isListInit = 1;
            }else{
                $("#regime_matrimoniale_id").attr('disabled', false);
                alert(0);
            }
        },
        error: function (data) {
            console.log('Error:', data);
            $("#situation_matrimoniale_id").attr('disabled', false);
            alert('Echec listRegimeMatrimoniale');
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
                $("#scolarite_id").attr('disabled', false);
                console.log(data.listScolarites);
                var list = data.listScolarites;
                $("#scolarite_id").append("<option></option>");
                $.each(list, function(key,value){
                    $("#scolarite_id").append("<option value='"+value.id+"'>"+value.niveau_etude+"</option>");
                });

                isListInit = 1;
            }else{
                $("#scolarite_id").attr('disabled', false);
                alert(0);
            }
        },
        error: function (data) {
            console.log('Error:', data);
            $("#scolarite_id").attr('disabled', false);
            alert('Echec listScolarites');
        }
    });

}



$('tbody').on('click', '.deletePatient', function () {

    var patient_id = $(this).data("id");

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
                type:"GET",
                url: route('dossiers.delete', patient_id),
                data: {},
                success: function (data) {
                    console.log(data.patient_id);
                    table.draw();
                    swal('Le patient a été supprimé !', {
                        icon: 'success',
                    });
                },
                error: function (data) {
                    console.log('Error:', data);
                    swal("Impossible de supprimer un patient - Contacter l'administrateur !");
                }
            });

        } else {
            swal('Suppression annulée !');
        }
    });


});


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

function edit(data) {
    console.log(data);//recuperer tous le tableau de index

    $.ajax({
        type: "GET",
        url: route('dossiers.edit', data.personne_id),
        success: function (response) {
        console.log(response);
    $('#list-dossiers-patients-zone').fadeOut(function(){
        $('#create-dossiers-patients-zone').fadeIn(true);

        // alert(request.situation_matrimoniale_id);
        // $("#id-to-edit").val(request.id);
        $("#numero_dossier").val(response.numero_dossier);
        $("#sexe_old").val(response.sexe);
        $("#patient_id").val(response.patient_id);
        $("#personne_id").val(response.personne_id);
        $("#adresse_id").val(response.adresse_id);

        if(response.sexe == 1){
            $('.sexe-1').trigger('click');
        }else{ $('.sexe-2').trigger('click'); }

        $("#prenom").val(response.prenom);
        $("#telephone_personnel").val(response.telephone_personnel);
        $("#telephone_secondaire").val(response.telephone_secondaire);
        $("#nationalite_actuelle").val(response.nationalite_actuelle);




        $("#numero_dossier_source").val(response.numero_dossier_source);
        $("#date_inclusion").val(response.date_inclusion);
        $("#nom_type_sdm").val(response.nom_type_sdm);
        $("#nom_centre").val(response.nom_centre);

        $("#nom").val(response.nom);
        $("#date_naissance").val(response.date_naissance);
        $("#age").val(response.age);
        $("#age_en_mois").val(response.age_en_mois);
        $("#quartier").val(response.quartier);
        $("#village_ville").val(response.village_ville);
        $("#commune").val(response.commune);
        $("#region").val(response.region);
        $("#precision_adresse").val(response.precision_adresse);
        $("#email").val(response.email);
        $("#origine_geographique").val(response.origine_geographique);
        $("#numero_identite_nationale").val(response.cni);
 
        //recup de infos parent
        $("#personne_id_parent_1").val(response.personne_id_parent_1);
        $("#nom_parent_1").val(response.nom_parent_1);
        $("#prenom_parent_1").val(response.prenom_parent_1);
        $("#telephone_personnel_parent_1").val(response.telephone_personnel_parent_1);
        
        $("#personne_id_parent_2").val(response.personne_id_parent_2);
        $("#nom_parent_2").val(response.nom_parent_2);
        $("#prenom_parent_2").val(response.prenom_parent_2);
        $("#telephone_personnel_parent_2").val(response.telephone_personnel_parent_2);

        if(response.sexe_parent_1 === 1){
            $('.sexe_parent1-m').trigger('click');
        }else{ $('.sexe_parent1-f').trigger('click'); }

        if(response.sexe_parent_2 == 1){
            $('.sexe_parent2-m').trigger('click');
        }else{ $('.sexe_parent2-f').trigger('click'); }

        if(isListInit == 1){ //Chargement de la liste est terminé
            $("#nationalite_actuelle_id").val(response.nationalite_actuelle_id).trigger('change');
            $("#profession_id").val(response.profession_id).trigger('change');
            $("#groupe_sanguin_id").val(response.groupe_sanguin_id).trigger('change');
            $("#ethnie_id").val(response.ethnie_id).trigger('change');
            $("#situation_matrimoniale_id").val(response.situation_matrimoniale_id).trigger('change');
            $("#regime_matrimoniale_id").val(response.regime_matrimoniale_id).trigger('change');
            $("#scolarite_id").val(response.scolarite_id).trigger('change');
            $("#type_sdm_id").val(response.type_sdm_id).trigger('change');
            $("#centre_suivi_id").val(response.centre_suivi_id).trigger('change');

            $("#lien_familial_id_parent_1").val(response.lien_familial_id_parent_1).trigger('change');
            $("#lien_familial_id_parent_2").val(response.lien_familial_id_parent_2).trigger('change');
        }else{
            setTimeout(function(){
                $("#nationalite_actuelle_id").val(response.nationalite_actuelle_id).trigger('change');
                $("#profession_id").val(response.profession_id).trigger('change');
                $("#groupe_sanguin_id").val(response.groupe_sanguin_id).trigger('change');
                $("#ethnie_id").val(response.ethnie_id).trigger('change');
                $("#situation_matrimoniale_id").val(response.situation_matrimoniale_id).trigger('change');
                $("#regime_matrimoniale_id").val(response.regime_matrimoniale_id).trigger('change');
                $("#scolarite_id").val(response.scolarite_id).trigger('change');
                $("#type_sdm_id").val(response.type_sdm_id).trigger('change');
                $("#centre_suivi_id").val(response.centre_suivi_id).trigger('change');

                $("#lien_familial_id_parent_1").val(response.lien_familial_id_parent_1).trigger('change');
                $("#lien_familial_id_parent_2").val(response.lien_familial_id_parent_2).trigger('change');
                }, 2500);
            }

        });
    }});

    $(document).ready(function () {
        $("#regime_matrimoniale_id").prop("disabled", true);

        $("#situation_matrimoniale_id").on("change", function () {
            var situation_matrimoniale_id = $(this).val();

            if (situation_matrimoniale_id == 2) { 
                $("#regime_matrimoniale_id").prop("disabled", false);
            } else {
                $("#regime_matrimoniale_id").prop("disabled", true).val('');
            }
        });
    });

    setTimeout(function(){
        if($('#date_naissance').val()){
            $('#date_naissance').trigger('change');
            $('#age').attr('readonly', true);
        }else{
            $('#age').attr('readonly', false);
        }
    },1000);



}



$('#form-edit-infos-patient').on('submit', function(e){
    e.preventDefault();

    if(this.checkValidity()){
        updateEdit();
    } else {
        this.reportValidity();
    }
});

function updateEdit()
{
    $('#create-dossiers-patients-zone').fadeOut(function(){
        $('#list-dossiers-patients-zone').fadeIn(true);
    });

    // GET DATA
    var id = $("#personne_id").val();
    var numero_dossier = $("#numero_dossier").val();
    var sexe_old = $("#sexe_old").val();
    var patient_id = $('#patient_id').val();
    var adresse_id = $('#adresse_id').val();

    var prenom = $("#prenom").val();
    var telephone_personnel = $("#telephone_personnel").val() ? $('#telephone_personnel').val() : '';
    var telephone_secondaire = $("#telephone_secondaire").val() ? $('#telephone_secondaire').val() : '';
    var nom = $("#nom").val();
    var profession_id = $("#profession_id").val() ? $('#profession_id').val() : '';
    var groupe_sanguin_id = $("#groupe_sanguin_id").val() ? $('#groupe_sanguin_id').val() : '';
    var ethnie_id = $("#ethnie_id").val() ? $('#ethnie_id').val() : '';
    var regime_matrimoniale_id = $("#regime_matrimoniale_id").val() ? $('#regime_matrimoniale_id').val() : '';
    var date_naissance = $("#date_naissance").val() ? $('#date_naissance').val() : '';
    var age = $("#age").val() ? $('#age').val() : '';
    var situation_matrimoniale_id = $("#situation_matrimoniale_id").val() ? $('#situation_matrimoniale_id').val() : '';
    var scolarite_id = $("#scolarite_id").val() ? $('#scolarite_id').val() : '';
    var sexe = $("input[name='sexe']:checked").val() || '';
    var origine_geographique = $("#origine_geographique").val() ? $('#origine_geographique').val() : '';
    var nationalite_actuelle_id = $("#nationalite_actuelle_id").val() ? $('#nationalite_actuelle_id').val() : '';
    var cni = $('#numero_identite_nationale').val() ? $('#numero_identite_nationale').val() : '';
    var age_en_mois = $('#age_en_mois').val() ? $('#age_en_mois').val() : '';
    var email = $('#email').val() ? $('#email').val() : '';


    var numero_dossier_source = $('#numero_dossier_source').val() ? $('#numero_dossier_source').val() : '';
    var date_inclusion = $('#date_inclusion').val() ? $('#date_inclusion').val() : '';
    var type_sdm_id = $("#type_sdm_id").val() ? $('#type_sdm_id').val() : '';
    var centre_suivi_id = $("#centre_suivi_id").val() ? $('#centre_suivi_id').val() : '';

    var precision_adresse = $('#precision_adresse').val() ? $('#precision_adresse').val() : '';
    var quartier = $('#quartier').val() ? $('#quartier').val() : '';
    var village_ville = $('#village_ville').val() ? $('#village_ville').val() : '';
    var commune = $('#commune').val() ? $('#commune').val() : '';
    var region = $('#region').val() ? $('#region').val() : '';

    // infospersonne parent

    var personne_id_parent_1 = $('#personne_id_parent_1').val() ? $('#personne_id_parent_1').val() : '';
    var personne_id_parent_2 = $('#personne_id_parent_2').val() ? $('#personne_id_parent_2').val() : '';
    var lien_familial_id_parent_1 = $('#lien_familial_id_parent_1').val() ? $('#lien_familial_id_parent_1').val() : 1;
    var lien_familial_id_parent_2 = $('#lien_familial_id_parent_2').val() ? $('#lien_familial_id_parent_2').val() : 2;
    var nom_parent_1 = $('#nom_parent_1').val() ? $('#nom_parent_1').val() : '';
    var nom_parent_2 = $('#nom_parent_2').val() ? $('#nom_parent_2').val() : '';
    var prenom_parent_1 = $('#prenom_parent_1').val() ? $('#prenom_parent_1').val() : '';
    var prenom_parent_2 = $('#prenom_parent_2').val() ? $('#prenom_parent_2').val() : '';
    var sexe_parent_1 = $("input[name='sexe_parent_1']:checked").val() || '';
    var sexe_parent_2 = $("input[name='sexe_parent_2']:checked").val() || '';

    var telephone_personnel_parent_1 = $('#telephone_personnel_parent_1').val() ? $('#telephone_personnel_parent_1').val() : '';
    var telephone_personnel_parent_2 = $('#telephone_personnel_parent_2').val() ? $('#telephone_personnel_parent_2').val() : '';

    var sexe_new = (sexe_old != sexe) ? sexe : 0;

    var infosAdresse = {
        precision_adresse, quartier, village_ville, commune, region, adresse_id
    };
    
    var infosParent1 = {
        personne_id_parent_1,lien_familial_id_parent_1, nom_parent_1, prenom_parent_1,
        sexe_parent_1, telephone_personnel_parent_1, patient_id
    };
        var infosParent2 = {
        personne_id_parent_2,
        lien_familial_id_parent_2,nom_parent_2,
        prenom_parent_2,sexe_parent_2,
        telephone_personnel_parent_2,patient_id
    };

    var infosPersonne = {
        nom, prenom, telephone_personnel, telephone_secondaire, profession_id,
        date_naissance, age, situation_matrimoniale_id, regime_matrimoniale_id,
        sexe, groupe_sanguin_id, scolarite_id, nationalite_actuelle_id, cni,
        ethnie_id, email
    };

    var infosPatient = {
        sexe, sexe_new, numero_dossier, origine_geographique, age_en_mois, numero_dossier_source, date_inclusion, type_sdm_id, centre_suivi_id, patient_id
    };

    $.ajax({
        type: "POST",
        url: route('dossiers.update', id),
        data: {
            infosPersonne, infosAdresse, infosParent1, infosParent2, infosPatient, _method: 'PUT'
        },
        success: function(data){
            console.log(data.param);
            settingIziToast();
            iziToast.success({
                title: 'Update réussie !',
                message: 'Votre mise à jour est effectuée avec succès !',
                position: 'topCenter',
                icon: 'fas fa-check',
            });
            table.draw();
        },
        error: function (data) {
            console.log('Error:', data);
            iziToast.error({
                title: "Échec de l'update !",
                message: "Votre mise à jour n'a pas pu être effectuée !",
                position: 'topCenter',
                icon: 'fas fa-exclamation-triangle',
            });
        }
    });
}

function cancelEdit(e)
{
    e.preventDefault();
    $('#create-dossiers-patients-zone').fadeOut(function(){
        $('#list-dossiers-patients-zone').fadeIn(true);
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

function detail(request)
{

    var patient = request;
    var patient_id = $('#patient_id').val();

    console.log(patient);

    $('#image_load_wainting').toggle(true);
    $('#list-dossiers-patients-zone').toggle(false);

    $('.patient-Male-icon, .patient-Female-icon').toggle(false);
    if(patient.sexe == 1){
        $('.patient-Male-icon').toggle(true);
    }else{
        $('.patient-Female-icon').toggle(true);
    }

    //Liste des groupes sanguins

    //Affichage data
    $('#view_prenom_nom').html(patient.prenom+' '+patient.nom);
    $('#view_numero_dossier').html('<span style="font-size: 16px;">'+patient.numero_dossier+'</span>');
    $('#view_telephone_personnel').html(patient.telephone_personnel);
    $('#view_telephone_secondaire').html(patient.telephone_secondaire);
    $('#view_email').html(patient.email);
    var date = formatDateFrench(patient.date_naissance);
    $('#view_date_naissance').html(date);
    $('#view_adresse').html(patient.origine_geographique);
    $('#view_age').html(patient.age);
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
    $('#view_precision_adresse').html(patient.precision_adresse);
    $('#view_region').html(patient.region);

    var nat_act_id = patient.nationalite_actuelle_id;
    var profession_id = patient.profession_id;
    var groupe_sanguin_id = patient.groupe_sanguin_id;
    var ethnie_id = patient.ethnie_id;
    var sit_mat_id = patient.situation_matrimoniale_id;
    var reg_mat_id = patient.regime_matrimoniale_id;
    var scolarite_id = patient.scolarite_id;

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

function closeView(e)
{
    e.preventDefault();
    $('#image_load_wainting').toggle(false);
    $('#view-infos-patients-zone').fadeOut(function(){
        $('#list-dossiers-patients-zone').fadeIn(true);
    });
}


function lesMois(n)
{
    switch(n) {
        case 1: return "January";
        case 2: return "February";
        case 3: return "March";
        case 4: return "April";
        case 5: return "May";
        case 6: return "June";
        case 7: return "July";
        case 8: return "August";
        case 9: return "September";
        case 10: return "October";
        case 11: return "November";
        case 12: return "December";
    }
}

function age(birthday)
{
    birthday = new Date(birthday);
    return parseInt( new Number((new Date().getTime() - birthday.getTime()) / 31536000000));
}

/*
$(function(){
    $('#date_naissance').change(function(){

        alert(this.val());
        var date = $('#date_naissance').val();
        var mois = parseInt(date[3]+''+date[4]);
        var moisEnLettre = lesMois(mois);
        var birthday = date[0]+date[1]+' '+moisEnLettre+' '+date[6]+date[7]+date[8]+date[9];
        var Age = age(birthday);

        if( date && !isNaN(Age)){
            $('#age').val(Age).attr('readonly', true).css('background','#efefef');
        }else{
            $('#age, #date_naissance').val('');
            if($('#depistage').val() == 0){
                $('#age, #date_naissance').attr('readonly', false).css('background','#ffffff');
            }
        }

    });
});
*/


