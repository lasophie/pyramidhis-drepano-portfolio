/**
 * Contient les scripts JS de la liste des dossiers patients
 */


// AFFICHAGE DE LA LISTE DES DOSSIERS PATIENTS
var table;
var isListInit = 0;


$(function () {
    $('#create-dossiers-patients-zone, #view-infos-patients-zone').toggle(false);
    $('#image_load_wainting').toggle(false);
    //   $.ajaxSetup({
    //         headers: {
    //             'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    //         }
    //   });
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

        processing: true,
        serverSide: true,
        ajax: route('dossiers.index', 0),
        columns: [
            {data: 'numero_dossier', name: 'numero_dossier'},
            {data: 'nom', name: 'nom'},
            {data: 'prenom', name: 'prenom'},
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

function edit(request)
{
    var request = request;
    console.log(request);
    $('#list-dossiers-patients-zone').fadeOut(function(){
        $('#create-dossiers-patients-zone').fadeIn(true);

        // alert(request.situation_matrimoniale_id);
        $("#id-to-edit").val(request.id);
        $("#numero_dossier").val(request.numero_dossier);
        $("#sexe_old").val(request.sexe);
        $("#patient_id").val(request.patient_id);

        if(request.sexe == 1){
            $('.sexe-1').trigger('click');
        }else{ $('.sexe-2').trigger('click'); }

        $("#prenom").val(request.prenom);
        $("#telephone_personnel").val(request.telephone_personnel);
        $("#telephone_secondaire").val(request.telephone_secondaire);
        $("#nationalite_actuelle").val(request.nationalite_actuelle);
        $("#nom").val(request.nom);
        $("#profession_id").val(request.profession_id);
        $("#groupe_sanguin_id").val(request.groupe_sanguin_id);
        $("#ethnie_id").val(request.ethnie_id);
        $("#race").val(request.race);
        $("#date_naissance").val(request.date_naissance);
        $("#age").val(request.age);
        $("#regime_matrimoniale").val(request.regime_matrimoniale_id);
        $("#adresse").val(request.adresse);
        $("#numero_identite_nationale").val(request.cni);

        if(isListInit == 1){ //Chargement de la liste est terminé
            $("#nationalite_actuelle_id").val(request.nationalite_actuelle_id).trigger('change');
            $("#profession_id").val(request.profession_id).trigger('change');
            $("#groupe_sanguin_id").val(request.groupe_sanguin_id).trigger('change');
            $("#ethnie_id").val(request.ethnie_id).trigger('change');
            $("#situation_matrimoniale_id").val(request.situation_matrimoniale_id).trigger('change');
        }else{
            setTimeout(function(){
                $("#nationalite_actuelle_id").val(request.nationalite_actuelle_id).trigger('change');
                $("#profession_id").val(request.profession_id).trigger('change');
                $("#groupe_sanguin_id").val(request.groupe_sanguin_id).trigger('change');
                $("#ethnie_id").val(request.ethnie_id).trigger('change');
                $("#situation_matrimoniale_id").val(request.situation_matrimoniale_id).trigger('change');
            }, 2500);
        }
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



function updateEdit(e)
{
    if($('#form-edit-infos-patient')[0].checkValidity() == true){
        e.preventDefault();

        $('#create-dossiers-patients-zone').fadeOut(function(){
            $('#list-dossiers-patients-zone').fadeIn(true);
        });

        //GET DATA
        var id = $("#id-to-edit").val();
        var numero_dossier = $("#numero_dossier").val();
        var sexe_old = $("#sexe_old").val();
        var patient_id = $('#patient_id').val();

        var prenom = $("#prenom").val();
        var telephone_personnel = $("#telephone_personnel").val();
        var telephone_secondaire = $("#telephone_secondaire").val();
        var nom = $("#nom").val();
        var profession_id = $("#profession_id").val();
        var groupe_sanguin_id = $("#groupe_sanguin_id").val();
        var ethnie_id = $("#ethnie_id").val();
        var race = $("#race").val();
        var date_naissance = $("#date_naissance").val();
        var age = $("#age").val();
        var situation_matrimoniale_id = $("#situation_matrimoniale_id").val();
        var regime_matrimoniale = $("#regime_matrimoniale").val();
        var sexe = $("input[name='sexe']:checked").val();
        var adresse = $("#adresse").val();
        var nationalite_actuelle_id = $("#nationalite_actuelle_id").val();
        var cni = $('#numero_identite_nationale').val();

        var sexe_new = 0;

        if(sexe_old != sexe){ sexe_new = sexe; }


        var infosPersonne = {
                nom:nom, prenom: prenom, telephone_personnel: telephone_personnel, telephone_secondaire: telephone_secondaire,
                profession_id: profession_id, ethnie_id: ethnie_id, race: race, date_naissance: date_naissance, age: age, situation_matrimoniale_id: situation_matrimoniale_id,
                regime_matrimoniale: regime_matrimoniale, sexe: sexe, adresse: adresse, groupe_sanguin_id: groupe_sanguin_id,
                nationalite_actuelle_id: nationalite_actuelle_id, cni:cni,
        };

        var infosPatient = {
            sexe: sexe, sexe_new: sexe_new, numero_dossier: numero_dossier, patient_id: patient_id
        }

        $.ajax({
            type:"GET",
            url: route('dossiers.update', id), //Installer ziggy pour avoir la route sous ce format 'composer require tightenco/ziggy'
            data: { infosPersonne: infosPersonne, infosPatient: infosPatient },
            success:function(data){
                console.log(data.param);
                //alert(data.param);

                //Message de confirmation
                settingIziToast();
                iziToast.success({
                    title: 'Update réussie !',
                    message: 'votre mise à jour est effectuée avec succès !',
                    position: 'topCenter',
                    icon: 'fas fa-check',
                });
                table.draw();
            },
            error: function (data) {
                console.log('Error:', data);
                alert('Echec de la mise à jour');

                //Message de confirmation
                settingIziToast();
                iziToast.error({
                    title: "Echec de l'update !",
                    message: "votre mise à jour n'a pas pu être effectuée !",
                    position: 'topCenter',
                    icon: 'fas fa-exclamation-triangle',
                });
            }
        });

    }else{
        $('#submit-update-edit').trigger('click');
    }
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
    $('#view_adresse').html(patient.adresse);
    $('#view_age').html(patient.age);
    $('#view_numero_identite_nationale').html(patient.cni);

    $('#view_nationalite_actuelle').html('');
    $('#view_profession').html('');
    $('#view_groupe_sanguin').html('');
    $('#view_ethnie').html('');

    var nat_act_id = patient.nationalite_actuelle_id;
    var profession_id = patient.profession_id;
    var groupe_sanguin_id = patient.groupe_sanguin_id;
    var ethnie_id = patient.ethnie_id;
    var sit_mat_id = patient.situation_matrimoniale_id;

    $.ajax({
        type:"GET",
        url: route('dossiers.getListeInfosParametrables', 0),
        data: {nat_act_id: nat_act_id, profession_id: profession_id, ethnie_id: ethnie_id,
            sit_mat_id: sit_mat_id,  groupe_sanguin_id: groupe_sanguin_id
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
            if(groupe_sanguin_id){
                var designation = data.tabInfosParametrables.groupe_sanguin_id.designation;
                $('#view_groupe_sanguin').html(designation);
                console.log(designation);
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


