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

//GESTION DES CLICK SUR LES ENTETES
function titleHeadCirconstanceDiagnostic(){ $('.circonstance-diagnostic-class')[0].click(); }
function titleHeadAntecedentPersonnel(){ $('.antecedent-perso-class')[0].click(); }
function titleHeadAntecedentFamily(){ $('.antecedent-family-class')[0].click(); }
function titleHeadDrepanoFamily(){ $('.drepano-family-class')[0].click(); }
function titleHeadEtatGeneral(){ $('.etat-general-class')[0].click(); }
function titleHeadExamenPhysique(){ $('.examen-physique-class')[0].click(); }
function titleHeadComplication(){ $('.complication-class')[0].click(); }
// function titleHeadExamenParaclinique(){ $('.examen-para-clinique-class')[0].click(); }
// function titleHeadExamenBiologique(){ $('.examen-biologie-class')[0].click(); }
// function titleHeadExamenRadiologique(){ $('.examen-radiologie-class')[0].click(); }
// function titleHeadExamenOphtalmo(){ $('.examen-ophtalmo-class')[0].click(); }
// function titleHeadExamenAbdomino(){ $('.examen-abdomino-class')[0].click(); }
function titleHeadTraitementMedicamenteux(){ $('.traitement-medicamenteux-class')[0].click(); }








//Gestion des blocs pour les antÈcÈdents mÈdicaux personnels
//Gestion des blocs pour les antÈcÈdents mÈdicaux personnels


        // GÈnÈrateur d'antÈcÈdent avec bouton supprimer
        function genererBlocAntecedent(index) {
            const patientId = $('#drepano_patient_id').val(); 

            return `
                <div class="row antecedents_medicaux_personnels mb-3" data-index="${index}">
                    <input type="hidden" name="antecedents[${index}][id]" value="">
                    <input type="hidden" name="antecedents[${index}][patient_id]" value="${patientId}">

                    <div class="form-group col-md-2">
                        <label>Maladie</label>
                       <div class="selectgroup w-100">
                       <select class="form-control select2 maladies-select" name="antecedents[${index}][maladie_id]">
                       </select>
                        </div>
                    </div>

                    <div class="form-group col-md-3">
                        <label>Date diagnostic</label>
                        <input type="date" name="antecedents[${index}][date_diagnostic]" class="form-control">
                    </div>
                    <div class="form-group col-md-2">
                        <label>Ann√©e diagnostic</label>
                        <input type="number" name="antecedents[${index}][annee_diagnostic]" class="form-control" placeholder="ex: 2015">
                    </div>
                    <div class="form-group col-md-2">
                        <label>√Çge diagnostic</label>
                        <input type="number" name="antecedents[${index}][age_diagnostic]" class="form-control" min="0">
                    </div>
                    <div class="form-group col-md-2">
                        <label>Preuve ?</label>
                        <select class="form-control" name="antecedents[${index}][preuve]">
                            <option value="">--</option>
                            <option value="1">Oui</option>
                            <option value="0">Non</option>
                        </select>
                    </div>

                    <!-- Bouton Supprimer -->
                    <div class="form-group col-md-1 d-flex align-items-end">
                        <button type="button" class="btn btn-danger btn-sm remove-antecedent">
                            <i class="fa fa-trash"></i>
                        </button>
                    </div>
                </div>
            `;
        }

        // Ajout dynamique

// Ajout dynamique
window.ajouterAntecedentMedicalPersonnel = function () {
    const index = Date.now(); // G√©n√®re un index unique bas√© sur le timestamp
    const html = genererBlocAntecedent(index);

    // Injecter le bloc dans la zone prÈvue
    $('#zone-antecedents_medicaux_personnels').append(html);

    // S√©lectionner le nouveau <select> maladies ajout√© et charger la liste
    const $dernierSelect = $(`.antecedents_medicaux_personnels[data-index="${index}"] .maladies-select`);
    chargerListeMaladies($dernierSelect);
};

 // Suppression dynamique d'un bloc ant√É¬©c√É¬©dent
$(document).on('click', '.remove-antecedent', function() {
const $bloc = $(this).closest('.antecedents_medicaux_personnels');
const antecedentId = $bloc.find('input[name$="[id]"]').val();

if (antecedentId) {
    // Supprimer l'antÈcÈdent de la base de donnÈes via AJAX
    $.ajax({
        url: routeDeleteAntecedent.replace(':id', antecedentId), 
        type: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function(response) {
            $bloc.remove(); // Supprimer le bloc du DOM
            iziToast.success({
                title: 'Succ&egrave;s',
                message: 'Ant&eacute;c&eacute;dent supprim&eacute; avec succ&egrave;s.',
                position: 'topCenter'
            });
        },
        error: function(xhr) {
            console.error('Erreur lors de la suppression:', xhr.responseText);
            iziToast.error({
                title: 'Erreur',
                message: 'Une erreur est survenue lors de la suppression.',
                position: 'topCenter'
            });
        }
    });
} else {
    // Si pas d'ID, c'est un bloc non enregistrÈ, on le supprime simplement du DOM
    $bloc.remove();
}
});


// Soumission AJAX
$('#form-antecedents-medicaux-personnels').on('submit', function(e) {
e.preventDefault();

const form = $(this);
const formData = form.serialize();

console.log("Donn√©es envoy√©es :", formData); // debug

$.ajax({
    url: ROUTE_ANTECEDENT_STORE,
    type: 'POST',
    data: formData,
    success: function(response) {
        settingIziToast();

        iziToast.success({
            title: "Succ&egrave;s",
            message: response.message || "Op&eacute;ration r&eacute;ussie !",
            position: "topCenter",
            icon: "fas fa-check",
        });
        const patientId = $('#patient_id').val();
            chargerAntecedentsMedicauxPersonnels(patientId);
    },

    error: function(xhr) {
        settingIziToast();

        if (xhr.status === 422) {
            let errors = xhr.responseJSON.errors;
            let messages = [];

            for (let field in errors) {
                messages.push(...errors[field]);
            }

            iziToast.error({
                title: "Erreurs de validation",
                message: messages.join('<br>'),
                position: "topCenter",
                icon: "fas fa-exclamation-triangle",
            });
        } else {
            console.error("Erreur AJAX :", xhr.responseText);

            iziToast.error({
                title: "Erreur",
                message: "Une erreur est survenue lors de l'envoi du formulaire.",
                position: "topCenter",
                icon: "fas fa-exclamation-circle",
            });
        }
    }

});
});

// Fonction pour charger les antÈcÈdents mÈdicaux personnels
function chargerAntecedentsMedicauxPersonnels(patientId) {
    if (patientId) {
        $.ajax({
            url: routeAntecedents.replace(':id', patientId), // Route pour rÈcupÈrer les antÈcÈdents
            type: 'GET',
            success: function(response) {
                // Vider la zone avant d'ajouter les blocs
                $('#zone-antecedents_medicaux_personnels').empty();

                if (response.success && response.data.length > 0) {
                    // Parcourir les antÈcÈdents et les ajouter dynamiquement
                    response.data.forEach(function(antecedent, index) {
                        const html = genererBlocAntecedent(index);
                        $('#zone-antecedents_medicaux_personnels').append(html);

                        // PrÈ-remplir les champs
                        const $bloc = $(`.antecedents_medicaux_personnels[data-index="${index}"]`);
                        $bloc.find(`input[name="antecedents[${index}][id]"]`).val(antecedent.id);
                        $bloc.find(`input[name="antecedents[${index}][patient_id]"]`).val(antecedent.patient_id);
                        $bloc.find(`input[name="antecedents[${index}][date_diagnostic]"]`).val(antecedent.date_diagnostic);
                        $bloc.find(`input[name="antecedents[${index}][annee_diagnostic]"]`).val(antecedent.annee_diagnostic);
                        $bloc.find(`input[name="antecedents[${index}][age_diagnostic]"]`).val(antecedent.age_diagnostic);
                        $bloc.find(`select[name="antecedents[${index}][preuve]"]`).val(antecedent.preuve ? '1' : '0');

                        // Charger la liste des maladies et sÈlectionner la bonne
                        const $selectMaladie = $bloc.find(`select[name="antecedents[${index}][maladie_id]"]`);
                        chargerListeMaladies($selectMaladie, antecedent.maladie_id);
                    });
                }
            },
            error: function(xhr) {
                console.error('Erreur lors du chargement des antÈcÈdents:', xhr.responseText);
                iziToast.error({
                    title: 'Erreur',
                    message: 'Impossible de charger les antÈcÈdents.',
                    position: 'topCenter'
                });
            }
        });
    }
}

// Appeler la fonction au chargement de la page
$(document).ready(function() {
    const patientId = $('#patient_id').val();
    chargerAntecedentsMedicauxPersonnels(patientId);
});



//Gestion des blocs pour les ant√©c√©dents chirurgicaux
//Gestion des blocs pour les ant√©c√©dents chirurgicaux


 
                // GÈnÈrateur de l'antÈcÈdent chirurgical avec bouton supprimer



                function genererBlocChirurgie(index) {
                    const patientId = $('#patient_id').val();
                
                    return `
                        <div class="row antecedents_chirurgicaux_personnels mb-3" data-index="${index}">
                            <input type="hidden" name="antecedentschirurgie[${index}][id]" value="">
                            <input type="hidden" name="antecedentschirurgie[${index}][patient_id]" value="${patientId}">
                
                            <div class="form-group col-md-3">
                                <label>Chirurgie</label>
                                <div class="selectgroup w-100">
                                    <select class="form-control select2 chirurgies-select" name="antecedentschirurgie[${index}][chirurgie_id]" data-index="${index}">
                                    </select>
                                </div>
                            </div>
                
                            <div class="form-group col-md-3 autre-antecedent-group" data-index="${index}" style="display: none;">
                                <label>Autre ant&eacute;c&eacute;dent chirurgical</label>
                                <input type="text" name="antecedentschirurgie[${index}][autre_antecedent_chirurgie]" class="form-control">
                            </div>

                            <div class="form-group col-md-3">
                                <label>Date</label>
                                <input type="date" name="antecedentschirurgie[${index}][date_chirurgie]" class="form-control">
                            </div>
        
                
                            <div class="form-group col-md-1 d-flex align-items-end">
                                <button type="button" class="btn btn-danger btn-sm remove-chirurgie">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    `;
                }
                

                // Ajout dynamique
                window.ajouterAntecedentChirurgiePersonnel = function () {
                const index = Date.now(); // G√©n√®re un index unique bas√© sur le timestamp
                const html = genererBlocChirurgie(index);

                // Injecter le bloc dans la zone pr√©vue
                $('#zone-antecedents_chirurgicaux_personnels').append(html);

                // S√©lectionner le nouveau <select> chirurgie ajout√© et charger la liste
                const $dernierSelect = $(`.antecedents_chirurgicaux_personnels[data-index="${index}"] .chirurgies-select`);
                chargerListeChirurgies($dernierSelect);
                };



                // Suppression dynamique d'un bloc ant√©c√©dent chirurgical 
                $(document).on('click', '.remove-chirurgie', function() {
                    const $bloc = $(this).closest('.antecedents_chirurgicaux_personnels');
                    const chirurgieId = $bloc.find('input[name$="[id]"]').val();
                    
                    if (chirurgieId) {
                        // Supprimer l'antÈcÈdent de la base de donnÈes via AJAX
                        $.ajax({
                            url: routeDeleteAntecedentch.replace(':id', chirurgieId), 
                            type: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            success: function(response) {
                                $bloc.remove(); // Supprimer le bloc du DOM
                                iziToast.success({
                                    title: 'Succ&egrave;s',
                                    message: 'Ant&eacute;c&eacute;dent chirurgical supprim&eacute; avec succ&egrave;s.',
                                    position: 'topCenter'
                                });
                            },
                            error: function(xhr) {
                                console.error('Erreur lors de la suppression:', xhr.responseText);
                                iziToast.error({
                                    title: 'Erreur',
                                    message: 'Une erreur est survenue lors de la suppression.',
                                    position: 'topCenter'
                                });
                            }
                        });
                    } else {
                        // Si pas d'ID, c'est un bloc non enregistrÈ, on le supprime simplement du DOM
                        $bloc.remove();
                    }
                    });


// Soumission AJAX
$('#form-antecedents-chirurgicaux-personnels').on('submit', function(e) {
    e.preventDefault();

    const form = $(this);
    const formData = form.serialize();

    console.log("Donn√©es envoy√©es :", formData);

    $.ajax({
        url: ROUTE_ANTECEDENTCHIRURGIE_STORE,
        type: 'POST',
        data: formData,
        success: function(response) {
            settingIziToast();

            iziToast.success({
                title: "Succ&egrave;s",
                message: response.message || "Op&eacute;ration r&eacute;ussie !",
                position: "topCenter",
                icon: "fas fa-check",
            });

            const patientId = $('#patient_id').val();
            chargerAntecedentsChirurgies(patientId); 

        },

        error: function(xhr) {
            settingIziToast();

            if (xhr.status === 422) {
                let errors = xhr.responseJSON.errors;
                let messages = [];

                for (let field in errors) {
                    messages.push(...errors[field]);
                }

                iziToast.error({
                    title: "Erreurs de validation",
                    message: messages.join('<br>'),
                    position: "topCenter",
                    icon: "fas fa-exclamation-triangle",
                });

            } else {
                console.error("Erreur AJAX :", xhr.responseText);

                iziToast.error({
                    title: "Erreur",
                    message: "Une erreur est survenue lors de l'envoi du formulaire.",
                    position: "topCenter",
                    icon: "fas fa-exclamation-circle",
                });
            }
        }

    });
});



// Fonction pour charger les antÈcÈdents chirurgicaux
function chargerAntecedentsChirurgies(patientId) {
    if (patientId) {
        $.ajax({
            url: routeAntecedentsCh.replace(':id', patientId), // Route pour rÈcupÈrer les antÈcÈdents
            type: 'GET',
            success: function(response) {
                // Vider la zone avant d'ajouter les blocs
                $('#zone-antecedents_chirurgicaux_personnels').empty();

                if (response.success && response.data.length > 0) {
                    response.data.forEach(function(chirurgie, index) {
                        const html = genererBlocChirurgie(index);
                        $('#zone-antecedents_chirurgicaux_personnels').append(html);
                    
                        // PrÈ-remplir les champs
                        const $bloc = $(`.antecedents_chirurgicaux_personnels[data-index="${index}"]`);
                        $bloc.find(`input[name="antecedentschirurgie[${index}][id]"]`).val(chirurgie.id);
                        $bloc.find(`input[name="antecedentschirurgie[${index}][patient_id]"]`).val(chirurgie.patient_id);
                        $bloc.find(`input[name="antecedentschirurgie[${index}][date_chirurgie]"]`).val(chirurgie.date_chirurgie);
                        $bloc.find(`input[name="antecedentschirurgie[${index}][autre_antecedent_chirurgie]"]`).val(chirurgie.autre_antecedent_chirurgie);
                    
                        // Charger la liste des chirurgies et sÈlectionner la bonne
                        const $selectChirurgie = $bloc.find(`select[name="antecedentschirurgie[${index}][chirurgie_id]"]`);
                        chargerListeChirurgies($selectChirurgie, chirurgie.chirurgie_id);
                        if (chirurgie.chirurgie_id === 5 || chirurgie.autre_antecedent_chirurgie) {
                            $bloc.find('.autre-antecedent-group').show();
                            $bloc.find(`input[name="antecedentschirurgie[${index}][autre_antecedent_chirurgie]"]`).val(chirurgie.autre_antecedent_chirurgie);
                        }
                    });
                }
            },
            error: function(xhr) {
                console.error('Erreur lors du chargement des antÈcÈdents:', xhr.responseText);
                iziToast.error({
                    title: 'Erreur',
                    message: 'Impossible de charger les antÈcÈdents.',
                    position: 'topCenter'
                });
            }
        });
    }
}

// Appeler la fonction au chargement de la page
$(document).ready(function() {
    const patientId = $('#patient_id').val();
    chargerAntecedentsChirurgies(patientId);
});




//Gestion des blocs pour les ant√©c√©dents traitements
//Gestion des blocs pour les ant√©c√©dents traitements

 
                
                
                
                // G√É¬©n√É¬©rateur d'ant√É¬©c√É¬©dent traitements avec bouton supprimer

             function genererBlocTraitement(index) {
                const patientId = $('#patient_id').val();
            
                return `
                    <div class="col-12 col-sm-6 col-md-3 mb-3 antecedents_traitements_personnels" data-index="${index}">
                        <input type="hidden" name="antecedentstraitement[${index}][id]" value="">
                        <input type="hidden" name="antecedentstraitement[${index}][patient_id]" value="${patientId}">
            
                        <!-- Traitement -->
                        <div class="form-group">
                            <label>Traitement</label>
                            <select class="form-control select2 traitements-select" 
                                    name="antecedentstraitement[${index}][traitement_id]" 
                                    data-index="${index}">
                            </select>
                        </div>
            
                        <!-- Autre cas de traitements -->
                        <div class="form-group autre-traitement-group" 
                             data-index="${index}" style="display: none;">
                            <label>Autres traitements</label>
                            <input type="text" 
                                   name="antecedentstraitement[${index}][autre_antecedent_traitement]" 
                                   class="form-control">
                        </div>
                        
                        <!-- Supprimer -->
                        <div class="form-group mt-2">
                            <button type="button" class="btn btn-danger btn-sm remove-traitement">
                                <i class="fa fa-trash"></i>
                            </button>
                        </div>
                    </div>
                `;
            }
                
                

                // Ajout dynamique
                window.ajouterAntecedentTraitementPersonnel = function () {
                const index = Date.now(); // G√©n√®re un index unique bas√© sur le timestamp
                const html = genererBlocTraitement(index);

                // Injecter le bloc dans la zone pr√©vue
                $('#zone-antecedents_traitements_personnels').append(html);

                // S√©lectionner le nouveau <select> traitement ajout√© et charger la liste
                const $dernierSelect = $(`.antecedents_traitements_personnels[data-index="${index}"] .traitements-select`);
                chargerListeTraitements($dernierSelect);
                };


                // Suppression dynamique d'un bloc vaccin
                // $(document).on('click', '.remove-traitement', function() {
                //     $(this).closest('.antecedents_traitements_personnels').remove();
                // });  

