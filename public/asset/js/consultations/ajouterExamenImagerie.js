var base_url = window.location.toString();
var tabUrl = base_url.split("public");
var nbExamenDemandesImagerie = 0;

function creerLalisteExamenImagerie ($listeDesElements) {
	nbExamenDemandesImagerie++;
	$('#nbDemandeExamenComplementaireImagerie').val(nbExamenDemandesImagerie);

    	var index = $("LesExamenImageries").length;
					$liste = "<div class='ExamensImagerieLigneSuppRefresh'>"+
                             "<div id='ExamenImagerie_"+(index+1)+"'>"+
							 "<LesExamenImageries>"+
							 "<table class='table table-bordered table-sm corps-table' id='Examen' style='margin-bottom: 0px; width: 100%;'>"+
							 "<tr style='width: 100%;'>" +

								"<th style='width: 4%;'>"+
									"<label style='width: 100%; margin-top: 10px; margin-left: 5px; font-weight: bold; font-family: police2; font-size: 14px;' >"+(index+1)+"<span id='element_label'></span></label>" +
								"</th >"+

								"<th id='SelectTypeAnalyse_"+(index+1)+"' style='width: 25%;'>"+
									"<select class='form-control selectric type_examen_imagerie_name_"+(index+1)+"' name='type_examen_imagerie_name_"+(index+1)+"' id='type_examen_imagerie_name_"+(index+1)+"' style='width: 100%; margin-top: 3px; margin-bottom: 0px; font-size: 13px;' >"+
									"";
									for(var i = 1 ; i < $listeDesElements.length ; i++){
										if($listeDesElements[i]){
							$liste +="<option value='"+(i)+"' style='color: red;'>"+$listeDesElements[i]+"</option>";
										}
									}
							$liste +="</select>"+
								"</th>"+

								"<th id='SelectAnalyse_"+(index+1)+"' style='width: 62%;' >"+
									"<select class='form-control selectric selectric_select examen_imagerie_name_"+(index+1)+"' multiple='' name='examen_imagerie_name_"+(index+1)+"' id='examen_imagerie_name_"+(index+1)+"'  onchange='btnControleExamensImagerieSelectionnes("+(index+1)+");'  style='width: 100%; margin-top: 3px; margin-bottom: 0px; font-size: 13px;'>";

                                        $liste +="<option value=''> </option>";
                                        $.each(tabListeExamenImagerieParType, function(key,value){

                                            if(tabAnalysesRadiologiquesDataBase.indexOf(String(value.id)) !== -1){
                                                $liste +="<option value='"+value.id+"' selected>"+value.designation+"</option>";
                                            }else{
                                                $liste +="<option value='"+value.id+"'>"+value.designation+"</option>";
                                            }

                                        });

                                    $liste +="</select>"+
								"</th>"+


                             "</tr>" +
                             "</table>" +
                             "</LesExamenImageries>" +
                             "</div>"+

							 "<script>"+
							 	"$('#type_examen_imagerie_name_"+ (index+1) +"').val("+ (index+1) +").attr('disabled',true);"+
                                "$('.selectric_select').selectric();"+
							 "</script>"+
                             "</div>";



                    //AJOUTER ELEMENT SUIVANT
                    $("#ExamenImagerie_"+index).after($liste);

}

//NOMBRE DE LISTE AFFICHEES
function nbListeExamenImagerie () {
	return $("LesExamenImageries").length;
}

var entre = 1;
var tabListeExamenImagerieParType = [];
var tabAnalysesRadiologiquesDataBase = [];

//FONCTION INITIALISATION (Par d�faut)
function partDefautExamenImagerie (Liste, analysesRadiologiesBD, n) {

    tabListeExamenImagerieParType = arrayListeExamenImagerieParType;
    tabAnalysesRadiologiquesDataBase = analysesRadiologiesBD;

	var i = 0;
	for( i ; i < n ; i++){
		creerLalisteExamenImagerie(Liste);
	}
	if(n == 1){
		$(".supprimerExamenImagerie" ).replaceWith(
				"<i class='supprimerExamenImagerie fas fa-times'  style='margin-left: 5px; margin-top: 10px; color: #cccccc;'></i>"
			);
	}

	if(entre == 1){
		entre = 0;
	}


}

















//tableau de type = ["","",""]
function isEmptyArrayFormatCoteImg(list)
{ for(var i=0; i<list.length; i++){ if(list[i] !== "") return false; } return true; }

var examenImagerieConsultationsDataBase = new Array();
var examenImagerieConsultationsChanging = new Array();

function btnControleExamensImagerieSelectionnes(id){
    var examensImagerieSelectionnes = $('.examen_imagerie_name_1').val();
    console.log(examensImagerieSelectionnes);
    examenImagerieConsultationsChanging = examensImagerieSelectionnes;

    if(JSON.stringify(examenImagerieConsultationsChanging.sort()) != JSON.stringify(examenImagerieConsultationsDataBase.sort())){
        if(jQuery.isEmptyObject(examenImagerieConsultationsDataBase) && isEmptyArrayFormatCoteImg(examenImagerieConsultationsChanging)){
            $('.btn-examen-imagerie').toggle(false);
            $('.btn-imprimer-examen-imagerie').toggle(false);
        }else{
            $('.btn-examen-imagerie').toggle(true);
            $('.btn-imprimer-examen-imagerie').toggle(false);
        }

    }else{
        $('.btn-examen-imagerie').toggle(false);

        //Affichage du bouton d'impression
        if(!isEmptyArrayFormatCoteImg(examenImagerieConsultationsChanging)){
            $('.btn-imprimer-examen-imagerie').toggle(true);
        }else{
            $('.btn-imprimer-examen-imagerie').toggle(false);
        }
    }
}


function validerExamenImagerie()
{
    var consultation_id = $('#consultation_id').val();
    var tabExamenImagerieSelect = $('.examen_imagerie_name_1').val();

    var tabExamensImageries = (!jQuery.isEmptyObject(tabExamenImagerieSelect))?tabExamenImagerieSelect:null;

    var formData = {
        tabExamensImageries: tabExamensImageries,
        consultation_id: consultation_id,
    };

    console.log(formData);
    //return false;

    $.ajax({
        type: "GET",
        url: route('consultations.saveExamensImageries', consultation_id),
        data: formData,
        dataType: 'json',
        success: function (data) {
            console.log(data['response']);
            $('.btn-examen-imagerie').toggle(false);

            examenImagerieConsultationsDataBase = tabExamenImagerieSelect;
            if(!isEmptyArrayFormatCoteImg(examenImagerieConsultationsDataBase)){
                $('.btn-imprimer-examen-imagerie').toggle(true);
            }else{
                $('.btn-imprimer-examen-imagerie').toggle(false);
            }

            //Message de confirmation
            settingIziToast();
            iziToast.success({
                title: 'Enregistrement réussi !',
                message: "Examen(s) imagerie(s) enregistrée(s) avec succès !",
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
                message: "Examen(s) imagerie(s) pas enregistré(s) !",
                position: 'topCenter',
                icon: 'fas fa-exclamation-triangle',
            });
        }
    });


}
