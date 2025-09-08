function chargerMedicaments(myArrayMedicament, myArrayForme, myArrayTypeQuantiteMedicament, index){

  $( "LesMedicaments khass input" ).autocomplete({
        source: myArrayMedicament,
        select: function (event, ui) {
            var id = ui.item.id;
            var value = ui.item.value;
            $('#medicament_id'+(index+1)).val(id);
        },
  });

  $( "LesMedicaments khassForme input" ).autocomplete({
	  source: myArrayForme
  });

  $( "LesMedicaments khassQuantite input" ).autocomplete({
	  source: myArrayTypeQuantiteMedicament
  });

}




function creerLalisteMedicament($listeDesElements, $ListeForme, $ListeQuantite) {
    var index = $("LesMedicaments").length;
    $liste = "<div class='ligneMedicamentPrescriptionAffXYZ'>" +
             "<div id='Medicament_" + (index + 1) + "'>" +
             "<LesMedicaments>" +
             "<table class='table table-bordered table-sm corps-table' style='margin-bottom: 0px; width: 100%;'>" +
             "<tr style='width: 100%;'>" +
             "<th style='width: 4%;'>" +
             "<label style='width: 100%; margin-top: 10px; margin-left: 5px; font-weight: bold; font-family: police2; font-size: 14px;'>" + (index + 1) + "</label>" +
             "</th>" +
             "<th id='SelectMedicament_" + (index + 1) + "' style='width: 26%;' class='form-group'>" +
             "<khass> <input style='width: 100%; margin-top: 3px; margin-bottom: 0px; font-size: 13px; height: 30px; font-size: 15px; padding-left: 10px;' id='medicament_0" + (index + 1) + "' name='medicaments[" + (index + 1) + "][medicament]' type='text' class='form-control classDisabledInputForm' onchange='btnValidPrescritMed()'> <input id='medicament_id" + (index + 1) + "' name='medicaments[" + (index + 1) + "][medicament_id]' type='hidden'> </khass>" +
             "</th>" +
             "<th id='noteMedicament_" + (index + 1) + "' style='width: 23%;'>" +
             "<khassForme><input type='text' id='forme_" + (index + 1) + "' name='medicaments[" + (index + 1) + "][forme]' class='classDisabledInputForm form-control' style='width: 100%; margin-top: 3px; height: 30px; margin-bottom: 0px; font-size: 15px; padding-left: 10px;' onchange='btnValidPrescritMed()' ></khassForme>" +
             "</th>" +
             "<th id='noteMedicament2_" + (index + 1) + "' style='width: 20%;'>" +
             "<input type='number' id='nb_medicament_" + (index + 1) + "' name='medicaments[" + (index + 1) + "][nb_medicament]' class='classDisabledInputForm nb_medicament' style='text-align: right; float: left; width: 25%; margin-top: 3px; height: 30px; margin-bottom: 0px; font-size: 19px;' onchange='btnValidPrescritMed()' >" +
             "<khassQuantite><input type='text' id='quantite_" + (index + 1) + "' name='medicaments[" + (index + 1) + "][quantite]' class='classDisabledInputForm form-control quantite' style='float: left; width: 75%; margin-top: 3px; height: 30px; margin-bottom: 0px; font-size: 15px; padding-left: 10px;' onchange='btnValidPrescritMed()'></khassQuantite>" +
             "</th>" +
             "<th id='noteMedicament3_" + (index + 1) + "' style='width: 18%;'>" +
             "<input type='text' id='posologie_" + (index + 1) + "' name='medicaments[" + (index + 1) + "][posologie]' class='classDisabledInputForm form-control posologie' style='width: 100%; margin-top: 3px; height: 30px; margin-bottom: 0px; font-size: 15px; padding-left: 10px;' onchange='btnValidPrescritMed()'>" +
             "</th>" +
             "<th id='iconeMedicament_supp_vider' style='width: 9%;'>" +
             "<a id='supprimer_medicament_selectionne_" + (index + 1) + "' style='width:50%; cursor: pointer; margin-right: 10px;'>" +
             "<i class='supprimerMedicament classToggledInputImg fas fa-times' style='margin-left: 5px; margin-top: 10px;'></i>" +
             "</a>" +
             "<a id='vider_medicament_selectionne_" + (index + 1) + "' style='width:50%; cursor: pointer;'>" +
             "<i class='viderMedicament classToggledInputImg fas fa-minus' style='margin-left: 15px; margin-top: 10px;'></i>" +
             "</a>" +
             "</th>" +
             "</tr>" +
             "</table>" +
             "</LesMedicaments>" +
             "</div>" +
             "<script>" +
             "$('#supprimer_medicament_selectionne_" + (index + 1) + "').click(function(){ " +
             "supprimer_medicament_selectionne(" + (index + 1) + "); });" +
             "$('#vider_medicament_selectionne_" + (index + 1) + "').click(function(){ " +
             "vider_medicament_selectionne(" + (index + 1) + "); });" +
             "</script>" +
             "</div>";

    // Ajouter la ligne apr�s l'�l�ment pr�c�dent
    $("#Medicament_" + index).after($liste);

    // Cacher l'ic�ne "Ajouter" apr�s 5 lignes
    if ((index + 1) == 6) {
        $("#ajouter_medicament").toggle(false);
    }

    // Afficher l'ic�ne "Supprimer" � partir de 2 lignes
    if ((index + 1) == 2) {
        $("#supprimer_medicament").toggle(true);
    }

    // Charger les autocompl�tions
    chargerMedicaments($listeDesElements, $ListeForme, $ListeQuantite, index);
}