// Suppression dynamique d'un bloc ant√©c√©dent chirurgical 
$(document).on('click', '.remove-traitement', function() {
    const $bloc = $(this).closest('.antecedents_traitements_personnels');
    const traitementId = $bloc.find('input[name$="[id]"]').val();
    
    if (traitementId) {
        // Supprimer l'antÈcÈdent de la base de donnÈes via AJAX
        $.ajax({
            url: routeDeleteAntecedenttrai.replace(':id', traitementId), 
            type: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                $bloc.remove(); // Supprimer le bloc du DOM
                iziToast.success({
                    title: 'Succ&egrave;s',
                    message: 'Ant&eacute;c&eacute;dent traitement supprim&eacute; avec succ&egrave;s.',
                    position: 'topCenter'
                });
            },
            error: function(xhr) {
                console.error('Erreur lors de la suppression:', xhr.responseText);
                iziToast.error({
                    title: 'Erreur',
                    message: 'Une erreur est survenue lors de la suppression.',
                    position: 'topCenter'
                });
            }
        });
    } else {
        // Si pas d'ID, c'est un bloc non enregistrÈ, on le supprime simplement du DOM
        $bloc.remove();
    }
    });

// Soumission AJAX
$('#form-antecedents-traitements-personnels').on('submit', function(e) {
    e.preventDefault();

    const form = $(this);
    const formData = form.serialize();

    console.log("Donn√©es envoy√©es :", formData);

    $.ajax({
        url: ROUTE_ANTECEDENTTRAITEMENT_STORE,
        type: 'POST',
        data: formData,
        success: function(response) {
            settingIziToast();

            iziToast.success({
                title: "Succ&egrave;s",
                message: response.message || "Op&eacute;ration r&eacute;ussie !",
                position: "topCenter",
                icon: "fas fa-check",
            });

            const patientId = $('#patient_id').val();
            chargerAntecedentsTraitements(patientId);

        },

        error: function(xhr) {
            settingIziToast();

            if (xhr.status === 422) {
                let errors = xhr.responseJSON.errors;
                let messages = [];

                for (let field in errors) {
                    messages.push(...errors[field]);
                }

                iziToast.error({
                    title: "Erreurs de validation",
                    message: messages.join('<br>'),
                    position: "topCenter",
                    icon: "fas fa-exclamation-triangle",
                });

            } else {
                console.error("Erreur AJAX :", xhr.responseText);

                iziToast.error({
                    title: "Erreur",
                    message: "Une erreur est survenue lors de l'envoi du formulaire.",
                    position: "topCenter",
                    icon: "fas fa-exclamation-circle",
                });
            }
        }

    });
});


// Fonction pour charger les antÈcÈdents traitements
function chargerAntecedentsTraitements(patientId) {
    if (patientId) {
        $.ajax({
            url: routeAntecedentsTr.replace(':id', patientId), // Route pour rÈcupÈrer les antÈcÈdents
            type: 'GET',
            success: function(response) {
                // Vider la zone avant d'ajouter les blocs
                $('#zone-antecedents_traitements_personnels').empty();

                if (response.success && response.data.length > 0) {
                    response.data.forEach(function(traitement, index) {
                        const html = genererBlocTraitement(index);
                        $('#zone-antecedents_traitements_personnels').append(html);
                    
                        // PrÈ-remplir les champs
                        const $bloc = $(`.antecedents_traitements_personnels[data-index="${index}"]`);
                        $bloc.find(`input[name="antecedentstraitement[${index}][id]"]`).val(traitement.id);
                        $bloc.find(`input[name="antecedentstraitement[${index}][patient_id]"]`).val(traitement.patient_id);
                        $bloc.find(`input[name="antecedentstraitement[${index}][autre_antecedent_traitement]"]`).val(traitement.autre_antecedent_traitement);
                    
                        // Charger la liste des traitements et sÈlectionner la bonne
                        const $selectTraitement = $bloc.find(`select[name="antecedentstraitement[${index}][traitement_id]"]`);
                        chargerListeTraitements($selectTraitement, traitement.traitement_id);
                        if (traitement.traitement_id === 10 || traitement.autre_antecedent_traitement) {
                            $bloc.find('.autre-traitement-group').show();
                            $bloc.find(`input[name="antecedentstraitement[${index}][autre_antecedent_traitement]"]`).val(traitement.autre_antecedent_traitement);
                        }
                    });
                }
            },
            error: function(xhr) {
                console.error('Erreur lors du chargement des antÈcÈdents:', xhr.responseText);
                iziToast.error({
                    title: 'Erreur',
                    message: 'Impossible de charger les antÈcÈdents.',
                    position: 'topCenter'
                });
            }
        });
    }
}

// Appeler la fonction au chargement de la page
$(document).ready(function() {
    const patientId = $('#patient_id').val();
    chargerAntecedentsTraitements(patientId);
});

//Gestion des blocs pour les vaccins
//Gestion des blocs pour les vaccins


// GÈnÈrateur de vaccins avec bouton supprimer

$(document).ready(function () {
    const patientId = $('#patient_id').val();
    chargerAntecedentsVaccins(patientId); // Charger les vaccins existants au dÈmarrage
});


function genererBlocVaccin(index, vaccinId = '') {
    const patientId = $('#patient_id').val(); 
    return `
        <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-3 antecedents_vaccins_personnels card p-3" data-index="${index}">
            <input type="hidden" name="antecedentsvac[${index}][id]" value="${vaccinId}">
            <input type="hidden" name="antecedentsvac[${index}][patient_id]" value="${patientId}">
            <div class="form-group">
                <label for="vaccin_${index}">Vaccin</label>
                <select id="vaccin_${index}" class="form-control select2 vaccins-select" name="antecedentsvac[${index}][vaccin_id]">
                    <!-- Options chargÈes dynamiquement -->
                </select>
            </div>
            <div class="form-group">
                <label for="a_jour_${index}">&Agrave; jour ?</label>
                <select id="a_jour_${index}" class="form-control" name="antecedentsvac[${index}][a_jour]">
                    <option value="">--</option>
                    <option value="1">Oui</option>
                    <option value="0">Non</option>
                </select>
            </div>
            <div class="text-right">
                <button type="button" class="btn btn-danger btn-sm remove-vaccin">
                    <i class="fa fa-trash"></i> Supprimer
                </button>
            </div>
        </div>
    `;
}

// function genererBlocVaccin(index) {
//     const patientId = $('#drepano_patient_id').val();

//     return `
//         <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-3 antecedents_vaccins_personnels card p-3" data-index="${index}">
//             <input type="hidden" name="antecedentsvac[${index}][id]" value="">
//             <input type="hidden" name="antecedentsvac[${index}][patient_id]" value="${patientId}">

//             <div class="form-group">
//                 <label for="vaccin_${index}">Vaccin</label>
//                 <select id="vaccin_${index}" class="form-control select2 vaccins-select" name="antecedentsvac[${index}][vaccin_id]">
//                     <!-- Options charg√©es dynamiquement -->
//                 </select>
//             </div>

//             <div class="form-group">
//                 <label for="a_jour_${index}">&Agrave; jour ?</label>
//                 <select id="a_jour_${index}" class="form-control" name="antecedentsvac[${index}][a_jour]">
//                     <option value="">--</option>
//                     <option value="1">Oui</option>
//                     <option value="0">Non</option>
//                 </select>
//             </div>

//             <div class="text-right">
//                 <button type="button" class="btn btn-danger btn-sm remove-vaccin">
//                     <i class="fa fa-trash"></i> Supprimer
//                 </button>
//             </div>
//         </div>
//     `;
// }


// Ajout dynamique
window.ajouterAntecedentVaccinPersonnel = function () {
const index = Date.now(); // G√©n√®re un index unique bas√© sur le timestamp
const html = genererBlocVaccin(index);

// Injecter le bloc dans la zone pr√©vue
$('#zone-antecedents_vaccins_personnels').append(html);

// S√©lectionner le nouveau <select> vaccin ajout√© et charger la liste
const $dernierSelect = $(`.antecedents_vaccins_personnels[data-index="${index}"] .vaccins-select`);
chargerListeVaccins($dernierSelect);
};


// Soumission AJAX
$('#form-antecedents-vaccins-personnels').on('submit', function(e) {
    e.preventDefault();

    const form = $(this);
    const formData = form.serialize();

    console.log("Donn√©es envoy√©es :", formData);

    $.ajax({
        url: ROUTE_ANTECEDENTVACCIN_STORE,
        type: 'POST',
        data: formData,
        success: function(response) {
            settingIziToast();

            iziToast.success({
                title: "Succ&egrave;s",
                message: response.message || "Op&eacute;ration r&eacute;ussie !",
                position: "topCenter",
                icon: "fas fa-check",
            });

            const patientId = $('#patient_id').val();
            chargerAntecedentsVaccins(patientId); // Recharger les vaccins aprËs enregistrement

        },

        error: function(xhr) {
            settingIziToast();

            if (xhr.status === 422) {
                let errors = xhr.responseJSON.errors;
                let messages = [];

                for (let field in errors) {
                    messages.push(...errors[field]);
                }

                iziToast.error({
                    title: "Erreurs de validation",
                    message: messages.join('<br>'),
                    position: "topCenter",
                    icon: "fas fa-exclamation-triangle",
                });

            } else {
                console.error("Erreur AJAX :", xhr.responseText);

                iziToast.error({
                    title: "Erreur",
                    message: "Une erreur est survenue lors de l'envoi du formulaire.",
                    position: "topCenter",
                    icon: "fas fa-exclamation-circle",
                });
            }
        }

    });
});


// Suppression dynamique avec gestion de la base de donnÈes
$(document).on('click', '.remove-vaccin', function() {
    const $bloc = $(this).closest('.antecedents_vaccins_personnels');
    const vaccinId = $bloc.find('input[name$="[id]"]').val();

    if (vaccinId) {
        $.ajax({
            url: ROUTE_ANTECEDENTVACCIN_DELETE.replace(':id', vaccinId),
            type: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                $bloc.remove();
                iziToast.success({
                    title: 'Succ&egrave;s',
                    message: 'Vaccin supprim&eacute; avec succ&egrave;s.',
                    position: 'topCenter'
                });
                const patientId = $('#patient_id').val();
                chargerAntecedentsVaccins(patientId);
            },
            error: function(xhr) {
                console.error('Erreur lors de la suppression:', xhr.responseText);
                iziToast.error({
                    title: 'Erreur',
                    message: 'Une erreur est survenue lors de la suppression.',
                    position: 'topCenter'
                });
            }
        });
    } else {
        $bloc.remove();
    }
});


// Charger les antÈcÈdents vaccinaux existants

function chargerAntecedentsVaccins(patientId) {
    if (patientId) {
        $.ajax({
            url: ROUTE_ANTECEDENTVACCIN_GET.replace(':patientId', patientId),
            type: 'GET',
            success: function(response) {
                $('#zone-antecedents_vaccins_personnels').empty();
                if (response.success && response.data.length > 0) {
                    response.data.forEach(function(vaccin, index) {
                        const html = genererBlocVaccin(index, vaccin.id); 
                        $('#zone-antecedents_vaccins_personnels').append(html);
                        const $bloc = $(`.antecedents_vaccins_personnels[data-index="${index}"]`);
                        $bloc.find(`input[name="antecedentsvac[${index}][id]"]`).val(vaccin.id);
                        $bloc.find(`input[name="antecedentsvac[${index}][patient_id]"]`).val(vaccin.patient_id);
                        const $selectVaccin = $bloc.find(`select[name="antecedentsvac[${index}][vaccin_id]"]`);
                        const $selectAJour = $bloc.find(`select[name="antecedentsvac[${index}][a_jour]"]`);
                        chargerListeVaccins($selectVaccin, vaccin.vaccin_id);
                        $selectAJour.val(vaccin.a_jour ? '1' : '0');
                    });
                }
            },
            error: function(xhr) {
                console.error('Erreur lors du chargement des vaccins:', xhr.responseText);
                iziToast.error({
                    title: 'Erreur',
                    message: 'Impossible de charger les antÈcÈdents vaccinaux.',
                    position: 'topCenter'
                });
            }
        });
    }
}
// function chargerAntecedentsVaccins(patientId) {
//     if (patientId) {
//         $.ajax({
//             url: ROUTE_ANTECEDENTVACCIN_GET.replace(':patientId', patientId),
//             type: 'GET',
//             success: function(response) {
//                 $('#zone-antecedents_vaccins_personnels').empty();
//                 if (response.success && response.data.length > 0) {
//                     response.data.forEach(function(vaccin, index) {
//                         const html = genererBlocVaccin(index);
//                         $('#zone-antecedents_vaccins_personnels').append(html);
//                         const $bloc = $(`.antecedents_vaccins_personnels[data-index="${index}"]`);
//                         $bloc.find(`input[name="antecedentsvac[${index}][id]"]`).val(vaccin.id);
//                         $bloc.find(`input[name="antecedentsvac[${index}][patient_id]"]`).val(vaccin.patient_id);
//                         const $selectVaccin = $bloc.find(`select[name="antecedentsvac[${index}][vaccin_id]"]`);
//                         const $selectAJour = $bloc.find(`select[name="antecedentsvac[${index}][a_jour]"]`);
//                         chargerListeVaccins($selectVaccin, vaccin.vaccin_id);
//                         $selectAJour.val(vaccin.a_jour ? '1' : '0');
//                     });
//                 }
//             },
//             error: function(xhr) {
//                 console.error('Erreur lors du chargement des vaccins:', xhr.responseText);
//                 iziToast.error({
//                     title: 'Erreur',
//                     message: 'Impossible de charger les antÈcÈdents vaccinaux.',
//                     position: 'topCenter'
//                 });
//             }
//         });
//     }
// }



//Gestion des blocs pour les ant√©c√©dents allergiques
//Gestion des blocs pour les ant√©c√©dents allergiques

// Affiche ou masque le bloc de formulaire

$(document).ready(function () {
    const patientId = $('#allergie_patient_id').val();
    chargerAllergies(patientId); // Charger les allergies existantes au dÈmarrage
});

 
// GÈnÈrateur  d'antÈcÈdent allergique avec le bouton supprimer

function genererBlocAllergie(index) {
    const patientId = $('#allergie_patient_id').val();

    return `
        <div class="row antecedents_allergiques_personnels mb-3" data-index="${index}">
            <input type="hidden" name="antecedentsallergie[${index}][id]" value="">
            <input type="hidden" name="antecedentsallergie[${index}][patient_id]" value="${patientId}">

            <div class="form-group col-md-3">
                <label>Cat&eacute;gorie d'allergie</label>
                <div class="selectgroup w-100">
                    <select class="form-control select2 categorie_allergies-select" name="antecedentsallergie[${index}][categorie_allergies_id]" data-index="${index}">
                        
                    </select>
                </div>
            </div>

            <div class="form-group col-md-4 d-none allergies-checkbox-group" data-index="${index}">
                <label>Allergies</label>
                <div class="allergies-checkbox-container"></div>
                <div class="text-danger d-none error-allergies">Veuillez s&eacute;lectionner au moins une allergie.</div>
            </div>

            <div class="form-group col-md-3 d-none details-group" data-index="${index}">
                <label>D&eacute;tails</label>
                <input type="text" class="form-control details-input" name="antecedentsallergie[${index}][details]" placeholder="Pr&eacute;cisez l'allergie">
                <div class="text-danger d-none error-details">Veuillez prÈciser l'allergie.</div>
            </div>

            <div class="form-group col-md-1 d-flex align-items-end">
                <button type="button" class="btn btn-danger btn-sm remove-allergie">
                    <i class="fa fa-trash"></i>
                </button>
            </div>
        </div>
    `;
}


// Ajout dynamique
window.ajouterAntecedentAllergiePersonnel = function () {
    const index = Date.now(); // Index unique basÈ sur le timestamp
    const html = genererBlocAllergie(index);

    $('#zone-antecedents_allergiques_personnels').append(html);

    // Charger la liste des catÈgories pour le nouveau select
    const $dernierSelect = $(`.antecedents_allergiques_personnels[data-index="${index}"] .categorie_allergies-select`);
    chargerListeCategorieAllergies($dernierSelect);

    // Initialiser select2
    $dernierSelect.select2({ width: '100%' });
};

// Suppression dynamique d'un bloc ant√©c√©dent allergique
$(document).on('click', '.remove-allergie', function () {
    $(this).closest('.antecedents_allergiques_personnels').remove();
}); 

                
// Validation du formulaire avant soumission

$('#form-antecedents-allergiques-personnels').on('submit', function (e) {
    e.preventDefault();

    let form = $(this);
    let formData = form.serialize();

    $.ajax({
        url: form.attr('action'),
        type: form.attr('method'),
        data: formData,
        dataType: 'json',
        beforeSend: function () {
            form.find('button[type="submit"]').prop('disabled', true);
        },
        success: function (response) {
            settingIziToast();

            if (response.status === 'success') {
                iziToast.success({
                    title: 'Succ&egrave;s',
                    message: response.message,
                    position: 'topCenter'
                });

                afficherAllergies(response.allergies); // ? on affiche directement les donnÈes
            } else {
                iziToast.error({
                    title: 'Erreur',
                    message: response.message,
                    position: 'topCenter'
                });
            }

            form.find('button[type="submit"]').prop('disabled', false);
        },
        error: function (xhr) {
            settingIziToast();
            iziToast.error({
                title: 'Erreur',
                message: xhr.responseJSON?.message || 'Une erreur est survenue.',
                position: 'topCenter'
            });
            form.find('button[type="submit"]').prop('disabled', false);
        }
    });
});


