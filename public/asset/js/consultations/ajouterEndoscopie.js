var base_url = window.location.toString();
var tabUrl = base_url.split("public");

function creerLalisteEndoscopie () {

	var index = $("LesEndoscopies").length;
	$liste = "<div class='EndoscopiesLigneSuppRefresh'>"+
                "<div id='Endoscopie_"+(index+1)+"'>"+
				"<LesEndoscopies>"+
				"<table class='table table-bordered table-sm corps-table' id='' style='margin-bottom: 0px; width: 100%;'>"+
				"<tr style='width: 100%;'>" +

                    "<th style='width: 4%;'>"+
                        "<label style='width: 100%; margin-top: 10px; margin-left: 5px; font-weight: bold; font-family: police2; font-size: 14px;' >"+(index+1)+"<span id='element_label'></span></label>" +
                    "</th >"+

                    "<th id='SelectTypeEndoscoie_"+(index+1)+"' style='width: 25%;'>"+
                        "<select class='form-control type_endoscopie_name_"+(index+1)+"' name='type_endoscopie_name_"+(index+1)+"' id='type_endoscopie_name_"+(index+1)+"' onchange='btnControleEndoscopieIdSelectionnes("+(index+1)+");' style='width: 100%; margin-top: 3px; margin-bottom: 0px; font-size: 15px; font-weight: bold' >"+
                        "";
                            $liste +="<option value=''> </option>";
                            $.each(tabListeExamenEndoscopieParType, function(key,value){
                                $liste +="<option value='"+value.id+"' class='disabled-option disabled-option-"+value.id+"' >"+value.designation+"</option>";
                                tabListeExamenEndoscopieBD[value.id] = value.designation;
                            });
			$liste+="</select>"+
				    "</th>";

            $liste+="<th style='width: 47%;' >"+
					    "<input type='text' class='form-control  endoscopie_motif_"+(index+1)+"'  name='endoscopie_motif_"+(index+1)+"' id='endoscopie_motif_"+(index+1)+"' onchange='btnControleEndoscopieSelectionnes("+(index+1)+");' style='width: 100%; margin-top: 3px; margin-bottom: 0px; font-size: 15px; font-weight: bold'>"+
                    "</th>";

            $liste+="<th style='width: 15%;' >"+
					    "<select type='text' class='form-control  endoscopie_delais_"+(index+1)+"' name='endoscopie_delais_"+(index+1)+"' id='endoscopie_delais_"+(index+1)+"' onchange='btnControleEndoscopieSelectionnes("+(index+1)+");' style='width: 100%; margin-top: 3px; margin-bottom: 0px; font-size: 15px; font-weight: bold'>"+
                            "<option value=''>  </option>";

                            $.each(tabListeDelaisEndoscopieBD, function(key,value){
                                $liste +="<option value='"+value.id+"' >"+value.designation+"</option>";
                            });

            $liste+=       "</select>"+
                    "</th>";


			$liste +="</tr>" +
				"</table>" +
				"</LesEndoscopies>" +
				"</div>"+

                "<script>"+
                    //"$('#type_endoscopie_name_"+ (index+1) +"').val("+ (index+1) +");"+
                    //"$('.selectric_select').selectric();"+
                "</script>"+
                "</div>";


	//AJOUTER ELEMENT SUIVANT
	$("#Endoscopie_"+index).after($liste);

}

var tabListeExamenEndoscopieParType = [];
var tabListeDelaisEndoscopieBD = [];
var tabListeExamenEndoscopieBD = [];

//FONCTION INITIALISATION (Par d�faut)
function partDefautEndoscopie (Liste, endoscopiesBD,listeDelaisEndoscopieDataBase, n) {

    tabListeExamenEndoscopieParType = arrayListeExamenEndoscopieParType;
    tabListeDelaisEndoscopieBD = listeDelaisEndoscopieDataBase;

    console.log(endoscopiesBD);
    console.log('hassim');

	var i = 0;
	for( i ; i < n ; i++){
		creerLalisteEndoscopie();

        //Renseigner les informations sur les endoscopies sélectionnées
        if(endoscopiesBD.hasOwnProperty(i)){
            $('.type_endoscopie_name_'+(i+1)).val(endoscopiesBD[i][0]);
            $('.endoscopie_motif_'+(i+1)).val(endoscopiesBD[i][1]);
            $('.endoscopie_delais_'+(i+1)).val(endoscopiesBD[i][2]);

            tableauEndoscopieSelectionnes.push(endoscopiesBD[i][0]);
        }

	}

}



















