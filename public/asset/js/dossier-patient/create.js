
$(function () {
    $("#nationaliteActuelle").attr('disabled', true);
    $("#profession").attr('disabled', false);
    $("#ethnie").attr('disabled', false);
    $("#groupeSanguin").attr('disabled', false);
    $("#situation_matrimoniale").attr('disabled', false);
    $("#regime_matrimoniale").attr('disabled', false);
    $("#scolarite").attr('disabled', false);
    $("#lien_familial, #lien_familiala").attr('disabled', false);

    /**
     * NationaliteActuelle
     */
    $.ajax({
        type:"GET",
        url: route('dossiers.listNationaliteActuelles', 0),
        success: function (data) {
            if(data){
                $("#nationaliteActuelle").attr('disabled', false);
                var list = data.listNationaliteActuelles;
                $.each(list, function(key,value){
                    $("#nationaliteActuelle").append("<option value='"+value.id+"'>"+value.designation+"</option>");
                });
                $("#nationaliteActuelle").append("<option value='autre'>Autre</option>");

            }else{
                $("#nationaliteActuelle").attr('disabled', true);
            }
        },
        error: function (data) {
            console.log('Error:', data);
            $("#nationaliteActuelle").attr('disabled', true);
            alert('Echec listeNationaliteActuelle');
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
                $("#profession").attr('disabled', false);
                console.log(data.listProfessions);
                var list = data.listProfessions;
                $("#profession").append("<option></option>");
                $.each(list, function(key,value){
                    $("#profession").append("<option value='"+value.id+"'>"+value.designation+"</option>");
                });
            }else{
                $("#profession").attr('disabled', false);
                alert(0);
            }
        },
        error: function (data) {
            console.log('Error:', data);
            $("#profession").attr('disabled', false);
            alert('Echec listProfessions');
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
                $("#groupeSanguin").attr('disabled', false);
                console.log(data.listGroupeSanguins);
                var list = data.listGroupeSanguins;
                $("#groupeSanguin").append("<option></option>");
                $.each(list, function(key,value){
                    $("#groupeSanguin").append("<option value='"+value.id+"'>"+value.designation+"</option>");
                });
            }else{
                $("#groupeSanguin").attr('disabled', false);
                alert(0);
            }
        },
        error: function (data) {
            console.log('Error:', data);
            $("#groupeSanguin").attr('disabled', false);
            alert('Echec listGroupeSanguins');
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
                $("#ethnie").attr('disabled', false);
                console.log(data.listEthnies);
                var list = data.listEthnies;
                $("#ethnie").append("<option></option>");
                $.each(list, function(key,value){
                    $("#ethnie").append("<option value='"+value.id+"'>"+value.designation+"</option>");
                });
                $("#ethnie").append("<option value='autre'>Autre</option>");

            }else{
                $("#ethnie").attr('disabled', false);
                alert(0);
            }
        },
        error: function (data) {
            console.log('Error:', data);
            $("#ethnie").attr('disabled', false);
            alert('Echec listEthnies');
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
                $("#typeSdm").attr('disabled', false);
                console.log(data.listTypeSdm);
                var list = data.listTypeSdm;
                //$("#typeSdm").append("<option></option>");
                $("#typeSdm").append("<option value=''>-- S&eacute;lectionner --</option>");
                $.each(list, function(key,value){
                    $("#typeSdm").append("<option value='"+value.id+"'>"+value.nom_type_sdm+"</option>");
                });
                //$("#typeSdm").append("<option value='autre'>Autre</option>");

            }else{
                $("#typeSdm").attr('disabled', false);
                alert(0);
            }
        },
        error: function (data) {
            console.log('Error:', data);
            $("#typeSdm").attr('disabled', false);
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
                    $("#centreSuivi").attr('disabled', false);
                    console.log(data.listCentreSuivi);
                    var list = data.listCentreSuivi;
                    $("#centreSuivi").append("<option value=''>-- S&eacute;lectionner --</option>");
                    $.each(list, function(key,value){
                        $("#centreSuivi").append("<option value='"+value.id+"'>"+value.nom_centre+"</option>");
                    });
    
                }else{
                    $("#centreSuivi").attr('disabled', false);
                    alert(0);
                }
            },
            error: function (data) {
                console.log('Error:', data);
                $("#centreSuivi").attr('disabled', false);
                alert('Echec listCentreSuivi');
            }
        });



    /**
     * lien famillial
     */
     $.ajax({
        type:"GET",
        url: route('dossiers.listLienFamilials', 0),
        success: function (data) {
            if(data){
                $("#lien_familial, #lien_familiala").attr('disabled', false);
                console.log(data.listLienFamilials);
                var list = data.listLienFamilials;
                $("#lien_familial, #lien_familiala").append("<option></option>");
                $.each(list, function(key,value){
                    $("#lien_familial, #lien_familiala").append("<option value='"+value.id+"'>"+value.libelle+"</option>");
                });
            }else{
                $("#lien_familial, #lien_familiala").attr('disabled', false);
                alert(0);
            }
        },
        error: function (data) {
            console.log('Error:', data);
            $("#lien_familial, #lien_familiala").attr('disabled', false);
            alert('Echec listLienFamilials');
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
                $("#scolarite").attr('disabled', false);
                console.log(data.listScolarites);
                var list = data.listScolarites;
                $("#scolarite").append("<option></option>");
                $.each(list, function(key,value){
                    $("#scolarite").append("<option value='"+value.id+"'>"+value.niveau_etude+"</option>");
                });
            }else{
                $("#scolarite").attr('disabled', false);
                alert(0);
            }
        },
        error: function (data) {
            console.log('Error:', data);
            $("#scolarite").attr('disabled', false);
            alert('Echec listScolarites');
        }
    });