function afficherAllergies(allergies) {
    let container = $('#zone-antecedents_allergiques_personnels');
    container.empty();

    if (!allergies || allergies.length === 0) {
        container.append('<p class="text-muted">Aucune allergie enregistr&eacute;e.</p>');
    } else {
        let list = $('<ul class="list-group"></ul>');
        allergies.forEach(a => {
            let item = `<li class="list-group-item">
                <strong>${a.categorie} :</strong> ${a.allergie}
                ${a.details ? `<em>(${a.details})</em>` : ''}
            </li>`;
            list.append(item);
        });
        container.append(list);
    }
}

function chargerAllergies(patientId) {
    $.ajax({
        url:  routeAllergiesPatient.replace(':id', patientId),
        type: 'GET',
        dataType: 'json',
        success: function(response) {
            if (response.status === 'success') {
                afficherAllergies(response.data);
            } else {
                afficherAllergies([]);
            }
        },
        error: function() {
            afficherAllergies([]);
        }
    });
}





//Gestion des blocs pour les ant√©c√©dents familiaux
//Gestion des blocs pour les ant√©c√©dents familiaux

            
            function genererBlocAntecedentFamilial(index) {
                const patientId = $('#drepano_patient_id').val();
    
                return `
                    <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-3 antecedents_medicaux_familial" data-index="${index}">
                        <input type="hidden" name="antecedents[${index}][id]" value="">
                        <input type="hidden" name="antecedents[${index}][patient_id]" value="${patientId}">
                        <label>Maladie</label>
                        <div class="d-flex">
                       <div class="selectgroup w-100">
                       <select class="form-control select2 maladies-select" name="antecedents[${index}][maladie_id]" data-index="${index}">
                       </select>
                        </div>
                            <button type="button" class="btn btn-danger btn-sm remove-antecedentfamilial">
                                <i class="fa fa-trash"></i>
                            </button>
                        </div>
                    </div>
                `;
            }

                            // Ajout dynamique
                window.ajouterAntecedentMedicalfamilial = function () {
                    const index = Date.now();
                    const html = genererBlocAntecedentFamilial(index);
                    $('#zone-antecedents_medicaux_familial').append(html);
                        // S√©lectionner le nouveau <select> maladies ajout√© et charger la liste
                    const $dernierSelect = $(`.antecedents_medicaux_familial[data-index="${index}"] .maladies-select`);
                    chargerListeMaladies($dernierSelect);
                };

                // Suppression dynamique

                $(document).on('click', '.remove-antecedentfamilial', function() {
                    const $bloc = $(this).closest('.antecedents_medicaux_familial');
                    const antecedentId = $bloc.find('input[name$="[id]"]').val();
                
                    if (antecedentId) {
                        $.ajax({
                            url: routeDeleteAntecedentF.replace(':id', antecedentId),
                            type: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            success: function(response) {
                                $bloc.remove();
                                iziToast.success({
                                    title: 'Succ&egrave;s',
                                    message: 'Ant&eacute;c&eacute;dent familial supprim&eacute; avec succ&egrave;s.',
                                    position: 'topCenter'
                                });
                                // Recharger les antÈcÈdents aprËs la suppression
                                const patientId = $('#patient_id').val();
                                chargerAntecedentsMedicauxFamiliaux(patientId);
                            },
                            error: function(xhr) {
                                console.error('Erreur lors de la suppression:', xhr.responseText);
                                iziToast.error({
                                    title: 'Erreur',
                                    message: 'Une erreur est survenue lors de la suppression.',
                                    position: 'topCenter'
                                });
                            }
                        });
                    } else {
                        $bloc.remove();
                    }
                });


        // Soumission AJAX
        $('#form-antecedents-medicaux-familial').on('submit', function(e) {
            e.preventDefault();

            const form = $(this);
            const formData = form.serialize();

            console.log("Donn√©es envoy√©es :", formData);

            $.ajax({
                url: ROUTE_ANTECEDENTFAMILIAL_STORE,
                type: 'POST',
                data: formData,
                success: function(response) {
                    settingIziToast();

                    iziToast.success({
                        title: "Succ&egrave;s",
                        message: response.message || "Op&eacute;ration r&eacute;ussie !",
                        position: "topCenter",
                        icon: "fas fa-check",
                    });

            // Recharger les antÈcÈdents aprËs l'enregistrement
            const patientId = $('#patient_id').val();
            chargerAntecedentsMedicauxFamiliaux(patientId);
                },

                error: function(xhr) {
                    settingIziToast();

                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;
                        let messages = [];

                        for (let field in errors) {
                            messages.push(...errors[field]);
                        }

                        iziToast.error({
                            title: "Erreurs de validation",
                            message: messages.join('<br>'),
                            position: "topCenter",
                            icon: "fas fa-exclamation-triangle",
                        });

                    } else {
                        console.error("Erreur AJAX :", xhr.responseText);

                        iziToast.error({
                            title: "Erreur",
                            message: "Une erreur est survenue lors de l'envoi du formulaire.",
                            position: "topCenter",
                            icon: "fas fa-exclamation-circle",
                        });
                    }
                }

            });
        });

// Fonction pour charger les antÈcÈdents mÈdicaux familiaux
function chargerAntecedentsMedicauxFamiliaux(patientId) {
    if (patientId) {
        $.ajax({
            url: routeAntecedentsF.replace(':id', patientId), // Route pour rÈcupÈrer les antÈcÈdents familiaux
            type: 'GET',
            success: function(response) {
                // Vider la zone avant d'ajouter les blocs
                $('#zone-antecedents_medicaux_familial').empty();

                if (response.success && response.data.length > 0) {
                    // Parcourir les antÈcÈdents et les ajouter dynamiquement
                    response.data.forEach(function(antecedent, index) {
                        const html = genererBlocAntecedentFamilial(index);
                        $('#zone-antecedents_medicaux_familial').append(html);

                        // PrÈ-remplir les champs
                        const $bloc = $(`.antecedents_medicaux_familial[data-index="${index}"]`);
                        $bloc.find(`input[name="antecedents[${index}][id]"]`).val(antecedent.id);
                        $bloc.find(`input[name="antecedents[${index}][patient_id]"]`).val(antecedent.patient_id);

                        // Charger la liste des maladies et sÈlectionner la bonne
                        const $selectMaladie = $bloc.find(`select[name="antecedents[${index}][maladie_id]"]`);
                        chargerListeMaladies($selectMaladie, antecedent.maladie_id);
                    });
                }
            },
            error: function(xhr) {
                console.error('Erreur lors du chargement des antÈcÈdents familiaux:', xhr.responseText);
                iziToast.error({
                    title: 'Erreur',
                    message: 'Impossible de charger les ant&eacute;c&eacute;dents familiaux.',
                    position: 'topCenter'
                });
            }
        });
    }
}

// Appeler la fonction au chargement de la page
$(document).ready(function() {
    const patientId = $('#patient_id').val();
    chargerAntecedentsMedicauxFamiliaux(patientId);
});
        


function titleHeadMotif(){ $('.motif-class')[0].click(); }

function toggleDiagnosticButtons() {
    const id = $('#id-to-edit').val();

    if (id) {
        $('#btn-create-diagnostic').hide(); // cacher "valider"
        $('#btn-update-diagnostic').show(); // montrer "metre √É¬† jour"
    } else {
        $('#btn-create-diagnostic').show(); // montrer "validr"
        $('#btn-update-diagnostic').hide(); // cacher "mtre √É¬† jour"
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
            emptyTable:     "Aucune donn√©e disponible",
            paginate: {
                first:      "Premier",
                previous:   "Pr&eacute;c&eacute;dent",
                next:       "Suivant",
                last:       "Dernier"
            },
            // aria: {
            //     sortAscending:  ": activer pour trier la colonne par ordre croissant",
            //     sortDescending: ": activer pour trier la colonne par ordre d√É¬©croissant"
            // }
        },
        ordering: false, //Desactiver le tri (l'ordronnement) de la liste

        processing: true, //cacher ou afficher l'image indiquant le chargement de la liste
        serverSide: true, //rafraichir √É¬† nouveau
        destroy: true, //D√É¬©truit l'objet pour qu'on puisse le recr√É¬©er √É¬† nouveau
        ajax: route('consultations.index', 0),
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
    // $("#circonstance_diagnostic_id").attr('disabled', false);
    // $("#type_manifestation_id").attr('disabled', false);
    // $("#siege_id").attr('disabled', false);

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
}



// Soumission AJAX pour l'enregistrement des antÈcÈdents GYNECO OBSTRICALS

$('#form-antecedents-gyneco-obstricals').on('submit', function(e) {
    e.preventDefault();

    const form = $(this);
    const formData = form.serialize();

    console.log("Donn√©es envoy√©es :", formData);

    $.ajax({
        url: ROUTE_ANTECEDENTGYNECO_STORE,
        type: 'POST',
        data: formData,
        success: function(response) {
            settingIziToast();

            iziToast.success({
                title: "Succ&egrave;s",
                message: response.message || "Op&eacute;ration r&eacute;ussie !",
                position: "topCenter",
                icon: "fas fa-check",
            });

        },

        error: function(xhr) {
            settingIziToast();

            if (xhr.status === 422) {
                let errors = xhr.responseJSON.errors;
                let messages = [];

                for (let field in errors) {
                    messages.push(...errors[field]);
                }

                iziToast.error({
                    title: "Erreurs de validation",
                    message: messages.join('<br>'),
                    position: "topCenter",
                    icon: "fas fa-exclamation-triangle",
                });

            } else {
                console.error("Erreur AJAX :", xhr.responseText);

                iziToast.error({
                    title: "Erreur",
                    message: "Une erreur est survenue lors de l'envoi du formulaire.",
                    position: "topCenter",
                    icon: "fas fa-exclamation-circle",
                });
            }
        }

    });
});


// Soumission AJAX pour l'enregistrement des antÈcÈdents cvo

$('#form-antecedents-cvos').on('submit', function(e) {
    e.preventDefault();

    const form = $(this);
    const formData = form.serialize();

    console.log("Donn√©es envoy√©es :", formData);

    $.ajax({
        url: ROUTE_ANTECEDENTCVO_STORE,
        type: 'POST',
        data: formData,
        success: function(response) {
            settingIziToast();

            iziToast.success({
                title: "Succ&egrave;s",
                message: response.message || "Op&eacute;ration r&eacute;ussie !",
                position: "topCenter",
                icon: "fas fa-check",
            });

        },

        error: function(xhr) {
            settingIziToast();

            if (xhr.status === 422) {
                let errors = xhr.responseJSON.errors;
                let messages = [];

                for (let field in errors) {
                    messages.push(...errors[field]);
                }

                iziToast.error({
                    title: "Erreurs de validation",
                    message: messages.join('<br>'),
                    position: "topCenter",
                    icon: "fas fa-exclamation-triangle",
                });

            } else {
                console.error("Erreur AJAX :", xhr.responseText);

                iziToast.error({
                    title: "Erreur",
                    message: "Une erreur est survenue lors de l'envoi du formulaire.",
                    position: "topCenter",
                    icon: "fas fa-exclamation-circle",
                });
            }
        }

    });
});

// Soumission AJAX pour l'enregistrement des antÈcÈdents transfusion

$('#form-antecedents-transfusion').on('submit', function(e) {
    e.preventDefault();

    const form = $(this);
    const formData = form.serialize();

    console.log("Donn√©es envoy√©es :", formData);

    $.ajax({
        url: ROUTE_ANTECEDENTTRANSFUSION_STORE,
        type: 'POST',
        data: formData,
        success: function(response) {
            settingIziToast();

            iziToast.success({
                title: "Succ&egrave;s",
                message: response.message || "Op&eacute;ration r&eacute;ussie !",
                position: "topCenter",
                icon: "fas fa-check",
            });

        },

        error: function(xhr) {
            settingIziToast();

            if (xhr.status === 422) {
                let errors = xhr.responseJSON.errors;
                let messages = [];

                for (let field in errors) {
                    messages.push(...errors[field]);
                }

                iziToast.error({
                    title: "Erreurs de validation",
                    message: messages.join('<br>'),
                    position: "topCenter",
                    icon: "fas fa-exclamation-triangle",
                });

            } else {
                console.error("Erreur AJAX :", xhr.responseText);

                iziToast.error({
                    title: "Erreur",
                    message: "Une erreur est survenue lors de l'envoi du formulaire.",
                    position: "topCenter",
                    icon: "fas fa-exclamation-circle",
                });
            }
        }

    });
});


// Soumission AJAX pour l'enregistrement des antÈcÈdents hospitalisations

$('#form-antecedents-hospitalisation').on('submit', function(e) {
    e.preventDefault();

    const form = $(this);
    const formData = form.serialize();

    console.log("Donn√©es envoy√©es :", formData);

    $.ajax({
        url: ROUTE_ANTECEDENTHOSPITALISATION_STORE,
        type: 'POST',
        data: formData,
        success: function(response) {
            settingIziToast();

            iziToast.success({
                title: "Succ&egrave;s",
                message: response.message || "Op&eacute;ration r&eacute;ussie !",
                position: "topCenter",
                icon: "fas fa-check",
            });

        },

        error: function(xhr) {
            settingIziToast();

            if (xhr.status === 422) {
                let errors = xhr.responseJSON.errors;
                let messages = [];

                for (let field in errors) {
                    messages.push(...errors[field]);
                }

                iziToast.error({
                    title: "Erreurs de validation",
                    message: messages.join('<br>'),
                    position: "topCenter",
                    icon: "fas fa-exclamation-triangle",
                });

            } else {
                console.error("Erreur AJAX :", xhr.responseText);

                iziToast.error({
                    title: "Erreur",
                    message: "Une erreur est survenue lors de l'envoi du formulaire.",
                    position: "topCenter",
                    icon: "fas fa-exclamation-circle",
                });
            }
        }

    });
});


function chargerAntecedents(patient_id) {
    if (!patient_id) {
        console.error('Erreur : patient_id est indÈfini ou vide');
        return;
    }

    var url = routeAntecedentsm.replace(':id', patient_id);
    console.log('URL de la requÍte:', url);

    $.ajax({
        url: url,
        type: "GET",
        cache: false,
        success: function(response) {
            console.log('RÈponse du serveur:', response);
            if (response.success) {
                // AntÈcÈdent gynÈco
                if (response.gyneco) {
                    console.log('DonnÈes gynÈco:', response.gyneco);
                    $("#nb_grossesse").val(response.gyneco.nb_grossesse);  
                    $("#parite").val(response.gyneco.parite);
                    $("#nb_enfants_vivants").val(response.gyneco.nb_enfants_vivants);
                    $("#nb_enfants_decedes").val(response.gyneco.nb_enfants_decedes);
                    $("#nb_fausses_couches").val(response.gyneco.nb_fausses_couches);  
                    $("#nb_avortements").val(response.gyneco.nb_avortements); 
                    $("#age_menarche").val(response.gyneco.age_menarche);
                } else {
                    console.warn('Aucune donnÈe gynÈco trouvÈe');
                }

                // AntÈcÈdent CVO
                if (response.cvo) {
                    console.log('DonnÈes CVO:', response.cvo);
                    $("#nb_cvo").val(response.cvo.nb_cvo);
                    $("#date_derniere_cvo").val(response.cvo.date_derniere_cvo || '');
                    $("#note_antecedent_cvo").val(response.cvo.note_antecedent_cvo || '');
                } else {
                    console.warn('Aucune donnÈe CVO trouvÈe');
                }

                // AntÈcÈdent Transfusion
                if (response.transfusion) {
                    console.log('DonnÈes transfusion:', response.transfusion);
                    
                    
                    $("#transfusion_globules_rouges, #transfusion_plasma, #transfusion_plaquettes, #transfusion_sang_total, #transfusion_cryoprecipite").prop("checked", false);
                    
                    $("#nb_transfusion").val(response.transfusion.nb_transfusion);  
                    $("#date_derniere_transfusion").val(response.transfusion.date_derniere_transfusion || '');  

                    $("#transfusion_globules_rouges").val(response.transfusion.transfusion_globules_rouges ? "1" : "0");
                    $("#transfusion_plasma").val(response.transfusion.transfusion_plasma ? "1" : "0");
                    $("#transfusion_plaquettes").val(response.transfusion.transfusion_plaquettes ? "1" : "0");
                    $("#transfusion_sang_total").val(response.transfusion.transfusion_sang_total ? "1" : "0");
                    $("#transfusion_cryoprecipite").val(response.transfusion.transfusion_cryoprecipite ? "1" : "0");
                    $("#note_antecedent_transfusion").val(response.transfusion.note_antecedent_transfusion || '');
                } else {
                    console.warn('Aucune donnÈe transfusion trouvÈe');
                }

                // AntÈcÈdent Hospitalisation
                if (response.hospitalisation) {
                    console.log('DonnÈes hospitalisation:', response.hospitalisation);
                    $("#nb_hospitalisation").val(response.hospitalisation.nb_hospitalisation);
                    $("#date_derniere_hospitalisation").val(response.hospitalisation.date_derniere_hospitalisation || '');
                    $("#note_antecedent_hospitalisation").val(response.hospitalisation.note_antecedent_hospitalisation || '');
                } else {
                    console.warn('Aucune donnÈe hospitalisation trouvÈe');
                }
            } else {
                console.error('Erreur dans la rÈponse:', response.message);
                alert('Erreur : ' + response.message);
            }
        },
        error: function(jqXHR, textStatus, errorThrown) {
            console.error('Erreur AJAX:', textStatus, errorThrown);
            alert("Erreur lors du chargement des antÈcÈdents : " + textStatus);
        }
    });
}


