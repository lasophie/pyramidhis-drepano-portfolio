/**
 * Contient les scripts JS de la liste des dossiers sieges
 */


// AFFICHAGE DE LA LISTE DES DOSSIERS sieges
var table;
var isListInit = 0;


$(function () {
    $('#create-dossiers-sieges-zone').toggle(false);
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
            lengthMenu:    "Afficher _MENU_ sieges",
            info:           "Affichage du sieges _START_ &agrave; _END_ sur _TOTAL_ sieges",
            infoEmpty:      "Affichage du sieges 0 &agrave; 0 sur 0 sieges",
            infoFiltered:   "(filtr&eacute; de _MAX_ sieges au total)",
            infoPostFix:    "",
            loadingRecords: "Chargement en cours...",
            zeroRecords:    "Aucun sieges &agrave; afficher",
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
        ajax: route('sieges.index', 0),
        columns: [
            {data: 'libelle', name: 'libelle'},
            {data: 'action', name: 'action', orderable: false, searchable: false},
        ]
    });


});





$('tbody').on('click', '.deletesieges', function () {

    var sieges_id = $(this).data("id");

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
                url: route('sieges.delete', sieges_id),
                data: {},
                success: function (data) {
                    console.log(data.sieges_id);
                    table.draw();
                    swal('Le sieges a été supprimé !', {
                        icon: 'success',
                    });
                },
                error: function (data) {
                    console.log('Error:', data);
                    swal("Impossible de supprimer une sieges - Contacter l'administrateur !");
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

function editsieges(request)
{
    var request = request;
    console.log(request);
    $('#list-dossiers-sieges-zone').fadeOut(function(){
        $('#create-dossiers-sieges-zone').fadeIn(true);

        // alert(request.situation_matrimoniale_id);
        $("#id-to-edit").val(request.id);
        $("#designation").val(request.designation);

    });

}



function updateEdit(e)
{
    if($('#form-edit-infos-sieges')[0].checkValidity() == true){
        e.preventDefault();

        $('#create-dossiers-sieges-zone').fadeOut(function(){
            $('#list-dossiers-sieges-zone').fadeIn(true);
        });

        //GET DATA
        var id = $("#id-to-edit").val();
        var designation = $("#designation").val();




        var infossieges = {
            designation: designation
        }

        $.ajax({
            type:"GET",
            url: route('sieges.update', id), //Installer ziggy pour avoir la route sous ce format 'composer require tightenco/ziggy'
            data: {infossieges: infossieges },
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
    $('#create-dossiers-sieges-zone').fadeOut(function(){
        $('#list-dossiers-sieges-zone').fadeIn(true);
    });
}