// function creerLalisteMedicament ($listeDesElements, $ListeForme, $ListeQuantite) {
//     	var index = $("LesMedicaments").length;
// 			        $liste = "<div class='ligneMedicamentPrescriptionAffXYZ'>"+
//                              "<div id='Medicament_"+(index+1)+"'>"+
// 				             "<LesMedicaments>"+
// 				             "<table class='table table-bordered table-sm corps-table' style='margin-bottom: 0px; width: 100%;'>"+
//                              "<tr style='width: 100%;'>" +

//                              "<th style='width: 4%;'>"+
//                              "<label style='width: 100%; margin-top: 10px; margin-left: 5px; font-weight: bold; font-family: police2; font-size: 14px;' >"+(index+1)+"</label>" +
//                              "</th >"+

//                              "<th id='SelectMedicament_"+(index+1)+"' style='width: 26%;' class='form-group' >";
// 			        $liste +="<khass> <input style='width: 100%; margin-top: 3px; margin-bottom: 0px; font-size: 13px; height: 30px; font-size: 15px; padding-left: 10px;' id='medicament_0"+(index+1)+"' name='medicament_0"+(index+1)+"' type='text' class='form-control classDisabledInputForm' onchange='btnValidPrescritMed()'> <input id='medicament_id"+(index+1)+"' type='hidden'> </khass>";
//                     $liste +="</th>"+

//                              "<th id='noteMedicament_"+(index+1)+"' style='width: 23%;'  >"+
//                              "<khassForme><input type='text' id='forme_"+(index+1)+"' name='forme_"+(index+1)+"' class='classDisabledInputForm form-control' style='width: 100%; margin-top: 3px; height: 30px; margin-bottom: 0px; font-size: 15px; padding-left: 10px;' onchange='btnValidPrescritMed()' > </khassForme>" +
//                              "</th >"+

//                              "<th id='noteMedicament2_"+(index+1)+"' style='width: 20%;'  >"+
//                              "<input type='number' id='nb_medicament_"+(index+1)+"' name='nb_medicament_"+(index+1)+"' class='classDisabledInputForm nb_medicament' style='text-align: right; float: left; width: 25%; margin-top: 3px; height: 30px; margin-bottom: 0px; font-size: 19px;' onchange='btnValidPrescritMed()' >"+
//                              "<khassQuantite><input type='text' id='quantite_"+(index+1)+"' name='quantite_"+(index+1)+"' class='classDisabledInputForm form-control quantite' style='float: left; width: 75%; margin-top: 3px; height: 30px; margin-bottom: 0px; font-size: 15px; padding-left: 10px;' onchange='btnValidPrescritMed()'> </khassQuantite>" +
//                              "</th >"+

//                              "<th id='noteMedicament3_"+(index+1)+"' style='width: 18%;' >"+
//                              "<input type='text' id='posologie_"+(index+1)+"' name='posologie_"+(index+1)+"' class='classDisabledInputForm form-control posologie' style='width: 100%; margin-top: 3px; height: 30px; margin-bottom: 0px; font-size: 15px; padding-left: 10px;' onchange='btnValidPrescritMed()'>" +
//                              "</th >"+