// function chargerAntecedents(patient_id) {
//     $.ajax({
//         url:routeAntecedentsm.replace(':id', patientId),
//         type: "GET",
//         success: function(response) {
//             if (response.success) {
//                 // ===== AntÈcÈdent gynÈco =====
//                 if (response.gyneco) {
//                     $("#nb_grossesse").val(response.gyneco.nb_grossesse);
//                     $("#parite").val(response.gyneco.parite);
//                     $("#nb_enfants_vivants").val(response.gyneco.nb_enfants_vivants);
//                     $("#nb_enfants_decedes").val(response.gyneco.nb_enfants_decedes);
//                     $("#nb_fausses_couches").val(response.gyneco.nb_fausses_couches);
//                     $("#nb_avortements").val(response.gyneco.nb_avortements);
//                     $("#age_menarche").val(response.gyneco.age_menarche);
//                 }

//                 // ===== AntÈcÈdent CVO =====
//                 if (response.cvo) {
//                     $("#nb_cvo").val(response.cvo.nb_cvo);
//                     $("#date_derniere_cvo").val(response.cvo.date_derniere_cvo);
//                     $("#note_antecedent_cvo").val(response.cvo.note_antecedent_cvo);
//                 }

//                 // ===== AntÈcÈdent Transfusion =====
//                 if (response.transfusion) {
//                     $("#nb_transfusion").val(response.transfusion.nb_transfusion);
//                     $("#date_derniere_transfusion").val(response.transfusion.date_derniere_transfusion);
//                     $("#transfusion_globules_rouges").prop("checked", response.transfusion.transfusion_globules_rouges);
//                     $("#transfusion_plasma").prop("checked", response.transfusion.transfusion_plasma);
//                     $("#transfusion_plaquettes").prop("checked", response.transfusion.transfusion_plaquettes);
//                     $("#transfusion_sang_total").prop("checked", response.transfusion.transfusion_sang_total);
//                     $("#transfusion_cryoprecipite").prop("checked", response.transfusion.transfusion_cryoprecipite);
//                     $("#note_antecedent_transfusion").val(response.transfusion.note_antecedent_transfusion);
//                 }

//                 // ===== AntÈcÈdent Hospitalisation =====
//                 if (response.hospitalisation) {
//                     $("#nb_hospitalisation").val(response.hospitalisation.nb_hospitalisation);
//                     $("#date_derniere_hospitalisation").val(response.hospitalisation.date_derniere_hospitalisation);
//                     $("#note_antecedent_hospitalisation").val(response.hospitalisation.note_antecedent_hospitalisation);
//                 }
//             }
//         },
//         error: function() {
//             alert("Erreur lors du chargement des antÈcÈdents.");
//         }
//     });
// }


  /**
   * circonstance diagnostic
   */
  $.ajax({
    type: "GET",
    url: route("dossiers.listCirconstanceDiagnostics", 0),
    success: function (data) {
      if (data) {
        $("#circonstance_diagnostic_id").attr("disabled", false);
        console.log(data.listCirconstanceDiagnostics);
        var list = data.listCirconstanceDiagnostics;
        $("#circonstance_diagnostic_id").append("<option></option>");
        $.each(list, function (key, value) {
          $("#circonstance_diagnostic_id").append(
            "<option value='" + value.id + "'>" + value.libelle + "</option>"
          );
        });

        $("#circonstance_diagnostic_id").select2({
            width: '100%'  // tr√®s important
          });

        isListInit = 1;
      } else {
        $("#circonstance_diagnostic_id").attr("disabled", false);
        alert(0);
      }
    },
    error: function (data) {
      console.log("Error:", data);
      $("#circonstance_diagnostic_id").attr("disabled", false);
      alert("Echec listCirconstanceDiagnostics");
    },
  });

  /**
   * Maladies
   */


  
function chargerListeMaladies(selectElement, selectedMaladieId = null) {
    $.ajax({
        type: "GET",
        url: route("dossiers.listMaladies", 0),
        success: function (data) {
            if (data && data.listMaladies) {
                var list = data.listMaladies;
                selectElement.empty(); // Vider le select avant d'ajouter les options
                selectElement.append("<option value=''>-- S&eacute;lectionner --</option>");
                
                // Ajouter chaque maladie comme option
                $.each(list, function (key, value) {
                    const isSelected = value.id == selectedMaladieId ? "selected" : "";
                    selectElement.append(
                        `<option value="${value.id}" ${isSelected}>${value.nom_maladies}</option>`
                    );
                });

                // Initialiser Select2
                selectElement.select2({ width: '100%' });
            } else {
                alert("Liste vide");
            }
        },
        error: function () {
            alert("Erreur lors du chargement des maladies");
        }
    });
}

  /**
   * Chirurgies
   */

  function chargerListeChirurgies(selectElement, selectedId = null) {
    $.ajax({
        type: "GET",
        url: route("dossiers.listChirurgies", 0),
        success: function (data) {
            if (data && data.listChirurgies) {
                var list = data.listChirurgies;

                // Vider le select
                selectElement.empty();
                selectElement.append("<option value=''>-- S&eacute;lectionner --</option>");

                // Ajouter les options
                $.each(list, function (key, value) {
                    const isSelected = value.id == selectedId ? 'selected' : '';
                    selectElement.append(
                        `<option value="${value.id}" ${isSelected}>${value.nom_chirurgie}</option>`
                    );
                });

                // Initialiser Select2
                selectElement.select2({ width: '100%' });

                if (selectedId) {
                    selectElement.val(selectedId).trigger('change');
                }
            } else {
                console.error("Liste des chirurgies vide");
                iziToast.error({
                    title: "Erreur",
                    message: "Liste des chirurgies vide",
                    position: "topCenter"
                });
            }
        },
        error: function (xhr) {
            console.error("Erreur AJAX:", xhr.responseText);
            iziToast.error({
                title: "Erreur",
                message: "Erreur lors du chargement des antÈcÈdents chirurgicaux",
                position: "topCenter"
            });
        }
    });
}



    /**
   * Traitements
   */

    function chargerListeTraitements(selectElement, selectedId = null) {
        $.ajax({
            type: "GET",
            url: route("dossiers.listTraitements", 0),
            success: function (data) {
                if (data && data.listTraitements) {
                    var list = data.listTraitements;
    
                    // Vider le select
                    selectElement.empty();
                    selectElement.append("<option value=''>-- S&eacute;lectionner --</option>");
    
                    // Ajouter les options
                    $.each(list, function (key, value) {
                        const isSelected = value.id == selectedId ? 'selected' : '';
                        selectElement.append(
                            `<option value="${value.id}" ${isSelected}>${value.nom_traitement}</option>`
                        );
                    });
    
                    // Initialiser Select2
                    selectElement.select2({ width: '100%' });
    
                    if (selectedId) {
                        selectElement.val(selectedId).trigger('change');
                    }
                } else {
                    console.error("Liste des traitements vide");
                    iziToast.error({
                        title: "Erreur",
                        message: "Liste des traitements vide",
                        position: "topCenter"
                    });
                }
            },
            error: function (xhr) {
                console.error("Erreur AJAX:", xhr.responseText);
                iziToast.error({
                    title: "Erreur",
                    message: "Erreur lors du chargement des antÈcÈdents traitements",
                    position: "topCenter"
                });
            }
        });
    }

 /**
   * Vaccins
   */


 function chargerListeVaccins(selectElement, selectedVaccinId = null) {
    $.ajax({
        type: "GET",
        url: route("dossiers.listVaccins", 0),
        success: function (data) {
            console.log('RÈponse de dossiers.listVaccins:', data); // DÈbogage
            if (data && data.listVaccins) {
                var list = data.listVaccins;
                selectElement.empty(); // Vider le select avant de le remplir
                selectElement.append("<option value=''>-- S&eacute;lectionner --</option>");
                $.each(list, function (key, value) {
                    const isSelected = value.id == selectedVaccinId ? "selected" : "";
                    selectElement.append(
                        `<option value="${value.id}" ${isSelected}>${value.nom_vaccin}</option>`
                    );
                });
                selectElement.select2({ width: '100%' });
                if (selectedVaccinId) {
                    selectElement.val(selectedVaccinId).trigger('change'); // Forcer la prÈ-sÈlection
                }
            } else {
                console.warn('Aucun vaccin trouvÈ dans la rÈponse');
                iziToast.error({
                    title: 'Erreur',
                    message: 'Aucun vaccin trouvÈ dans la rÈponse.',
                    position: 'topCenter'
                });
            }
        },
        error: function (xhr) {
            console.error('Erreur lors du chargement des vaccins:', xhr.responseText);
            iziToast.error({
                title: 'Erreur',
                message: 'Impossible de charger la liste des vaccins.',
                position: 'topCenter'
            });
        }
    });
}

 
  function chargerListeCategorieAllergies(selectElement) {
    $.ajax({
        type: "GET",
        url: routeListCategorieAllergies,
        success: function (data) {
            if (data && data.listCategorieAllergies) {
                selectElement.append("<option value=''>-- S&eacute;lectionner --</option>");
                $.each(data.listCategorieAllergies, function (key, value) {
                    selectElement.append(
                        "<option value='" + value.id + "'>" + value.nom_categorie + "</option>"
                    );
                });
                selectElement.select2({ width: '100%' });
            } else {
                alert("Liste des catÈgories vide");
            }
        },
        error: function () {
            alert("Erreur lors du chargement des catÈgories d'allergies");
        }
    });
}


