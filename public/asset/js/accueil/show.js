/**
 * Contient les scripts JS de la liste des dossiers patients
 */


// AFFICHAGE DE LA LISTE DES DOSSIERS PATIENTS
var table;
var isListInit = 0;

$(function () {
    $('#create-dossiers-patients-zone, #view-infos-patients-zone').toggle(false);
    $('#image_load_wainting').toggle(false);

    table = $('.data-table').DataTable({
        isListInit,
        language: {
            processing:     "Traitement en cours...",
            search:         "Rechercher&nbsp;:",
            lengthMenu:    "Afficher _MENU_ utilisateurs",
            info:           "Affichage du utilisateur _START_ &agrave; _END_ sur _TOTAL_ utilisateurs",
            infoEmpty:      "Affichage du utilisateur 0 &agrave; 0 sur 0 utilisateurs",
            infoFiltered:   "(filtr&eacute; de _MAX_ utilisateurs au total)",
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
        ajax: route('accueil.show', 0),
        columns: [
            {data: 'prenom', name: 'prenom'},
            {data: 'nom', name: 'nom'},
            {data: 'telephone_personnel', name: 'telephone_personnel'},
            {data: 'type', name: 'type'},
            {data: 'email', name: 'email'},
            {data: 'action', name: 'action', orderable: false, searchable: false},
        ]
    });

});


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

    //Affichage de l'interface'
    $('#image_load_wainting').toggle(false);
    $('#view-infos-patients-zone').toggle(true);


    $('.doctor-Male-icon, .doctor-Female-icon, .user-Male-icon, .user-Female-icon').toggle(false);

    if(patient.sexe == 1 && patient.type==2){
        $('.doctor-Male-icon').toggle(true);
    }else if(patient.sexe == 2 && patient.type==2){
        $('.doctor-Female-icon').toggle(true);
    }else if(patient.sexe == 1 && patient.type==1){
        $('.user-Male-icon').toggle(true);
    }else if(patient.sexe == 2 && patient.type==1){
        $('.user-Female-icon').toggle(true);
    }

    console.log(patient.enregistrement.split(" ")[0]);

    //Affichage data
    $('#view_prenom_nom').html(patient.prenom+' '+patient.nom);
    $('#view_telephone_personnel').html(patient.telephone_personnel);
    $('#view_telephone_secondaire').html(patient.telephone_secondaire);
    $('#view_date_enregistrement').html(formatDateFrench(patient.enregistrement.split(" ")[0]));
    $('#view_date_modification').html(formatDateFrench(patient.derniere_modif.split(" ")[0]));
    $('#view_login').html(patient.login);
    $('#view_type').html(patient.type==1?'Secrétaire':patient.type==2?'Médecin':'');

}


function closeView(e)
{
    e.preventDefault();
    $('#image_load_wainting').toggle(false);
    $('#view-infos-patients-zone').fadeOut(function(){
        $('#list-dossiers-patients-zone').fadeIn(true);
    });
}