//                              "<th id='iconeMedicament_supp_vider' style='width: 9%;'  >"+
//                              "<a id='supprimer_medicament_selectionne_"+ (index+1) +"'  style='width:50%; cursor: pointer; margin-right: 10px;' >"+
// 							 "<i class='supprimerMedicament classToggledInputImg fas fa-times'  style='margin-left: 5px; margin-top: 10px;'></i>"+
//                              "</a>"+

//                              "<a id='vider_medicament_selectionne_"+ (index+1) +"'  style='width:50%; cursor: pointer;' >"+
//                              "<i class='viderMedicament classToggledInputImg fas fa-minus' style='margin-left: 15px; margin-top: 10px;'></i>"+
// 							 "</a>"+
//                              "</th >"+

//                              "</tr>" +
//                              "</table>" +
//                              "</LesMedicaments>" +
//                              "</div>"+


//                              "<script>"+
//                                 "$('#supprimer_medicament_selectionne_"+ (index+1) +"').click(function(){ " +
//                                 		"supprimer_medicament_selectionne("+ (index+1) +"); });" +

//                                 "$('#vider_medicament_selectionne_"+ (index+1) +"').click(function(){ " +
//                                 		"vider_medicament_selectionne("+ (index+1) +"); });" +
//                              "</script>";
//                              "</div>"+

//                     //AJOUTER ELEMENT SUIVANT
//                     $("#Medicament_"+index).after($liste);

//                     //CACHER L'ICONE AJOUT QUAND ON A CINQ LISTES
//                     if((index+1) == 6){
//                     	$("#ajouter_medicament").toggle(false);
//                     }

//                     //AFFICHER L'ICONE SUPPRIMER QUAND ON A DEUX LISTES ET PLUS
//                     if((index+1) == 2){
//                     	$("#supprimer_medicament").toggle(true);
//                     }

//                     //CHARGEMENT DES AUTO-COMPLETIONS
//                     chargerMedicaments($listeDesElements, $ListeForme, $ListeQuantite, index);
// }

//NOMBRE DE LISTE AFFICHEES
function nbListeMedicaments () {
	return $("LesMedicaments").length;
}

var ListeMed = new Array();
var ListeFormeMed = new Array();
var ListeQuantiteMed = new Array();

//FONCTION INITIALISATION (Par défaut)
function partDefautMedicament (Liste, ListeForme, ListeQuantite, n) {
	var i = 0;
	for( i ; i < n ; i++){
		creerLalisteMedicament(Liste, ListeForme, ListeQuantite);
	}
	if(n == 1){
		$(".supprimerMedicament" ).replaceWith(
				"<i class='supprimerMedicament classToggledInputImg fas fa-times'  style='margin-left: 5px; margin-top: 10px; color: #cccccc;'></i>"
			);
	}
    ListeMed = Liste;
    ListeFormeMed = ListeForme;
    ListeQuantiteMed = ListeQuantite;

	//AFFICHER L'ICONE SUPPRIMER QUAND ON A DEUX LISTES ET PLUS
    if(nbListeMedicaments () > 1){
    	$("#supprimer_medicament").toggle(true);
    } else {
    	$("#supprimer_medicament").toggle(false);
    }
}

//AJOUTER DES MEDICAMENTS AU CLICK SUR LE BOUTTON +
function ajouterMedicamentFunction(){
    creerLalisteMedicament(ListeMed, ListeFormeMed, ListeQuantiteMed);
    if(nbListeMedicaments() == 2){
    $(".supprimerMedicament" ).replaceWith(
            "<i class='supprimerMedicament classToggledInputImg fas fa-times'  style='margin-left: 5px; margin-top: 10px;'></i>"
    );
    }
}

//SUPPRIMER DES MEDICAMENTS AU CLICK SUR LE BOUTTON -
function supprimerMedicamentFunction(){

    //ON PEUT SUPPRIMER QUAND C'EST PLUS DE DEUX LISTE
    if(nbListeMedicaments () >  1){$("#Medicament_"+nbListeMedicaments ()).remove();}
    //ON CACHE L'ICONE SUPPRIMER QUAND ON A UNE LIGNE
    if(nbListeMedicaments () == 1) {
        $("#supprimer_medicament").toggle(false);
        $(".supprimerMedicament" ).replaceWith(
            "<i class='supprimerMedicament classToggledInputImg fas fa-times'  style='margin-left: 5px; margin-top: 10px; color: #cccccc;'></i>"
        );
    }

    //Afficher L'ICONE AJOUT QUAND ON A CINQ LIGNES
    if((nbListeMedicaments()+1) == 6){
        $("#ajouter_medicament").toggle(true);
    }

    $('.btn-prescription-medicamenteux').toggle(true);
    $('.btn-imprimer-prescription-medicamenteux').toggle(false);
    $('.btn-recharger-prescription-medicamenteux').toggle(true);
}