// Charger les allergies pour une catÈgorie sÈlectionnÈe
$(document).on('change', '.categorie_allergies-select', function () {
    const $select = $(this);
    const categoryId = $select.val();
    const index = $select.data('index');
    const $checkboxGroup = $(`.antecedents_allergiques_personnels[data-index="${index}"] .allergies-checkbox-group`);
    const $checkboxContainer = $checkboxGroup.find('.allergies-checkbox-container');
    const $detailsGroup = $(`.antecedents_allergiques_personnels[data-index="${index}"] .details-group`);
    const $detailsInput = $detailsGroup.find('.details-input');

    $checkboxContainer.empty();
    $checkboxGroup.addClass('d-none');
    $detailsGroup.addClass('d-none');
    $detailsInput.val('');

    if (categoryId) {
        $.ajax({
            type: "GET",
            url: routeListAllergies.replace(':id', categoryId),
            success: function (data) {
                if (data && data.listAllergies) {
                    $checkboxGroup.removeClass('d-none');
                    $.each(data.listAllergies, function (key, value) {
                        const checkboxHtml = `
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="antecedentsallergie[${index}][allergies][]" value="${value.id}" id="allergie-${index}-${value.id}" ${value.est_autre ? 'data-other="true"' : ''}>
                                <label class="form-check-label" for="allergie-${index}-${value.id}">${value.nom_allergie}</label>
                            </div>
                        `;
                        $checkboxContainer.append(checkboxHtml);
                    });

                    // GÈrer l'affichage du champ dÈtails
                    $checkboxContainer.find('input[type="checkbox"]').on('change', function () {
                        const $checkedBoxes = $checkboxContainer.find('input[type="checkbox"]:checked');
                        const hasOther = $checkedBoxes.toArray().some(cb => cb.dataset.other === 'true');
                        if (hasOther) {
                            $detailsGroup.removeClass('d-none');
                            $detailsInput.prop('required', true);
                        } else {
                            $detailsGroup.addClass('d-none');
                            $detailsInput.prop('required', false).val('');
                        }
                    });
                } else {
                    alert("Aucune allergie trouvÈe pour cette catÈgorie");
                }
            },
            error: function () {
                alert("Erreur lors du chargement des allergies");
            }
        });
    }
});


  /**
   * Complications
   */

  function chargerListeComplications(selectElement, selectedId = null) {
    $.ajax({
        type: "GET",
        url: route("dossiers.listComplications", 0),
        success: function (data) {
            if (data && data.listComplications) {
                var list = data.listComplications;

                // Vider le select
                selectElement.empty();
                selectElement.append("<option value=''>-- S&eacute;lectionner --</option>");

                // Ajouter les options
                $.each(list, function (key, value) {
                    const isSelected = value.id == selectedId ? 'selected' : '';
                    selectElement.append(
                        `<option value="${value.id}" ${isSelected}>${value.nom_complication}</option>`
                    );
                });

                // Initialiser Select2
                selectElement.select2({ width: '100%' });

                if (selectedId) {
                    selectElement.val(selectedId).trigger('change');
                }
            } else {
                console.error("Liste des complications vide");
                iziToast.error({
                    title: "Erreur",
                    message: "Liste des complications vide",
                    position: "topCenter"
                });
            }
        },
        error: function (xhr) {
            console.error("Erreur AJAX:", xhr.responseText);
            iziToast.error({
                title: "Erreur",
                message: "Erreur lors du chargement des antÈcÈdents complications",
                position: "topCenter"
            });
        }
    });
}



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
                    $("#type_sdm_id").select2({
                    width: '100%'  // tr√®s important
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
 * Type SDM
 */
        $.ajax({
            type:"GET",
            url: route('dossiers.listTypeSdm', 0),
            success: function (data) {
                if(data){
                    $("#edit_type_sdm_id").attr('disabled', false);
                    console.log(data.listTypeSdm);
                    var list = data.listTypeSdm;
                    $("#edit_type_sdm_id").append("<option></option>");
                    $.each(list, function(key,value){
                        $("#edit_type_sdm_id").append("<option value='"+value.id+"'>"+value.nom_type_sdm+"</option>");
                    });
                    $("#edit_type_sdm_id").select2({
                    width: '100%'  // tr√®s important
                    });
    
                }else{
                    $("#edit_type_sdm_id").attr('disabled', false);
                    alert(0);
                }
            },
            error: function (data) {
                console.log('Error:', data);
                $("#edit_type_sdm_id").attr('disabled', false);
                alert('Echec listTypeSdm');
            }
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

function chargerInfosConsultation(id) {
    $.get(route('consultations.editInfosConsultation', id), function(response) {
        if (response.success) {
            // Champs g√É¬©n√É¬©raux
            $('#consultation_id').val(response.consultation_id);
            //$('#btnImprimerOrdonnance').attr('href', `/consultations/${response.consultation_id}/ordonnance`);
            $('#btnImprimerOrdonnance').attr('href', `${BASE_URL}/consultations/${response.consultation_id}/ordonnance`);
            console.log($('#btnImprimerOrdonnance').attr('href'));

            $('#patient_id').val(response.patient_id);
            $('#admission_id').val(response.admission_id);
            $('#id-to-edit').val(response.diagnostic?.id ?? '');
            // $('#diagnostic_id').val(response.diagnostic_id);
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

            // Circonstance diagnostic
            if (response.circonstance_diagnostic_id) {
                $('#circonstance_diagnostic_id').val(response.circonstance_diagnostic_id).trigger('change');

                // Si "Autre" (id = 7), on montre le champ et on met la valeur
                if (parseInt(response.circonstance_diagnostic_id) === 7) {
                    $('#autre_circonstance_group').show();
                    $('#autre_circonstance_diagnostic').val(response.autre_circonstance_diagnostic || '');
                } else {
                    $('#autre_circonstance_group').hide();
                    $('#autre_circonstance_diagnostic').val('');
                }
            }
                // Etat gÈnÈral
                if (response.etat_general) {
                    $('#paleur').prop('checked', response.etat_general.paleur == 1);
                    $('#icteur').prop('checked', response.etat_general.icteur == 1);
                    $('#cvo').prop('checked', response.etat_general.cvo == 1);
                    $('#fievre').prop('checked', response.etat_general.fievre == 1);
                    $('#splenomegalie').prop('checked', response.etat_general.splenomegalie == 1);
                    $('#hepatomegalie').prop('checked', response.etat_general.hepatomegalie == 1);
                } else {
               // si aucun Ètat gÈnÈral enregistrÈ encore => dÈcocher tout
                    $('#paleur, #icteur, #cvo, #fievre, #splenomegalie, #hepatomegalie').prop('checked', false);
                }

                // Examen Physique
                    $('#libelle').val(response.examen_physique?.libelle || '');

                // Examen HÈmogramme
                    $('#date_hemogramme').val(response.hemogramme?.date_hemogramme || '');
                    $('#hb').val(response.hemogramme?.hb || '');
                    $('#ccmh').val(response.hemogramme?.ccmh || '');
                    $('#tcmh').val(response.hemogramme?.tcmh || '');
                    $('#gr').val(response.hemogramme?.gr || '');
                    $('#gb').val(response.hemogramme?.gb || '');
                    $('#pnnva').val(response.hemogramme?.pnnva || '');
                    $('#pnn').val(response.hemogramme?.pnn || '');
                    $('#vgm').val(response.hemogramme?.vgm || '');
                    $('#taux_reticylocytes').val(response.hemogramme?.taux_reticylocytes || '');
                    $('#pl').val(response.hemogramme?.pl || '');

                // Examen ElectrophorËse
                    $('#date_electrophorese').val(response.electrophorese?.date_electrophorese || '');
                    $('#hbs').val(response.electrophorese?.hbs || '');
                    $('#hbc').val(response.electrophorese?.hbc || '');
                    $('#hba1').val(response.electrophorese?.hba1 || '');
                    $('#hba2').val(response.electrophorese?.hba2 || '');
                    $('#hbf').val(response.electrophorese?.hbf || '');
                    $('#conclusion_electrophorese').val(response.electrophorese?.conclusion_electrophorese || '');

                // Examen Transaminase
                    $('#date_transaminase').val(response.transaminase?.date_transaminase || '');
                    $('#asat').val(response.transaminase?.asat || '');
                    $('#alat').val(response.transaminase?.alat || '');
                    
                // Examen Microalbuminurie
                    $('#date_microalbuminurie').val(response.microalbuminurie?.date_microalbuminurie || '');
                    $('#uree').val(response.microalbuminurie?.uree || '');
                    $('#creatine').val(response.microalbuminurie?.creatine || '');

                // Examen Microalbuminurie
                    $('#date_ferritinemie').val(response.ferritinemie?.date_ferritinemie || '');
                    $('#ferritine').val(response.ferritinemie?.ferritine || '');

                // Examen GsRh
                    $('#date_gsrh').val(response.grsh?.date_gsrh || '');
                    //$('#groupe_sanguin_id').val(response.grsh?.groupe_sanguin_id || '');

                // Examen Ophtalmologie
                    $('#date_ophtalmo').val(response.examenophtalmo?.date_ophtalmo || '');
                    $('#resultat_ophtalmo').val(response.examenophtalmo?.resultat_ophtalmo || '');
                    $('#conclusion_ophtalmo').val(response.examenophtalmo?.conclusion_ophtalmo || '');

    }});
}



$(
    "#autre_circonstance_group"
  ).hide();

  $("#circonstance_diagnostic_id").on("change", function () {
    const val = parseInt($(this).val());
    $("#autre_circonstance_group").hide();
    $("#autre_circonstance_diagnostic").val("");
     if (val === 7) {
      // Autre
      $("#autre_circonstance_group").show();
    }
  });


  //Pour les autres ant√©c√©dents chirurgicaux


  $(document).on("change", ".chirurgies-select", function () {
    const selectedVal = parseInt($(this).val());
    const index = $(this).data("index");

    const $autreGroup = $(`.autre-antecedent-group[data-index="${index}"]`);
    const $autreInput = $autreGroup.find("input");

    // Ne vider le champ que si aucune valeur n'existe ou si l'option n'est pas "Autres"
    if (selectedVal !== 5) {
        $autreGroup.hide();
        // Ne pas vider si une valeur existe dans la BD 
    } else {
        $autreGroup.show();
    }
});




//Pour les autres ant√©c√©dents traitements

$(document).on("change", ".traitements-select", function () {
    const selectedVal = parseInt($(this).val());
    const index = $(this).data("index");

    const $autreGroup = $(`.autre-traitement-group[data-index="${index}"]`);
    const $autreInput = $autreGroup.find("input");

    // Ne vider le champ que si aucune valeur n'existe ou si l'option n'est pas "Autres"
    if (selectedVal !== 10) {
        $autreGroup.hide();
        // Ne pas vider si une valeur existe dans la BD 
    } else {
        $autreGroup.show();
    }
});


// $(document).on("change", ".traitements-select", function () {
//     const selectedVal = parseInt($(this).val());
//     const index = $(this).data("index");

//     const $autreGroup = $(`.autre-traitement-group[data-index="${index}"]`);
//     const $autreInput = $autreGroup.find("input");

//     $autreGroup.hide();
//     $autreInput.val("");

//     if (selectedVal === 10) { // 10 = valeur "Autres"
//         $autreGroup.show();
//     }
// });


//Fonction Ajax pour g√©rer l'enregistrement des circonstances des diagnostics
       
window.saveCirconstanceDiagnostic = function (e) {
    e.preventDefault();

    let formData = {
        _token: $('input[name=_token]').val(),
        patient_id: $('#patient_id').val(),
        admission_id: $('#admission_id').val(),
        consultation_id: $('#consultation_id').val(),
        circonstance_diagnostic_id: $('#circonstance_diagnostic_id').val(),
        autre_circonstance_diagnostic: $('#autre_circonstance_diagnostic').val(),
    };

    $.ajax({
        type: 'POST',
        url: ROUTE_CIRCONSTANCE_STORE,
        data: formData,
        success: function(response) {
            //alert("Enregistr√© avec succ√®s !");
            $('#consultation_id').val(response.data.id);
            settingIziToast();
            iziToast.success({
              title: "Enregistrement r√©ussi !",
              message: "Circonstance diagnostic enregistr√© avec succ√®s !",
              position: "topCenter",
              icon: "fas fa-check",
            });
        },
        error: function(xhr) {
            console.error("Erreur :", xhr.responseText);
            //alert("Une erreur est survenue !");
            settingIziToast();
            iziToast.error({
              title: "Echec de l'enregistrement !",
              message: "Circonstance diagnostic n'a pas pu √É¬™tre enregistr√É¬©e !",
              position: "topCenter",
              icon: "fas fa-exclamation-triangle",
            });
        }
    });
};



function ouvrirDossier(request)
{

    var patient = request;
    console.log(patient);
    $("#bloc-drepano-famille").removeClass("d-none");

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
    $("#drepano_patient_id").val(patient.patient_id);
    $("#gyneco_patient_id").val(patient.patient_id);
    $("#cvo_patient_id").val(patient.patient_id);
    $("#transfusion_patient_id").val(patient.patient_id);
    $("#hospitalisation_patient_id").val(patient.patient_id);
    $("#allergie_patient_id").val(patient.patient_id);
    $('#admission_id').val(admission_id);
    $('#consultation_id').val(consultation_id);
    $("#gsrh_patient_id").val(patient.patient_id);
    if (patient.groupe_sanguin_id) {
        $('#groupe_sanguin_id').val(patient.groupe_sanguin_id);
    } else {
        $('#groupe_sanguin_id').val('');
    }
    // $('#diagnostic_id').val(diagnostic_id);

    chargerInfosConsultation(patient.consultation_id);
    chargerListeParents(patient_id);
    chargerMedicamentsEnregistres(consultation_id);
    chargerAllergies(patient_id);
    chargerAntecedentsMedicauxPersonnels(patient_id);
    chargerAntecedentsMedicauxFamiliaux(patient_id);
    chargerAntecedentsVaccins(patient_id);
    chargerAntecedentsChirurgies(patient_id);
    chargerAntecedents(patient_id);
    chargerAntecedentsTraitements(patient_id);
    chargerAntecedentsComplications(consultation_id); 
    chargerExamensRadios(consultation_id); 
  
    
    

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
                html = '<p>Aucun parent trouv√É¬© pour ce patient.</p>';
            } else {
                html = `<table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Lien Famillial</th>
                                    <th>Sexe</th>
                                    <th>Nom</th>
                                    <th>Pr√É¬©nom</th>
                                    <th>T√É¬©l√É¬©phone personnel</th>
                                </tr>
                            </thead>
                            <tbody>`;

                response.parents.forEach(parent => {
                    const libelle = parent.libelle || 'Inconnu';
                    const nom = parent.nom || 'N/A';
                    const prenom = parent.prenom || 'N/A';
                    const telephone = parent.telephone_personnel || 'N/A';
                    const sexe = (parent.sexe === 1) ? 'Homme' : (parent.sexe === 2) ? 'Femme' : 'Ind√É¬©fini';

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
            console.error('Erreur r√É¬©cup√É¬©ration parents:', error);
            $('#parentPatientsContainer').html('<p>Erreur lors de la r√É¬©cup√É¬©ration des parents.</p>');
        }
    });


}

function ouvrirDossier1(request)
{
    var patient = request;

    $('#image_load_waiting').toggle(true);
    $('#list-dossiers-patients-zone').toggle(false);

    $('.patient-Male-icon, .patient-Female-icon').toggle(false);
    if(patient.sexe == 1){
        $('.patient-Male-icon').toggle(true);
    }else{
        $('.patient-Female-icon').toggle(true);
    }

    $('.btn-fermer-dossier-patient').show();

    // console.log(patient);

    //On efface toutes les vues au d√É¬©but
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


    appelOneOnly = patient.patient_id;


    setTimeout(function(){
        //Affichage de l'interface'
        $('#image_load_waiting').toggle(false);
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


    //Recuperer la liste des actes de l'admission
    //Recuperer la liste des actes de l'admission
    var admission_id = patient.admission_id;
    var consultation_id = patient.consultation_id;
    var patient_id = patient.patient_id;

    $('#patient_id').val(patient_id);
    $("#drepano_patient_id").val(patient.patient_id);
    $('#admission_id').val(admission_id);
    $('#consultation_id').val(consultation_id);
    // $('#diagnostic_id').val(diagnostic_id);

    var nat_act_id = patient.nationalite_actuelle_id;
    var profession_id = patient.profession_id;
    var ethnie_id = patient.ethnie_id;
    var sit_mat_id = patient.situation_matrimoniale_id;

    //Chargement des donn√É¬©es de la consultation
    chargerInfosConsultation(patient.consultation_id);
    chargerListeParents(patient_id);
    //Chargement des donn√É¬©es d'√É¬©tat-civil
    setTimeout(function(){

        $.ajax({
            type:"GET",
            url: route('dossiers.getListeInfosParametrables', 0),
            data: {nat_act_id: nat_act_id, profession_id: profession_id, ethnie_id: ethnie_id,
                sit_mat_id: sit_mat_id,
            },
            success: function (data) {
                if(nat_act_id && data.tabInfosParametrables.nat_act_id){
                    var designation = data.tabInfosParametrables.nat_act_id.designation;
                    $('.view_nationalite_actuelle').html(designation);
                }
                if(profession_id && data.tabInfosParametrables.profession_id){
                    var designation = data.tabInfosParametrables.profession_id.designation;
                    $('.view_profession').html(designation);
                }
                if(ethnie_id && data.tabInfosParametrables.ethnie_id){
                    var designation = data.tabInfosParametrables.ethnie_id.designation;
                    $('.view_ethnie').html(designation);
                }
                if(sit_mat_id && data.tabInfosParametrables.sit_mat_id){
                    var designation = data.tabInfosParametrables.sit_mat_id.designation;
                    $('.view_situation_matrimoniale').html(designation);
                    console.log(designation);
                }

                //rechargerDonneesDossierPatient();
            },
            error: function (data) {
                console.log('Error:', data.responseText);
                alert('Echec chargement liste infos param√É¬©trables');

                //Affichage de l'interface'
                $('#image_load_waiting').toggle(false);
                $('.view-infos-dossier-patient-zone').toggle(true);
            }
        });

    }, 1000);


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



    // Donn√É¬©es des constantes vitales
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
                title: 'Enregistrement r√É¬©ussi !',
                message: 'Motifs et constantes enregistr√É¬©s avec succ√É¬®s !',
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
                message: "Motifs et constantes n'ont pas pu √É¬™tre enregistr√É¬©s !",
                position: 'topCenter',
                icon: 'fas fa-exclamation-triangle',
            });
        }
    });
}



