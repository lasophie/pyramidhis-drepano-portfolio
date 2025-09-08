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

$(function () {
    getListeDelaisEndoscopies();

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

        processing: true,
        serverSide: true,
        ajax: route('rendezvous.show', 0),
        columns: [
            {data: 'numero_dossier', name: 'numero_dossier'},
            {data: 'nom', name: 'nom'},
            {data: 'prenom', name: 'prenom'},
            {data: 'age', name: 'age'},
            {data: 'telephone_personnel', name: 'telephone_personnel'},
            {data: 'designation', name: 'designation'},
            {data: 'action', name: 'action', orderable: false, searchable: false},
        ],
        columnDefs: [
            { orderable: false, targets: 0 } //Ne pas ordonner
          ],
    });


    $('tbody').on('click', '.deletePatient', function () {
        var consultation_id = $(this).data("id1");
        var endoscopie_id = $(this).data("id2");
        var typeRdv = $(this).data("id3");

        var href = "";
        var formatData = {
            date : " ",
            heure : " ",
            consultation_id : consultation_id,
        }

        //Fixer les rendez-vous pour les endoscopies
        if(typeRdv == 1){
            formatData['endoscopie_id'] = endoscopie_id;
            href = 'rendezvous.saveFixeRdvEndoscopies';
        }else
        //Fixer les rendez-vous pour les consultations
        if(typeRdv == 2){
            href = 'rendezvous.saveFixeRdvConsultations';
        }

        // console.log(formatData);
        // console.log(href);

        // console.log(formatData);

        swal({
            title: 'Etes vous sûr ?',
            text: 'Vous allez annuler la date programmmée du rendez-vous !',
            icon: 'warning',
            buttons: true,
            dangerMode: true,
        })
        .then((willDelete) => {
            if (willDelete) {

                $.ajax({
                    type:"GET",
                    url: route(href, consultation_id),
                    data:{formatData: formatData},
                    success: function (data) {
                        console.log(data);
                        table.draw();
                        swal('Le rendez-vous a été supprimé !', {
                            icon: 'success',
                        });
                    },
                    error: function (data) {
                        console.log('Error:', data.responseText);
                        swal("Impossible de supprimer - Contacter l'administrateur !");
                    }
                });

            } else {
                swal('Suppression annulée !');
            }
        });

    });

});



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

function getListeDelaisEndoscopies()
{
    $.ajax({
        type:"GET",
        url: route('rendezvous.getListeDelaisEndoscopies', 0),
        success: function (data) {

            var tabListeDelaisEndoscopieBD = data.data.data;

            $liste= "<option value=''>  </option>";
                $.each(tabListeDelaisEndoscopieBD, function(key,value){
                    $liste +="<option value='"+value.id+"' >"+value.designation+"</option>";
                });

            $('#delais_rdv').html($liste);

        },
        error: function (data) {
            console.log('Error:', data.responseText);
        }
    });

}

function setAppliquerEndoscopieVue(consultation_id, endoscopie_id)
{
    $.ajax({
        type:"GET",
        url: route('rendezvous.setDelaisEndoscopieVue', 1),
        data: {consultation_id: consultation_id, endoscopie_id: endoscopie_id},
        success: function (data) {
            initialisationListeNotificationRdvDelaisNonEncoreVue();

            console.log(data);
        },
        error: function (data) {
            console.log('Error:', data.responseText);
        }
    });

}

function setAppliquerRendezVousVue(consultation_id)
{
    $.ajax({
        type:"GET",
        url: route('rendezvous.setDelaisRendezVousVue', consultation_id),
        data: {consultation_id: consultation_id},
        success: function (data) {
            initialisationListeNotificationRdvDelaisNonEncoreVue();

            console.log(data);
        },
        error: function (data) {
            console.log('Error:', data.responseText);
        }
    });

}

/**
 *
 * @param {*} request
 * @param {*} typeRDV : c'est le type de rendez vous qui est soit ENDOSCOPIQUE soit SUVI-CONSULTATION
 */

