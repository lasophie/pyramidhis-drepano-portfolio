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
        ajax: route('rendezvous.index', 0),
        columns: [
            {data: 'numero_dossier', name: 'numero_dossier'},
            {data: 'nom', name: 'nom'},
            {data: 'prenom', name: 'prenom'},
            {data: 'date_rv', name: 'date_rv'},
            {data: 'heure_rv', name: 'heure_rv'},
            {data: 'motif_rv', name: 'motif_rv'},
            {data: 'action', name: 'action', orderable: false, searchable: false},
        ]
    });


    $('tbody').on('click', '.deletePatient', function () {

        var rendez_vous_id = $(this).data("id");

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
                    url: route('rendezvous.delete', rendez_vous_id),
                    data: {},
                    success: function (data) {
                        console.log(data.rendez_vous_id);
                        table.draw();
                        swal('Le rendez-vous a été supprimé !', {
                            icon: 'success',
                        });
                    },
                    error: function (data) {
                        console.log('Error:', data);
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

function visualierRendezVous(request)
{
    var patient = request;

    $('.buttonModification').toggle(false);
    $('.buttonVisualisation').toggle(true);

    $('#motif_rv').val(patient.rv_motif_id).attr('disabled', true);
    $('#heure_rendezvous').val(patient.heure).attr('disabled', true);
    $('#date_rendezvous').val(patient.day_date_french).attr('disabled', true);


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
            if(nat_act_id){
                var designation = data.tabInfosParametrables.nat_act_id.data.designation;
                $('.view_nationalite_actuelle').html(designation);
            }
            if(profession_id){
                var designation = data.tabInfosParametrables.profession_id.data.designation;
                $('.view_profession').html(designation);
            }
            if(ethnie_id){
                var designation = data.tabInfosParametrables.ethnie_id.data.designation;
                $('.view_ethnie').html(designation);
            }
            if(sit_mat_id){
                var designation = data.tabInfosParametrables.sit_mat_id.data.designation;
                $('.view_situation_matrimoniale').html(designation);
                console.log(designation);
            }

        },
        error: function (data) {
            console.log('Error:', data);
            alert('Echec delete');

            //Affichage de l'interface'
            $('#image_load_wainting').toggle(false);
            $('.view-infos-dossier-patient-zone').toggle(true);
        }
    });


}

var rv_motif_id_db;
var heure_db;
var date_db;
var date_rendezvous_db;

function modifierRendezVous(request)
{
    $('.buttonModification').toggle(true);
    $('.buttonVisualisation').toggle(false);

    var patient = request;

    date_rendezvous_db = patient.date;

    rv_motif_id_db = patient.rv_motif_id;
    heure_db = patient.heure;
    date_db = patient.day_date_french;

    $('#motif_rv').val(patient.rv_motif_id).trigger('change').attr('disabled', false);
    $('#heure_rendezvous').val(patient.heure).attr('disabled', false);
    $('#date_rendezvous').val(patient.day_date_french).attr('disabled', false);

    $('#rendez_vous_id').val(patient.rendez_vous_id);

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
            if(nat_act_id){
                var designation = data.tabInfosParametrables.nat_act_id.data.designation;
                $('.view_nationalite_actuelle').html(designation);
            }
            if(profession_id){
                var designation = data.tabInfosParametrables.profession_id.data.designation;
                $('.view_profession').html(designation);
            }
            if(ethnie_id){
                var designation = data.tabInfosParametrables.ethnie_id.data.designation;
                $('.view_ethnie').html(designation);
            }
            if(sit_mat_id){
                var designation = data.tabInfosParametrables.sit_mat_id.data.designation;
                $('.view_situation_matrimoniale').html(designation);
                console.log(designation);
            }

        },
        error: function (data) {
            console.log('Error:', data);
            alert('Echec delete');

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


function updateEdit(e)
{

    if($('#form-edit-rendez-vous')[0].checkValidity() == true){
        e.preventDefault();


        $('#image_load_wainting').toggle(true);
        $('.view-infos-dossier-patient-zone').toggle(false);

        var rendez_vous_id = $('#rendez_vous_id').val();
        var rv_motif_id = $('#motif_rv').val();
        var heure = $('#heure_rendezvous').val();
        var date = $('#date_rendezvous').val();

        if(rv_motif_id_db == rv_motif_id && heure_db == heure && date_db == date) {
            //Affichage de l'interface'
            $('#image_load_wainting').toggle(false);
            $('#list-dossiers-patients-zone').toggle(true);

            return false;
        }

        $.ajax({
            type:"GET",
            url: route('rendezvous.update', rendez_vous_id), //Installer ziggy pour avoir la route sous ce format 'composer require tightenco/ziggy'
            data:{rv_motif_id:rv_motif_id, heure:heure, day_date_french:date},
            success:function(data){
                console.log(data.param);
                //alert(data.param);

                //Affichage de l'interface'
                $('#image_load_wainting').toggle(false);
                $('#list-dossiers-patients-zone').toggle(true);

                //Message de confirmation
                settingIziToast();
                iziToast.success({
                    title: 'Update réussie !',
                    message: 'votre mise à jour est effectuée avec succès !',
                    position: 'topRight',
                    icon: 'fas fa-check',
                });

                table.draw();
            },
            error: function (data) {
                console.log('Error:', data);
                //alert('Echec de la mise à jour');

                //Affichage de l'interface'
                $('#image_load_wainting').toggle(false);
                $('#list-dossiers-patients-zone').toggle(true);

                //Message de confirmation
                settingIziToast();
                iziToast.error({
                    title: "Echec de l'update !",
                    message: "votre mise à jour n'a pas pu être effectuée !",
                    position: 'topRight',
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