function editMotifConsultations(request) {
        var request = request;

    console.log("Contenu de la requ√É¬™te :", request);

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


/**
 * click sur l'icon d'ouverture du d√É¬©pliant pour les circonstances du diagnostic
 * click sur l'icon d'ouverture du d√É¬©pliant pour les circonstances du diagnostic
 */
function btnIconCirconstanceDiagnostic(){
    var consultation_id = $('#consultation_id').val();
    var patient_id = $('#patient_id').val();

    //Si le d√É¬©pliant n'est pas encore ouvert
    //Si le d√É¬©pliant n'est pas encore ouvert
    if(!$('#circonstance-diagnostic-collapse').hasClass('show')){

        //D√É¬©filer automatiquement pour positionner la div selectionner
        setTimeout(function () {
            window.scrollTo({
                top: $(".circonstance-diagnostic-head").offset().top - 80,
                left: 0,
                behavior: 'smooth'
            });

        }, 500);

    }

}

/**
 * click sur l'icon d'ouverture du d√É¬©pliant pour les ant√©c√©dents personnels
 * click sur l'icon d'ouverture du d√É¬©pliant pour les ant√©c√©dents personnels
 */
function btnIconAntecedentPersonnel(){
    var consultation_id = $('#consultation_id').val();
    var patient_id = $('#patient_id').val();

    //Si le d√É¬©pliant n'est pas encore ouvert
    //Si le d√É¬©pliant n'est pas encore ouvert
    if(!$('#antecedent-perso-collapse').hasClass('show')){

        //D√É¬©filer automatiquement pour positionner la div selectionner
        setTimeout(function () {
            window.scrollTo({
                top: $(".antecedent-perso-head").offset().top - 80,
                left: 0,
                behavior: 'smooth'
            });

        }, 500);

    }

}

/**
 * click sur l'icon d'ouverture du d√É¬©pliant pour les ant√©c√©dents familiaux
 * click sur l'icon d'ouverture du d√É¬©pliant pour les ant√©c√©dents familiaux
 */
function btnIconAntecedentFamily(){
    var consultation_id = $('#consultation_id').val();
    var patient_id = $('#patient_id').val();

    //Si le d√É¬©pliant n'est pas encore ouvert
    //Si le d√É¬©pliant n'est pas encore ouvert
    if(!$('#antecedent-family-collapse').hasClass('show')){

        //D√É¬©filer automatiquement pour positionner la div selectionner
        setTimeout(function () {
            window.scrollTo({
                top: $(".antecedent-family-head").offset().top - 80,
                left: 0,
                behavior: 'smooth'
            });

        }, 500);

    }

}



/**
 * click sur l'icon d'ouverture du d√©pliant pour Dr√©panocytose dans la famille
 * click sur l'icon d'ouverture du d√©pliant pour Dr√©panocytose dans la famille
 */
function btnIconDrepanoFamily(){
    var consultation_id = $('#consultation_id').val();
    var patient_id = $('#drepano_patient_id').val();

    //Si le d√É¬©pliant n'est pas encore ouvert
    //Si le d√É¬©pliant n'est pas encore ouvert
    if(!$('#drepano-family-collapse').hasClass('show')){

        //D√É¬©filer automatiquement pour positionner la div selectionner
        setTimeout(function () {
            window.scrollTo({
                top: $(".drepano-family-head").offset().top - 80,
                left: 0,
                behavior: 'smooth'
            });

        }, 500);

    }

}



/**
 * click sur l'icon d'ouverture du d√É¬©pliant pour l'Etat g√©n√©ral
 * click sur l'icon d'ouverture du d√É¬©pliant pour l'Etat g√©n√©ral
 */
function btnIconEtatGeneral(){
    var consultation_id = $('#consultation_id').val();
    var patient_id = $('#patient_id').val();

    //Si le d√É¬©pliant n'est pas encore ouvert
    //Si le d√É¬©pliant n'est pas encore ouvert
    if(!$('#etat-general-collapse').hasClass('show')){

        //D√É¬©filer automatiquement pour positionner la div selectionner
        setTimeout(function () {
            window.scrollTo({
                top: $(".etat-general-head").offset().top - 80,
                left: 0,
                behavior: 'smooth'
            });

        }, 500);

    }

}


/**
 * click sur l'icon d'ouverture du d√É¬©pliant pour l'Examen physique
 * click sur l'icon d'ouverture du d√É¬©pliant pour l'Examen physique
 */
function btnIconExamenPhysique(){
    var consultation_id = $('#consultation_id').val();
    var patient_id = $('#patient_id').val();

    //Si le d√É¬©pliant n'est pas encore ouvert
    //Si le d√É¬©pliant n'est pas encore ouvert
    if(!$('#examen-physique-collapse').hasClass('show')){

        //D√É¬©filer automatiquement pour positionner la div selectionner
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
 * click sur l'icon d'ouverture du d√É¬©pliant pour les complications
 * click sur l'icon d'ouverture du d√É¬©pliant pour les complications
 */
function btnIconComplication(){
    var consultation_id = $('#consultation_id').val();
    var patient_id = $('#patient_id').val();

    //Si le d√É¬©pliant n'est pas encore ouvert
    //Si le d√É¬©pliant n'est pas encore ouvert
    if(!$('#complication-collapse').hasClass('show')){

        //D√É¬©filer automatiquement pour positionner la div selectionner
        setTimeout(function () {
            window.scrollTo({
                top: $(".complication-head").offset().top - 80,
                left: 0,
                behavior: 'smooth'
            });

        }, 500);

    }

}


/**
 * click sur l'icon d'ouverture du d√É¬©pliant pour l'Examen Paraclinique
 * click sur l'icon d'ouverture du d√É¬©pliant pour l'Examen Paraclinique
 */

// Fonction utilitaire pour basculer l'ic√¥ne entre fa-plus et fa-minus
function toggleIcon(icon) {
    if (icon.classList.contains('fa-plus')) {
        icon.classList.remove('fa-plus');
        icon.classList.add('fa-minus');
    } else {
        icon.classList.remove('fa-minus');
        icon.classList.add('fa-plus');
    }
}

// Fonction utilitaire pour basculer le collapse Bootstrap
function toggleCollapse(targetId) {
    $(targetId).collapse('toggle');
}

// Gestion des clics sur les en-t√™tes et ic√¥nes pour les examens paracliniquess
function titleHeadExamenParaclinique() {
    const icon = document.querySelector('.examen-para-clinique-class i');
    toggleIcon(icon);
    toggleCollapse('#examen-para-clinique-collapse');
    scrollToSection('.examen-para-clinique-head');
}

function btnIconExamenParaclinique() {
    const icon = document.querySelector('.examen-para-clinique-class i');
    toggleIcon(icon);
    toggleCollapse('#examen-para-clinique-collapse');
    scrollToSection('.examen-para-clinique-head');
}

function titleHeadExamenBiologique() {
    const icon = document.querySelector('.examen-biologie-class i');
    toggleIcon(icon);
    toggleCollapse('#examen-biologie-collapse');
    scrollToSection('.examen-biologie-head');
}

function btnIconExamenBiologique() {
    const icon = document.querySelector('.examen-biologie-class i');
    toggleIcon(icon);
    toggleCollapse('#examen-biologie-collapse');
    scrollToSection('.examen-biologie-head');
}

function titleHeadExamenRadiologique() {
    const icon = document.querySelector('.examen-radiologie-class i');
    toggleIcon(icon);
    toggleCollapse('#examen-radiologie-collapse');
    scrollToSection('.examen-radiologie-head');
}

function btnIconExamenRadiologique() {
    const icon = document.querySelector('.examen-radiologie-class i');
    toggleIcon(icon);
    toggleCollapse('#examen-radiologie-collapse');
    scrollToSection('.examen-radiologie-head');
}

function titleHeadExamenOphtalmo() {
    const icon = document.querySelector('.examen-ophtalmo-class i');
    toggleIcon(icon);
    toggleCollapse('#examen-ophtalmo-collapse');
    scrollToSection('.examen-ophtalmo-head');
}

function btnIconExamenOphtalmo() {
    const icon = document.querySelector('.examen-ophtalmo-class i');
    toggleIcon(icon);
    toggleCollapse('#examen-ophtalmo-collapse');
    scrollToSection('.examen-ophtalmo-head');
}

function titleHeadExamenAbdomino() {
    const icon = document.querySelector('.examen-abdomino-class i');
    toggleIcon(icon);
    toggleCollapse('#examen-abdomino-collapse');
    scrollToSection('.examen-abdomino-head');
}

function btnIconExamenAbdomino() {
    const icon = document.querySelector('.examen-abdomino-class i');
    toggleIcon(icon);
    toggleCollapse('#examen-abdomino-collapse');
    scrollToSection('.examen-abdomino-head');
}

// Fonction utilitaire pour d√©filer vers une section
function scrollToSection(selector) {
    if (!$(selector).closest('.collapse').hasClass('show')) {
        setTimeout(function () {
            window.scrollTo({
                top: $(selector).offset().top - 80,
                left: 0,
                behavior: 'smooth'
            });
        }, 500);
    }
}





/**
 * Gestion des  Traitements m√©dicamenteux
 * Gestion des  Traitements m√©dicamenteux
 */

/**
 * click sur l'icon d'ouverture du d√É¬©pliant pour les Traitements m√©dicamenteux
 * click sur l'icon d'ouverture du d√É¬©pliant pour les Traitements m√©dicamenteux
 */
function btnIconTraitementMedicamenteux(){
    var consultation_id = $('#consultation_id').val();
    var patient_id = $('#patient_id').val();

    //Si le d√É¬©pliant n'est pas encore ouvert
    //Si le d√É¬©pliant n'est pas encore ouvert
    if(!$('#traitement-medicamenteux-collapse').hasClass('show')){

        //D√É¬©filer automatiquement pour positionner la div selectionner
        setTimeout(function () {
            window.scrollTo({
                top: $(".traitement-medicamenteux-head").offset().top - 80,
                left: 0,
                behavior: 'smooth'
            });

        }, 500);

    }

}


function chargerMedicamentsEnregistres(consultationId) {
    $.ajax({
        url: routeGetMedicaments.replace(':id', consultationId),
        type: 'GET',
        success: function(response) {
            if (response.success && response.medicaments.length > 0) {
                // Vider les lignes existantes
                $('.ligneMedicamentPrescriptionAffXYZ').remove();

                // R√©initialiser le bloc principal
                $("#Medicament_0").html('');

                // Recr√©er chaque m√©dicament avec la structure HTML
                response.medicaments.forEach((medicament, index) => {
                    const listeDesMedicaments = []; 
                    const listeFormes = [];
                    const listeQuantites = [];

                    // Cr√©er manuellement les lignes avec tes donn√©es
                    creerLalisteMedicament(listeDesMedicaments, listeFormes, listeQuantites);

                    // Remplir les champs automatiquement
                    $('#medicament_0' + (index + 1)).val(medicament.medicament);
                    $('#forme_' + (index + 1)).val(medicament.forme);

                    // S√©parer quantit√© + nb_medicament
                    let [nb_medicament, ...quantiteParts] = medicament.quantite.split(' ');
                    $('#nb_medicament_' + (index + 1)).val(nb_medicament);
                    $('#quantite_' + (index + 1)).val(quantiteParts.join(' '));
                    
                    $('#posologie_' + (index + 1)).val(medicament.posologie);
                });

                // G√©rer les boutons
                if (response.medicaments.length >= 6) {
                    $("#ajouter_medicament").hide();
                } else {
                    $("#ajouter_medicament").show();
                }

                if (response.medicaments.length >= 2) {
                    $("#supprimer_medicament").show();
                } else {
                    $("#supprimer_medicament").hide();
                }

            } else {
                // Aucun m√©dicament enregistr√©
                $('.ligneMedicamentPrescriptionAffXYZ').remove();
                $("#Medicament_0").html('');
                creerLalisteMedicament([], [], []);
            }
        },
        error: function(xhr) {
            console.error('Erreur lors du chargement des m√©dicaments:', xhr);
            iziToast.error({
                title: 'Erreur',
                message: 'Impossible de charger les m√©dicaments enregistr√©s.',
                position: 'topRight'
            });
        }
    });
}



$(document).ready(function() {
    $("#formMedicaments").on("submit", function(event) {
        let hasValidData = false;
        $("div[id^='Medicament_']").each(function(index, element) {
            let id = index + 1;
            let medicament = $(`#medicament_0${id}`).val();
            let forme = $(`#forme_${id}`).val();
            let nb_medicament = $(`#nb_medicament_${id}`).val();
            let quantite = $(`#quantite_${id}`).val();
            let posologie = $(`#posologie_${id}`).val();

            if (medicament && forme && nb_medicament && quantite && posologie) {
                hasValidData = true;
            }
        });

        if (!hasValidData) {
            alert("Veuillez remplir au moins une ligne de m√©dicament compl√®te !");
            event.preventDefault();
            return false;
        }
    });
});

$(document).ready(function() {
    window.validerPrescriptionMedicamenteux = function() {
        // V√©rifier si au moins une ligne de m√©dicament est remplie
        let hasValidData = false;
        $("div[id^='Medicament_']").each(function(index, element) {
            let id = index + 1;
            let medicament = $(`#medicament_0${id}`).val();
            let forme = $(`#forme_${id}`).val();
            let nb_medicament = $(`#nb_medicament_${id}`).val();
            let quantite = $(`#quantite_${id}`).val();
            let posologie = $(`#posologie_${id}`).val();

            if (medicament && forme && nb_medicament && quantite && posologie) {
                hasValidData = true;
            }
        });

        if (!hasValidData) {
            iziToast.error({
                title: "Erreur",
                message: "Veuillez remplir au moins une ligne de m√©dicament compl√®te !",
                position: "topCenter"
            });
            return;
        }

        // Cr√©er un objet FormData avec les donn√©es du formulaire
        const formData = new FormData(document.getElementById('formMedicaments'));

        // Ajouter manuellement consultation_id si n√©cessaire
        formData.append('consultation_id', $('#consultation_id').val());

        $.ajax({
            url: ROUTE_SAVE_MEDICAMENTS,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                'X-CSRF-TOKEN': $('input[name="_token"]').val()
            },
            success: function(response) {
                iziToast.success({
                    title: "Succ&egrave;s",
                    message: response.message || "Prescription enregistr&eacute;e avec succ&egrave;s !",
                    position: "topCenter"
                });


            // Recharger les m√©dicaments depuis le serveur
            const consultationId = $('#consultation_id').val();
            chargerMedicamentsEnregistres(consultationId);

            },
            error: function(xhr) {
                console.error("Erreur AJAX :", xhr.responseText);
                let errorMessage = "Erreur lors de l‚Äôenregistrement.";
                if (xhr.responseJSON && xhr.responseJSON.errors) {
                    errorMessage = Object.values(xhr.responseJSON.errors).join('<br>');
                }
                iziToast.error({
                    title: "Erreur",
                    message: errorMessage,
                    position: "topCenter"
                });
            }
        });
    };
    
});







// $(function(){
//     $(".btn-fermer-dossier-patient").on('click', function(){
//         setTimeout(function(){
//             $(".btn-fermer-dossier-patient").toggle(false);

//             //Fermer les d√É¬©pliants
//             $(".collapse").removeClass('show');
//             $("#motif-collapse").addClass('show');

//             //Metter les icones √É¬† +
//             $(".view-infos-dossier-patient-zone .card-header-action a i").replaceWith("<i class='fas fa-plus pull-right'></i>");
//             $(".view-infos-dossier-patient-zone .motif-container a i").replaceWith("<i class='fas fa-minus pull-right'></i>");
//         },1000);
//     });
// });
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
 * ---- recharger les donn√É¬©es du dossier patient -----
 * ---- recharger les donn√É¬©es du dossier patient -----
 * ---- recharger les donn√É¬©es du dossier patient -----
 */
// $(function(){
//     $(".btn-fermer-dossier-patient").on('click', function(){
//         setTimeout(function(){
//             $(".btn-fermer-dossier-patient").toggle(false);

//             //Fermer les d√É¬©pliants
//             $(".collapse").removeClass('show');
//             $("#motif-collapse").addClass('show');

//             //Metter les icones √É¬† +
//             $(".view-infos-dossier-patient-zone .card-header-action a i").replaceWith("<i class='fas fa-plus pull-right'></i>");
//             $(".view-infos-dossier-patient-zone .motif-container a i").replaceWith("<i class='fas fa-minus pull-right'></i>");
//         },1000);
//     });
// });


// Modification du gestionnaire de bouton de fermeture globale
$(function() {
    $(".btn-fermer-dossier-patient").on('click', function() {
        setTimeout(function() {
            $(".btn-fermer-dossier-patient").toggle(false);

            // Fermer tous les collapses sauf celui de motif
            $(".collapse").not('#motif-collapse').removeClass('show');
            $("#motif-collapse").addClass('show');

            // R√©initialiser les ic√¥nes des sous-rubriques √† fa-plus, sauf celle de la rubrique principale
            const subSectionIcons = [
                '.circonstance-diagnostic-class i',
                '.antecedent-perso-class i',
                '.antecedent-family-class i',
                '.drepano-family-class i',
                '.etat-general-class i',
                '.examen-physique-class i',
                '.complication-class i',
                '.examen-biologie-class i',
                '.examen-radiologie-class i',
                '.examen-ophtalmo-class i',
                '.examen-abdomino-class i',
                '.traitement-medicamenteux-class i'
            ];
            subSectionIcons.forEach(selector => {
                const icon = document.querySelector(selector);
                if (icon) {
                    icon.classList.remove('fa-minus');
                    icon.classList.add('fa-plus');
                }
            });

            // L'ic√¥ne de motif reste fa-minus
            const motifIcon = document.querySelector('.motif-container a i');
            if (motifIcon) {
                motifIcon.classList.remove('fa-plus');
                motifIcon.classList.add('fa-minus');
            }
        }, 1000);
    });

    // EmpÍcher la propagation des √©v√©nements de collapse des sous-rubriques
    $('.examen-biologie-collapse, .examen-radiologie-collapse, .examen-ophtalmo-collapse, .examen-abdomino-collapse').on('show.bs.collapse hide.bs.collapse', function(e) {
        e.stopPropagation();
    });
});



/**
 * GESTION DE LA RUBRIQUE DREPANOCYTOSE DANS LA FAMILLE
 * GESTION DE LA RUBRIQUE DREPANOCYTOSE DANS LA FAMILLE
 */
function ouvrirModalParentDrepano() {
    const form = document.getElementById('form-parent-drepano');
    form.reset(); 

    // R√É¬©initialiser les valeurs
    document.getElementById('parent_id').value = '';
    //document.getElementById('champ-nb-saignements').classList.add('d-none');
    //document.getElementById('char-count').textContent = '0';
    document.getElementById('modal-title-text').textContent = 'Ajouter un parent dr√©panocytaire';
    document.getElementById('btn-text').textContent = 'Enregistrer';
    
    const patientId = document.getElementById('drepano_patient_id').value;
    document.querySelector('input[name="patient_id"]').value = patientId;
    
    $('#modal-parent-drepano').modal('show');
}

// Comptage des caract√É¬®res dans la zone d'observation
document.getElementById('observations').addEventListener('input', function () {
    const count = this.value.length;
    document.getElementById('char-count').textContent = count;
});


// // Soumission du formulaire d'ajout
document.getElementById('form-parent-drepano').addEventListener('submit', function(e) {
    e.preventDefault();
    
    console.log('Formulaire soumis'); 

    const formData = new FormData(this);
    const patientId = document.getElementById('drepano_patient_id').value;
    //alert(patientId);
    if (!patientId) {
        alert("Aucun patient s√É¬©lectionn√É¬©. Veuillez ouvrir un dossier patient.");
        return;
    }
    formData.set('patient_id', patientId);
    
    // Debug: Afficher les donn√É¬©es du formulaire
    console.log('Donn√É¬©es du formulaire:');
    for (let [key, value] of formData.entries()) {
        console.log(key, value);
    }

    // D√É¬©sactiver le bouton pendant l'envoi
    const btnEnregistrer = document.getElementById('btn-enregistrer');
    const btnText = document.getElementById('btn-text');
    btnEnregistrer.disabled = true;
    btnText.textContent = 'Enregistrement...';

    $.ajax({
        url: routeParentDrepanoStore,
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json',
        },
        
        success: function(data) {
            console.log('Donn√©es re√ßues:', data);
    
            if (data.success) {
                $('#modal-parent-drepano').modal('hide');
                chargerListeParents();
    
                settingIziToast(); 
                iziToast.success({
                    title: 'Succ√®s',
                    message: 'Parent dr√©panocytaire enregistr√© avec succ√®s !',
                    position: 'topCenter',
                    icon: 'fas fa-check'
                });
            } else {
                settingIziToast();
                iziToast.warning({
                    title: 'Erreur',
                    message: data.message || 'Une erreur est survenue lors de l‚Äôenregistrement.',
                    position: 'topCenter',
                    icon: 'fas fa-exclamation-circle'
                });
            }
        },
        error: function(xhr, status, error) {
            console.error('Erreur:', xhr.responseText);
    
            let message = 'Erreur lors de l\'enregistrement.';
            if (xhr.responseJSON && xhr.responseJSON.message) {
                message = xhr.responseJSON.message;
            }
    
            settingIziToast();
            iziToast.error({
                title: '√âchec',
                message: message,
                position: 'topCenter',
                icon: 'fas fa-times-circle'
            });
        },
        complete: function() {
            // R√É¬©activer le bouton
            btnEnregistrer.disabled = false;
            btnText.textContent = 'Enregistrer';
        }
    });
});



// Fonction pour charger la liste des parents

function chargerListeParents() {
const patient_id = document.getElementById('drepano_patient_id').value;
console.log('patient_id:', patient_id);

if (!patient_id) {
    console.warn("Aucun patient s√É¬©lectionn√É¬© pour charger les parents.");
    return;
    
}

$.ajax({ 
    url: routeParentDrepanoListe,
    type: 'GET',
    data: { patient_id: patient_id },
    headers: {
        'X-Requested-With': 'XMLHttpRequest',
        'Accept': 'application/json',
    },
    success: function(data) {
        console.log('Parents charg√É¬©s:', data);
        
        let html = '';
        if (data.length > 0) {
            data.forEach(parent => {
                html += `
                    <tr>
                        <td>${parent.lien_familial || ''}</td>
                        <td>${parent.prenom || ''}</td>
                        <td>${parent.nom || ''}</td>
                        <td>${parent.age || ''}</td>
                        <td>${parent.type_sdm || ''}</td>
                        <td>
                            <button class="btn btn-sm btn-info" onclick="voirParent(${parent.id})">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="btn btn-sm btn-warning" onclick="modifierParent(${parent.id})">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-sm btn-danger" onclick="supprimerParent(${parent.id})">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>`;
            });
            document.getElementById('no-parents-message').classList.add('d-none');
        } else {
            document.getElementById('no-parents-message').classList.remove('d-none');
        }
        
        document.getElementById('tableau-parents').innerHTML = html;
    },
    error: function(xhr, status, error) {
        console.error("Erreur lors du chargement des parents:", error);
        alert('Erreur lors du chargement des parents');
    }
});
}


// Fonction pour voir les dÈtails d'un parent (Pop-up)
function voirParent(parentId) {
    if (!parentId || parentId === 'undefined' || parentId === 'null') {
        alert('ID du parent invalide.');
        return;
    }
    
    // Afficher le loading
    $('#detailParentContent').html(`
        <div class="text-center">
            <i class="fas fa-spinner fa-spin"></i> Chargement...
        </div>
    `);
    
    $('#detailParentModal').modal('show');
    
    $.ajax({
        url: routeParentDrepanoShow.replace(':id', parentId),
        type: 'GET',
        dataType: 'json',
        timeout: 10000, 
        success: function(response) {
            console.log('R√©ponse r√©ussie:', response); 
            
            // V√É¬©rifier si la r√É¬©ponse contient une erreur
            if (response.error) {
                $('#detailParentContent').html(`
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-triangle"></i> ${response.error}
                    </div>
                `);
                return;
            }
    
            // Construire le HTML avec les donn√É¬©es
            const parent = response;
            const detailsHtml = `
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Pr√©nom:</strong> ${parent.prenom || 'Non renseign√©'}</p>
                        <p><strong>Nom:</strong> ${parent.nom || 'Non renseign√©'}</p>
                        <p><strong>√Çge:</strong> ${parent.age || 'Non renseign√©'}</p>
                        <p><strong>Num√©ro T√©l√©phone:</strong> ${parent.telephone_personnel || 'Non renseign√©'}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Lien familial:</strong> ${parent.lien_familial || 'Non renseign√©'}</p>
                        <p><strong>Type SDM:</strong> ${parent.type_sdm || 'Non renseign√©'}</p>
                        <p><strong>Date de cr√©ation:</strong> ${parent.created_at ? new Date(parent.created_at).toLocaleDateString('fr-FR') : 'Non renseign√©'}</p>
                    </div>
                </div>
            `;
            
            $('#detailParentContent').html(detailsHtml);
        },
        error: function(xhr, status, error) {
            console.error('Erreur AJAX:', xhr, status, error);
            
            let errorMessage = 'Erreur lors du chargement des d√©tails du parent.';
            
            if (xhr.status === 404) {
                errorMessage = 'Parent non trouv√É¬©.';
            } else if (xhr.status === 500) {
                errorMessage = 'Erreur serveur. Veuillez r√©essayer.';
            } else if (status === 'timeout') {
                errorMessage = 'D√©lai d\'attente d√©pass√©. Veuillez r√©essayer.';
            }
            
            $('#detailParentContent').html(`
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle"></i> ${errorMessage}
                </div>
            `);
        }
    });
    }

// Fonction pour modifier un parent (Pop-up avec formulaire)

function modifierParent(parentId) {
    console.log("Modifier parent ID:", parentId);

    // 1. Charger la liste des types SDM
    $.ajax({
        type: "GET",
        url: routeListTypeSdm,
        success: function (data) {
            if (data && data.listTypeSdm) {
                const select = $("#edit_type_sdm_id");
                select.prop('disabled', false).empty();
                select.append("<option value=''>-- S√©lectionner --</option>");

                data.listTypeSdm.forEach(function (type) {
                    select.append(`<option value="${type.id}">${type.nom_type_sdm}</option>`);
                });

                // 2. Une fois les types SDM charg√©s, on charge les donn√©es du parent
                const url = routeParentDrepanoGet.replace(':id', parentId);

                $.get(url, function (parent) {
                    // Remplir les champs du formulaire
                    $('#edit_parent_id').val(parent.id);
                    $('#edit_personne_id').val(parent.personne_id);
                    $('#edit_prenom').val(parent.prenom);
                    $('#edit_nom').val(parent.nom);
                    $('#edit_age').val(parent.age);
                    $('#edit_lien_familial_id').val(parent.lien_familial_id);
                    $('#edit_sexe').val(parent.sexe);
                    $('#edit_date_naissance').val(parent.date_naissance);
                    $('#edit_telephone_personnel').val(parent.telephone_personnel);
                    $('#edit_type_sdm_id').val(parent.type_sdm_id).trigger('change');
                    $('#edit_observations').val(parent.observations);

                    // Appliquer Select2 apr√®s avoir d√©fini la valeur
                    select.select2({ width: '100%' });

                    // Afficher le modal
                    $('#editParentModal').modal('show');

                }).fail(function () {
                    alert('‚ùå Erreur lors du chargement du parent.');
                });

            } else {
                alert("‚ö†Ô∏ù Aucune donn√©e de type SDM disponible.");
            }
        },
        error: function (data) {
            console.log('Erreur lors du chargement des types SDM:', data);
            alert('‚ùå √âchec de chargement des types SDM.');
        }
    });
}

$('#editParentForm').submit(function (e) {
    e.preventDefault();

    const parentId = $('#edit_parent_id').val(); 

    const infosPersonne = {
        personne_id: $('#edit_personne_id').val(),
        prenom: $('#edit_prenom').val(),
        nom: $('#edit_nom').val(),
        date_naissance: $('#edit_date_naissance').val(),
        age: $('#edit_age').val(),
        sexe: $('#edit_sexe').val(),
        telephone_personnel: $('#edit_telephone_personnel').val(),
    };

    const infosParent = {
        lien_familial_id: $('#edit_lien_familial_id').val(),
        type_sdm_id: $('#edit_type_sdm_id').val(),
        observations: $('#edit_observations').val(),
    };


    $.ajax({
    url: routeParentDrepanoUpdate.replace(':id', parentId),
    type: 'POST',
    data: {
        infosPersonne: infosPersonne,
        infosParent: infosParent,
        _token: csrfToken
    },
    success: function (response) {
        if (response.isSuccess) {
            settingIziToast();
            iziToast.success({
                title: "Succ&egrave;s",
                message: "Parent modifi&eacute; avec succ&egrave;s.",
                position: "topCenter",
                icon: "fas fa-check",
            });

            $('#editParentModal').modal('hide');
            chargerListeParents();
        } else {
            settingIziToast();
            iziToast.warning({
                title: "Erreur",
                message: response.message || "Une erreur est survenue lors de la modification.",
                position: "topCenter",
                icon: "fas fa-exclamation-circle",
            });
        }
    },
    error: function (xhr) {
        console.log('Erreur serveur :', xhr.responseText);
        let msg = "Une erreur technique est survenue.";
        if (xhr.responseJSON && xhr.responseJSON.message) {
            msg = xhr.responseJSON.message;
        }

        settingIziToast();
        iziToast.error({
            title: "√âchec",
            message: msg,
            position: "topCenter",
            icon: "fas fa-times-circle",
        });
    }
});


});


// Fonction pour supprimer un parent

function supprimerParent(parentId) {
    if (!confirm('Supprimer ce parent ? Action irr√©versible.')) return;

    $.ajax({
        url: deleteRoute.replace(':id', parentId),
        type: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': csrfToken
        },
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                chargerListeParents();
                settingIziToast();
                iziToast.success({
                    title: "Succ&egrave;s",
                    message: "Parent supprim&eacute; avec succ&egrave;s.",
                    position: "topCenter",
                    icon: "fas fa-check",
                });
            } else {
                settingIziToast();
                iziToast.error({
                    title: "Erreur",
                    message: response.message || "Une erreur inconnue s'est produite.",
                    position: "topCenter",
                    icon: "fas fa-times",
                });
            }
        },
        error: function() {
            settingIziToast();
            iziToast.error({
                title: "Erreur serveur",
                message: "Impossible de supprimer le parent pour le moment.",
                position: "topCenter",
                icon: "fas fa-times",
            });
        }
    });
}


