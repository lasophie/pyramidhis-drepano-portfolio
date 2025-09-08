/**
 * Contient les scripts JS de la liste des dossiers circonstanceDiagnostics
 */


// AFFICHAGE DE LA LISTE DES DOSSIERS circonstanceDiagnostics
var table;
var isListInit = 0;


$(function () {
    $('#create-dossiers-circonstanceDiagnostics-zone').toggle(false);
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
            lengthMenu:    "Afficher _MENU_ circonstanceDiagnostics",
            info:           "Affichage du circonstanceDiagnostics _START_ &agrave; _END_ sur _TOTAL_ circonstanceDiagnostics",
            infoEmpty:      "Affichage du circonstanceDiagnostics 0 &agrave; 0 sur 0 circonstanceDiagnostics",
            infoFiltered:   "(filtr&eacute; de _MAX_ circonstanceDiagnostics au total)",
            infoPostFix:    "",
            loadingRecords: "Chargement en cours...",
            zeroRecords:    "Aucun circonstanceDiagnostics &agrave; afficher",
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
        ajax: route('circonstanceDiagnostics.index', 0),
        columns: [
            {data: 'libelle', name: 'libelle'},
            {data: 'action', name: 'action', orderable: false, searchable: false},
        ]
    });


});





$('tbody').on('click', '.deletecirconstanceDiagnostics', function () {

    var circonstanceDiagnostics_id = $(this).data("id");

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
                url: route('circonstanceDiagnostics.delete', circonstanceDiagnostics_id),
                data: {},
                success: function (data) {
                    console.log(data.circonstanceDiagnostics_id);
                    table.draw();
                    swal('Le circonstanceDiagnostics a été supprimé !', {
                        icon: 'success',
                    });
                },
                error: function (data) {
                    console.log('Error:', data);
                    swal("Impossible de supprimer une circonstanceDiagnostics - Contacter l'administrateur !");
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

function editcirconstanceDiagnostics(request)
{
    var request = request;
    console.log(request);
    $('#list-dossiers-circonstanceDiagnostics-zone').fadeOut(function(){
        $('#create-dossiers-circonstanceDiagnostics-zone').fadeIn(true);

        // alert(request.situation_matrimoniale_id);
        $("#id-to-edit").val(request.id);
        $("#designation").val(request.designation);

    });

}



function updateEdit(e)
{
    if($('#form-edit-infos-circonstanceDiagnostics')[0].checkValidity() == true){
        e.preventDefault();

        $('#create-dossiers-circonstanceDiagnostics-zone').fadeOut(function(){
            $('#list-dossiers-circonstanceDiagnostics-zone').fadeIn(true);
        });

        //GET DATA
        var id = $("#id-to-edit").val();
        var designation = $("#designation").val();




        var infoscirconstanceDiagnostics = {
            designation: designation
        }

        $.ajax({
            type:"GET",
            url: route('circonstanceDiagnostics.update', id), //Installer ziggy pour avoir la route sous ce format 'composer require tightenco/ziggy'
            data: {infoscirconstanceDiagnostics: infoscirconstanceDiagnostics },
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
    $('#create-dossiers-circonstanceDiagnostics-zone').fadeOut(function(){
        $('#list-dossiers-circonstanceDiagnostics-zone').fadeIn(true);
    });
}