//SUPPRIMER ELEMENT SELECTIONNER
function supprimer_medicament_selectionne(id) {

	for(var i = (id+1); i <= nbListeMedicaments(); i++ ){
		var element = $('#medicament_0'+i).val();
		$("#medicament_0"+(i-1)).val(element);

		var note = $('#noteMedicament_'+i+' input').val();
		$("#noteMedicament_"+(i-1)+" input").val(note);

		var note2 = $('#noteMedicament2_'+i+'  input').val();
		$("#noteMedicament2_"+(i-1)+"  input").val(note2);

		var note2 = $('#noteMedicament2_'+i+' khassQuantite input').val();
		$("#noteMedicament2_"+(i-1)+" khassQuantite input").val(note2);

        var note3 = $('#noteMedicament3_'+i+' input').val();
        $("#noteMedicament3_"+(i-1)+" input").val(note3);
	}

	if(nbListeMedicaments() <= 2 && id <= 2){
		$(".supprimerMedicament" ).replaceWith(
			"<i class='supprimerMedicament classToggledInputImg fas fa-times'  style='margin-left: 5px; margin-top: 10px; color: #cccccc;'></i>"
		);
	}
	if(nbListeMedicaments() != 1) {
		$('#Medicament_'+nbListeMedicaments()).remove();
	}
	if(nbListeMedicaments() == 1) {
		$("#supprimer_medicament").toggle(false);
	}
	if((nbListeMedicaments()+1) == 6){
		$("#ajouter_medicament").toggle(true);
	}

    $('.btn-prescription-medicamenteux').toggle(true);
    $('.btn-imprimer-prescription-medicamenteux').toggle(false);
    $('.btn-recharger-prescription-medicamenteux').toggle(true);
}

//VIDER LES CHAMPS DE L'ELEMENT SELECTIONNER
function vider_medicament_selectionne(id) {
	$("#medicament_0"+id).val("");
	$("#noteMedicament_"+id+" input").val("");
	$("#noteMedicament2_"+id+" input").val("");
    $("#noteMedicament3_"+id+" input").val("");

    $('.btn-prescription-medicamenteux').toggle(true);
    $('.btn-imprimer-prescription-medicamenteux').toggle(false);
    $('.btn-recharger-prescription-medicamenteux').toggle(true);
}

//bouton valider prescription medicament à afficher ou cacher
function btnValidPrescritMed() {
    $('.btn-prescription-medicamenteux').toggle(true);
    $('.btn-imprimer-prescription-medicamenteux').toggle(false);
    $('.btn-recharger-prescription-medicamenteux').toggle(true);
}