// function supprimerParent(parentId) {
//     if (!confirm('Supprimer ce parent ? Action irr√©versible.')) return;
    
//     $.ajax({
//         url: deleteRoute.replace(':id', parentId),
//         type: 'DELETE',
//         headers: {
//             'X-CSRF-TOKEN': csrfToken
//         },
//         dataType: 'json',
//         success: function(data) {
//             if (data.success) {
//                 chargerListeParents();
//                 alert('Parent supprim√© avec succ√®s!');
//             } else {
//                 alert('Erreur: ' + (data.message || 'Erreur inconnue'));
//             }
//         },
//         error: function() {
//             alert('Erreur lors de la suppression.');
//         }
//     });
//     }


// Charger la liste au chargement de la page
    document.addEventListener('DOMContentLoaded', function() {
        chargerListeParents();
    });


$('#age').change( function(){
    $('#date_naissance').val('');
});

$('#date_naissance').change( function(){

    var date = $('#date_naissance').val();

    if(date){
        var Age = age(date);
        $('#age').val(Age).attr('readonly', true);
    }else{
        $('#age').val('').attr('readonly', false);
    }

});
    $('#edit_age').change( function(){
    $('#edit_date_naissance').val('');
});

$('#edit_date_naissance').change( function(){

    var date = $('#edit_date_naissance').val();

    if(date){
        var Age = age(date);
        $('#edit_age').val(Age).attr('readonly', true);
    }else{
        $('#edit_age').val('').attr('readonly', false);
    }

});

function age(birthDateString){
    const today = new Date();
    const birthDate = new Date(birthDateString);

    const yearsDifference = today.getFullYear() - birthDate.getFullYear();

    if (
        today.getMonth() < birthDate.getMonth() ||
        (today.getMonth() === birthDate.getMonth() && today.getDate() < birthDate.getDate())
    ) {
        return yearsDifference - 1;
    }

    return yearsDifference;
}




/**
 * Soumission Ajax pour gÈrer l'enregistrement de l'Etat gÈnÈral
 * Soumission Ajax pour gÈrer l'enregistrement de l'Etat gÈnÈral
 */

$('#form-etat-general').on('submit', function(e) {
    e.preventDefault();

    let formData = {
        _token: $('input[name=_token]').val(),
        consultation_id: $('#consultation_id').val(),
        paleur: $('#paleur').is(':checked') ? 1 : 0,
        icteur: $('#icteur').is(':checked') ? 1 : 0,
        cvo: $('#cvo').is(':checked') ? 1 : 0,
        fievre: $('#fievre').is(':checked') ? 1 : 0,
        splenomegalie: $('#splenomegalie').is(':checked') ? 1 : 0,
        hepatomegalie: $('#hepatomegalie').is(':checked') ? 1 : 0,
    };

    $.ajax({
        url: ROUTE_ETATGENERAL_STORE,
        type: 'POST',
        data: formData,
        success: function(response) {
            settingIziToast();

            iziToast.success({
                title: "Succ&egrave;s",
                message: response.message || "Op&eacute;ration r&eacute;ussie !",
                position: "topCenter",
                icon: "fas fa-check",
            });

        },

        error: function(xhr) {
            settingIziToast();

            if (xhr.status === 422) {
                let errors = xhr.responseJSON.errors;
                let messages = [];

                for (let field in errors) {
                    messages.push(...errors[field]);
                }

                iziToast.error({
                    title: "Erreurs de validation",
                    message: messages.join('<br>'),
                    position: "topCenter",
                    icon: "fas fa-exclamation-triangle",
                });

            } else {
                console.error("Erreur AJAX :", xhr.responseText);

                iziToast.error({
                    title: "Erreur",
                    message: "Une erreur est survenue lors de l'envoi du formulaire.",
                    position: "topCenter",
                    icon: "fas fa-exclamation-circle",
                });
            }
        }

    });
});

/**
 * Soumission Ajax pour gÈrer l'enregistrement des Examens Physiques
 * Soumission Ajax pour gÈrer l'enregistrement des Examens Physiques
 */

$('#form-examen-physique').on('submit', function(e) {
    e.preventDefault();
    let formData = {
        _token: $('input[name=_token]').val(),
        consultation_id: $('#consultation_id').val(),
        libelle: $('#libelle').val(),
    };

    $.ajax({
        url: ROUTE_EXAMENPHYSIQUE_STORE,
        type: 'POST',
        data: formData,
        success: function(response) {
            settingIziToast();

            iziToast.success({
                title: "Succ&egrave;s",
                message: response.message || "Op&eacute;ration r&eacute;ussie !",
                position: "topCenter",
                icon: "fas fa-check",
            });

        },

        error: function(xhr) {
            settingIziToast();

            if (xhr.status === 422) {
                let errors = xhr.responseJSON.errors;
                let messages = [];

                for (let field in errors) {
                    messages.push(...errors[field]);
                }

                iziToast.error({
                    title: "Erreurs de validation",
                    message: messages.join('<br>'),
                    position: "topCenter",
                    icon: "fas fa-exclamation-triangle",
                });

            } else {
                console.error("Erreur AJAX :", xhr.responseText);

                iziToast.error({
                    title: "Erreur",
                    message: "Une erreur est survenue lors de l'envoi du formulaire.",
                    position: "topCenter",
                    icon: "fas fa-exclamation-circle",
                });
            }
        }

    });
});


//Gestion des blocs pour les antÈcÈdents complications
//Gestion des blocs pour les antÈcÈdents complications


 
                // GÈnÈrateur de l'antÈcÈdent complication avec bouton supprimer



                function genererBlocComplication(index) {
                    const consultationId = $('#consultation_id').val();
                
                    return `
                        <div class="row antecedents_complications_personnels mb-3" data-index="${index}">
                            <input type="hidden" name="antecedentscomplication[${index}][id]" value="">
                            <input type="hidden" name="antecedentscomplication[${index}][consultation_id]" value="${consultationId}">
                
                            <div class="form-group col-md-3">
                                <label>Complication</label>
                                <div class="selectgroup w-100">
                                    <select class="form-control select2 complications-select" name="antecedentscomplication[${index}][complication_id]" data-index="${index}">
                                    </select>
                                </div>
                            </div>
                

                            <div class="form-group col-md-3">
                                <label>Date</label>
                                <input type="date" name="antecedentscomplication[${index}][date_complication]" class="form-control">
                            </div>
        
                
                            <div class="form-group col-md-1 d-flex align-items-end">
                                <button type="button" class="btn btn-danger btn-sm remove-complication">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    `;
                }
                

                // Ajout dynamique
                window.ajouterAntecedentComplicationPersonnel = function () {
                const index = Date.now(); // G√©n√®re un index unique bas√© sur le timestamp
                const html = genererBlocComplication(index);

                // Injecter le bloc dans la zone pr√©vue
                $('#zone-antecedents_complications_personnels').append(html);

                // S√©lectionner le nouveau <select> complication ajout√© et charger la liste
                const $dernierSelect = $(`.antecedents_complications_personnels[data-index="${index}"] .complications-select`);
                chargerListeComplications($dernierSelect);
                };



                // Suppression dynamique d'un bloc ant√©c√©dent complication 
                $(document).on('click', '.remove-complication', function() {
                    const $bloc = $(this).closest('.antecedents_complications_personnels');
                    const complicationId = $bloc.find('input[name$="[id]"]').val();
                    
                    if (complicationId) {
                        // Supprimer l'antÈcÈdent de la base de donnÈes via AJAX
                        $.ajax({
                            url: routeDeleteAntecedentcomp.replace(':id', complicationId), 
                            type: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            success: function(response) {
                                $bloc.remove(); // Supprimer le bloc du DOM
                                iziToast.success({
                                    title: 'Succ&egrave;s',
                                    message: 'Ant&eacute;c&eacute;dent complication supprim&eacute; avec succ&egrave;s.',
                                    position: 'topCenter'
                                });
                            },
                            error: function(xhr) {
                                console.error('Erreur lors de la suppression:', xhr.responseText);
                                iziToast.error({
                                    title: 'Erreur',
                                    message: 'Une erreur est survenue lors de la suppression.',
                                    position: 'topCenter'
                                });
                            }
                        });
                    } else {
                        // Si pas d'ID, c'est un bloc non enregistrÈ, on le supprime simplement du DOM
                        $bloc.remove();
                    }
                    });


// Soumission AJAX
$('#form-antecedents-complications-personnels').on('submit', function(e) {
    e.preventDefault();

    const form = $(this);
    const formData = form.serialize();

    console.log("Donn√©es envoy√©es :", formData);

    $.ajax({
        url: ROUTE_ANTECEDENTCOMPLICATION_STORE,
        type: 'POST',
        data: formData,
        success: function(response) {
            settingIziToast();

            iziToast.success({
                title: "Succ&egrave;s",
                message: response.message || "Op&eacute;ration r&eacute;ussie !",
                position: "topCenter",
                icon: "fas fa-check",
            });

            const consultationId = $('#consultation_id').val();
            chargerAntecedentsComplications(consultationId); 

        },

        error: function(xhr) {
            settingIziToast();

            if (xhr.status === 422) {
                let errors = xhr.responseJSON.errors;
                let messages = [];

                for (let field in errors) {
                    messages.push(...errors[field]);
                }

                iziToast.error({
                    title: "Erreurs de validation",
                    message: messages.join('<br>'),
                    position: "topCenter",
                    icon: "fas fa-exclamation-triangle",
                });

            } else {
                console.error("Erreur AJAX :", xhr.responseText);

                iziToast.error({
                    title: "Erreur",
                    message: "Une erreur est survenue lors de l'envoi du formulaire.",
                    position: "topCenter",
                    icon: "fas fa-exclamation-circle",
                });
            }
        }

    });
});



// Fonction pour charger les antÈcÈdents complications
function chargerAntecedentsComplications(consultationId) {
    if (consultationId) {
        $.ajax({
            url: routeAntecedentsComp.replace(':id', consultationId), // Route pour rÈcupÈrer les antÈcÈdents
            type: 'GET',
            success: function(response) {
                // Vider la zone avant d'ajouter les blocs
                $('#zone-antecedents_complications_personnels').empty();

                if (response.success && response.data.length > 0) {
                    response.data.forEach(function(complication, index) {
                        const html = genererBlocComplication(index);
                        $('#zone-antecedents_complications_personnels').append(html);
                    
                        // PrÈ-remplir les champs
                        const $bloc = $(`.antecedents_complications_personnels[data-index="${index}"]`);
                        $bloc.find(`input[name="antecedentscomplication[${index}][id]"]`).val(complication.id);
                        $bloc.find(`input[name="antecedentscomplication[${index}][consultation_id]"]`).val(complication.consultation_id);
                        $bloc.find(`input[name="antecedentscomplication[${index}][date_complication]"]`).val(complication.date_complication);

                    
                        // Charger la liste des complications et sÈlectionner la bonne
                        const $selectComplication = $bloc.find(`select[name="antecedentscomplication[${index}][complication_id]"]`);
                        chargerListeComplications($selectComplication, complication.complication_id);
                    });
                }
            },
            error: function(xhr) {
                console.error('Erreur lors du chargement des antÈcÈdents:', xhr.responseText);
                iziToast.error({
                    title: 'Erreur',
                    message: 'Impossible de charger les antÈcÈdents.',
                    position: 'topCenter'
                });
            }
        });
    }
}

// Appeler la fonction au chargement de la page
$(document).ready(function() {
    const consultationId = $('#consultation_id').val();
    chargerAntecedentsComplications(patientId);
});





/**
 * Soumission Ajax pour gÈrer l'enregistrement de HEMOGRAMME
 * Soumission Ajax pour gÈrer l'enregistrement de HEMOGRAMME
 */

