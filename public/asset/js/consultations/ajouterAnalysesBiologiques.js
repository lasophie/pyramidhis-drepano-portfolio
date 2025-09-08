var base_url = window.location.toString();
var tabUrl = base_url.split("public");
var $isupp = 1;
var nbExamensDemandes = 0;



function creerLalisteActe ($listeDesElements) {

	nbExamensDemandes++;
	$('#nbDemandeExamenComplementaire').val(nbExamensDemandes);

    	var index = $("LesActes").length;

            $liste = "<div id='Acte_"+(index+1)+"' class='AnalyseBiologiqueLigneSuppRefresh'>"+
                        "<LesActes>"+
                        "<table class='table table-bordered table-sm corps-table' id='Examen' style='margin-bottom: 0px; width: 100%;'>"+
                        "<tr style='width: 100%;'>" +

                        "<th style='width: 4%;'>"+
                            "<label style='width: 100%; margin-top: 10px; margin-left: 5px; font-weight: bold; font-family: police2; font-size: 14px;' >"+(index+1)+"<span id='element_label'></span></label>" +
                        "</th >"+

                        "<th id='SelectTypeAnalyse_"+(index+1)+"' style='width: 25%;'>"+
                            "<select class='form-control selectric type_analyse_name_"+(index+1)+"' name='type_analyse_name_"+(index+1)+"' id='type_analyse_name_"+(index+1)+"' onchange='getListeAnalyseParType(this.value,"+(index+1)+")' style='width: 100%; margin-top: 3px; margin-bottom: 0px; font-size: 13px;' >"+
                            "";
                            for(var i = 1 ; i < $listeDesElements.length ; i++){
                                if($listeDesElements[i]){
                    $liste +="<option value='"+(i)+"'>"+$listeDesElements[i]+"</option>";
                                }
                            }
                    $liste +="</select>"+
                        "</th>"+

                        "<th id='Select_Analyse_Biologique_"+(index+1)+"' style='width: 62%;' >"+
                            "<select class='form-control selectric selectric_select  analyse_biologique_select_"+(index+1)+"' multiple='' name='analyse_biologique_select_"+(index+1)+"' id='analyse_biologique_selectionnees' onchange='btnControleAnalysesBiologiquesSelectionnees("+(index+1)+");' style='width: 100%; margin-top: 3px; margin-bottom: 0px; font-size: 13px;'>"+
                            "</select>"+
                        "</th>"+


                        "</tr>" +
                        "</table>" +
                        "</LesActes>" +
                        "</div>"+

                        "<script>"+
                        "$('#type_analyse_name_"+ (index+1) +"').val("+ (index+1) +").trigger('change').attr('disabled',true);"+
                        "$('.selectric_select').selectric();"+
                        "</script>";



            //AJOUTER ELEMENT SUIVANT
            $("#Acte_"+index).after($liste);

            //CACHER L'ICONE AJOUT QUAND ON A CINQ LISTES
            if((index+1) == 20){
                $("#ajouter_acte").toggle(false);
            }

            //AFFICHER L'ICONE SUPPRIMER QUAND ON A DEUX LISTES ET PLUS
            if((index+1) == ($isupp+1)){
                $("#supprimer_acte").toggle(true);
            }

        if(index+1 == 3 ) { $('#Acte_3 LesActes table').toggle(false); }
}

//NOMBRE DE LISTE AFFICHEES
function nbListeActe () {
	return $("LesActes").length;
}

//SUPPRIMER LE DERNIER ELEMENT
function supprimerAnalyseBio() {

		nbExamensDemandes--;
		$('#nbDemandeExamenComplementaire').val(nbExamensDemandes);

		//ON PEUT SUPPRIMER QUAND C'EST PLUS DE DEUX LISTE
		if(nbListeActe () >  $isupp){ $("#Acte_"+nbListeActe ()).remove(); }
		//ON CACHE L'ICONE SUPPRIMER QUAND ON A UNE LIGNE
		if(nbListeActe () == $isupp){
			$("#supprimer_acte").toggle(false);
			$(".supprimerActe" ).replaceWith(
			  "<i class='supprimerActe fas fa-times'  style='margin-left: 5px; margin-top: 10px; color: #cccccc;'></i>"
			);
		}
		//Afficher L'ICONE AJOUT QUAND ON A 20 LIGNES
		if((nbListeActe()+1) == 20){
			$("#ajouter_acte").toggle(true);
		}

}