//Réafficher les données précédentes
var listeMedPresBaseDonnees = new Array();
function rechargerPrescriptionMedicamenteux() {

    $('.ligneMedicamentPrescriptionAffXYZ').remove("");
    console.log(listeMedPresBaseDonnees.length);

    var nbMedPres = listeMedPresBaseDonnees.length;

    if(nbMedPres != 0){
        partDefautMedicament(arrayMedicament, arrayForme, arrayTypeQuantiteMedicament, nbMedPres);
        $('.btn-imprimer-prescription-medicamenteux').toggle(true);
    }else{
        partDefautMedicament(arrayMedicament, arrayForme, arrayTypeQuantiteMedicament, 1);
        $('.btn-imprimer-prescription-medicamenteux').toggle(false);
    }

    //Affichage des médicaments
    //Affichage des médicaments
    $.each(listeMedPresBaseDonnees, function(key,value){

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
    $('.btn-recharger-prescription-medicamenteux').toggle(false);

    console.log(listeMedicamentsSelectionnes);
    if(!listeMedicamentsSelectionnes){
        $('.btn-prescription-medicamenteux').toggle(true);
        $('.btn-imprimer-prescription-medicamenteux').toggle(false);
    }

    if(listeMedPresBaseDonnees.length < 6){
        $("#ajouter_medicament").toggle(true);
    }

}

//Mettre à jour la liste des médicaments prescrits
function majListeMedPresBaseDonnees(consultation_id) {
    $.ajax({
        type:"GET",
        url: route('consultations.getMedicamentsOrdonnancePrescrit', consultation_id),
        dataType: 'json',
        success: function (data) {
            if(data.response != 0){
                var listeMedPres = data.param.data;
                listeMedPresBaseDonnees = listeMedPres;
                rechargerPrescriptionMedicamenteux();
            }else{
                $('.ligneMedicamentPrescriptionAffXYZ').remove("");
                partDefautMedicament(arrayMedicament, arrayForme, arrayTypeQuantiteMedicament, 1);
                $('.btn-imprimer-prescription-medicamenteux').toggle(false);

                if(listeMedPresBaseDonnees.length != 0){
                    $('.btn-recharger-prescription-medicamenteux').toggle(true);
                }
            }
        }
    });
}


//Verifier l'existence d'un id dans un object "push"
function valueExists(value) {
    return arrayMedicament.some(function(el) {
      return el.value === value;
    });
}

//Verifier l'existence d'un id dans un object "push"
function idExists(id) {
    return arrayMedicament.some(function(el) {
      return el.id == id;
    });
}


var listeMedicamentsSelectionnes = new Array();





// function validerPrescriptionMedicamenteux() {
//     var consultation_id = $('#consultation_id').val();

//     var listeMedicaments = new Array();
//     var listeNouvMedicaments = new Array();
//     for(var i = 1; i <= nbListeMedicaments(); i++){

//         if($('#medicament_0'+i).val()) {
//             var value = $.trim($('#medicament_0'+i).val());

//             //Pour convertir le premier caractère en majuscule
//             var string = value.charAt(0).toUpperCase() + value.slice(1);
//             console.log(string);

//             //Si le médicament existe déja dans la base, on enregistre
//             if(valueExists(string)){
//                 //Pour récupérer l'id du médicament
//                 var item = arrayMedicament.find(item => item.value === string);
//                 listeMedicaments.push({
//                     'medicament_id' : item.id,
//                     'forme' : $('#noteMedicament_'+i+' input').val(),
//                     'quantite' : $('#noteMedicament2_'+i+' .nb_medicament').val()+'*$*'+$('#noteMedicament2_'+i+' .quantite').val(),
//                     'posologie' : $('#noteMedicament3_'+i+' .posologie').val(),
//                 });

//             }
//             //Sinon on ajoute d'abord le médicament dans la base
//             else{
//                 listeNouvMedicaments.push({
//                     'designation' : string,
//                 });
//             }

//         }

//     }


//     //Enregistrement des médicaments sélectionnés et n'existant pas dans la base de données
//     //Enregistrement des médicaments sélectionnés et n'existant pas dans la base de données
//     listeNouvMedicaments = (listeNouvMedicaments.length != 0)?listeNouvMedicaments:null;
//     if(listeNouvMedicaments){
//         $.ajax({
//             type:"GET",
//             url: route('consultations.saveNouveauxMedicaments', 0),
//             dataType: 'json',
//             data: {tabNouvMedicaments : listeNouvMedicaments},
//             success: function (data) {
//                 //alert("de nouveaux médicaments sont ajoutés");
//                 console.log(data);
//                 initListesParametresTraitementMedicamenteux();
//                 validerPrescriptionMedicamenteux();

//             },error: function (data) {
//                 console.log(data.responseText);
//             }
//         });
//     }
//     console.log(listeNouvMedicaments);

//     //Enregistrement des médicaments sélectionnés et existant dans la base de données
//     //Enregistrement des médicaments sélectionnés et existant dans la base de données
//     listeMedicaments = (listeMedicaments.length != 0)?listeMedicaments:null;
//     $.ajax({
//         type:"GET",
//         url: route('consultations.saveMedicamentsOrdonnancePrescrit', consultation_id),
//         dataType: 'json',
//         data: {tabMedicamentsOrdonnance : listeMedicaments},
//         success: function (data) {
//             //console.log(data);
//             $('.btn-prescription-medicamenteux').toggle(false);
//             $('.btn-recharger-prescription-medicamenteux').toggle(false);

//             majListeMedPresBaseDonnees(consultation_id);
//         }
//     });

//     //console.log(listeMedicaments);
//     listeMedicamentsSelectionnes = listeMedicaments;
//     if(listeMedicaments){
//         //Placer le bouton pour imprimer l'ordonnance
//         $('.btn-imprimer-prescription-medicamenteux').toggle(true);
//     }else{
//         $('.btn-imprimer-prescription-medicamenteux').toggle(false);
//     }


// }