//tableau de type = ["","",""]
function isEmptyArrayFormatCoteEndoscopie(list)
{ for(var i=0; i<list.length; i++){ if(list[i] !== "") return false; } return true; }

function isEmptyArrayMatriceFormatCoteEndoscopie(list)
{
    for(var i=0; i<list.length; i++){
        for(var j=0; j<list[i].length; j++){
            if(list[i][j] !== ""){
                return false;
            }
        }
    }

    return true;
}


var tableauEndoscopieSelectionnes = new Array();

function btnControleEndoscopieIdSelectionnes(id){
    $('.btn-endoscopie').toggle(true);
    $('.btn-imprimer-endoscopie').toggle(false);

    var endoscopie_id = $('#type_endoscopie_name_'+id).val();

    //vérifiez sur les différents champs est ce que l'endoscopie existe déjà
    for( var i = 1 ; i <= 4 ; i++){
        if(i != id && $('#type_endoscopie_name_'+i).val() ===  endoscopie_id && $('#type_endoscopie_name_'+i).val()){
            alert(" '"+ tabListeExamenEndoscopieBD[$('#type_endoscopie_name_'+id).val()]+"' est déjà selectionné");
            $('.btn-endoscopie').toggle(false);
            return false;
        }
    }

    $('.btn-endoscopie').toggle(true);
}

function btnControleEndoscopieSelectionnes(id){
    $('.btn-endoscopie').toggle(true);
    $('.btn-imprimer-endoscopie').toggle(false);
}


function getInfosEndoscopiesSelectionnes(nb){

    var infosDonnees = new Array();
    var i;
    var j=0;
    for(i=1 ; i<=nb ; i++){
        if($('#type_endoscopie_name_'+i).val()){
            infosDonnees[j] = new Array();
            infosDonnees[j][0] = $('#type_endoscopie_name_'+i).val();
            infosDonnees[j][1] = $('#endoscopie_motif_'+i).val();
            infosDonnees[j][2] = $('#endoscopie_delais_'+i).val();
            j++;
        }
    }

    return infosDonnees;
}


function validerEndoscopie()
{
    var consultation_id = $('#consultation_id').val();
    var tabEndoscopieSelect = getInfosEndoscopiesSelectionnes(4);

    var tabEndoscopies = (!isEmptyArrayMatriceFormatCoteEndoscopie(tabEndoscopieSelect))?tabEndoscopieSelect:null;

    var formData = {
        tabEndoscopies: tabEndoscopies,
        consultation_id: consultation_id,
    };

    console.log(formData);
    //return false;

    $.ajax({
        type: "GET",
        url: route('consultations.saveEndoscopies', consultation_id),
        data: formData,
        dataType: 'json',
        success: function (data) {
            console.log(data['response']);
            $('.btn-endoscopie').toggle(false);

            if(!isEmptyArrayMatriceFormatCoteEndoscopie(tabEndoscopieSelect)){
                $('.btn-imprimer-endoscopie').toggle(true);
            }else{
                $('.btn-imprimer-endoscopie').toggle(false);
            }

            //Message de confirmation
            settingIziToast();
            iziToast.success({
                title: 'Enregistrement réussi !',
                message: "Endoscopie(s) enregistrée(s) avec succès !",
                position: 'topCenter',
                icon: 'fas fa-check',
            });
        },
        error: function (data) {
            console.log(data.responseText);

            //Message d'erreur d'enregistrement
            settingIziToast();
            iziToast.error({
                title: "Echec de l'enregistrement !",
                message: "Endoscopie(s) pas enregistré(s) !",
                position: 'topCenter',
                icon: 'fas fa-exclamation-triangle',
            });
        }
    });


}