var entre = 1;
var ListeType = [];
var tabListeAnalyseParType = [];
var tabAnalysesBiologiquesDataBase = [];
//FONCTION INITIALISATION (Par d�faut)
function partDefautAnalysesBiologiques (Liste, AnalysesBiologiquesBD, n) {

	tabListeAnalyseParType = arrayListeAnalyseParType;
    tabAnalysesBiologiquesDataBase = AnalysesBiologiquesBD;
	//console.log(tabListeAnalyseParType);

	var i = 0;
	for( i ; i < n ; i++){
		creerLalisteActe(Liste);
	}
	if(n == 1){
		$(".supprimerActe" ).replaceWith(
				"<i class='supprimerActe fas fa-times'  style='margin-left: 5px; margin-top: 10px; color: #cccccc;'></i>"
			);
	}

	if(entre == 1){
		ListeType = Liste;
		entre = 0;
	}

	//AFFICHER L'ICONE SUPPRIMER QUAND ON A DEUX LISTES ET PLUS
    if(nbListeActe () > 1){
    	$("#supprimer_acte").toggle(true);
    } else {
    	$("#supprimer_acte").toggle(false);
      }
}

//LISTE DES ANALYSE SUIVANT LE TYPE SELECTIONNER
function getListeAnalyseParType(type_analyse_id, ligne_id)
{
	var list = tabListeAnalyseParType;

    console.log(tabAnalysesBiologiquesDataBase.indexOf('21'));

	var option = "<option></option>";
	$.each(list, function(key,value){
		if(type_analyse_id == value.type_analyse_biologique_id){
            if(tabAnalysesBiologiquesDataBase.indexOf(String(value.id)) !== -1){
			    option +="<option value='"+value.id+"' selected>"+value.designation+"</option>";
            }else{
                option +="<option value='"+value.id+"'>"+value.designation+"</option>";
            }
		}
    });

    // console.log(ligne_id);
    // console.log(option);
	$(".analyse_biologique_select_"+ligne_id).html(option);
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

//tableau de type = ["","",""]
function isEmptyArrayFormatCote(list)
{ for(var i=0; i<list.length; i++){ if(list[i] !== "") return false; } return true; }

var analysesBiologiquesConsultationsDataBase = new Array();
var analysesBiologiquesConsultationsChanging = new Array();

function getAnalysesBiologiquesSelectionnees(){
    var analyse_biologique_select_1 = $('.analyse_biologique_select_1').val();
    var analyse_biologique_select_2 = $('.analyse_biologique_select_2').val();
    var analyse_biologique_select_4 = $('.analyse_biologique_select_4').val();
    var analyse_biologique_select_5 = $('.analyse_biologique_select_5').val();
    return analyse_biologique_select_1.concat(analyse_biologique_select_2, analyse_biologique_select_4, analyse_biologique_select_5);
}

function btnControleAnalysesBiologiquesSelectionnees(id)
{

    analysesBiologiquesConsultationsChanging = getAnalysesBiologiquesSelectionnees();

    if(JSON.stringify(analysesBiologiquesConsultationsChanging.sort()) != JSON.stringify(analysesBiologiquesConsultationsDataBase.sort())){
        if(jQuery.isEmptyObject(analysesBiologiquesConsultationsDataBase) && isEmptyArrayFormatCote(analysesBiologiquesConsultationsChanging)){
            $('.btn-analyse-biologique').toggle(false);
            $('.btn-imprimer-analyse-biologique').toggle(false);
        }else{
            $('.btn-analyse-biologique').toggle(true);
            $('.btn-imprimer-analyse-biologique').toggle(false);
        }

    }else{
        $('.btn-analyse-biologique').toggle(false);

        //Affichage du bouton d'impression
        if(!isEmptyArrayFormatCote(analysesBiologiquesConsultationsChanging)){
            $('.btn-imprimer-analyse-biologique').toggle(true);
        }else{
            $('.btn-imprimer-analyse-biologique').toggle(false);
        }
    }
}

function validerAnalyseBiologique()
{
    var consultation_id = $('#consultation_id').val();
    var tabAnanlysesBiologiquesSelect = getAnalysesBiologiquesSelectionnees();
    var tabAnalysesBiologiques = (!jQuery.isEmptyObject(tabAnanlysesBiologiquesSelect))?tabAnanlysesBiologiquesSelect:null;

    var formData = {
        tabAnanlysesBiologiques: tabAnalysesBiologiques,
        consultation_id: consultation_id,
    };

    console.log(formData);
    //return false;

    $.ajax({
        type: "GET",
        url: route('consultations.saveAnalysesBiologiques', consultation_id),
        data: formData,
        dataType: 'json',
        success: function (data) {
            console.log(data['response']);
            $('.btn-analyse-biologique').toggle(false);

            analysesBiologiquesConsultationsDataBase = tabAnanlysesBiologiquesSelect;
            if(!isEmptyArrayFormatCote(analysesBiologiquesConsultationsDataBase)){
                $('.btn-imprimer-analyse-biologique').toggle(true);
            }else{
                $('.btn-imprimer-analyse-biologique').toggle(false);
            }

            //Message de confirmation
            settingIziToast();
            iziToast.success({
                title: 'Enregistrement réussi !',
                message: "Analyse(s) bioloigique(s) enregistrée(s) avec succès !",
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
                message: "Analyse(s) bioloigique(s) pas enregistré(s) !",
                position: 'topCenter',
                icon: 'fas fa-exclamation-triangle',
            });
        }
    });

}
