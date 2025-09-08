
$(function () {
    $("#nationaliteActuelle").attr('disabled', true);
    $("#profession").attr('disabled', false);
    $("#ethnie").attr('disabled', false);
    $("#groupeSanguin").attr('disabled', false);
    $("#scolarite").attr('disabled', false);
    $("#adresse_origine").attr('disabled', false);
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
     * adresse
     */
     $.ajax({
        type:"GET",
        url: route('dossiers.listAdresses', 0),
        success: function (data) {
            if(data){
                $("#adresse_origine").attr('disabled', false);
                console.log(data.listAdresses);
                var list = data.listAdresses;
                $("#adresse_origine").append("<option></option>");
                $.each(list, function(key,value){
                    $("#adresse_origine").append("<option value='"+value.id+"'>"+value.quartier+"</option>");
                });
            }else{
                $("#adresse_origine").attr('disabled', false);
                alert(0);
            }
        },
        error: function (data) {
            console.log('Error:', data);
            $("#adresse_origine").attr('disabled', false);
            alert('Echec listAdresses');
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



});

function cancelCreate(e) {
    e.preventDefault();
    $(location).attr("href",route('dossiers.index', 0));
}