var typeRdvSelect = 0;
function fixerRendezVous(request, typeRDV)
{
    $('#heure_rendezvous').attr('disabled', true);
    typeRdvSelect = typeRDV;

    var patient = request;

    console.log(patient);

    if(patient.vue == 0 && typeRDV == 1){ //Concerne les rendezvous pour les endoscopies
        $('#endoscopie_id').val(patient.endoscopie_id);
        $('#delais_rdv').val(patient.endoscopie_delai_id).attr('disabled', true);
        $('#examen_rdv').val(patient.endoscopie).attr('disabled', true);
        $('#examen_rdv_input').toggle(true);
        setAppliquerEndoscopieVue(patient.consultation_id, patient.endoscopie_id);
    }else
    if(patient.vue == 1 && typeRDV == 1){ //Concerne les rendezvous pour les endoscopies
        $('#endoscopie_id').val(patient.endoscopie_id);
        $('#delais_rdv').val(patient.endoscopie_delai_id).attr('disabled', true);
        $('#examen_rdv').val(patient.endoscopie).attr('disabled', true);
        $('#examen_rdv_input').toggle(true);
        initialisationListeNotificationRdvDelaisNonEncoreVue();
    }else
    if(patient.vue == 0 && typeRDV == 2){ //Concerne les rendezvous pour les consultations
        $('#delais_rdv').val(patient.rendezvous_delai_id).attr('disabled', true);
        $('#examen_rdv_input').toggle(false);
        setAppliquerRendezVousVue(patient.consultation_id);
    }else
    if(patient.vue == 1 && typeRDV == 2){ //Concerne les rendezvous pour les consultations
        $('#delais_rdv').val(patient.rendezvous_delai_id).attr('disabled', true);
        $('#examen_rdv_input').toggle(false);
        initialisationListeNotificationRdvDelaisNonEncoreVue();
    }

    $('#consultation_id').val(patient.consultation_id);
    $('#patient_id').val(patient.id);
    $('#heure_rendezvous').val('');


    if(patient.day_date_french){
        $('#date_rendezvous').val(patient.day_date_french);
        $('#heure_rendezvous').val(patient.heure).attr('disabled', false);
    }else{
        $('#date_rendezvous').val("");
        $('#heure_rendezvous').val("").attr('disabled', true);
    }

    $('#image_load_wainting').toggle(true);
    $('#list-dossiers-patients-zone').toggle(false);

    $('.patient-Male-icon, .patient-Female-icon').toggle(false);
    if(patient.sexe == 1){
        $('.patient-Male-icon').toggle(true);
    }else{
        $('.patient-Female-icon').toggle(true);
    }

    //Affichage data
    $('.view_prenom_nom').html(patient.prenom+' '+patient.nom);
    $('.view_numero_dossier').html('<span style="font-size: 16px;">'+patient.numero_dossier+'</span>');
    $('.view_telephone_personnel').html(patient.telephone_personnel);
    $('.view_telephone_secondaire').html(patient.telephone_secondaire);
    if(patient.email){ $('.view_email').html(patient.email); }
    var date = formatDateFrench(patient.date_naissance);
    $('.view_date_naissance').html(date);
    $('.view_adresse').html(patient.adresse);

    setTimeout(function(){
        //Affichage de l'interface'
        $('#image_load_wainting').toggle(false);
        $('.view-infos-dossier-patient-zone').toggle(true);
    },500);


    var nat_act_id = patient.nationalite_actuelle_id;
    var profession_id = patient.profession_id;
    var ethnie_id = patient.ethnie_id;
    var sit_mat_id = patient.situation_matrimoniale_id;

    $.ajax({
        type:"GET",
        url: route('dossiers.getListeInfosParametrables', 0),
        data: {nat_act_id: nat_act_id, profession_id: profession_id, ethnie_id: ethnie_id,
            sit_mat_id: sit_mat_id
        },
        success: function (data) {

            if(nat_act_id && data.tabInfosParametrables.nat_act_id){
                var designation = data.tabInfosParametrables.nat_act_id.data[0].designation;
                $('.view_nationalite_actuelle').html(designation);
            }
            if(profession_id && data.tabInfosParametrables.profession_id){
                var designation = data.tabInfosParametrables.profession_id.data[0].designation;
                $('.view_profession').html(designation);
            }
            if(ethnie_id && data.tabInfosParametrables.ethnie_id){
                var designation = data.tabInfosParametrables.ethnie_id.data[0].designation;
                $('.view_ethnie').html(designation);
            }
            if(sit_mat_id && data.tabInfosParametrables.sit_mat_id){
                var designation = data.tabInfosParametrables.sit_mat_id.data[0].designation;
                $('.view_situation_matrimoniale').html(designation);
            }
        },
        error: function (data) {
            console.log('Error:', data.responseText);
            alert('Echec chargement liste infos paramétrables');

            //Affichage de l'interface'
            $('#image_load_wainting').toggle(false);
            $('.view-infos-dossier-patient-zone').toggle(true);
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
        position: 'topCenter', // bottomRight, bottomLeft, topCenter, topLeft, topCenter, bottomCenter, center
        //progressBarColor: 'rgb(0, 255, 184)',
        onOpen: function () {
          console.log('callback abriu!');
        },
        onClose: function () {
          console.log("callback fechou!");
        }
    });
}


function saveRendezVous(e)
{
    //Fixer les rendez-vous pour les endoscopies
    if(typeRdvSelect == 1){
        validerRdvEndoscopie(e);
    }else
    //Fixer les rendez-vous pour les consultations
    if(typeRdvSelect == 2){
        validerRdvConsultation(e);
    }
}

/**
 * Fixer les rendez-vous pour les endoscopies
 */
function validerRdvEndoscopie(e)
{
    if($('#form-edit-rendez-vous')[0].checkValidity() == true){
        e.preventDefault();

        $('#image_load_wainting').toggle(true);
        $('.view-infos-dossier-patient-zone').toggle(false);

        var formatData = {
            date : $('#date_rendezvous').val(),
            heure : $('#heure_rendezvous').val(),
            consultation_id : $('#consultation_id').val(),
            endoscopie_id : $('#endoscopie_id').val(),
        }

        $.ajax({
            type:"GET",
            url: route('rendezvous.saveFixeRdvEndoscopies', 0), //Installer ziggy pour avoir la route sous ce format 'composer require tightenco/ziggy'
            data:{formatData: formatData},
            success:function(data){
                console.log(data.param);

                //Affichage de l'interface'
                $('#image_load_wainting').toggle(false);
                $('#list-dossiers-patients-zone').toggle(true);

                //Message de confirmation
                settingIziToast();
                iziToast.success({
                    title: 'Opération réussie !',
                    message: 'Date fixée avec succès !',
                    position: 'topCenter',
                    icon: 'fas fa-check',
                });

                table.draw();
            },
            error: function (data) {
                console.log('Error:', data.responseText);
                //alert('Echec de la mise à jour');

                //Affichage de l'interface'
                $('#image_load_wainting').toggle(false);
                $('#list-dossiers-patients-zone').toggle(true);

                //Message de confirmation
                settingIziToast();
                iziToast.error({
                    title: "Echec de l'opération !",
                    message: "Date n'a pas pu être fixée !",
                    position: 'topCenter',
                    icon: 'fas fa-exclamation-triangle',
                });
            }

        });

    }else{
        $('#submit-update-edit').trigger('click');
    }

}

/**
 * Fixer les rendez-vous pour les consultations
 */
 function validerRdvConsultation(e)
 {
     if($('#form-edit-rendez-vous')[0].checkValidity() == true){
         e.preventDefault();

         $('#image_load_wainting').toggle(true);
         $('.view-infos-dossier-patient-zone').toggle(false);

         var formatData = {
             date : $('#date_rendezvous').val(),
             heure : $('#heure_rendezvous').val(),
             consultation_id : $('#consultation_id').val(),
         }

         $.ajax({
             type:"GET",
             url: route('rendezvous.saveFixeRdvConsultations',  $('#consultation_id').val()), //Installer ziggy pour avoir la route sous ce format 'composer require tightenco/ziggy'
             data:{formatData: formatData},
             success:function(data){
                 console.log(data.param);

                 //Affichage de l'interface'
                 $('#image_load_wainting').toggle(false);
                 $('#list-dossiers-patients-zone').toggle(true);

                 //Message de confirmation
                 settingIziToast();
                 iziToast.success({
                     title: 'Opération réussie !',
                     message: 'Date fixée avec succès !',
                     position: 'topCenter',
                     icon: 'fas fa-check',
                 });

                 table.draw();
             },
             error: function (data) {
                 console.log('Error:', data.responseText);
                 //alert('Echec de la mise à jour');

                 //Affichage de l'interface'
                 $('#image_load_wainting').toggle(false);
                 $('#list-dossiers-patients-zone').toggle(true);

                 //Message de confirmation
                 settingIziToast();
                 iziToast.error({
                     title: "Echec de l'opération !",
                     message: "Date n'a pas pu être fixée !",
                     position: 'topCenter',
                     icon: 'fas fa-exclamation-triangle',
                 });
             }

         });

     }else{
         $('#submit-update-edit').trigger('click');
     }

 }



function closeView(e)
{
    e.preventDefault();
    $('#image_load_wainting').toggle(false);
    $('.view-infos-dossier-patient-zone').fadeOut(function(){
        $('#list-dossiers-patients-zone').fadeIn(true);
    });
    table.draw();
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

function getHeureRendezvous(date)
{
    if(date.value){
        var date = date.value.split(" - ");
        var date = date[1].substring(6, 10) +'-'+ date[1].substring(3, 5) +'-'+ date[1].substring(0, 2);

        $.ajax({
            type:"GET",
            url: route('rendezvous.listeHeuresPrisesPourUneDate', date),
            data: {date: date},
            success: function (data) {
                console.log('Infos:', data.param);
                $('#heure_rendezvous').attr('disabled', false);

                var list = data.param.data;
                $.each(list, function(key,value){
                    $('#heure_rendezvous').children('option[value="' + value.heure + '"]').attr('disabled', true);

                    if(value.date == date_rendezvous_db && value.heure == heure_db){
                        $('#heure_rendezvous').children('option[value="' + value.heure + '"]').attr('disabled', false);
                    }
                });
            },
            error: function (data) {
                console.log('Error:', data);
                //alert('Echec delete');
            }
        });
    }else{
        $('#heure_rendezvous').val("").attr('disabled', true);
    }

}

