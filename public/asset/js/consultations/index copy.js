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


//GESTION DES CLICK SUR LES ENTETES
function titleHeadMotif(){ $('.motif-class')[0].click(); }
function titleHeadSuiviTransfertHospitalisation(){ $('.suivi-transfert-hospitalisation-class')[0].click(); }
function titleHeadTraitementMedicamenteux(){ $('.traitement-medicamenteux-class')[0].click(); }
function titleHeadExamensComplementaires(){ $('.examens-complementaires-class')[0].click(); }
function titleHeadExamenPhysique(){ $('.examen-physique-class')[0].click(); }
function titleHeadResume(){ $('.resume-class')[0].click(); }
function titleHeadHistoireMaladie(){ $('.histoire-maladie-class')[0].click(); }
function titleHeadAntecedentTerrain(){ $('.antecedent-terrain-class')[0].click(); }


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

        processing: true, //cacher ou afficher l'image indiquant le chargement de la liste
        serverSide: true, //rafraichir à nouveau
        destroy: true, //Détruit l'objet pour qu'on puisse le recréer à nouveau
        ajax: route('consultations.index', 0),
        columns: [
            {data: 'numero_dossier', name: 'numero_dossier'},
            {data: 'nom', name: 'nom'},
            {data: 'prenom', name: 'prenom'},
            {data: 'age', name: 'age'},
            {data: 'telephone_personnel', name: 'telephone_personnel'},
            {data: 'adresse', name: 'adresse'},
            // {data: 'admission_motif', name: 'admission_motif'},
            {data: 'action', name: 'action', orderable: false, searchable: false},
        ],
        columnDefs: [
            { orderable: false, targets: [4,6] } //Désactiver le tri par les colonnes sélectionnées dans targets
        ],
        order: [[ 6, "asc" ]], //Ordonner à la colonne 6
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


function getCalendarRdvConsultation(){
    var datesToBeEnabled = [1, 4];

    $(function() {
        $.datepicker.setDefaults( $.datepicker.regional[ "fr" ] );

        $('#date_rdv_consultation').datepicker({
            orientation: "auto",
            scrollMonth : false,
            scrollInput : false,
            closeText: "Fermer",
            prevText: "Précédent",
            nextText: "Suivant",
            currentText: "Aujourd'hui",
            monthNames: [ "Janvier", "Février", "Mars", "Avril", "Mai", "Juin",
                "Juillet", "Août", "Septembre", "Octobre", "Novembre", "Décembre" ],
            monthNamesShort: [ "Janv.", "Févr.", "Mars", "Avr.", "Mai", "Juin",
                "Juil.", "Août", "Sept.", "Oct.", "Nov.", "Méc." ],
            dayNames: [ "Dimanche", "Lundi", "Mardi", "Mercredi", "Jeudi", "Vendredi", "Samedi" ],
            dayNamesShort: [ "Dim.", "Lun.", "Mar.", "Mer.", "Jeu.", "Ven.", "Sam." ],
            dayNamesMin: [ "D","L","M","M","J","V","S" ],
            weekHeader: "Sem.",
            dateFormat: "DD - dd/mm/yy",
            firstDay: 1,
            isRTL: false,
            showMonthAfterYear: false,
            minDate: 1,
            maxDate: 90,
            showAnim : 'slide',
            changeMonth: false,
            changeYear: false,

            beforeShowDay: function(date){
                var day = date.getDay();
                return [(datesToBeEnabled.indexOf(day) != -1)];
            },

            //Pour éviter de défiler vers le haut
            onSelect: function(input,inst) {
                var offset = $(this).offset();
                var height = $(this).height();
                window.setTimeout(function () {
                    $(inst.dpDiv).css({ top: (offset.top + height) + 'px', left:offset.left + 'px' })
                }, 1);

                setTimeout(function () {
                    $("#date_rdv_consultation").trigger('change');
                }, 500);
            }

        });

    });

}

function getCalendarTransfert(){
    var datesToBeEnabled = [2, 3, 5];

    $(function() {
        $.datepicker.setDefaults( $.datepicker.regional[ "fr" ] );

        $('#date_transfert').datepicker({
            scrollMonth : false,
            scrollInput : false,
            closeText: "Fermer",
            prevText: "Précédent",
            nextText: "Suivant",
            currentText: "Aujourd'hui",
            monthNames: [ "Janvier", "Février", "Mars", "Avril", "Mai", "Juin",
                "Juillet", "Août", "Septembre", "Octobre", "Novembre", "Décembre" ],
            monthNamesShort: [ "Janv.", "Févr.", "Mars", "Avr.", "Mai", "Juin",
                "Juil.", "Août", "Sept.", "Oct.", "Nov.", "Méc." ],
            dayNames: [ "Dimanche", "Lundi", "Mardi", "Mercredi", "Jeudi", "Vendredi", "Samedi" ],
            dayNamesShort: [ "Dim.", "Lun.", "Mar.", "Mer.", "Jeu.", "Ven.", "Sam." ],
            dayNamesMin: [ "D","L","M","M","J","V","S" ],
            weekHeader: "Sem.",
            dateFormat: "DD - dd/mm/yy",
            firstDay: 1,
            isRTL: false,
            showMonthAfterYear: false,
            minDate: 1,
            maxDate: 90,
            showAnim : 'slide',
            changeMonth: false,
            changeYear: false,

            beforeShowDay: function(date){
                var day = date.getDay();
                return [(datesToBeEnabled.indexOf(day) != -1)];
            },

            //Pour éviter de défiler vers le haut
            onSelect: function(input,inst) {
                var offset = $(this).offset();
                var height = $(this).height();
                window.setTimeout(function () {
                    $(inst.dpDiv).css({ top: (offset.top + height) + 'px', left:offset.left + 'px' })
                }, 1);

                setTimeout(function () {
                    $("#date_transfert").trigger('change');
                }, 500);
            }

        });
    });

}


function getCalendarHospitalisation(){
    var datesToBeEnabled = [1, 2, 3, 4, 5, 6, 7, 0];

    $(function() {
        $.datepicker.setDefaults( $.datepicker.regional[ "fr" ] );

        $('#date_hospitalisation').datepicker({
            scrollMonth : false,
            scrollInput : false,
            closeText: "Fermer",
            prevText: "Précédent",
            nextText: "Suivant",
            currentText: "Aujourd'hui",
            monthNames: [ "Janvier", "Février", "Mars", "Avril", "Mai", "Juin",
                "Juillet", "Août", "Septembre", "Octobre", "Novembre", "Décembre" ],
            monthNamesShort: [ "Janv.", "Févr.", "Mars", "Avr.", "Mai", "Juin",
                "Juil.", "Août", "Sept.", "Oct.", "Nov.", "Méc." ],
            dayNames: [ "Dimanche", "Lundi", "Mardi", "Mercredi", "Jeudi", "Vendredi", "Samedi" ],
            dayNamesShort: [ "Dim.", "Lun.", "Mar.", "Mer.", "Jeu.", "Ven.", "Sam." ],
            dayNamesMin: [ "D","L","M","M","J","V","S" ],
            weekHeader: "Sem.",
            dateFormat: "DD - dd/mm/yy",
            firstDay: 1,
            isRTL: false,
            showMonthAfterYear: false,
            minDate: 1,
            maxDate: 90,
            showAnim : 'slide',
            changeMonth: false,
            changeYear: false,

            beforeShowDay: function(date){
                var day = date.getDay();
                return [(datesToBeEnabled.indexOf(day) != -1)];
            },

            //Pour éviter de défiler vers le haut
            onSelect: function(input,inst) {
                var offset = $(this).offset();
                var height = $(this).height();
                window.setTimeout(function () {
                    $(inst.dpDiv).css({ top: (offset.top + height) + 'px', left:offset.left + 'px' })
                }, 1);

                setTimeout(function () {
                    $("#date_hospitalisation").trigger('change');
                }, 500);
            }

        });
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


function ouvrirDossier(request)
{
    var patient = request;

    $('#image_load_wainting').toggle(true);
    $('#list-dossiers-patients-zone').toggle(false);

    $('.patient-Male-icon, .patient-Female-icon').toggle(false);
    if(patient.sexe == 1){
        $('.patient-Male-icon').toggle(true);
    }else{
        $('.patient-Female-icon').toggle(true);
    }

    // console.log(patient);

    //On efface toutes les vues au début
    $('.view_infos_perso').html('-');


    //Affichage data
    $('.view_prenom_nom').html(patient.prenom+' '+patient.nom);
    $('.view_numero_dossier').html('<span style="font-size: 16px;">'+patient.numero_dossier+'</span>');
    $('.view_telephone_personnel').html(patient.telephone_personnel);
    $('.view_telephone_secondaire').html(patient.telephone_secondaire);
    if(patient.email){ $('.view_email').html(patient.email); }
    var date = formatDateFrench(patient.date_naissance);
    $('.view_date_naissance').html(date);
    $('.view_adresse').html(patient.adresse);
    $('.view_age').html(patient.age);

    $('#motif_admission').val(patient.admission_motif);
    $('#consultation_id').val(patient.consultation_id);
    $('#patient_id').val(patient.patient_id);

    //Pour les historiques de consultation du patient
    appelOneOnly = patient.patient_id;


    setTimeout(function(){
        //Affichage de l'interface'
        $('#image_load_wainting').toggle(false);
        $('.view-infos-dossier-patient-zone').toggle(true);
    },500);

    //Placer le bouton pour imprimer les analyses biologiques
    $('.bouton-imprimer-analyse-biologique-route').html(
        '<a href="consultations/imprimeDemandeAnalysesBiologiquesPDF/'+ parseInt(patient.consultation_id) +'" target="blank">'+
            '<button class="btn btn-warning btn-icon icon-left btn-imprimer-analyse-biologique" style="display: none;" >'+
                '<i class="fas fa-print"></i> Imprimer'+
            '</button>'+
        '</a>'
    );

    //Placer le bouton pour imprimer les examens imageries
    $('.bouton-imprimer-examen-imagerie-route').html(
        '<a href="consultations/imprimeDemandeExamenImageriePDF/'+ parseInt(patient.consultation_id) +'" target="blank">'+
            '<button class="btn btn-warning btn-icon icon-left btn-imprimer-examen-imagerie" style="display: none;" >'+
                '<i class="fas fa-print"></i> Imprimer'+
            '</button>'+
        '</a>'
    );

    //Placer le bouton pour imprimer les endoscpies
    $('.bouton-imprimer-endoscopie-route').html(
        '<a href="consultations/imprimeDemandeEndoscopiePDF/'+ parseInt(patient.consultation_id) +'" target="blank">'+
            '<button class="btn btn-warning btn-icon icon-left btn-imprimer-endoscopie" style="display: none;" >'+
                '<i class="fas fa-print"></i> Imprimer'+
            '</button>'+
        '</a>'
    );

    //Placer le bouton pour imprimer les transferts
    $('.bouton-imprimer-transfert-route').html(
        '<a href="consultations/imprimeDemandeTransfertPDF/'+ parseInt(patient.consultation_id) +'" target="blank">'+
            '<button class="btn btn-warning btn-icon icon-left btn-imprimer-transfert" style="display: none;" >'+
                '<i class="fas fa-print"></i> Imprimer'+
            '</button>'+
        '</a>'
    );

    //Vider les champs du dossier
    $('.empty-input textarea, .empty-input input, .empty-input select').val("");



    var nat_act_id = patient.nationalite_actuelle_id;
    var profession_id = patient.profession_id;
    var ethnie_id = patient.ethnie_id;
    var sit_mat_id = patient.situation_matrimoniale_id;

    //console.log(nat_act_id);


    //Chargement des données de la consultation
    rechargerDonneesDossierPatient();

    //Chargement des données d'état-civil
    setTimeout(function(){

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
                    console.log(designation);
                }

                //rechargerDonneesDossierPatient();
            },
            error: function (data) {
                console.log('Error:', data.responseText);
                alert('Echec chargement liste infos paramétrables');

                //Affichage de l'interface'
                $('#image_load_wainting').toggle(false);
                $('.view-infos-dossier-patient-zone').toggle(true);
            }
        });

    }, 1000);


}