//situation matrimoniale
     $.ajax({
        type:"GET",
        url: route('dossiers.listSituationMatrimoniales', 0),
        success: function (data) {
            if(data){
                $("#situation_matrimoniale").attr('disabled', false);
                console.log(data.listSituationMatrimoniales);
                var list = data.listSituationMatrimoniales;
                $("#situation_matrimoniale").append("<option></option>");
                $.each(list, function(key,value){
                    $("#situation_matrimoniale").append("<option value='"+value.id+"'>"+value.designation+"</option>");
                });
            }else{
                $("#situation_matrimoniale").attr('disabled', false);
                alert(0);
            }
        },
        error: function (data) {
            console.log('Error:', data);
            $("#situation_matrimoniale").attr('disabled', false);
            alert('Echec listSituationMatrimoniales');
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
                $("#regime_matrimoniale").attr('disabled', false);
                console.log(data.listRegimeMatrimoniales);
                var list = data.listRegimeMatrimoniales;
                $("#regime_matrimoniale").append("<option></option>");
                $.each(list, function(key,value){
                    $("#regime_matrimoniale").append("<option value='"+value.id+"'>"+value.designation+"</option>");
                });
            }else{
                $("#regime_matrimoniale").attr('disabled', false);
                alert(0);
            }
        },
        error: function (data) {
            console.log('Error:', data);
            $("#regime_matrimoniale").attr('disabled', false);
            alert('Echec listRegimeMatrimoniales');
        }
    });
});

function cancelCreate(e) {
    e.preventDefault();
    $(location).attr("href",route('dossiers.index', 0));
}

$(document).ready(function () {
    $("#regime_matrimoniale").prop("disabled", true);

    $("#situation_matrimoniale").on("change", function () {
        var situation_matrimoniale_id = $(this).val();

        if (situation_matrimoniale_id == 2) { 
            $("#regime_matrimoniale").prop("disabled", false);
        } else {
            $("#regime_matrimoniale").prop("disabled", true).val('');
        }
    });
});