$('#form-hemogramme').on('submit', function(e) {
    e.preventDefault();
    let formData = {
        _token: $('input[name=_token]').val(),
        consultation_id: $('#consultation_id').val(),
        date_hemogramme: $('#date_hemogramme').val(),
        hb: $('#hb').val(),
        ccmh: $('#ccmh').val(),
        tcmh: $('#tcmh').val(),
        gr: $('#gr').val(),
        gb: $('#gb').val(),
        pnnva: $('#pnnva').val(),
        pnn: $('#pnn').val(),
        vgm: $('#vgm').val(),
        taux_reticylocytes: $('#taux_reticylocytes').val(),
        pl: $('#pl').val(),
    };
    $.ajax({
        url: ROUTE_HEMOGRAMME_STORE,
        type: 'POST',
        data: formData,
        success: function(response) {
            settingIziToast();

            iziToast.success({
                title: "Succ&egrave;s",
                message: response.message || "Op&eacute;ration r&eacute;ussie !",
                position: "topCenter",
                icon: "fas fa-check",
            });

        },

        error: function(xhr) {
            settingIziToast();

            if (xhr.status === 422) {
                let errors = xhr.responseJSON.errors;
                let messages = [];

                for (let field in errors) {
                    messages.push(...errors[field]);
                }

                iziToast.error({
                    title: "Erreurs de validation",
                    message: messages.join('<br>'),
                    position: "topCenter",
                    icon: "fas fa-exclamation-triangle",
                });

            } else {
                console.error("Erreur AJAX :", xhr.responseText);

                iziToast.error({
                    title: "Erreur",
                    message: "Une erreur est survenue lors de l'envoi du formulaire.",
                    position: "topCenter",
                    icon: "fas fa-exclamation-circle",
                });
            }
        }

    });
});


/**
 * Soumission Ajax pour gÈrer l'enregistrement de ELECTROPHORESE
 * Soumission Ajax pour gÈrer l'enregistrement de ELECTROPHORESE
 */

$('#form-electrophorese').on('submit', function(e) {
    e.preventDefault();
    let formData = {
        _token: $('input[name=_token]').val(),
        consultation_id: $('#consultation_id').val(),
        date_electrophorese: $('#date_electrophorese').val(),
        hbs: $('#hbs').val(),
        hbc: $('#hbc').val(),
        hba1: $('#hba1').val(),
        hba2: $('#hba2').val(),
        hbf: $('#hbf').val(),
        conclusion_electrophorese: $('#conclusion_electrophorese').val(),
    };
    $.ajax({
        url: ROUTE_ELECTROPHORESE_STORE,
        type: 'POST',
        data: formData,
        success: function(response) {
            settingIziToast();

            iziToast.success({
                title: "Succ&egrave;s",
                message: response.message || "Op&eacute;ration r&eacute;ussie !",
                position: "topCenter",
                icon: "fas fa-check",
            });

        },

        error: function(xhr) {
            settingIziToast();

            if (xhr.status === 422) {
                let errors = xhr.responseJSON.errors;
                let messages = [];

                for (let field in errors) {
                    messages.push(...errors[field]);
                }

                iziToast.error({
                    title: "Erreurs de validation",
                    message: messages.join('<br>'),
                    position: "topCenter",
                    icon: "fas fa-exclamation-triangle",
                });

            } else {
                console.error("Erreur AJAX :", xhr.responseText);

                iziToast.error({
                    title: "Erreur",
                    message: "Une erreur est survenue lors de l'envoi du formulaire.",
                    position: "topCenter",
                    icon: "fas fa-exclamation-circle",
                });
            }
        }

    });
});


/**
 * Soumission Ajax pour gÈrer l'enregistrement de TRANSAMINASE
 * Soumission Ajax pour gÈrer l'enregistrement de TRANSAMINASE
 */

$('#form-transaminase').on('submit', function(e) {
    e.preventDefault();
    let formData = {
        _token: $('input[name=_token]').val(),
        consultation_id: $('#consultation_id').val(),
        date_transaminase: $('#date_transaminase').val(),
        asat: $('#asat').val(),
        alat: $('#alat').val(),
    };
    $.ajax({
        url: ROUTE_TRANSAMINASE_STORE,
        type: 'POST',
        data: formData,
        success: function(response) {
            settingIziToast();

            iziToast.success({
                title: "Succ&egrave;s",
                message: response.message || "Op&eacute;ration r&eacute;ussie !",
                position: "topCenter",
                icon: "fas fa-check",
            });

        },

        error: function(xhr) {
            settingIziToast();

            if (xhr.status === 422) {
                let errors = xhr.responseJSON.errors;
                let messages = [];

                for (let field in errors) {
                    messages.push(...errors[field]);
                }

                iziToast.error({
                    title: "Erreurs de validation",
                    message: messages.join('<br>'),
                    position: "topCenter",
                    icon: "fas fa-exclamation-triangle",
                });

            } else {
                console.error("Erreur AJAX :", xhr.responseText);

                iziToast.error({
                    title: "Erreur",
                    message: "Une erreur est survenue lors de l'envoi du formulaire.",
                    position: "topCenter",
                    icon: "fas fa-exclamation-circle",
                });
            }
        }

    });
});


/**
 * Soumission Ajax pour gÈrer l'enregistrement de MICROALBUMINURIE
 * Soumission Ajax pour gÈrer l'enregistrement de MICROALBUMINURIE
 */

$('#form-microalbuminurie').on('submit', function(e) {
    e.preventDefault();
    let formData = {
        _token: $('input[name=_token]').val(),
        consultation_id: $('#consultation_id').val(),
        date_microalbuminurie: $('#date_microalbuminurie').val(),
        uree: $('#uree').val(),
        creatine: $('#creatine').val(),
    };
    $.ajax({
        url: ROUTE_MICROALBUMINURIE_STORE,
        type: 'POST',
        data: formData,
        success: function(response) {
            settingIziToast();

            iziToast.success({
                title: "Succ&egrave;s",
                message: response.message || "Op&eacute;ration r&eacute;ussie !",
                position: "topCenter",
                icon: "fas fa-check",
            });

        },

        error: function(xhr) {
            settingIziToast();

            if (xhr.status === 422) {
                let errors = xhr.responseJSON.errors;
                let messages = [];

                for (let field in errors) {
                    messages.push(...errors[field]);
                }

                iziToast.error({
                    title: "Erreurs de validation",
                    message: messages.join('<br>'),
                    position: "topCenter",
                    icon: "fas fa-exclamation-triangle",
                });

            } else {
                console.error("Erreur AJAX :", xhr.responseText);

                iziToast.error({
                    title: "Erreur",
                    message: "Une erreur est survenue lors de l'envoi du formulaire.",
                    position: "topCenter",
                    icon: "fas fa-exclamation-circle",
                });
            }
        }

    });
});

/**
 * Soumission Ajax pour gÈrer l'enregistrement de FERRITINEMIE
 * Soumission Ajax pour gÈrer l'enregistrement de FERRITINEMIE
 */

$('#form-ferritinemie').on('submit', function(e) {
    e.preventDefault();
    let formData = {
        _token: $('input[name=_token]').val(),
        consultation_id: $('#consultation_id').val(),
        date_ferritinemie: $('#date_ferritinemie').val(),
        ferritine: $('#ferritine').val(),
    };
    $.ajax({
        url: ROUTE_FERRITINEMIE_STORE,
        type: 'POST',
        data: formData,
        success: function(response) {
            settingIziToast();

            iziToast.success({
                title: "Succ&egrave;s",
                message: response.message || "Op&eacute;ration r&eacute;ussie !",
                position: "topCenter",
                icon: "fas fa-check",
            });

        },

        error: function(xhr) {
            settingIziToast();

            if (xhr.status === 422) {
                let errors = xhr.responseJSON.errors;
                let messages = [];

                for (let field in errors) {
                    messages.push(...errors[field]);
                }

                iziToast.error({
                    title: "Erreurs de validation",
                    message: messages.join('<br>'),
                    position: "topCenter",
                    icon: "fas fa-exclamation-triangle",
                });

            } else {
                console.error("Erreur AJAX :", xhr.responseText);

                iziToast.error({
                    title: "Erreur",
                    message: "Une erreur est survenue lors de l'envoi du formulaire.",
                    position: "topCenter",
                    icon: "fas fa-exclamation-circle",
                });
            }
        }

    });
});



/**
 * Soumission Ajax pour gÈrer l'enregistrement de GsRh
 * Soumission Ajax pour gÈrer l'enregistrement de GsRh
 */

$('#form-gsrh').on('submit', function(e) {
    e.preventDefault();
    let formData = {
        _token: $('input[name=_token]').val(),
        consultation_id: $('#consultation_id').val(),
        patient_id: $('#patient_id').val(),
        date_gsrh: $('#date_gsrh').val(),
        groupe_sanguin_id: $('#groupe_sanguin_id').val(),
    };
    $.ajax({
        url: ROUTE_GSRH_STORE,
        type: 'POST',
        data: formData,
        success: function(response) {
            settingIziToast();

            iziToast.success({
                title: "Succ&egrave;s",
                message: response.message || "Op&eacute;ration r&eacute;ussie !",
                position: "topCenter",
                icon: "fas fa-check",
            });

        },

        error: function(xhr) {
            settingIziToast();

            if (xhr.status === 422) {
                let errors = xhr.responseJSON.errors;
                let messages = [];

                for (let field in errors) {
                    messages.push(...errors[field]);
                }

                iziToast.error({
                    title: "Erreurs de validation",
                    message: messages.join('<br>'),
                    position: "topCenter",
                    icon: "fas fa-exclamation-triangle",
                });

            } else {
                console.error("Erreur AJAX :", xhr.responseText);

                iziToast.error({
                    title: "Erreur",
                    message: "Une erreur est survenue lors de l'envoi du formulaire.",
                    position: "topCenter",
                    icon: "fas fa-exclamation-circle",
                });
            }
        }

    });
});


/**
 * Gestion de la rubrique Examen Radiologie
 * Gestion de la rubrique Examen Radiologie
 */

$(document).ready(function () {
    const consultationId = $('#consultation_id').val();
    console.log('Consultation ID:', consultationId); 
    if (consultationId) {
        chargerExamensRadios(consultationId);
    } else {
        console.error('consultation_id non dÈfini');
    }
});


let compteurLigne = 1;

function ajouterLigneExamen(examenId = '') {
    const tableau = document.getElementById("table-examens-radiologiques").getElementsByTagName('tbody')[0];
    const ligne = tableau.insertRow();
    ligne.setAttribute('data-index', compteurLigne);
    const consultationId = $('#consultation_id').val();

    ligne.innerHTML = `
        <td>${compteurLigne}</td>
        <input type="hidden" name="examens[${compteurLigne}][id]" value="${examenId}">
        <input type="hidden" name="examens[${compteurLigne}][consultation_id]" value="${consultationId}">
        <td><input type="text" name="examens[${compteurLigne}][nom_radio]" class="form-control" required></td>
        <td><input type="text" name="examens[${compteurLigne}][siege_radio]" class="form-control"></td>
        <td><input type="date" name="examens[${compteurLigne}][date_radio]" class="form-control"></td>
        <td><textarea name="examens[${compteurLigne}][resultat_radio]" class="form-control" rows="1"></textarea></td>
        <td><textarea name="examens[${compteurLigne}][conclusion_radio]" class="form-control" rows="1"></textarea></td>
        <td class="text-center">

        <button type="button" class="btn btn-danger btn-sm" onclick="supprimerLigneExamen(this)">
            <i class="fa fa-trash"></i>
        </button>
    
        </td>
    `;

    compteurLigne++;
}

function supprimerLigneExamen(btn) {
    const ligne = btn.closest('tr');
    const idInput = ligne.querySelector('input[name$="[id]"]');
    const examenId = idInput ? idInput.value : null;

    console.log('Examen ID:', examenId);
    console.log('URL:', ROUTE_EXAMEN_RADIO_DELETE.replace(':id', examenId));
    console.log('CSRF Token:', $('meta[name="csrf-token"]').attr('content'));

    if (examenId) {
        $.ajax({
            url: ROUTE_EXAMEN_RADIO_DELETE.replace(':id', examenId),
            type: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                console.log('SuccËs:', response);
                ligne.remove();
                iziToast.success({
                    title: 'Succ&egrave;s',
                    message: 'Examen radiologique supprimm&eacute; avec succ&egrave;s.',
                    position: 'topCenter'
                });
            },
            error: function(xhr, status, error) {
                console.error('Erreur lors de la suppression:', {
                    status: status,
                    error: error,
                    responseText: xhr.responseText,
                    statusCode: xhr.status
                });
                iziToast.error({
                    title: 'Erreur',
                    message: 'Une erreur est survenue lors de la suppression : ' + xhr.status,
                    position: 'topCenter'
                });
            }
        });
    } else {
        console.log('Aucun ID trouvÈ, suppression locale de la ligne.');
        ligne.remove();
        iziToast.info({
            title: 'Information',
            message: 'Ligne supprim&eacute;e localement (non enregistr&eacute;e).',
            position: 'topCenter'
        });
    }
}

function chargerExamensRadios(consultationId) {
    $.ajax({
        url: ROUTE_EXAMEN_RADIO_GET.replace(':consultationId', consultationId),
        type: 'GET',
        success: function(response) {
            console.log('RÈponse de /examens/radio:', response);
            const tbody = $('#table-examens-radiologiques tbody');
            tbody.empty();
            compteurLigne = 1; // RÈinitialiser le compteur

            if (response.success && response.data.length > 0) {
                response.data.forEach(function(examen) {
                    ajouterLigneExamen(examen.id); 
                    const ligne = $(`tr[data-index="${compteurLigne - 1}"]`);
                    ligne.find(`input[name="examens[${compteurLigne - 1}][nom_radio]"]`).val(examen.nom_radio || '');
                    ligne.find(`input[name="examens[${compteurLigne - 1}][siege_radio]"]`).val(examen.siege_radio || '');
                    ligne.find(`input[name="examens[${compteurLigne - 1}][date_radio]"]`).val(examen.date_radio || '');
                    ligne.find(`textarea[name="examens[${compteurLigne - 1}][resultat_radio]"]`).val(examen.resultat_radio || '');
                    ligne.find(`textarea[name="examens[${compteurLigne - 1}][conclusion_radio]"]`).val(examen.conclusion_radio || '');
                });
            }
        },
        error: function(xhr) {
            console.error('Erreur lors du chargement des examens:', xhr.responseText);
            iziToast.error({
                title: 'Erreur',
                message: 'Impossible de charger les examens radiologiques.',
                position: 'topCenter'
            });
        }
    });
}


/**
 * Soumission Ajax pour gÈrer l'enregistrement de Radiologie
 * Soumission Ajax pour gÈrer l'enregistrement de Radiologie
 */

$('#form-examen-radio').on('submit', function(e) {
    e.preventDefault();
    const form = $(this);
    const formData = form.serialize();
    const consultationId = $('#consultation_id').val();

    console.log('DonnÈes envoyÈes:', formData); 

    $.ajax({
        url: ROUTE_EXAMEN_RADIO_STORE,
        type: 'POST',
        data: formData,
        success: function(response) {
            settingIziToast();
            iziToast.success({
                title: 'Succ&egrave;s',
                message: response.message || 'Examens radiologiques enregistr&eacute;s avec succ&egrave;s !',
                position: 'topCenter',
                icon: 'fas fa-check'
            });
            chargerExamensRadios(consultationId); 
            compteurLigne = 1; 
        },
        error: function(xhr) {
            settingIziToast();
            if (xhr.status === 422) {
                let errors = xhr.responseJSON.errors;
                let messages = [];
                for (let field in errors) {
                    messages.push(...errors[field]);
                }
                iziToast.error({
                    title: 'Erreurs de validation',
                    message: messages.join('<br>'),
                    position: 'topCenter',
                    icon: 'fas fa-exclamation-triangle'
                });
            } else {
                console.error('Erreur AJAX:', xhr.responseText);
                iziToast.error({
                    title: 'Erreur',
                    message: 'Une erreur est survenue lors de l\'envoi du formulaire.',
                    position: 'topCenter',
                    icon: 'fas fa-exclamation-circle'
                });
            }
        }
    });
});

/**
 * Soumission Ajax pour gÈrer l'enregistrement de Ophtalmologie
 * Soumission Ajax pour gÈrer l'enregistrement de Ophtalmologie
 */

$('#form-examen-ophtalmos').on('submit', function(e) {
    e.preventDefault();


    let formData = {
        _token: $('input[name=_token]').val(),
        consultation_id: $('#consultation_id').val(),
        date_ophtalmo: $('#date_ophtalmo').val(),
        resultat_ophtalmo: $('#resultat_ophtalmo').val(),
        conclusion_ophtalmo: $('#conclusion_ophtalmo').val(),
    };
    $.ajax({
        url: ROUTE_OPHTALMO_STORE,
        type: 'POST',
        data: formData,
        success: function(response) {
            settingIziToast();

            iziToast.success({
                title: "Succ&egrave;s",
                message: response.message || "Op&eacute;ration r&eacute;ussie !",
                position: "topCenter",
                icon: "fas fa-check",
            });

        },

        error: function(xhr) {
            settingIziToast();

            if (xhr.status === 422) {
                let errors = xhr.responseJSON.errors;
                let messages = [];

                for (let field in errors) {
                    messages.push(...errors[field]);
                }

                iziToast.error({
                    title: "Erreurs de validation",
                    message: messages.join('<br>'),
                    position: "topCenter",
                    icon: "fas fa-exclamation-triangle",
                });

            } else {
                console.error("Erreur AJAX :", xhr.responseText);

                iziToast.error({
                    title: "Erreur",
                    message: "Une erreur est survenue lors de l'envoi du formulaire.",
                    position: "topCenter",
                    icon: "fas fa-exclamation-circle",
                });
            }
        }

    });
});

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