/**
 * RECUPERER LA LISTE DES ANALYSES PAR TYPE
 * RECUPERER LA LISTE DES ANALYSES PAR TYPE
 */
var arrayListeAnalyseParType = [];
function initListeExamenComplementaire()
{
    $.ajax({
        type:"GET",
        url: route('consultations.listAnalysesBiologiques', 0),
        data: {},
        success: function (data) {
            console.log(data);
            arrayListeAnalyseParType = data.listAnalysesBioloigiques.data;
        },
        error: function (data) {
            console.log('Error:', data);
            alert('Echec initListExamenComplementaire');
        }
    });
}

/**
 * RECUPERER LA LISTE DES EXAMENS D'IMAGERIE PAR TYPE
 * RECUPERER LA LISTE DES EXAMENS D'IMAGERIE PAR TYPE
 */
 var arrayListeExamenImagerieParType = [];
 function initListeExamenImagerieComplementaire()
 {
     $.ajax({
         type:"GET",
         url: route('consultations.listAnalysesRadiologiques', 0),
         data: {},
         success: function (data) {
             console.log(data);
             arrayListeExamenImagerieParType = data.listAnalysesRadiologiques.data;
         },
         error: function (data) {
             console.log('Error:', data);
             alert('Echec initListeExamenImagerieComplementaire');
         }
     });

 }


/**
 * RECUPERER LA LISTE DES EXAMENS D'ENDOSCOPIE PAR TYPE
 * RECUPERER LA LISTE DES EXAMENS D'ENDOSCOPIE PAR TYPE
 */
 var arrayListeExamenEndoscopieParType = [];
 function initListeExamenEndoscopieComplementaire()
 {
     $.ajax({
         type:"GET",
         url: route('consultations.listExamensEndoscopiques', 0),
         data: {},
         success: function (data) {
             console.log(data);
             arrayListeExamenEndoscopieParType = data.listExamensEndoscopiques.data;

         },
         error: function (data) {
             console.log('Error:', data);
             alert('Echec initListeExamenEndoscopieComplementaire');
         }
     });

 }

/**
 * RECUPERER LA LISTE DES PARAMETRES DES TRAIEMENTS MEDICAMENTEUX
 * RECUPERER LA LISTE DES PARAMETRES DES TRAIEMENTS MEDICAMENTEUX
 */
 var arrayListesParametresTraitementsMedicamenteux = [];
 function initListesParametresTraitementMedicamenteux()
 {
     $.ajax({
         type:"GET",
         url: route('consultations.listesParametresTraitementMedicamenteux', 0),
         data: {},
         success: function (data) {
             console.log(data);
             arrayListesParametresTraitementsMedicamenteux = data.listesParametresTraitementMedicamenteux.data;

             var listeMedicamentsDataBase = [];
             $.each(arrayListesParametresTraitementsMedicamenteux, function(key,value){
                listeMedicamentsDataBase.push({
                    id: value.id,
                    value: value.designation
                });
             });

             console.log(listeMedicamentsDataBase);
             arrayMedicament = listeMedicamentsDataBase;



         },
         error: function (data) {
             console.log('Error:', data.responseText);
             alert('Echec initListesParametresTraitementMedicamenteux');
         }
     });

 }


/**
 * RECUPERER LA LISTE DES DELAIS DE RENDEZ-VOUS
 * RECUPERER LA LISTE DES DELAIS DE RENDEZ-VOUS
 */
function getListeDelaisRendezVous()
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


/**
 * RECUPERER LA LISTE DES STRUCTURES SANITAIRES
 * RECUPERER LA LISTE DES STRUCTURES SANITAIRES
 */
function getListeStructuresSanitaires()
{
    $.ajax({
        type:"GET",
        url: route('consultations.getListeStructuresSanitaires', 0),
        success: function (data) {

            var tabListeStructuresSanitairesBD = data.listeStructuresSanitaires.data;

            console.log(tabListeStructuresSanitairesBD);

            $liste= "<option value=''>  </option>";
            $.each(tabListeStructuresSanitairesBD, function(key,value){
                $liste +="<option value='"+value.id+"' >"+value.nom+"</option>";
            });
            $('#structure_transfert').html($liste);

        },
        error: function (data) {
            console.log('Error:', data.responseText);
        }
    });

}



function getListeServicesStructureTransfert(id)
{
    if(id){
        $.ajax({
            type:"GET",
            url: route('consultations.getListeServicesStructureSanitaire', id),
            success: function (data) {

                var tabListeServiceStructureSanitaireBD = data.listeServiceStructureSanitaire.data;

                console.log(tabListeServiceStructureSanitaireBD);

                $liste= "<option value=''>  </option>";
                $.each(tabListeServiceStructureSanitaireBD, function(key,value){
                    $liste +="<option value='"+value.id+"' >"+value.designation+"</option>";
                });
                $('#service_transfert').attr('disabled', false).html($liste);

            },
            error: function (data) {
                console.log('Error:', data.responseText);
            }
        });
    }else{
        $('#service_transfert').html("").attr('disabled', true);
    }

}




function closeView(e)
{
    e.preventDefault();
    $('#image_load_wainting').toggle(false);
    $('.view-infos-dossier-patient-zone').fadeOut(function(){
        $('#list-dossiers-patients-zone').fadeIn(true);
        console.log(table);
        table.draw();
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
function rechargerDonneesDossierPatient()
{
    var consultation_id = $('#consultation_id').val();
    var patient_id = $('#patient_id').val();


    $.ajax({
        type: "GET",
        url: route('consultations.rechargerDonneesDossierPatient', consultation_id),
        dataType: 'json',
        data: {patient_id: patient_id},
        success: function (data) {
            var dataForm = data['data'];

            console.log(dataForm);

            //Motif de consultation -- Motif de consultation
            var motif_consultation = (dataForm['motifconsultation'].length>0)?dataForm['motifconsultation'][0]['motif']:'';
            $('#motif_consultation').val(motif_consultation);
            motifconsultationDataBase = motif_consultation;
            $('.btn-motif-consultaiton').toggle(false);

            //Antecedents personnels -- Antecedents personnels
            var antecedent_medicaux = (dataForm['antecedentsMedicaux'].length>0)?dataForm['antecedentsMedicaux'][0]['note']:'';
            $('#antecedent_medicaux').val(antecedent_medicaux);
            antecedentmedicauxDataBase = antecedent_medicaux;

            var antecedent_chirurgicaux = (dataForm['antecedentsChirurgicaux'].length>0)?dataForm['antecedentsChirurgicaux'][0]['note']:'';
            $('#antecedent_chirurgicaux').val(antecedent_chirurgicaux);
            antecedentchirurgicauxDataBase = antecedent_chirurgicaux;

            var antecedent_gyneco_obstetrique = (dataForm['antecedentsGynecoObstetrique'].length>0)?dataForm['antecedentsGynecoObstetrique'][0]['note']:'';
            $('#antecedent_gyneco_obstetrique').val(antecedent_gyneco_obstetrique);
            antecedentgynecoobstetriqueDataBase = antecedent_gyneco_obstetrique;

            $('.btn-antecedents-personnels').toggle(false);

            //Antécédents familiaux -- Antécédents familiaux
            var antecedent_familiaux = (dataForm['antecedentsFamiliaux'].length>0)?dataForm['antecedentsFamiliaux'][0]['note']:'';
            $('#antecedent_familiaux').val(antecedent_familiaux);
            antecedentfamiliauxDataBase = antecedent_familiaux;
            $('.btn-antecedents-familiaux').toggle(false);

            //Histoire de la maladie -- Histoire de la maladie
            var histoire_maladie = (dataForm['histoireMaladie'].length>0)?dataForm['histoireMaladie'][0]['renseignement']:'';
            $('#histoire_maladie').val(histoire_maladie);
            histoireMaladieDataBase = histoire_maladie;
            $('.btn-histoire-maladie').toggle(false);

            //Résumé médical -- Résumé médical
            var resume_medical = (dataForm['resumeMedical'].length>0)?dataForm['resumeMedical'][0]['resume']:'';
            $('#resume_medical').val(resume_medical);
            resumeMedicalDataBase = resume_medical;
            $('.btn-resume-medical').toggle(false);



            //Message de confirmation
            settingIziToast();
            iziToast.success({
                title: 'Chargement réussi !',
                message: "Données réchargées avec succès !",
                position: 'topCenter',
                icon: 'fas fa-check',
            });

            setTimeout(function(){
                $(".btn-fermer-dossier-patient").toggle(true);
            },2500)

        },
        error: function (data) {
            console.log(data.responseText);

            //Message d'erreur d'enregistrement
            settingIziToast();
            iziToast.error({
                title: "Echec lors du chargement des données code-12 !",
                message: "Verillez contacter l'administrateur !",
                position: 'topCenter',
                icon: 'fas fa-exclamation-triangle',
            });

        }
    });
}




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

/**
 * click sur l'icon d'ouverture du dépliant pour l'antecedent terrain
 * click sur l'icon d'ouverture du dépliant pour l'antecedent terrain
 */
var appelOneOnly = 0;
function btnIconAntecedentTerrain(){
    var consultation_id = $('#consultation_id').val();
    var patient_id = $('#patient_id').val();

    //Si le dépliant n'est pas encore ouvert
    //Si le dépliant n'est pas encore ouvert
    if(!$('#antecedent-terrain-collapse').hasClass('show')){

        //Afficher la liste des historiques des consultations
        //N'entre ici qu'une seule fois
        if(appelOneOnly == patient_id){
            appelOneOnly = 0;
            listeHistoriqueConsultationsDuPatient();
        }

        //Défiler automatiquement pour positionner la div selectionner
        setTimeout(function () {
            window.scrollTo({
                top: $(".antecedent-terrain-head").offset().top - 80,
                left: 0,
                behavior: 'smooth'
            });

        }, 500);

    }

}

/**
 * click sur l'icon d'ouverture du dépliant pour l'histoire de la maladie
 * click sur l'icon d'ouverture du dépliant pour l'histoire de la maladie
 */
 function btnIconHistoireMaladie(){
    var consultation_id = $('#consultation_id').val();
    var patient_id = $('#patient_id').val();

    //Si le dépliant n'est pas encore ouvert
    //Si le dépliant n'est pas encore ouvert
    if(!$('#histoire-maladie-collapse').hasClass('show')){

        //Défiler automatiquement pour positionner la div selectionner
        setTimeout(function () {
            window.scrollTo({
                top: $(".histoire-maladie-head").offset().top - 80,
                left: 0,
                behavior: 'smooth'
            });

        }, 500);

    }

}

/**
 * click sur l'icon d'ouverture du dépliant pour le resume
 * click sur l'icon d'ouverture du dépliant pour le resume
 */
 function btnIconResume(){
    var consultation_id = $('#consultation_id').val();
    var patient_id = $('#patient_id').val();

    //Si le dépliant n'est pas encore ouvert
    //Si le dépliant n'est pas encore ouvert
    if(!$('#resume-collapse').hasClass('show')){

        //Défiler automatiquement pour positionner la div selectionner
        setTimeout(function () {
            window.scrollTo({
                top: $(".resume-head").offset().top - 80,
                left: 0,
                behavior: 'smooth'
            });

        }, 500);

    }

}


/**
 * click sur l'icon d'ouverture du dépliant pour l'examen physique
 * click sur l'icon d'ouverture du dépliant pour l'examen physique
 */
 function btnIconExamenPhysique(){
    var consultation_id = $('#consultation_id').val();
    var patient_id = $('#patient_id').val();

    //Si le dépliant n'est pas encore ouvert
    //Si le dépliant n'est pas encore ouvert
    if(!$('#examen-physique-collapse').hasClass('show')){


        //Message de confirmation
        // settingIziToast();
        // iziToast.success({
        //     title: 'Chargement réussi !',
        //     message: "Données réchargées (examen-physique-head) avec succès !",
        //     position: 'topCenter',
        //     icon: 'fas fa-check',
        // });



        //Défiler automatiquement pour positionner la div selectionner
        setTimeout(function () {
            window.scrollTo({
                top: $(".examen-physique-head").offset().top - 80,
                left: 0,
                behavior: 'smooth'
            });

        }, 500);

    }

}

/**
 * click sur l'icon d'ouverture du dépliant des Examens-Complementaires
 * click sur l'icon d'ouverture du dépliant des Examens-Complementaires
 */
function btnIconExamensComplementaires(){

    var consultation_id = $('#consultation_id').val();
    var patient_id = $('#patient_id').val();

    //Si le dépliant n'est pas encore ouvert
    //Si le dépliant n'est pas encore ouvert
    if(!$('#examens-complementaires-collapse').hasClass('show')){

        /**
         * Analyses biologiques
         */
        $.ajax({
            type: "GET",
            url: route('consultations.rechargerDonneesAnalyseBiologiquesConsultations', consultation_id),
            dataType: 'json',
            data: {patient_id: patient_id},
            success: function (data) {
                var dataForm = data['data'];

                console.log(dataForm);

                //Examens complémentaires -- Examens complémentaires
                //Analyses biologiques
                var listeAnalysesBiologiquesConsultations = (dataForm['analysesBiologiquesConsultations'].length>0)?dataForm['analysesBiologiquesConsultations']:[];
                var listeAnalysesBiologiquesDataBase = new Array();
                var indice = 0;
                $.each(listeAnalysesBiologiquesConsultations, function(key,value){
                    listeAnalysesBiologiquesDataBase[indice++] = String(value.analyse_biologique_id);
                });
                console.log(listeAnalysesBiologiquesDataBase);
                $('.AnalyseBiologiqueLigneSuppRefresh').remove();
                partDefautAnalysesBiologiques(arrayTypeAnalysesBiologiques, listeAnalysesBiologiquesDataBase, 5);
                analysesBiologiquesConsultationsDataBase = listeAnalysesBiologiquesDataBase;
                if(!isEmptyArrayFormatCote(analysesBiologiquesConsultationsDataBase)){
                    $('.btn-imprimer-analyse-biologique').toggle(true);
                }else{
                    $('.btn-imprimer-analyse-biologique').toggle(false);
                }

            },
            error: function (data) {
                console.log(data.responseText);

                //Message d'erreur d'enregistrement
                settingIziToast();
                iziToast.error({
                    title: "Echec lors du chargement des données d'analyses biologiques code-12 !",
                    message: "Verillez contacter l'administrateur !",
                    position: 'topCenter',
                    icon: 'fas fa-exclamation-triangle',
                });

            }
        });

        /**
         * Analyses radiologiques
         */
         $.ajax({
            type: "GET",
            url: route('consultations.rechargerDonneesExamensImageriesConsultations', consultation_id),
            dataType: 'json',
            data: {patient_id: patient_id},
            success: function (data) {
                var dataForm = data['data'];

                console.log(dataForm);

                //Examens complémentaires -- Examens complémentaires
                //Analyses radiologiques
                var listeAnalysesRadiologiesConsultations = (dataForm['analysesRadiologiesConsultations'].length>0)?dataForm['analysesRadiologiesConsultations']:[];
                var listeAnalysesRadiologiesDataBase = new Array();
                var indice = 0;
                $.each(listeAnalysesRadiologiesConsultations, function(key,value){
                    listeAnalysesRadiologiesDataBase[indice++] = String(value.analyse_radiologique_id);
                });
                console.log(listeAnalysesRadiologiesDataBase);

                $('.ExamensImagerieLigneSuppRefresh').remove();
                partDefautExamenImagerie(arrayTypeImagerie, listeAnalysesRadiologiesDataBase, 1);
                examenImagerieConsultationsDataBase = listeAnalysesRadiologiesDataBase;
                if(!isEmptyArrayFormatCoteImg(examenImagerieConsultationsDataBase)){
                    $('.btn-imprimer-examen-imagerie').toggle(true);
                }else{
                    $('.btn-imprimer-examen-imagerie').toggle(false);
                }

            },
            error: function (data) {
                console.log(data.responseText);

                //Message d'erreur d'enregistrement
                settingIziToast();
                iziToast.error({
                    title: "Echec lors du chargement des données d'examens imageries code-12 !",
                    message: "Verillez contacter l'administrateur !",
                    position: 'topCenter',
                    icon: 'fas fa-exclamation-triangle',
                });

            }
        });


        /**
         * Endoscopies
         */
         $.ajax({
            type: "GET",
            url: route('consultations.rechargerDonneesEndoscopiesConsultations', consultation_id),
            dataType: 'json',
            data: {patient_id: patient_id},
            success: function (data) {
                var dataForm = data['data'];

                console.log(dataForm);

                //Examens complémentaires -- Examens complémentaires
                //Analyses endoscopies
                var listeEndoscopiesConsultations = (dataForm['endoscopiesConsultations'].length>0)?dataForm['endoscopiesConsultations']:[];
                var listeEndoscopiesDataBase = new Array();
                var listeEndoscopiesBD = new Array();
                var indice = 0;
                $.each(listeEndoscopiesConsultations, function(key,value){
                    listeEndoscopiesBD[indice] = new Array();
                    listeEndoscopiesBD[indice] = [value.endoscopie_id, value.motif, value.endoscopie_delai_id];
                    listeEndoscopiesDataBase[indice++] = String(value.endoscopie_id);
                });

                //Liste des délais d'endoscopie
                var listeDelaisEndoscopieDataBase = (dataForm['listeDelaisEndoscopie'].length>0)?dataForm['listeDelaisEndoscopie']:[];

                $('.EndoscopiesLigneSuppRefresh').remove();
                partDefautEndoscopie(arrayTypeEndoscopie, listeEndoscopiesBD, listeDelaisEndoscopieDataBase, 4);

                if(!isEmptyArrayFormatCoteEndoscopie(listeEndoscopiesDataBase)){
                    $('.btn-imprimer-endoscopie').toggle(true);
                }else{
                    $('.btn-imprimer-endoscopie').toggle(false);
                }

            },
            error: function (data) {
                console.log(data.responseText);

                //Message d'erreur d'enregistrement
                settingIziToast();
                iziToast.error({
                    title: "Echec lors du chargement des données d'endoscopie code-12 !",
                    message: "Verillez contacter l'administrateur !",
                    position: 'topCenter',
                    icon: 'fas fa-exclamation-triangle',
                });

            }
        });




        //Défiler automatiquement pour positionner la div selectionner
        setTimeout(function () {
            window.scrollTo({
                top: $(".examens-complementaires-head").offset().top - 80,
                left: 0,
                behavior: 'smooth'
            });

        }, 500);
    }
}

/**
 * click sur l'icon d'ouverture du dépliant pour les traitements médicamenteux
 * click sur l'icon d'ouverture du dépliant pour les traitements médicamenteux
 */
function btnIconTraitementMedicamenteux(){

    var consultation_id = $('#consultation_id').val();

    //Si le dépliant n'est pas encore ouvert
    //Si le dépliant n'est pas encore ouvert
    if(!$('#traitement-medicamenteux-collapse').hasClass('show')){

        //Placer le bouton pour imprimer l'ordonnance
        //Placer le bouton pour imprimer l'ordonnance
        var consultation_id = $('#consultation_id').val();
        $('.bouton-imprimer-prescription-medicamenteux-route').html(
            '<a href="consultations/imprimeTraitementMedicamenteuxPDF/'+ parseInt(consultation_id) + '" target="blank">'+
                '<button class="btn btn-warning btn-icon icon-left btn-imprimer-prescription-medicamenteux" style="display: none;">'+
                '<i class="fas fa-print"></i> Imprimer'+
                '</button>'+
            '</a>'
        );

        $.ajax({
            type:"GET",
            url: route('consultations.getMedicamentsOrdonnancePrescrit', consultation_id),
            dataType: 'json',
            success: function (data) {
                console.log(data);

                if(data.response != 0){
                    var listeMedPres = data.param.data;
                    listeMedPresBaseDonnees = listeMedPres;

                    $('.ligneMedicamentPrescriptionAffXYZ').remove();
                    var nbMedPres = listeMedPres.length;
                    partDefautMedicament(arrayMedicament, arrayForme, arrayTypeQuantiteMedicament, nbMedPres);

                    //Affichage des médicaments
                    //Affichage des médicaments
                    $.each(listeMedPres, function(key,value){

                        //Pour récupérer le médicament à partir de l'id
                        var item = arrayMedicament.find(item => item.id === value.medicament_id);

                        var quantite = (value.quantite).split('*$*')[0];
                        var quantiteLibelle = (value.quantite).split('*$*')[1];

                        $('#medicament_0'+(key+1)).val(item.value);
                        $('#noteMedicament_'+(key+1)+' input').val(value.forme);
                        $('#noteMedicament2_'+(key+1)+' .nb_medicament').val(quantite);
                        $('#noteMedicament2_'+(key+1)+' .quantite').val(quantiteLibelle);
                        $('#noteMedicament3_'+(key+1)+' .posologie').val(value.posologie);
                    });


                    $('.btn-prescription-medicamenteux').toggle(false);
                    $('.btn-imprimer-prescription-medicamenteux').toggle(true);
                    $('.btn-recharger-prescription-medicamenteux').toggle(false);

                    if(listeMedPres.length < 6){
                        $("#ajouter_medicament").toggle(true);
                    }

                }else{
                    $('.ligneMedicamentPrescriptionAffXYZ').remove();
                    partDefautMedicament(arrayMedicament, arrayForme, arrayTypeQuantiteMedicament, 1);

                    $('.btn-prescription-medicamenteux').toggle(false);
                    $('.btn-imprimer-prescription-medicamenteux').toggle(false);
                    $('.btn-recharger-prescription-medicamenteux').toggle(false);
                }

                //Message de confirmation
                // settingIziToast();
                // iziToast.success({
                //     title: 'Chargement réussi !',
                //     message: "Médicaments rechargés avec succès !",
                //     position: 'topCenter',
                //     icon: 'fas fa-check',
                // });

            },error: function (data) {
                console.log(data.responseText);

                //Message d'erreur d'enregistrement
                settingIziToast();
                iziToast.error({
                    title: "Echec lors du chargement des médicaments prescrits code-12 !",
                    message: "Verillez contacter l'administrateur !",
                    position: 'topCenter',
                    icon: 'fas fa-exclamation-triangle',
                });

            }

        });



        //Défiler automatiquement pour positionner la div selectionner
        setTimeout(function () {
            window.scrollTo({
                top: $(".traitement-medicamenteux-head").offset().top - 80,
                left: 0,
                behavior: 'smooth'
            });

        }, 500);
    }

}

/**
 * click sur l'icon d'ouverture du dépliant pour le suivi transfert hospitalisation
 * click sur l'icon d'ouverture du dépliant pour le suivi transfert hospitalisation
 */
 function btnIconSuiviTransfertHospitalisation(){

    var consultation_id = $('#consultation_id').val();
    var patient_id = $('#patient_id').val();

    //Si le dépliant n'est pas encore ouvert
    //Si le dépliant n'est pas encore ouvert
    if(!$('#suivi-transfert-hospitalisation-collapse').hasClass('show')){

        $.ajax({
            type: "GET",
            url: route('consultations.rechargerDonneesSuiviTransfertHospitalisation', consultation_id),
            dataType: 'json',
            data: {patient_id: patient_id},
            success: function (data) {
                var dataForm = data['data'];

                console.log(dataForm);

                //suivi ultérieur -- suivi ultérieur
                var motif_rendez_vous = (dataForm['suiviUlterieur'].length>0)?dataForm['suiviUlterieur'][0]['motif']:'';
                $('#motif_rendez_vous').val(motif_rendez_vous);
                motifRendezVousDataBase = motif_rendez_vous;

                var delais_rdv = (dataForm['suiviUlterieur'].length>0)?dataForm['suiviUlterieur'][0]['rendezvous_delai_id']:'';
                $('#delais_rdv').val(delais_rdv);
                delaiRdvConsultationDataBase = delais_rdv;

                // var date_rdv_consultation = (dataForm['suiviUlterieur'].length>0)?dataForm['suiviUlterieur'][0]['day_date_french']:'';
                // $('#date_rdv_consultation').val(date_rdv_consultation);
                // delaiRdvConsultationDataBase = date_rdv_consultation;

                // var heure_rdv_consultation = (dataForm['suiviUlterieur'].length>0)?dataForm['suiviUlterieur'][0]['heure']:'';
                // $('#heure_rdv_consultation').val(heure_rdv_consultation).attr('disabled', false);
                // heureRdvConsultationDataBase = heure_rdv_consultation;

                $('.btn-suivi-ulterieur').toggle(false);

                //Transfert -- Transfert
                var motif_transfert = (dataForm['transfert'].length>0)?dataForm['transfert'][0]['motif']:'';
                $('#motif_transfert').val(motif_transfert);
                motifTransfertConsultationDataBase = motif_transfert;

                var structure_transfert = (dataForm['transfert'].length>0)?dataForm['transfert'][0]['structure_sanitaire_id']:'';
                $('#structure_transfert').val(structure_transfert);
                structureTransfertConsultationDataBase = structure_transfert;
                if(structure_transfert){
                    $('#structure_transfert').trigger('change');
                }

                var service_transfert = (dataForm['transfert'].length>0)?dataForm['transfert'][0]['service_id']:'';
                $('#service_transfert').val(service_transfert);
                serviceTransfertConsultationDataBase = service_transfert;

                if(motif_transfert && structure_transfert && service_transfert){
                    $('#service_transfert').attr('disabled', false);
                    setTimeout(function(){
                        $('#service_transfert').val(service_transfert);
                        $('.btn-imprimer-transfert').toggle(true);
                        $('.btn-transfert-recharger').toggle(false);
                    },2000);
                }else{
                    $('#service_transfert').val(service_transfert).attr('disabled', true);
                    $('.btn-imprimer-transfert').toggle(false);
                }


                // var date_transfert = (dataForm['transfert'].length>0)?dataForm['transfert'][0]['day_date_french']:'';
                // $('#date_transfert').val(date_transfert);
                // dateTransfertConsultationDataBase = date_transfert;

                // var heure_transfert = (dataForm['transfert'].length>0)?dataForm['transfert'][0]['heure']:'';
                // $('#heure_transfert').val(heure_transfert).attr('disabled', false);
                // heureTransfertConsultationDataBase = heure_transfert;

                $('.btn-transfert').toggle(false);

                //Hospitalisation -- Hospitalisation
                var motif_hospitalisation = (dataForm['hospitalisation'].length>0)?dataForm['hospitalisation'][0]['motif']:'';
                $('#motif_hospitalisation').val(motif_hospitalisation);
                motifHospitalisationConsultationDataBase = motif_hospitalisation;

                var date_hospitalisation = (dataForm['hospitalisation'].length>0)?dataForm['hospitalisation'][0]['day_date_french']:'';
                $('#date_hospitalisation').val(date_hospitalisation);
                dateHospitalisationConsultationDataBase = date_hospitalisation;

                var histoire_maladie_hospitalisation = (dataForm['hospitalisation'].length>0)?dataForm['hospitalisation'][0]['histoire_maladie']:'';
                $('#histoire_maladie_hospitalisation').val(histoire_maladie_hospitalisation).attr('disabled', false);
                histoireMaladieHospitalisationConsultationDataBase = histoire_maladie_hospitalisation;

                console.log(dataForm);
                var examen_malade_hospitalisation = (dataForm['hospitalisation'].length>0)?dataForm['hospitalisation'][0]['examen_malade']:'';
                $('#examen_malade_hospitalisation').val(examen_malade_hospitalisation).attr('disabled', false);
                examenMaladeHospitalisationConsultationDataBase = examen_malade_hospitalisation;

                $('.btn-hospitalisation').toggle(false);


            },error: function (data) {
                console.log(data.responseText);

                //Message d'erreur d'enregistrement
                settingIziToast();
                iziToast.error({
                    title: "Echec lors du chargement des données d'analyses biologiques code-12 !",
                    message: "Verillez contacter l'administrateur !",
                    position: 'topCenter',
                    icon: 'fas fa-exclamation-triangle',
                });

            }
        });


        //Défiler automatiquement pour positionner la div selectionner
        setTimeout(function () {
            window.scrollTo({
                top: $(".suivi-transfert-hospitalisation-head").offset().top - 80,
                left: 0,
                behavior: 'smooth'
            });

        }, 500);
    }

}
































//ENREGISTREMENT DES DONNEES PAR AJAX
//ENREGISTREMENT DES DONNEES PAR AJAX
//ENREGISTREMENT DES DONNEES PAR AJAX

/*
 * Gestion des motifs de consultation
 */
var motifconsultationDataBase = "";
var motifconsultationChanging = "";
$(function(){
    $('.btn-motif-consultaiton').toggle(false);
    $('#motif_consultation').on('keyup', function(){
        motifconsultationChanging = jQuery(this).val();

        if($.trim(motifconsultationChanging) !== $.trim(motifconsultationDataBase)){
            $('.btn-motif-consultaiton').toggle(true);
        }else{
            $('.btn-motif-consultaiton').toggle(false);
        }
    });
});

function validerMotifsConsultation() {

    var consultation_id = $('#consultation_id').val();
    var motif = $.trim($('#motif_consultation').val());
    var formData = {
        motif: motif,
        consultation_id: consultation_id,
    };

    $.ajax({
        type: "GET",
        url: route('consultations.saveMotifsConsultation', consultation_id),
        data: formData,
        dataType: 'json',
        success: function (data) {
            console.log(data['param']);
            $('.btn-motif-consultaiton').toggle(false);
            motifconsultationDataBase = motif;

            //Message de confirmation
            settingIziToast();
            iziToast.success({
                title: 'Enregistrement réussi !',
                message: "Motif enregistré avec succès !",
                position: 'topCenter',
                icon: 'fas fa-check',
            });
        },
        error: function (data) {
            console.log(data);

            //Message d'erreur d'enregistrement
            settingIziToast();
            iziToast.error({
                title: "Echec de l'enregistrement !",
                message: "Le motif n'a pas pu être enregistré !",
                position: 'topCenter',
                icon: 'fas fa-exclamation-triangle',
            });
        }
    });

}


/**
 * Antécédents & Terrain particulier
 */
//Antécédents personnels
var antecedentmedicauxDataBase = "";
var antecedentmedicauxChanging = "";
var antecedentchirurgicauxDataBase = "";
var antecedentchirurgicauxChanging = "";
var antecedentgynecoobstetriqueDataBase = "";
var antecedentgynecoobstetriqueChanging = "";

$(function(){
    $('.btn-antecedents-personnels').toggle(false);
    $('#antecedent_medicaux, #antecedent_chirurgicaux, #antecedent_gyneco_obstetrique').on('keyup', function(){

        antecedentmedicauxChanging = $('#antecedent_medicaux').val();
        antecedentchirurgicauxChanging = $('#antecedent_chirurgicaux').val();
        antecedentgynecoobstetriqueChanging = $('#antecedent_gyneco_obstetrique').val();

        if(
            $.trim(antecedentmedicauxChanging) !== $.trim(antecedentmedicauxDataBase) ||
            $.trim(antecedentchirurgicauxChanging) !== $.trim(antecedentchirurgicauxDataBase) ||
            $.trim(antecedentgynecoobstetriqueChanging) !== $.trim(antecedentgynecoobstetriqueDataBase)
        ){
            $('.btn-antecedents-personnels').toggle(true);
        }else{
            $('.btn-antecedents-personnels').toggle(false);
        }

    });
});


function validerAntecedentsPersonnels() {

    var patient_id = $('#patient_id').val();
    var antecedent_medicaux = $('#antecedent_medicaux').val();
    var antecedent_chirurgicaux = $('#antecedent_chirurgicaux').val();
    var antecedent_gyneco_obstetrique = $('#antecedent_gyneco_obstetrique').val();

    var formData = {
        antecedent_medicaux: antecedent_medicaux,
        antecedent_chirurgicaux: antecedent_chirurgicaux,
        antecedent_gyneco_obstetrique: antecedent_gyneco_obstetrique,
        patient_id: patient_id,
    };

    console.log(formData); //return false;

    $.ajax({
        type: "GET",
        url: route('consultations.saveAntecedentsPersonnels', patient_id),
        data: formData,
        dataType: 'json',
        success: function (data) {
            console.log(data['param']);

            $('.btn-antecedents-personnels').toggle(false);
            antecedentmedicauxDataBase = antecedent_medicaux;
            antecedentchirurgicauxDataBase = antecedent_chirurgicaux;
            antecedentgynecoobstetriqueDataBase = antecedent_gyneco_obstetrique;

            //Message de confirmation
            settingIziToast();
            iziToast.success({
                title: 'Enregistrement réussi !',
                message: "Antécédents enregistrés avec succès !",
                position: 'topCenter',
                icon: 'fas fa-check',
            });
        },
        error: function (data) {
            console.log(data['param']);

            //Message d'erreur d'enregistrement
            settingIziToast();
            iziToast.error({
                title: "Echec de l'enregistrement !",
                message: "Antécédents pas enregistrés !",
                position: 'topCenter',
                icon: 'fas fa-exclamation-triangle',
            });
        }
    });
}



//Antécédents familiaux
var antecedentfamiliauxDataBase = "";
var antecedentfamiliauxChanging = "";

$(function(){
    $('.btn-antecedents-familiaux').toggle(false);
    $('#antecedent_familiaux').on('keyup', function(){

        antecedentfamiliauxChanging = $('#antecedent_familiaux').val();

        if($.trim(antecedentfamiliauxChanging) !== $.trim(antecedentfamiliauxDataBase)){
            $('.btn-antecedents-familiaux').toggle(true);
        }else{
            $('.btn-antecedents-familiaux').toggle(false);
        }
    });

});

function validerAntecedentsFamiliaux(){
    var patient_id = $('#patient_id').val();
    var antecedent_familiaux = $('#antecedent_familiaux').val();

    var formData = {
        patient_id: patient_id,
        antecedent_familiaux: antecedent_familiaux,
    };

    console.log(formData); //return false;

    $.ajax({
        type: "GET",
        url: route('consultations.saveAntecedentsFamiliaux', patient_id),
        data: formData,
        dataType: 'json',
        success: function (data) {
            console.log(data['param']);

            $('.btn-antecedents-familiaux').toggle(false);
            antecedentfamiliauxDataBase = antecedent_familiaux;


            //Message de confirmation
            settingIziToast();
            iziToast.success({
                title: 'Enregistrement réussi !',
                message: "Antécédents enregistrés avec succès !",
                position: 'topCenter',
                icon: 'fas fa-check',
            });
        },
        error: function (data) {
            console.log(data['param']);

            //Message d'erreur d'enregistrement
            settingIziToast();
            iziToast.error({
                title: "Echec de l'enregistrement !",
                message: "Antécédents pas enregistrés !",
                position: 'topCenter',
                icon: 'fas fa-exclamation-triangle',
            });
        }
    });
}


//Historique consultations
function listeHistoriqueConsultationsDuPatient() {

    var patient_id = $('#patient_id').val();

    var table_historique_consultation = $('.data-table-historique-consultation').DataTable({
        language: {
            processing:     "Traitement en cours...",
            search:         "Rechercher&nbsp;:",
            lengthMenu:    "Afficher _MENU_ consultations",
            info:           "Affichage de la consultation _START_ &agrave; _END_ sur _TOTAL_ consultations",
            infoEmpty:      "Affichage de la consultation 0 &agrave; 0 sur 0 consultations",
            infoFiltered:   "(filtr&eacute; de _MAX_ consultations au total)",
            infoPostFix:    "",
            loadingRecords: "Chargement en cours...",
            zeroRecords:    "Aucune consultation &agrave; afficher",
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

        processing: false, //cacher ou afficher l'image indiquant le chargement de la liste
        serverSide: false, //rafraichir à nouveau
        destroy: true, //Détruit l'objet pour qu'on puisse le recréer à nouveau
        ajax: route('consultations.listeHistoriqueConsultationDuPatient', patient_id),
        columns: [
            {data: 'date', name: 'date'},
            {data: 'heure', name: 'heure'},
            {data: 'admission_motif', name: 'admission_motif'},

            {data: 'admission_user_id', name: 'admission_user_id'},
            {data: 'consultation_user_id', name: 'consultation_user_id'},

            {data: 'action', name: 'action', orderable: false, searchable: false}, //Ne pas rechercher et pas trier
        ],
        columnDefs: [
            { orderable: false, targets: [1, 2, 3, 4] } //Désactiver le tri par les colonnes sélectionnées dans targets
        ],
        lengthMenu: [[5, 7], [5, 7]],
        order: [[ 0, "desc" ]],
    });

}

function ouvrirConsultationFormatPDF(patient) {

    //Placer le bouton pour imprimer
    $('#bouton-imprimer-historique-consultation-patient').html(
        '<a href="consultations/imprimeHistoriqueConsultationPatientPDF/'+ parseInt(patient.consultation_id) +'" target="blank">'+
            '<button class="btn btn-warning btn-icon icon-left btn-imprimer-historique-consultation-patient" style="display: none;" >'+
                'Imprimer'+
            '</button>'+
        '</a>'
    );
    setTimeout(function(){ $(".btn-imprimer-historique-consultation-patient").trigger('click'); },);

    console.log(patient);
}









/*
 * Gestion de l'histoire de la maladie
 */
var histoireMaladieDataBase = "";
var histoireMaladieChanging = "";
$(function(){
    $('.btn-histoire-maladie').toggle(false);
    $('#histoire_maladie').on('keyup', function(){
        histoireMaladieChanging = jQuery(this).val();

        if($.trim(histoireMaladieChanging) !== $.trim(histoireMaladieDataBase)){
            $('.btn-histoire-maladie').toggle(true);
        }else{
            $('.btn-histoire-maladie').toggle(false);
        }
    });
});

function validerHistoireMaladie() {

    var consultation_id = $('#consultation_id').val();
    var histoire_maladie = $.trim($('#histoire_maladie').val());
    var formData = {
        histoire_maladie: histoire_maladie,
        consultation_id: consultation_id,
    };

    console.log(formData);

    $.ajax({
        type: "GET",
        url: route('consultations.saveHistoireMaladie', consultation_id),
        data: formData,
        dataType: 'json',
        success: function (data) {
            console.log(data['param']);
            $('.btn-histoire-maladie').toggle(false);
            histoireMaladieDataBase = histoire_maladie;

            //Message de confirmation
            settingIziToast();
            iziToast.success({
                title: 'Enregistrement réussi !',
                message: "Histoire de la maladie enregistrée avec succès !",
                position: 'topCenter',
                icon: 'fas fa-check',
            });
        },
        error: function (data) {
            console.log(data);

            //Message d'erreur d'enregistrement
            settingIziToast();
            iziToast.error({
                title: "Echec de l'enregistrement !",
                message: "Histoire de la maladie n'a pas pu être enregistré !",
                position: 'topCenter',
                icon: 'fas fa-exclamation-triangle',
            });
        }
    });

}



/*
 * Gestion du résumé
 */
var resumeMedicalDataBase = "";
var resumeMedicalChanging = "";
$(function(){
    $('.btn-resume-medical').toggle(false);
    $('#resume_medical').on('keyup', function(){
        resumeMedicalChanging = jQuery(this).val();

        if($.trim(resumeMedicalChanging) !== $.trim(resumeMedicalDataBase)){
            $('.btn-resume-medical').toggle(true);
        }else{
            $('.btn-resume-medical').toggle(false);
        }
    });
});

function validerResumeMedical() {

    var consultation_id = $('#consultation_id').val();
    var resume_medical = $.trim($('#resume_medical').val());
    var formData = {
        resume_medical: resume_medical,
        consultation_id: consultation_id,
    };

    console.log(formData);

    $.ajax({
        type: "GET",
        url: route('consultations.saveResumeMedical', consultation_id),
        data: formData,
        dataType: 'json',
        success: function (data) {
            console.log(data['param']);
            $('.btn-resume-medical').toggle(false);
            resumeMedicalDataBase = resume_medical;

            //Message de confirmation
            settingIziToast();
            iziToast.success({
                title: 'Enregistrement réussi !',
                message: "Résumé médical enregistré avec succès !",
                position: 'topCenter',
                icon: 'fas fa-check',
            });
        },
        error: function (data) {
            console.log(data);

            //Message d'erreur d'enregistrement
            settingIziToast();
            iziToast.error({
                title: "Echec de l'enregistrement !",
                message: "Résumé médical n'a pas pu être enregistré !",
                position: 'topCenter',
                icon: 'fas fa-exclamation-triangle',
            });
        }
    });

}


/*
 * Gestion du examen physique
 */
var examenPhysiqueDataBase = "";
var examenPhysiqueChanging = "";
$(function(){
    $('.btn-examen-physique').toggle(false);
    $('#examen_physique').on('keyup', function(){
        examenPhysiqueChanging = jQuery(this).val();

        if($.trim(examenPhysiqueChanging) !== $.trim(examenPhysiqueDataBase)){
            $('.btn-examen-physique').toggle(true);
        }else{
            $('.btn-examen-physique').toggle(false);
        }
    });
});

function validerExamenPhysique() {

    var consultation_id = $('#consultation_id').val();
    var examen_physique = $.trim($('#examen_physique').val());
    var formData = {
        examen_physique: examen_physique,
        consultation_id: consultation_id,
    };

    console.log(formData);

    $.ajax({
        type: "GET",
        url: route('consultations.saveExamenPhysique', consultation_id),
        data: formData,
        dataType: 'json',
        success: function (data) {
            console.log(data['param']);
            $('.btn-examen-physique').toggle(false);
            examenPhysiqueDataBase = examen_physique;

            //Message de confirmation
            settingIziToast();
            iziToast.success({
                title: 'Enregistrement réussi !',
                message: "Examen physique enregistré avec succès !",
                position: 'topCenter',
                icon: 'fas fa-check',
            });
        },
        error: function (data) {
            console.log(data);

            //Message d'erreur d'enregistrement
            settingIziToast();
            iziToast.error({
                title: "Echec de l'enregistrement !",
                message: "Examen physique n'a pas pu être enregistré !",
                position: 'topCenter',
                icon: 'fas fa-exclamation-triangle',
            });
        }
    });

}


/*
 * Suivi ultérieur / Transfert / Hospitalisation
 */

//Suivi ultérieur //Suivi ultérieur //Suivi ultérieur
//Suivi ultérieur //Suivi ultérieur //Suivi ultérieur
var motifRendezVousDataBase = "";
var motifRendezVousChanging = "";
var delaiRdvConsultationDataBase = "";
var delaiRdvConsultationChanging = "";

$(function(){
    $('.btn-suivi-ulterieur').toggle(false);
    $('#motif_rendez_vous, #delais_rdv').on('keyup', function(){
        motifRendezVousChanging = jQuery('#motif_rendez_vous').val();
        delaiRdvConsultationChanging = jQuery('#delais_rdv').val();

        if(
            $.trim(motifRendezVousChanging) !== $.trim(motifRendezVousDataBase) ||
            $.trim(delaiRdvConsultationChanging) !== $.trim(delaiRdvConsultationDataBase)
        ){
            if(
                $.trim(motifRendezVousChanging) && $.trim(delaiRdvConsultationChanging) ||
                !$.trim(motifRendezVousChanging) && !$.trim(delaiRdvConsultationChanging)
            ){
                $('.btn-suivi-ulterieur').toggle(true);
                $('.btn-suivi-ulterieur-recharger').toggle(true);
            }else{
                $('.btn-suivi-ulterieur').toggle(false);
                $('.btn-suivi-ulterieur-recharger').toggle(true);
            }
        }else{
            $('.btn-suivi-ulterieur').toggle(false);
        }
    }).on('change', function(){
        motifRendezVousChanging = jQuery('#motif_rendez_vous').val();
        delaiRdvConsultationChanging = jQuery('#delais_rdv').val();

        if(
            $.trim(motifRendezVousChanging) !== $.trim(motifRendezVousDataBase) ||
            $.trim(delaiRdvConsultationChanging) !== $.trim(delaiRdvConsultationDataBase)

        ){
            if(
                $.trim(motifRendezVousChanging) && $.trim(delaiRdvConsultationChanging) ||
                !$.trim(motifRendezVousChanging) && !$.trim(delaiRdvConsultationChanging)
            ){
                $('.btn-suivi-ulterieur').toggle(true);
                $('.btn-suivi-ulterieur-recharger').toggle(true);
            }else{
                $('.btn-suivi-ulterieur').toggle(false);
                $('.btn-suivi-ulterieur-recharger').toggle(true);
            }
        }else{
            $('.btn-suivi-ulterieur').toggle(false);
        }
    });
});

function validerSuiviUlterieur() {

    var consultation_id = $('#consultation_id').val();
    var motif_rendez_vous = $.trim($('#motif_rendez_vous').val());
    var delais_rdv = $('#delais_rdv').val();

    var formData = {
        consultation_id: consultation_id,
        motif_rendez_vous: motif_rendez_vous,
        delais_rdv: delais_rdv,
    };

    console.log(formData);

    if( !motif_rendez_vous || !delais_rdv ){

        swal({
            title: 'Etes vous sûr ?',
            text: "Cette opération supprimera le rendez vous car aucun <motif> ou <délai> n'est renseigné !",
            icon: 'warning',
            buttons: true,
            dangerMode: true,
        })
        .then((willDelete) => {
            if (willDelete) {
                sendSuiviUlterieur(formData, consultation_id);
            } else {
                swal('Suppression annulée !');

                //Recharger les données
                jQuery('#motif_rendez_vous').val(motifRendezVousDataBase);
                jQuery('#delais_rdv').val(delaiRdvConsultationDataBase);

                $('.btn-suivi-ulterieur').toggle(false);
                $('.btn-suivi-ulterieur-recharger').toggle(false);
            }
        });

    }else{
        sendSuiviUlterieur(formData, consultation_id);
    }

}

function sendSuiviUlterieur(formData, consultation_id) {
    $.ajax({
        type: "GET",
        url: route('consultations.saveSuiviUlterieur', consultation_id),
        data: formData,
        dataType: 'json',
        success: function (data) {
            console.log(data['param']);
            $('.btn-suivi-ulterieur').toggle(false);
            $('.btn-suivi-ulterieur-recharger').toggle(false);
            motifRendezVousDataBase = formData.motif_rendez_vous;
            delaiRdvConsultationDataBase = formData.delais_rdv;

            //Message de confirmation
            var response = data['response'];
            var infos1 = "";
            var infos2 = "";
            if(response == 1){ infos1 = "Mise à jour réussie !"; infos2 = "Rendez-vous mis à jour "}
            else if(response == 2){ infos1 = "Enregistrement réussi !"; infos2 = "Rendez-vous enregisté "}
            else if(response == 3){ infos1 = "Suppression réussie !"; infos2 = "Rendez-vous Supprimé "}
            settingIziToast();
            iziToast.success({
                title: infos1,
                message: infos2 + "avec succès !",
                position: 'topCenter',
                icon: 'fas fa-check',
            });
        },
        error: function (data) {
            console.log(data);

            //Message d'erreur d'enregistrement
            settingIziToast();
            iziToast.error({
                title: "Echec de l'enregistrement !",
                message: "Rendez-vous n'a pas pu être enregistré !",
                position: 'topCenter',
                icon: 'fas fa-exclamation-triangle',
            });
        }
    });
}

function getHeureRendezvous() {
    if($.trim($('#date_rdv_consultation').val())){
        $('#heure_rdv_consultation').attr('disabled', false).val('08:30').trigger('change');
    }else{
        $('#heure_rdv_consultation').attr('disabled', true).val('').trigger('change');
    }
}

function rechargerValeurSuiviUlterieur() {
    //Recharger les données
    jQuery('#motif_rendez_vous').val(motifRendezVousDataBase);
    jQuery('#delais_rdv').val(delaiRdvConsultationDataBase);

    $('.btn-suivi-ulterieur-recharger').toggle(false);
    $('.btn-suivi-ulterieur').toggle(false);
}



//Transfert //Transfert //Transfert //Transfert
//Transfert //Transfert //Transfert //Transfert
var motifTransfertConsultationDataBase = "";
var motifTransfertConsultationChanging = "";
var structureTransfertConsultationDataBase = "";
var structureTransfertConsultationChanging = "";
var serviceTransfertConsultationDataBase = "";
var serviceTransfertConsultationChanging = "";

$(function(){
    $('.btn-transfert').toggle(false);
    $('#motif_transfert, #structure_transfert, #service_transfert').on('keyup', function(){
        motifTransfertConsultationChanging = jQuery('#motif_transfert').val();
        structureTransfertConsultationChanging = jQuery('#structure_transfert').val();
        serviceTransfertConsultationChanging = jQuery('#service_transfert').val();

        if(
            $.trim(motifTransfertConsultationChanging) !== $.trim(motifTransfertConsultationDataBase) ||
            $.trim(structureTransfertConsultationChanging) !== $.trim(structureTransfertConsultationDataBase) ||
            $.trim(serviceTransfertConsultationChanging) !== $.trim(serviceTransfertConsultationDataBase)
        ){
            if(
                $.trim(motifTransfertConsultationChanging) && $.trim(structureTransfertConsultationChanging) && $.trim(serviceTransfertConsultationChanging) ||
                !$.trim(motifTransfertConsultationChanging) && !$.trim(structureTransfertConsultationChanging) && !$.trim(serviceTransfertConsultationChanging)
            ){
                $('.btn-transfert').toggle(true);
                $('.btn-transfert-recharger').toggle(true);
                $('.btn-imprimer-transfert').toggle(false);
            }else{
                $('.btn-transfert').toggle(false);
                $('.btn-transfert-recharger').toggle(true);
                $('.btn-imprimer-transfert').toggle(false);
            }
        }else{
            $('.btn-transfert').toggle(false);
            $('.btn-imprimer-transfert').toggle(true);
        }
    }).on('change', function(){
        motifTransfertConsultationChanging = jQuery('#motif_transfert').val();
        structureTransfertConsultationChanging = jQuery('#structure_transfert').val();
        serviceTransfertConsultationChanging = jQuery('#service_transfert').val();

        if(
            $.trim(motifTransfertConsultationChanging) !== $.trim(motifTransfertConsultationDataBase) ||
            $.trim(structureTransfertConsultationChanging) !== $.trim(structureTransfertConsultationDataBase) ||
            $.trim(serviceTransfertConsultationChanging) !== $.trim(serviceTransfertConsultationDataBase)
        ){
            if(
                $.trim(motifTransfertConsultationChanging) && $.trim(structureTransfertConsultationChanging) && $.trim(serviceTransfertConsultationChanging) ||
                !$.trim(motifTransfertConsultationChanging) && !$.trim(structureTransfertConsultationChanging) && !$.trim(serviceTransfertConsultationChanging)
            ){
                $('.btn-transfert').toggle(true);
                $('.btn-transfert-recharger').toggle(true);
                $('.btn-imprimer-transfert').toggle(false);
            }else{
                $('.btn-transfert').toggle(false);
                $('.btn-transfert-recharger').toggle(true);
                $('.btn-imprimer-transfert').toggle(false);
            }
        }else{
            $('.btn-transfert').toggle(false);
            $('.btn-imprimer-transfert').toggle(true);
        }
    });
});

function validerTransfert() {

    var consultation_id = $('#consultation_id').val();
    var motif_transfert = $.trim($('#motif_transfert').val());
    var structure_transfert = $.trim($('#structure_transfert').val());
    var service_transfert = $.trim($('#service_transfert').val());
    var formData = {
        motif_transfert: motif_transfert,
        structure_transfert: structure_transfert,
        service_transfert: service_transfert,
        consultation_id: consultation_id,
    };

    //console.log(formData); return false;

    if( !motif_transfert || !structure_transfert || !service_transfert ){

        swal({
            title: 'Etes vous sûr ?',
            text: "Cette opération annulera le transfert car aucun <motif> ou <structure de transfert> n'est renseigné !",
            icon: 'warning',
            buttons: true,
            dangerMode: true,
        })
        .then((willDelete) => {
            if (willDelete) {
                sendTransfert(formData, consultation_id);
            } else {
                swal('Suppression annulée !');

                //Recharger les données
                jQuery('#motif_transfert').val(motifTransfertConsultationDataBase);
                jQuery('#structure_transfert').val(structureTransfertConsultationDataBase);
                jQuery('#service_transfert').val(serviceTransfertConsultationDataBase).attr('disabled', false);

                $('.btn-transfert').toggle(false);
                $('.btn-transfert-recharger').toggle(false);
                $('.btn-imprimer-transfert').toggle(false);
            }
        });

    }else{
        sendTransfert(formData, consultation_id);
    }

}

function sendTransfert(formData, consultation_id) {
    $.ajax({
        type: "GET",
        url: route('consultations.saveTransfert', consultation_id),
        data: formData,
        dataType: 'json',
        success: function (data) {
            console.log(data['param']);
            $('.btn-transfert').toggle(false);
            $('.btn-transfert-recharger').toggle(false);
            $('.btn-imprimer-transfert').toggle(true);
            motifTransfertConsultationDataBase = formData.motif_transfert;
            structureTransfertConsultationDataBase = formData.structure_transfert;
            serviceTransfertConsultationDataBase = formData.service_transfert;

            //Message de confirmation
            var response = data['response'];
            var infos1 = "";
            var infos2 = "";
            if(response == 1){ infos1 = "Mise à jour réussie !"; infos2 = "Transfert mis à jour "}
            else if(response == 2){ infos1 = "Enregistrement réussi !"; infos2 = "Transfert enregisté "}
            else if(response == 3){ infos1 = "Suppression réussie !"; infos2 = "Transfert Supprimé "}
            settingIziToast();
            iziToast.success({
                title: infos1,
                message: infos2 + "avec succès !",
                position: 'topCenter',
                icon: 'fas fa-check',
            });
        },
        error: function (data) {
            console.log(data);

            //Message d'erreur d'enregistrement
            settingIziToast();
            iziToast.error({
                title: "Echec de l'enregistrement !",
                message: "Transfert n'a pas pu être enregistré !",
                position: 'topCenter',
                icon: 'fas fa-exclamation-triangle',
            });
        }
    });
}

function getHeureTransfert() {
    if($.trim($('#date_transfert').val())){
        $('#heure_transfert').attr('disabled', false).val('08:30').trigger('change');
    }else{
        $('#heure_transfert').attr('disabled', true).val('').trigger('change');
    }
}

function rechargerValeurTransfert() {
    //Recharger les données
    jQuery('#motif_transfert').val(motifTransfertConsultationDataBase);
    jQuery('#structure_transfert').val(structureTransfertConsultationDataBase);
    jQuery('#service_transfert').val(serviceTransfertConsultationDataBase);

    if(structureTransfertConsultationDataBase){
        $('#structure_transfert').trigger('change');
        if(serviceTransfertConsultationDataBase){
            $('#service_transfert').attr('disabled', false);
            setTimeout(function(){
                $('#service_transfert').val(serviceTransfertConsultationDataBase);
                $('.btn-imprimer-transfert').toggle(true);
            },2000);
        }
    }else{
        $('#service_transfert').val('').attr('disabled', true);
        $('.btn-imprimer-transfert').toggle(false);
    }

    $('.btn-transfert-recharger').toggle(false);
    $('.btn-transfert').toggle(false);
}






//Hospitalisation //Hospitalisation //Hospitalisation //Hospitalisation
//Hospitalisation //Hospitalisation //Hospitalisation //Hospitalisation
var motifHospitalisationConsultationDataBase = "";
var motifHospitalisationConsultationChanging = "";
var dateHospitalisationConsultationDataBase = "";
var dateHospitalisationConsultationChanging = "";
var histoireMaladieHospitalisationConsultationDataBase = "";
var histoireMaladieHospitalisationConsultationChanging = "";
var examenMaladeHospitalisationConsultationDataBase = "";
var examenMaladeHospitalisationConsultationChanging = "";

$(function(){
    $('.btn-hospitalisation').toggle(false);
    $('#motif_hospitalisation, #date_hospitalisation, #histoire_maladie_hospitalisation, #examen_malade_hospitalisation').on('keyup', function(){
        motifHospitalisationConsultationChanging = jQuery('#motif_hospitalisation').val();
        dateHospitalisationConsultationChanging = jQuery('#date_hospitalisation').val();
        histoireMaladieHospitalisationConsultationChanging = jQuery('#histoire_maladie_hospitalisation').val();
        examenMaladeHospitalisationConsultationChanging = jQuery('#examen_malade_hospitalisation').val();

        if(
            $.trim(motifHospitalisationConsultationChanging) !== $.trim(motifHospitalisationConsultationDataBase) ||
            $.trim(dateHospitalisationConsultationChanging) !== $.trim(dateHospitalisationConsultationDataBase) ||
            $.trim(histoireMaladieHospitalisationConsultationChanging) !== $.trim(histoireMaladieHospitalisationConsultationDataBase) ||
            $.trim(examenMaladeHospitalisationConsultationChanging) !== $.trim(examenMaladeHospitalisationConsultationDataBase)
        ){
            if(
                $.trim(motifHospitalisationConsultationChanging) && $.trim(dateHospitalisationConsultationChanging) && $.trim(histoireMaladieHospitalisationConsultationChanging) && $.trim(examenMaladeHospitalisationConsultationChanging) ||
                !$.trim(motifHospitalisationConsultationChanging) && !$.trim(dateHospitalisationConsultationChanging) && !$.trim(histoireMaladieHospitalisationConsultationChanging) && !$.trim(examenMaladeHospitalisationConsultationChanging)
            ){
                $('.btn-hospitalisation').toggle(true);
                $('.btn-hospitalisation-recharger').toggle(true);
            }else{
                $('.btn-hospitalisation').toggle(false);
                $('.btn-hospitalisation-recharger').toggle(true);
            }
        }else{
            $('.btn-hospitalisation').toggle(false);
        }
    }).on('change', function(){
        motifHospitalisationConsultationChanging = jQuery('#motif_hospitalisation').val();
        dateHospitalisationConsultationChanging = jQuery('#date_hospitalisation').val();
        histoireMaladieHospitalisationConsultationChanging = jQuery('#histoire_maladie_hospitalisation').val();
        examenMaladeHospitalisationConsultationChanging = jQuery('#examen_malade_hospitalisation').val();

        if(
            $.trim(motifHospitalisationConsultationChanging) !== $.trim(motifHospitalisationConsultationDataBase) ||
            $.trim(dateHospitalisationConsultationChanging) !== $.trim(dateHospitalisationConsultationDataBase) ||
            $.trim(histoireMaladieHospitalisationConsultationChanging) !== $.trim(histoireMaladieHospitalisationConsultationDataBase) ||
            $.trim(examenMaladeHospitalisationConsultationChanging) !== $.trim(examenMaladeHospitalisationConsultationDataBase)
        ){
            if(
                $.trim(motifHospitalisationConsultationChanging) && $.trim(dateHospitalisationConsultationChanging) && $.trim(histoireMaladieHospitalisationConsultationChanging) && $.trim(examenMaladeHospitalisationConsultationChanging) ||
                !$.trim(motifHospitalisationConsultationChanging) && !$.trim(dateHospitalisationConsultationChanging) && !$.trim(histoireMaladieHospitalisationConsultationChanging) && !$.trim(examenMaladeHospitalisationConsultationChanging)
            ){
                $('.btn-hospitalisation').toggle(true);
                $('.btn-hospitalisation-recharger').toggle(true);
            }else{
                $('.btn-hospitalisation').toggle(false);
                $('.btn-hospitalisation-recharger').toggle(true);
            }
        }else{
            $('.btn-hospitalisation').toggle(false);
        }
    });
});

function validerHospitalisation() {

    var consultation_id = $('#consultation_id').val();
    var motif_hospitalisation = $.trim($('#motif_hospitalisation').val());
    var date_hospitalisation = $.trim($('#date_hospitalisation').val());
    var histoire_maladie_hospitalisation = $.trim($('#histoire_maladie_hospitalisation').val());
    var examen_malade_hospitalisation = $.trim($('#examen_malade_hospitalisation').val());

    var formData = {
        motif_hospitalisation: motif_hospitalisation,
        date_hospitalisation: date_hospitalisation,
        histoire_maladie_hospitalisation: histoire_maladie_hospitalisation,
        examen_malade_hospitalisation: examen_malade_hospitalisation,
        consultation_id: consultation_id,
    };

    console.log(formData);
    //return false;

    if( !motif_hospitalisation || !date_hospitalisation || !histoire_maladie_hospitalisation || !examen_malade_hospitalisation){

        swal({
            title: 'Etes vous sûr ?',
            text: "Cette opération annulera l'hospitalisation car aucun <motif> ou <date> n'est renseigné !",
            icon: 'warning',
            buttons: true,
            dangerMode: true,
        })
        .then((willDelete) => {
            if (willDelete) {
                sendHospitalisation(formData, consultation_id);
            } else {
                swal('Suppression annulée !');

                //Recharger les données
                jQuery('#motif_hospitalisation').val(motifHospitalisationConsultationDataBase);
                jQuery('#date_hospitalisation').val(dateHospitalisationConsultationDataBase);
                jQuery('#histoire_maladie_hospitalisation').val(histoireMaladieHospitalisationConsultationDataBase);
                jQuery('#examen_malade_hospitalisation').val(examenMaladeHospitalisationConsultationDataBase);

                $('.btn-hospitalisation').toggle(false);
                $('.btn-hospitalisation-recharger').toggle(false);
            }
        });

    }else{
        sendHospitalisation(formData, consultation_id);
    }

}

function sendHospitalisation(formData, consultation_id) {
    $.ajax({
        type: "GET",
        url: route('consultations.saveHospitalisation', consultation_id),
        data: formData,
        dataType: 'json',
        success: function (data) {
            console.log(data['param']);
            $('.btn-hospitalisation').toggle(false);
            $('.btn-hospitalisation-recharger').toggle(false);
            motifHospitalisationConsultationDataBase = formData.motif_hospitalisation;
            dateHospitalisationConsultationDataBase = formData.date_hospitalisation;
            histoireMaladieHospitalisationConsultationDataBase = formData.histoire_maladie_hospitalisation;
            examenMaladeHospitalisationConsultationDataBase = formData.examen_malade_hospitalisation;


            //Message de confirmation
            var response = data['response'];
            var infos1 = "";
            var infos2 = "";
            if(response == 1){ infos1 = "Mise à jour réussie !"; infos2 = "Hospitalisation mise à jour "}
            else if(response == 2){ infos1 = "Enregistrement réussi !"; infos2 = "Hospitalisation enregistée "}
            else if(response == 3){ infos1 = "Suppression réussie !"; infos2 = "Hospitalisation Supprimée "}
            settingIziToast();
            iziToast.success({
                title: infos1,
                message: infos2 + "avec succès !",
                position: 'topCenter',
                icon: 'fas fa-check',
            });
        },
        error: function (data) {
            console.log(data);

            //Message d'erreur d'enregistrement
            settingIziToast();
            iziToast.error({
                title: "Echec de l'enregistrement !",
                message: "Hospitalisation n'a pas pu être enregistré !",
                position: 'topCenter',
                icon: 'fas fa-exclamation-triangle',
            });
        }
    });
}


function getHeureHospitalisation() {
    if($.trim($('#date_hospitalisation').val())){
        $('#heure_hospitalisation').attr('disabled', false).val('08:30').trigger('change');
    }else{
        $('#heure_hospitalisation').attr('disabled', true).val('').trigger('change');
    }
}

function rechargerValeurHospitalisation() {
    //Recharger les données
    jQuery('#motif_hospitalisation').val(motifHospitalisationConsultationDataBase);
    jQuery('#date_hospitalisation').val(dateHospitalisationConsultationDataBase);
    jQuery('#histoire_maladie_hospitalisation').val(histoireMaladieHospitalisationConsultationDataBase);
    jQuery('#examen_malade_hospitalisation').val(examenMaladeHospitalisationConsultationDataBase);

    $('.btn-hospitalisation-recharger').toggle(false);
    $('.btn-hospitalisation').toggle(false);
}
