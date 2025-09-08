<!DOCTYPE html>
<html xmlns="">
<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    </head>
    <body>

        <style>
            .table-width{
                width: 100%;

            }
            .tr-width-1{
                width: 100%;
                font-size: 15px;
            }
            .tr-width-1 td{ /*En tête du document */
                width: 33%;
                height: 90px;
                /* border: 1px solid gray; */
                vertical-align: top;
                line-height: 20px;
                color:  rgb(2, 105, 2);
            }
            .tr-width-2 td{ /*Corps du document - part 1*/
                width: 100%;
                height: 35px;
                /* border-top: 1px solid #adafad;
                border-bottom: 2px solid #099115; */
                /* background: #f1f1f1; */
            }
            .tr-width-3{

            }
            .tr-width-3 td{ /*Corps du document - part 2*/
                width: 100%;
                height: 100px;
                vertical-align: top;
                background: white;
                /* border: 1px solid gray; */
            }

            .tr-width-3-a td{ /*Corps du document - part 2*/
                width: 100%;
                height: 100px;
                vertical-align: top;
                background: white;
                /* border: 1px solid gray; */
            }

            .tr-width-4 td{ /*Corps du document - part 3*/
                width: 33%;
                height: 40px;
                /* border: 1px solid gray; */
                position: relative;
                top: 0px;
                vertical-align: bottom;
            }


            footer{
                width: 100%;
                height: 1px;
                padding-top: 3px;
                bottom: 0px;
                left: 0px;
                position: fixed;
                text-align: right;
                background: rgba(157, 204, 49, 0.6);
                color:  rgb(2, 105, 2);
            }

            .block-2 {
                right: 0;
                position: absolute;
            }

            .block-1 {
                left: 0;
                position: absolute;
            }



            .tr-width-2 td div{
                font-family: Times;
                font-size: 18px;
                text-align: center;
                color: rgb(10, 143, 10);
                font-weight: bold;
                margin-top: -30px;
            }
            .tr-width-2 img{
                width: 100%;
                height: 35px;
                margin-left: 0px;
            }

            .tr-width-1 img{
                width: 178px;
                height: 68px;
                margin-top: 0px;
            }
            .tr-width-1 .col3{
                line-height: 21px;
                width: 35%;
                font-family: Times;
                color:  rgb(2, 83, 2);
            }
            .corps-document-part2, .corps-document-part2-2{
                border-collapse:collapse;
            }
            .corps-document-part2{
                margin-top: 10px;
                margin-bottom: 1.5px;
            }
            .corps-document-part2 .part2-tete td{
                border: 1px solid #b6b4b4;
                vertical-align: middle;
                text-align: left;
                height: 36px;
                background: rgb(219, 217, 217);
                font-size: 18px;
                font-weight: bold;
                padding-left: 10px;
            }
            .corps-document-part2-2 .part2-corps td{
                padding-left: 10px;
                height: 35px;
                background: #fefefe;
                vertical-align: middle;
                border-left: 1px solid #b6b4b4;
                border-right: 1px solid #b6b4b4;
                border-bottom: 1px solid #b6b4b4;
                font-family: Tahoma;
                font-size: 16px;
            }

            .tr-width-3 .line-white td{
                background: #fefefe;
            }

            .tr-width-3 .line-gray td{
                background: #eeeeee;
            }




            .corps-document-div{
                width: 100%;
                min-height: 100px;
            }

            .row {
                width: 100%;
                margin: 0 auto;
                margin-top: 3px;
            }
            .block {
                float: left;
                min-height: 100px;
            }

            .block-photo{
                width: 15%;
                background: white;
            }
            .block-photo img{
                width: 100px;
                height: 100px;
                background: white;
                padding-left: 2px;
                opacity: 0.7;
            }

            .block-info-part1{
                width: 50%;
                background: rgba(153, 245, 156, 0.2);
                border-top-right-radius: 7%;
                border-bottom-right-radius: 7%;
                border-top-left-radius: 1%;
                border-bottom-left-radius: 1%;
                margin-right: 5px;
                border: 1px solid rgba(188, 227, 104, 0.6);

            }
            .block-info-part2{
                width: 33%;
                background: rgba(153, 245, 156, 0.2);
                border-top-right-radius: 7%;
                border-bottom-right-radius: 7%;
                border-top-left-radius: 1%;
                border-bottom-left-radius: 1%;
                border: 1px solid rgba(188, 227, 104, 0.6);
            }

            .block-info-part1 div, .block-info-part2 div{
                font-family: Times;
                font-size: 17px;
                text-align: left;
                color:  rgb(2, 105, 2);
                margin-left: 10px;
                font-weight: normal;

            }

            .block-info-part1 .prenomNom{
                font-size: 20px;
                height: 24px;
                overflow: hidden;
                font-weight: normal;
                color:  rgb(2, 105, 2);
            }

            .block-info-part1 div span, .block-info-part2 div span{
                font-weight: normal;
                font-size: 14px;
                font-style: italic;
                color: rgb(10, 143, 10);
            }

            .block-info-part1 .adresse, .block-info-part2 .adresse{
                margin-top: 3px;
                height: 24px;
                overflow: hidden;
            }

            .block-info-part2 .adresse2{
                margin-top: 3px;
                height: 21px;
                overflow: hidden;
            }

            .separateur-line{
                width: 99%;
                margin-left: 3px;
                height: 3px;
                margin-top: 6px;
                background: rgba(131, 212, 129, 0.5);
            }



            .corps-div-info-cons{
                width: 100%;
            }

            .corps-div-info-cons .title{
                line-height: 1.5em;
                display: inline-block;
                padding: 3px 10px 3px;
                margin-top: 7px;
                margin-right: -3px;
                padding-top: 7px;
                padding-bottom: 1px;
                padding-left: 15px;
                background: rgba(131, 212, 129, 0.3);
                border-top-left-radius: 50%;
                border-bottom-left-radius: 50%;
                border-bottom-right-radius: 5%;
                font-family: Times;
                font-size: 17px;
                text-align: center;
                color: rgb(10, 143, 10);
                font-style: normal;
                border-bottom: 3px solid rgba(58, 71, 41, 0.4);
                border-left: 2px solid rgba(200, 245, 145, 0.5);
                vertical-align: top;
            }
            .corps-div-info-cons .title-1{
                border-right: 3px solid rgba(28, 119, 8, 0.4);
                border-bottom: 3px solid rgba(200, 245, 145, 0.1);
                border-bottom-right-radius: 0%;
            }

            .corps-div-info-cons .content-block{
                height: 35px;

            }
            .corps-div-info-cons .content-block-1{
                display: inline-block;
                padding: 0px;
                /* margin-top: 0px !important; */
                padding-left: 10px;
                padding-right: 10px;

                margin-bottom: -8px !important;

                background: rgba(131, 212, 129, 0.15);
                min-height: 36px;
                text-align: justify;
                font-family: Arial, Helvetica, sans-serif;
                color: rgb(2, 105, 2);
            }

            .corps-div-info-cons .type-1{
                min-width: 71%;
                max-width: 71%;
            }

            .corps-div-info-cons .type-1-a{
                min-width: 72%;
                max-width: 72%;
            }

            .corps-div-info-cons .type-2{
                min-width: 69%;
                max-width: 69%;
            }

            .corps-div-info-cons .type-3{
                min-width: 64%;
                max-width: 64%;
            }

            .corps-div-info-cons .content-block-1 div{
                padding: 5px;
                padding-top: 7px;
            }


            .corps-div-info-cons-2 .title{
                line-height: 1.5em;
                padding: 3px;
                margin-top: 7px;
                padding-left: 15px;
                background: rgba(131, 212, 129, 0.3);
                border-top-left-radius: 50%;
                border-bottom-left-radius: 5%;
                border-bottom-right-radius: 5%;
                font-family: Times;
                font-size: 17px;
                text-align: left;
                color: rgb(10, 143, 10);
                font-style: normal;
                border-bottom: 3px solid rgba(200, 245, 145, 0.4);
                border-left: 2px solid rgba(200, 245, 145, 0.5);
            }
            .corps-div-info-cons-2 .title-1{
                border-right: 3px solid rgba(200, 245, 145, 0.1);
                border-bottom: 3px solid rgba(28, 119, 8, 0.4);
                border-bottom-right-radius: 0%;
            }
            .corps-div-info-cons-2 .content-block{
                line-height: 1.5em;
                background: red;
            }
            .corps-div-info-cons-2 .content-block-1{
                margin-top: 0px;
                background: rgba(131, 212, 129, 0.12);
                min-width: 100%;
                max-width: 100%;
                text-align: justify;
                font-family: Arial, Helvetica, sans-serif;
                color:  rgb(2, 105, 2);
                border-bottom-left-radius: 2%;
            }
            .corps-div-info-cons-2 .content-block-1 div{
                padding-left: 15px;
                padding-bottom: 7px;
                padding-right: 5px;
            }

            .corps-div-info-cons .content-block-1 div .valeur-constantes,
            .corps-div-info-cons-2 .content-block-1 div .valeur-constantes{
                font-weight: normal;
                font-size: 19px;
            }

            .designTab, .designTabResultatExamenComp{
                border-collapse:collapse;
                width: 100%;
                margin-top: 3px;
            }
            .designTab tr, .designTabResultatExamenComp tr{
                width: 100%;
            }
            .designTab tr td{
                border-top: 1px solid rgb(185, 219, 177);
                border-bottom: 1px solid rgb(185, 219, 177);
                padding: 5px;
            }

            .designTab .ligne-entete-tab-endoscopie td, .designTabResultatExamenComp .ligne-entete-tab-endoscopie td{
                border-top: 1px solid rgba(185, 219, 177, 0);

            }

            .designTabResultatExamenComp tr td{
                border-top: 1px solid rgb(185, 219, 177);
                padding: 5px;
            }

            .ligne-entete-tab-rdv td span{
                padding-left: 3px;
            }

        </style>

        <!-- Pied de page-->
        <footer>
            <div class="block-1">www.simens.sn</div>
            <div class="block-2">Tél: 77 000 00 00</div>
        </footer>

        <table class="table-width">
            <!-- En tête du document -->
            <tr class="tr-width-1">
                <td class="col3" style="text-align: center;">
                    République du Sénégal<br>
                    Centre Hospitalier Régional de Saint-Louis (CHRSL) / Sénégal<br><br>
                </td>

                <td></td>

                <td style="text-align: center;">
                    <img alt="logo_chrsl" src="{{ public_path('asset/img/chrsl.png') }}">
                    <div style="margin-top: -2px;"> <span style="font-weight: bold;">Chirurgie générale</span> </div>
                </td>

            </tr>

            <!-- Corps du document - part 1 -->
            <tr class="tr-width-2">
                <td colspan="3">
                    <img alt="image_titre" src="{{ public_path('asset/img/designTitreImg.png') }}">
                    <div> FICHE DE CONSULTATION </div>
                </td>
            </tr>

        </table>

        <!-- Informations du patient -->
        <div class="corps-document-div">
            <div class="row" style="background: re;">
                <div class="block block-photo">
                    <img alt="image-profil-patient" src="{{ ($infosPatConsultationPatient[0][0]->sexe == 1)?public_path('asset/img/People-Patient-Male-icon-2.png'):public_path('asset/img/People-Patient-Female-icon-2.png') }}">
                </div>
                <div class="block block-info-part1">
                    <div class="prenomNom"> {{ $infosPatConsultationPatient[0][0]->prenom.' '.$infosPatConsultationPatient[0][0]->nom }} </div>
                    <div class="sexeAge"> <span>Sexe : </span> {{ ($infosPatConsultationPatient[0][0]->sexe == 1)?'Masculin':'Féminin' }} <span> &nbsp;&nbsp;&nbsp;&nbsp; Age : </span> {{ $infosPatConsultationPatient[0][0]->age.' ans'}} &nbsp;&nbsp;&nbsp;&nbsp;  <span>Stat. mat.</span> - </div>
                    <div class="adresse"> <span>Adresse : </span> {{ $infosPatConsultationPatient[0][0]->adresse }} </div>
                    <div class="phone adresse"> <span>Téléphone : </span> {{ $infosPatConsultationPatient[0][0]->telephone_personnel }} {{ ($infosPatConsultationPatient[0][0]->telephone_secondaire)?' / '.$infosPatConsultationPatient[0][0]->telephone_secondaire:'' }}</div>
                </div>
                <div class="block block-info-part2">
                    <div class="adresse2"> <span>Num. dossier : </span> {{ $infosPatConsultationPatient[0][0]->numero_dossier }} </div>
                    <div class="adresse2"> <span>Num. consultation : </span> {{ $infosPatConsultationPatient[0][0]->numeroConsultation }} </div>
                    <div class="adresse2"> <span>Consulté le </span> {{ $infosPatConsultationPatient[0][0]->date }} à {{ $infosPatConsultationPatient[0][0]->heure }} </div>
                    <div class="adresse2"> <span>Type consultation : </span> {{ ($infosPatConsultationPatient[0][0]->type_consultation == 1)?"Externe":"Urgence" }} </div>
                </div>
            </div>
        </div>
        <div class="separateur-line"> </div>

        <div style="position: relative; bottom: 0px; color:  rgb(2, 105, 2); padding-left: 10px;">
            <span style="font-size: 10px;"> Admis par :</span>
            <span style="font-size: 13px;"> {{ $infosPatConsultationPatient[0][0]->prenom_secretaire.' '.$infosPatConsultationPatient[0][0]->nom_secretaire; }}</span>
            &nbsp;  &nbsp; &nbsp; &nbsp;
            <span style="font-size: 10px;"> Médecin consultant :</span>
            <span style="font-size: 13px;"> {{ $infosPatConsultationPatient[0][0]->med_user_type==2?$infosPatConsultationPatient[0][0]->prenom_medecin.' '.$infosPatConsultationPatient[0][0]->nom_medecin:"-" }}</span>
            
        </div>

        <div class="separateur-line"> </div>

        <!--
         * ------------------------------------------------------------------------------------------------
         * VERSION CONSULTATION EXTERNE  --- VERSION CONSULTATION EXTERNE  --- VERSION CONSULTATION EXTERNE
         * ------------------------------------------------------------------------------------------------
         */
        -->

        <!-- Motif de consultation -->
        <?php if($infosPatConsultationPatient[1]->motifs_consultations){ ?>

            <?php
                $listeMotifsConsultations = "";
                $infosMotifsConsultations = $infosPatConsultationPatient[1]->motifs_consultations;

                foreach ($infosMotifsConsultations as $key => $value) {
                    $listeMotifsConsultations .= " &bull; <span style='font-size: 14px;'>".$value->designation."</span> &nbsp;&nbsp;&nbsp;";
                }
            ?>

            <div class="corps-div-info-cons-2">
                <div class="title title-1"> Motif de consultation </div>
                <div class="content-block content-block-1 type-1"> <div> <?php echo $listeMotifsConsultations ?> </div></div>
            </div>

        <?php } ?>


        <!-- Durée d'évolution des signes -->
        <?php if($infosPatConsultationPatient[0][0]->duree_evolution_signes && strlen( $infosPatConsultationPatient[0][0]->duree_evolution_signes ) < 63 ){ ?> <!-- Lorsque le motif est court -->
            <div class="corps-div-info-cons">
                <div class="title title-1"> Durée d'évolution des signes </div>
                <div class="content-block content-block-1 type-3"> <div><span style='font-size: 14px;'> {{ $infosPatConsultationPatient[0][0]->duree_evolution_signes }}  </span></div></div>
            </div>
        <?php }elseif($infosPatConsultationPatient[0][0]->duree_evolution_signes){ ?>
            <div class="corps-div-info-cons-2">
                <div class="title title-1"> Durée d'évolution des signes </div>
                <div class="content-block content-block-1"> <div><span style='font-size: 14px;'> {{ $infosPatConsultationPatient[0][0]->duree_evolution_signes }}  </span></div></div>
            </div>
        <?php } ?>


        <!-- Constantes -->
        <?php if($infosPatConsultationPatient[1]->constantes){ ?>
            <?php $constantes = $infosPatConsultationPatient[1]->constantes[0]; ?>

            <?php 
                if(
                    $constantes->temperature || $constantes->poids || $constantes->taille ||
                    $constantes->pouls || $constantes->frequence_respiratoire || $constantes->glycemie_capillaire ||
                    ($constantes->pression_arterielle_max && $constantes->pression_arterielle_min)
                ){
            ?>

                <div class="corps-div-info-cons-2">
                    <div class="title title-1"> Constantes </div>
                    <div class="content-block content-block-1">
                        <div>
                            <?php if($constantes->temperature){ ?>
                                &bull; <span style='font-size: 14px;'> Température = </span><span class="valeur-constantes"><span style='font-size: 17px; font-weight: bold;'> {{ $constantes->temperature }} </span></span>°C &nbsp;&nbsp;&nbsp;&nbsp;
                            <?php } ?>
                            <?php if($constantes->poids){ ?>
                                &bull; <span style='font-size: 14px;'> Poids = </span><span class="valeur-constantes"><span style='font-size: 17px; font-weight: bold;'>  {{ $constantes->poids }} </span></span>kg &nbsp;&nbsp;&nbsp;&nbsp;
                            <?php } ?>
                            <?php if($constantes->taille){ ?>
                                &bull; <span style='font-size: 14px;'>Taille = </span><span class="valeur-constantes"><span style='font-size: 17px; font-weight: bold;'>  {{ $constantes->taille }} </span></span>cm &nbsp;&nbsp;&nbsp;&nbsp;
                            <?php } ?>
                            <?php if($constantes->pouls){ ?>
                                &bull; <span style='font-size: 14px;'> Pouls = </span><span class="valeur-constantes"><span style='font-size: 17px; font-weight: bold;'>  {{ $constantes->pouls }} </span></span>bat/min &nbsp;&nbsp;&nbsp;&nbsp;
                            <?php } ?>
                            <?php if($constantes->frequence_respiratoire){ ?>
                                <br>
                                &bull; <span style='font-size: 14px;'> Fréquence respiratoire = </span><span class="valeur-constantes"><span style='font-size: 17px; font-weight: bold;'> {{ $constantes->frequence_respiratoire }} </span></span>bat/min &nbsp;&nbsp;&nbsp;&nbsp;
                            <?php } ?>
                            <?php if($constantes->glycemie_capillaire){ ?>
                                &bull; <span style='font-size: 14px;'> Glycémie capillaire = </span><span class="valeur-constantes"><span style='font-size: 17px; font-weight: bold;'>  {{ $constantes->glycemie_capillaire }} </span></span>g/l &nbsp;&nbsp;&nbsp;&nbsp;
                            <?php } ?>
                            <?php if($constantes->pression_arterielle_max && $constantes->pression_arterielle_min){ ?> 
                                <?php /* if($constantes->frequence_respiratoire && $constantes->glycemie_capillaire){ ?> <br> <?php } */ ?>
                                &bull; <span style='font-size: 14px;'> P.A = </span><span class="valeur-constantes"><span style='font-size: 17px; font-weight: bold;'> {{ $constantes->pression_arterielle_max.'/'.$constantes->pression_arterielle_min }} </span></span>mmHg &nbsp;
                            <?php } ?>
                        </div>
                    </div>
                </div>

            <?php } ?>

        <?php } ?>


        <!-- Bandelettes urinaires -->
        <?php if($infosPatConsultationPatient[1]->bandelettes_urinaires){ ?>
            <div class="corps-div-info-cons">
                <div class="title title-1"> Bandelettes urinaires </div>
                <div class="content-block content-block-1 type-1-a">
                    <div>
                        <?php
                            $bandelettesUrinaires = $infosPatConsultationPatient[1]->bandelettes_urinaires;
                            foreach ($bandelettesUrinaires as $key => $value) {
                                $typeBandelette = ($value->type == 1)?'Albumine':(($value->type == 2)?'Sucre':'Corps-cétonique');
                        ?>
                                <span style='font-size: 14px;'> &bull; <?php echo $typeBandelette; ?> = </span><span class="valeur-constantes"><span style='font-size: 17px; font-weight: bold;'>  {{ $value->croix; }} </span></span> &nbsp;&nbsp;&nbsp;&nbsp;
                        <?php
                            }
                        ?>


                    </div>
                </div>
            </div>
        <?php }?>


        <!--
         * -------------------------------------------------------------------------------------------
         * VERSION GASTRO  --- VERSION GASTRO --- VERSION GASTRO --- VERSION GASTRO --- VERSION GASTRO
         * -------------------------------------------------------------------------------------------
        -->

        <!-- Informations de la consultation -->
        <?php if($infosPatConsultationPatient[0][0]->admission_motif){ ?>
            <div class="corps-div-info-cons">
                <div class="title title-1"> Motif de l'admission </div>
                <div class="content-block content-block-1 type-1"> <div> {{ $infosPatConsultationPatient[0][0]->admission_motif}} </div></div>
            </div>
        <?php } ?>

        <!-- Motif de consultation -->
        <?php if($infosPatConsultationPatient[1]->motifs_consultation && strlen( $infosPatConsultationPatient[1]->motifs_consultation[0]->motif) < 63 ){ ?> <!-- Lorsque le motif est court -->
            <div class="corps-div-info-cons">
                <div class="title title-1"> Motif de consultation </div>
                <div class="content-block content-block-1 type-1"> <div> {{ $infosPatConsultationPatient[1]->motifs_consultation[0]->motif }}  </div></div>
            </div>
        <?php }elseif($infosPatConsultationPatient[1]->motifs_consultation){ ?>
            <div class="corps-div-info-cons-2">
                <div class="title title-1"> Motif de consultation </div>
                <div class="content-block content-block-1"> <div> {{ $infosPatConsultationPatient[1]->motifs_consultation[0]->motif }}  </div></div>
            </div>
        <?php } ?>

        <!-- Histoire de la maladie -->
        <?php if($infosPatConsultationPatient[1]->histoire_maladie && $infosPatConsultationPatient[1]->histoire_maladie[0]->renseignement){ ?>
            <div class="corps-div-info-cons-2">
                <div class="title title-1"> Histoire de la maladie </div>
                <div class="content-block content-block-1"> <div> {{ $infosPatConsultationPatient[1]->histoire_maladie[0]->renseignement }} </div></div>
            </div>
        <?php } ?>

        <!-- Résumé médical -->
        <?php if($infosPatConsultationPatient[1]->resume_medical && $infosPatConsultationPatient[1]->resume_medical[0]->resume){ ?>
            <div class="corps-div-info-cons-2">
                <div class="title title-1"> Résumé médical </div>
                <div class="content-block content-block-1"> <div> {{ $infosPatConsultationPatient[1]->resume_medical[0]->resume }} </div></div>
            </div>
        <?php } ?>

        <!--
         * -------------------------------------------------------------------------------------------
         * -------------------------------------------------------------------------------------------
         * -------------------------------------------------------------------------------------------
        -->

        <!-- Examen Physique -->
        <?php if($infosPatConsultationPatient[1]->examen_physique && $infosPatConsultationPatient[1]->examen_physique[0]->libelle){ ?>
            <div class="corps-div-info-cons-2">
                <div class="title title-1"> Examen Physique </div>
                <div class="content-block content-block-1"> <div><span style='font-size: 14px;'> {{ $infosPatConsultationPatient[1]->examen_physique[0]->libelle }} </span></div></div>
            </div>
        <?php } ?>

        <!-- Diagnostics -->
        <?php if($infosPatConsultationPatient[1]->diagnostics){ ?>
            <div class="corps-div-info-cons-2">
                <div class="title title-1"> Diagnostic (préliminaire et/ou final) </div>
                <div class="content-block content-block-1">
                    <div>

                        <?php
                            $diagnostics = $infosPatConsultationPatient[1]->diagnostics;
                            foreach ($diagnostics as $key => $value) {
                        ?>
                            &bull; <span style='font-size: 14px;'>{{ $value->designation; }}</span> &nbsp;&nbsp; <br>
                        <?php
                            }
                        ?>

                    </div>
                </div>
            </div>
        <?php } ?>


        <!-- Examens complémentaires -->
        <!-- Examens complémentaires -->

        <!-- DEMANDE --->
        <!-- DEMANDE --->

        <!-- Analyses biologiques -->
        <?php if($infosPatConsultationPatient[1]->analyses_biologiques){ ?>

            <?php
                $listeAnalyseBio = "";
                $infosPatConsultation = $infosPatConsultationPatient[1]->analyses_biologiques;

                foreach ($infosPatConsultation as $key => $value) {
                    $listeAnalyseBio .= " &bull; ".$value->designation." &nbsp;&nbsp;&nbsp;";
                }
            ?>

            <div class="corps-div-info-cons-2">
                <div class="title title-1"> Analyses biologiques </div>
                <div class="content-block content-block-1"> <div> <?php echo $listeAnalyseBio; ?> </div></div>
            </div>

        <?php } ?>


        <!-- Examens d'imagerie -->
        <?php if($infosPatConsultationPatient[1]->analyses_radiologiques){ ?>

            <?php
                $listeAnalyseRadio = "";
                $infosPatConsultation = $infosPatConsultationPatient[1]->analyses_radiologiques;

                foreach ($infosPatConsultation as $key => $value) {
                    $listeAnalyseRadio .= " &bull; ".$value->designation." &nbsp;&nbsp;&nbsp;";
                }
            ?>

            <div class="corps-div-info-cons">
                <div class="title title-1"> Analyses radiologiques </div>
                <div class="content-block content-block-1 type-2"> <div> <?php echo $listeAnalyseRadio; ?> </div></div>
            </div>

        <?php } ?>

        <!-- Endoscopie -->
        <?php if($infosPatConsultationPatient[1]->endoscopies){ ?>

            <?php
                //Liste des délais de RDV
                $listeDelaisRdv = array();
                $listeDelaisRdv = (array)$infosPatConsultationPatient[1]->liste_delais_rdv;

                //Liste des endoscopies prescrites
                $infosPatConsultation = $infosPatConsultationPatient[1]->endoscopies;

                //Tableau des informations
                $listeEndoscopie = "<table class='tabInfosEndoscopie designTab' style='width: 100%;'>";

                $listeEndoscopie .= "<tr class='ligne-entete-tab-endoscopie' style='width: 100%; color: rgb(10, 143, 10); line-height: 20px; font-style: italic; font-family: times new roman;'><td style='width: 25%;'>Examen</td> <td style='width: 20%;'>Délai</td> <td style='width: 55%;'>Motif</td>  </tr>";


                foreach ($infosPatConsultation as $key => $value) {

                    $delais = ($value->endoscopie_delai_id)?($listeDelaisRdv[$value->endoscopie_delai_id]):'-';
                    $motif = ($value->motif)?($value->motif):"-";

                    $listeEndoscopie .= "<tr style='width: 100%;'>";
                    $listeEndoscopie .= "<td>".$value->designation."</td>";
                    $listeEndoscopie .= "<td style='border-left: 1px solid rgb(185, 219, 177);'>".$delais."</td>";
                    $listeEndoscopie .= "<td style='border-left: 1px solid rgb(185, 219, 177);'>".$motif."</td>";
                    $listeEndoscopie .= "</tr>";
                }
                $listeEndoscopie .= "</table>";

            ?>

            <div class="corps-div-info-cons-2">
                <div class="title title-1"> Examens endoscopiques </div>
                <div class="content-block content-block-1"> <div> <?php echo $listeEndoscopie; ?> </div></div>
            </div>

        <?php } ?>


        <!-- RESULTATS --->
        <!-- RESULTATS --->

        <!-- Analyses biologiques -->
        <?php if($infosPatConsultationPatient[1]->resultats_examens_complementaires){ ?>

            <?php
                $listeAnalyseBio = "";
                $infosResultatsExamensComp = $infosPatConsultationPatient[1]->resultats_examens_complementaires;

                $resultatHemogrammes = $infosResultatsExamensComp->resultatHemogrammes;
                $resultatTps = $infosResultatsExamensComp->resultatTps;
                $resultatIonogrammes = $infosResultatsExamensComp->resultatIonogrammes;
                $resultatGroupages = $infosResultatsExamensComp->resultatGroupages;
                $resultatAutreAnalyseBiologiques = $infosResultatsExamensComp->resultatAutreAnalyseBiologiques;
                $resultatExamenImageries = $infosResultatsExamensComp->resultatExamenImageries;
                $resultatAutreExamenImageries = $infosResultatsExamensComp->resultatAutreExamenImageries;
                $resultatEndoscopies = $infosResultatsExamensComp->resultatEndoscopies;
                $resultatAutreEndoscopies = $infosResultatsExamensComp->resultatAutreEndoscopies;

                $entreTps  = 0;
                $entreIono = 0;
                $entreGsrh = 0;
                $entreAuAn = 0;
            ?>

            <?php    

                /**
                 * ----------------------------------------------------
                 * --------------- ANALYSES BIOLOGIQUES ---------------
                 * ----------------------------------------------------
                 */
                 $infoResultHemogrammes = "";
                 $infoResultTps = "";
                 $inforesultatIonogrammes = "";
                 $inforesultGroupages = "";
                 $infoResultAutreAnalyseBiologiquess = "";
                if(
                    $resultatHemogrammes || $resultatTps || $resultatIonogrammes || 
                    $resultatAutreAnalyseBiologiques || $resultatExamenImageries || $resultatGroupages 
                ){

                    
                    if($resultatHemogrammes){
                        $infoResultHemogrammes .= "<table class='tabInfosEndoscopie designTabResultatExamenComp' style='width: 100%; margin-top: 5px;'>";

                        $infoResultHemogrammes .= "<tr class='ligne-entete-tab-endoscopie' style='width: 100%; color: rgb(10, 143, 10); line-height: 20px; font-style: normal;'><td style='width: 100%; font-family: Bell MT;'>Hémogramme</td> </tr>";

                        $hemoglobines = ($resultatHemogrammes[0]->hemoglobines)?$resultatHemogrammes[0]->hemoglobines:'---';
                        $globules_blancs = ($resultatHemogrammes[0]->globules_blancs)?$resultatHemogrammes[0]->globules_blancs:'---';
                        $hematocrites = ($resultatHemogrammes[0]->hematocrites)?$resultatHemogrammes[0]->hematocrites:'---';
                        $plaquettes = ($resultatHemogrammes[0]->plaquettes)?$resultatHemogrammes[0]->plaquettes:'---';
                        $neutrophiles = ($resultatHemogrammes[0]->neutrophiles)?$resultatHemogrammes[0]->neutrophiles:'---';

                        $infoResultHemogrammes .= "<tr class='ligne-entete-tab-rdv' style='width: 100%; line-height: 1.2em;'>";
                        $infoResultHemogrammes .= "<td style='width: 120px; text-align: center; '><span style='font-size: 14px;'>Hémoglobines</span> <br> <span style='font-weight: bold;'>". $hemoglobines ."</span> <span style='font-size: 14px;'>g/dl</span></td>";
                        $infoResultHemogrammes .= "<td style='width: 120px; text-align: center; '><span style='font-size: 14px;'>Globules blancs</span> <br> <span style='font-weight: bold;'>". $globules_blancs ."</span> <span style='font-size: 14px;'>10<sup>3</sup>/ul</span></td>";
                        $infoResultHemogrammes .= "<td style='width: 120px; text-align: center; '><span style='font-size: 14px;'>Hématocrites</span> <br> <span style='font-weight: bold;'>". $hematocrites ."</span> <span style='font-size: 14px;'>%</span></td>";
                        $infoResultHemogrammes .= "<td style='width: 120px; text-align: center; '><span style='font-size: 14px;'>Plaquettes</span> <br> <span style='font-weight: bold;'>". $plaquettes ."</span> <span style='font-size: 14px;'>10<sup>3</sup>/ul</span></td>";
                        $infoResultHemogrammes .= "<td style='width: 120px; text-align: center; '><span style='font-size: 14px;'>Neutrophiles</span> <br> <span style='font-weight: bold;'>". $neutrophiles ."</span> <span style='font-size: 14px;'>10<sup>3</sup>/ul</span></td>";
                        
                        $infoResultHemogrammes .= "</tr>";
                        $infoResultHemogrammes .= "</table>";
                    }

                    if($resultatTps){
                        $entreTps = 1;
                        $infoResultTps .= "<table style='width: 100%;'> <tr style='width: 100%; vertical-align: top;'>";

                        $infoResultTps .= "<td style='width: 20%;'>";
                        $infoResultTps .= "<table class='tabInfosEndoscopie designTabResultatExamenComp' style='width: 90%; margin-top: 5px;'>";

                        $infoResultTps .= "<tr class='ligne-entete-tab-endoscopie' style='width: 100%; color: rgb(10, 143, 10); line-height: 20px; font-style: normal;'><td style='width: 100%; font-family: Bell MT;'>TP</td> </tr>";

                        $val_tp = ($resultatTps[0]->tp)?$resultatTps[0]->tp:'---';

                        $infoResultTps .= "<tr class='ligne-entete-tab-rdv' style='width: 100%; line-height: 1.2em;'>";
                        $infoResultTps .= "<td style='text-align: left; '><span style='font-size: 14px;'>TP</span> = <span style='font-weight: bold;'>". $val_tp ."</span> <span style='font-size: 14px;'>%</span></td>";

                        $infoResultTps .= "</tr>";
                        $infoResultTps .= "</table>";

                        $infoResultTps .= "</td>";

                        if($resultatIonogrammes){
                            $entreIono = 1;
                            $infoResultTps .= "<td style='width: 80%;'>";
                            $infoResultTps .= "<table class='tabInfosEndoscopie designTabResultatExamenComp' style='width: 100%; margin-top: 5px;'>";

                            $infoResultTps .= "<tr class='ligne-entete-tab-endoscopie' style='width: 100%; color: rgb(10, 143, 10); line-height: 20px; font-style: normal;'><td style='width: 100%; font-family: Bell MT;'>Ionogramme</td> </tr>";

                            $infoResultTps .= "<tr class='ligne-entete-tab-rdv' style='width: 100%; line-height: 1.2em;'>";
                            
                            $val_na = ($resultatIonogrammes[0]->val_na)?$resultatIonogrammes[0]->val_na:'---';
                            $val_k  = ($resultatIonogrammes[0]->val_k )?$resultatIonogrammes[0]->val_k :'---';
                            $val_cl = ($resultatIonogrammes[0]->val_cl)?$resultatIonogrammes[0]->val_cl:'---';

                            $infoResultTps .= "<td style='width: 120px; text-align: left; '><span style='font-size: 14px;'>Na<sup>+</sup></span> = <span style='font-weight: bold;'>". $val_na ."</span> <span style='font-size: 14px;'> mmol/l</span></td>";
                            $infoResultTps .= "<td style='width: 120px; text-align: left; '><span style='font-size: 14px;'>K<sup>+</sup></span> = <span style='font-weight: bold;'> ". $val_k ."</span> <span style='font-size: 14px;'>mmol/l</span></td>";
                            $infoResultTps .= "<td style='width: 120px; text-align: left; '><span style='font-size: 14px;'>Cl<sup>-</sup></span> = <span style='font-weight: bold;'>". $val_cl ."</span> <span style='font-size: 14px;'> mmol/l</span></td>";
                            
                            $infoResultTps .= "</tr>";
                            $infoResultTps .= "</table>";
                            $infoResultTps .= "</td>";
                        }else 
                            //Pour les autres analyses biologiques
                            if($resultatAutreAnalyseBiologiques){
                                $entreAuAn = 1;
                                $infoResultTps .= "<td style='width: 80%;'>";
                                $infoResultTps .= "<table class='tabInfosEndoscopie designTabResultatExamenComp' style='width: 100%; margin-top: 5px;'>";
                                $infoResultTps .= "<tr class='ligne-entete-tab-endoscopie' style='width: 100%; color: rgb(10, 143, 10); line-height: 20px; font-style: normal;'><td style='width: 100%; font-family: Bell MT;'>Autres analyses biologiques</td> </tr>";
                                $infoResultTps .= "<tr class='ligne-entete-tab-rdv' style='width: 100%; line-height: 1.2em;'>";

                                $resulAutreAnalyseBio = ($resultatAutreAnalyseBiologiques[0]->note)?$resultatAutreAnalyseBiologiques[0]->note:'---';

                                $infoResultTps .= "<td style='width: 120px; text-align: left; '><span style='font-size: 14px;'> ". $resulAutreAnalyseBio ." </span></td>";
                                $infoResultTps .= "</tr>";
                                $infoResultTps .= "</table>"; 
                                $infoResultTps .= "</td>";
                            }else 
                            
                                //Pour les groupes sanguins
                                if($resultatGroupages){
                                    $entreGsrh = 1;
                                    $infoResultTps .= "<td style='width: 20%;'>";
                                    $infoResultTps .= "<table class='tabInfosEndoscopie designTabResultatExamenComp' style='width: 100%; margin-top: 5px;'>";
                                    $infoResultTps .= "<tr class='ligne-entete-tab-endoscopie' style='width: 100%; color: rgb(10, 143, 10); line-height: 20px; font-style: normal;'><td style='width: 100%; font-family: Bell MT;'>Groupage</td> </tr>";
                                    $infoResultTps .= "<tr class='ligne-entete-tab-rdv' style='width: 100%; line-height: 1.2em;'>";

                                    $val_gsrh = ($resultatGroupages[0]->groupe_rhesus)?$resultatGroupages[0]->groupe_rhesus:'---';
                                    $val_gsrh = ($val_gsrh == "A+")?"A<sup>+</sup>":(($val_gsrh == "A-")?"A<sup>-</sup>":
                                                (($val_gsrh == "B+")?"B<sup>+</sup>":(($val_gsrh == "B-")?"B<sup>-</sup>":
                                                (($val_gsrh == "AB+")?"AB<sup>+</sup>":(($val_gsrh == "AB-")?"AB<sup>-</sup>":
                                                (($val_gsrh == "O+")?"O<sup>+</sup>":(($val_gsrh == "O-")?"O<sup>-</sup>":""))
                                                )))));

                                    $infoResultTps .= "<td style='width: 120px; text-align: left; '><span style='font-size: 14px;'>Grs/Rh</span> : <span style='font-weight: bold;'> ". $val_gsrh ." </span></td>";
                                    $infoResultTps .= "</tr>";
                                    $infoResultTps .= "</table>";
                                    $infoResultTps .= "</td>";

                                    $infoResultTps .= "<td style='width: 60%;'>";
                                    $infoResultTps .= "</td>";
                                }


                        $infoResultTps .= "</tr></table>";
                        
                    }


                    if($resultatIonogrammes && $entreIono==0 && $entreTps==0){
                        $entreIono = 1;
                        $inforesultatIonogrammes .= "<table style='width: 100%;'> <tr style='width: 100%; vertical-align: top;'>";

                        $inforesultatIonogrammes .= "<td style='width: 80%;'>";
                        $inforesultatIonogrammes .= "<table class='tabInfosEndoscopie designTabResultatExamenComp' style='width: 100%; margin-top: 5px;'>";
                        $inforesultatIonogrammes .= "<tr class='ligne-entete-tab-endoscopie' style='width: 100%; color: rgb(10, 143, 10); line-height: 20px; font-style: normal;'><td style='width: 100%; font-family: Bell MT;'>Ionogramme</td> </tr>";
                        
                        $val_na = ($resultatIonogrammes[0]->val_na)?$resultatIonogrammes[0]->val_na:'---';
                        $val_k  = ($resultatIonogrammes[0]->val_k )?$resultatIonogrammes[0]->val_k :'---';
                        $val_cl = ($resultatIonogrammes[0]->val_cl)?$resultatIonogrammes[0]->val_cl:'---';

                        $inforesultatIonogrammes .= "<tr class='ligne-entete-tab-rdv' style='width: 100%; line-height: 1.2em;'>";
                        $inforesultatIonogrammes .= "<td style='width: 120px; text-align: left; '><span style='font-size: 14px;'>Na<sup>+</sup></span> = <span style='font-weight: bold;'>". $val_na ."</span> <span style='font-size: 14px;'> mmol/l</span></td>";
                        $inforesultatIonogrammes .= "<td style='width: 120px; text-align: left; '><span style='font-size: 14px;'>K<sup>+</sup></span> = <span style='font-weight: bold;'>". $val_k ."</span> <span style='font-size: 14px;'>mmol/l</span></td>";
                        $inforesultatIonogrammes .= "<td style='width: 120px; text-align: left; '><span style='font-size: 14px;'>Cl<sup>-</sup></span> = <span style='font-weight: bold;'>". $val_cl ."</span> <span style='font-size: 14px;'> mmol/l</span></td>";
                        $inforesultatIonogrammes .= "</tr>";
                        $inforesultatIonogrammes .= "</table>";
                        $inforesultatIonogrammes .= "</td>";

                        //Pour les groupes sanguins
                        $inforesultatIonogrammes .= "<td style='width: 20%;'>";
                        if($resultatGroupages){
                            $entreGsrh = 1;
                            $inforesultatIonogrammes .= "<table class='tabInfosEndoscopie designTabResultatExamenComp' style='width: 100%; margin-top: 5px;'>";
                            $inforesultatIonogrammes .= "<tr class='ligne-entete-tab-endoscopie' style='width: 100%; color: rgb(10, 143, 10); line-height: 20px; font-style: normal;'><td style='width: 100%; font-family: Bell MT;'>Groupage</td> </tr>";
                            $inforesultatIonogrammes .= "<tr class='ligne-entete-tab-rdv' style='width: 100%; line-height: 1.2em;'>";

                            $val_gsrh = ($resultatGroupages[0]->groupe_rhesus)?$resultatGroupages[0]->groupe_rhesus:'---';
                            $val_gsrh = ($val_gsrh == "A+")?"A<sup>+</sup>":(($val_gsrh == "A-")?"A<sup>-</sup>":
                                        (($val_gsrh == "B+")?"B<sup>+</sup>":(($val_gsrh == "B-")?"B<sup>-</sup>":
                                        (($val_gsrh == "AB+")?"AB<sup>+</sup>":(($val_gsrh == "AB-")?"AB<sup>-</sup>":
                                        (($val_gsrh == "O+")?"O<sup>+</sup>":(($val_gsrh == "O-")?"O<sup>-</sup>":""))
                                        )))));

                            $inforesultatIonogrammes .= "<td style='width: 120px; text-align: left; '><span style='font-size: 14px;'>Grs/Rh</span> : <span style='font-weight: bold;'> ". $val_gsrh ." </span></td>";
                            $inforesultatIonogrammes .= "</tr>";
                            $inforesultatIonogrammes .= "</table>";
                        }
                        $inforesultatIonogrammes .= "</td>";
                        
                        $inforesultatIonogrammes .= "</tr></table>";
                    }

                    if($resultatGroupages && $entreGsrh==0){
                        $entreGsrh = 1;
                        $inforesultGroupages .= "<table style='width: 100%;'> <tr style='width: 100%; vertical-align: top;'>";

                        $inforesultGroupages .= "<td style='width: 20%;'>";
                        $inforesultGroupages .= "<table class='tabInfosEndoscopie designTabResultatExamenComp' style='width: 100%; margin-top: 5px;'>";
                        $inforesultGroupages .= "<tr class='ligne-entete-tab-endoscopie' style='width: 100%; color: rgb(10, 143, 10); line-height: 20px; font-style: normal;'><td style='width: 100%; font-family: Bell MT;'>Groupage</td> </tr>";
                        $inforesultGroupages .= "<tr class='ligne-entete-tab-rdv' style='width: 100%; line-height: 1.2em;'>";

                        $val_gsrh = ($resultatGroupages[0]->groupe_rhesus)?$resultatGroupages[0]->groupe_rhesus:'---';
                        $val_gsrh = ($val_gsrh == "A+")?"A<sup>+</sup>":(($val_gsrh == "A-")?"A<sup>-</sup>":
                                    (($val_gsrh == "B+")?"B<sup>+</sup>":(($val_gsrh == "B-")?"B<sup>-</sup>":
                                    (($val_gsrh == "AB+")?"AB<sup>+</sup>":(($val_gsrh == "AB-")?"AB<sup>-</sup>":
                                    (($val_gsrh == "O+")?"O<sup>+</sup>":(($val_gsrh == "O-")?"O<sup>-</sup>":""))
                                    )))));

                        $inforesultGroupages .= "<td style='width: 120px; text-align: left; '><span style='font-size: 14px;'>Grs/Rh</span> : <span style='font-weight: bold;'> ". $val_gsrh ." </span></td>";
                        $inforesultGroupages .= "</tr>";
                        $inforesultGroupages .= "</table>";
                        $inforesultGroupages .= "</td>";

                        //Pour les autres analyses biologiques
                        $inforesultGroupages .= "<td style='width: 80%;'>";
                        if($resultatAutreAnalyseBiologiques && $entreAuAn==0){
                            $entreAuAn=1;
                            $inforesultGroupages .= "<table class='tabInfosEndoscopie designTabResultatExamenComp' style='width: 100%; margin-top: 5px;'>";
                            $inforesultGroupages .= "<tr class='ligne-entete-tab-endoscopie' style='width: 100%; color: rgb(10, 143, 10); line-height: 20px; font-style: normal;'><td style='width: 100%; font-family: Bell MT;'>Autres analyses biologiques</td> </tr>";
                            $inforesultGroupages .= "<tr class='ligne-entete-tab-rdv' style='width: 100%; line-height: 1.2em;'>";

                            $resulAutreAnalyseBio = ($resultatAutreAnalyseBiologiques[0]->note)?$resultatAutreAnalyseBiologiques[0]->note:'---';

                            $inforesultGroupages .= "<td style='width: 120px; text-align: left; '><span style='font-size: 14px;'> ". $resulAutreAnalyseBio ." </span></td>";
                            $inforesultGroupages .= "</tr>";
                            $inforesultGroupages .= "</table>"; 
                        }
                        $inforesultGroupages .= "</td>";

                        $inforesultGroupages .= "</tr></table>";

                    }

                    
                    if($resultatAutreAnalyseBiologiques && $entreAuAn==0){

                        $infoResultAutreAnalyseBiologiquess .= "<table style='width: 100%;'> <tr style='width: 100%; vertical-align: top;'>";
                        
                        //Pour les autres analyses biologiques
                        $infoResultAutreAnalyseBiologiquess .= "<td style='width: 100%;'>";
                        $infoResultAutreAnalyseBiologiquess .= "<table class='tabInfosEndoscopie designTabResultatExamenComp' style='width: 100%; margin-top: 5px;'>";
                        $infoResultAutreAnalyseBiologiquess .= "<tr class='ligne-entete-tab-endoscopie' style='width: 100%; color: rgb(10, 143, 10); line-height: 20px; font-style: normal;'><td style='width: 100%; font-family: Bell MT;'>Autres analyses biologiques</td> </tr>";
                        $infoResultAutreAnalyseBiologiquess .= "<tr class='ligne-entete-tab-rdv' style='width: 100%; line-height: 1.2em;'>";

                        $resulAutreAnalyseBio = ($resultatAutreAnalyseBiologiques[0]->note)?$resultatAutreAnalyseBiologiques[0]->note:'---';

                        $infoResultAutreAnalyseBiologiquess .= "<td style='width: 120px; text-align: left; '><span style='font-size: 14px;'> ". $resulAutreAnalyseBio ." </span></td>";
                        $infoResultAutreAnalyseBiologiquess .= "</tr>";
                        $infoResultAutreAnalyseBiologiquess .= "</table>"; 
                        $infoResultAutreAnalyseBiologiquess .= "</td>";

                        $infoResultAutreAnalyseBiologiquess .= "</tr></table>";

                    }

                }
                
                /**
                 * ----------------------------------------------------
                 * ----------------- Examens imageries ----------------
                 * ----------------------------------------------------
                 */

                 $infosResultExamenImageries = "";

                if($resultatExamenImageries || $resultatAutreExamenImageries){

                    $infosResultExamenImageries .= "<table class='tabInfosEndoscopie designTabResultatExamenComp' style='width: 100%; margin-top: 5px;'>";

                    $infosResultExamenImageries .= "<tr class='ligne-entete-tab-endoscopie' style='width: 100%; color: rgb(10, 143, 10); line-height: 20px; font-style: normal;'><td style='width: 100%; font-family: Bell MT;'>Examens d'imagerie</td> </tr>";

                    $infosResultExamenImageries .= "<tr class='ligne-entete-tab-rdv' style='width: 100%; line-height: 0em;'>";
                    $infosResultExamenImageries .= "<td style='width: 120px; text-align: left;'></td>";
                    $infosResultExamenImageries .= "</tr>";
                    $infosResultExamenImageries .= "</table>";

                    if($resultatExamenImageries){
                        foreach ($resultatExamenImageries as $key => $value) {

                            if($value->analyse_radiologique_id == 1){
                                $infosResultExamenImageries .= "<div style='width: 95%; line-height: 1.2em;'>";
                                $infosResultExamenImageries .= "&bull; <span style='font-size: 14px; text-decoration: underline; font-weight: bold;'>ASP :</span> <span style='font-size: 14px;'>". $value->note ."</span>";
                                $infosResultExamenImageries .= "</div>";
                            }else if($value->analyse_radiologique_id == 2){
                                $infosResultExamenImageries .= "<div style='width: 95%; line-height: 1.2em;'>";
                                $infosResultExamenImageries .= "&bull; <span style='font-size: 14px; text-decoration: underline; font-weight: bold;'>TDM :</span> <span style='font-size: 14px;'>". $value->note ."</span>";
                                $infosResultExamenImageries .= "</div>";
                            }else if($value->analyse_radiologique_id == 3){
                                $infosResultExamenImageries .= "<div style='width: 95%; line-height: 1.2em;'>";
                                $infosResultExamenImageries .= "&bull; <span style='font-size: 14px; text-decoration: underline; font-weight: bold;'>IRM :</span> <span style='font-size: 14px;'>". $value->note ."</span>";
                                $infosResultExamenImageries .= "</div>";
                            }else if($value->analyse_radiologique_id == 4){
                                $infosResultExamenImageries .= "<div style='width: 95%; line-height: 1.2em;'>";
                                $infosResultExamenImageries .= "&bull; <span style='font-size: 14px; text-decoration: underline; font-weight: bold;'>Echographie :</span> <span style='font-size: 14px;'>". $value->note ."</span>";
                                $infosResultExamenImageries .= "</div>";
                            }

                        }
                    }

                    if($resultatAutreExamenImageries){
                        $infosResultExamenImageries .= "<div style='width: 95%; line-height: 1.2em;'>";
                        $infosResultExamenImageries .= "&bull; <span style='font-size: 14px; text-decoration: underline; font-weight: bold;'>Autres examens :</span> <span style='font-size: 14px;'>". $resultatAutreExamenImageries[0]->note ."</span>";
                        $infosResultExamenImageries .= "</div>";
                    }

                }

                /**
                 * ----------------------------------------------------
                 * --------------- Examens endoscopies ----------------
                 * ----------------------------------------------------
                 */

                $infoResultatEndoscopies = "";
                if($resultatEndoscopies || $resultatAutreEndoscopies){
                    $infoResultatEndoscopies .= "<table class='tabInfosEndoscopie designTabResultatExamenComp' style='width: 100%; margin-top: 5px;'>";

                    $infoResultatEndoscopies .= "<tr class='ligne-entete-tab-endoscopie' style='width: 100%; color: rgb(10, 143, 10); line-height: 20px; font-style: normal;'><td style='width: 100%; font-family: Bell MT;'> Endoscopies</td> </tr>";

                    $infoResultatEndoscopies .= "<tr class='ligne-entete-tab-rdv' style='width: 100%; line-height: 0em;'>";
                    $infoResultatEndoscopies .= "<td style='width: 120px; text-align: left;'></td>";
                    $infoResultatEndoscopies .= "</tr>";
                    $infoResultatEndoscopies .= "</table>";

                    if($resultatEndoscopies){
                        $infoResultatEndoscopies .= "<div style='width: 95%; line-height: 1.2em;'>";
                        foreach ($resultatEndoscopies as $key => $value) {

                            $infoResultatEndoscopies .= "- <span style='font-size: 14px; font-weight: bold;'>". $value->designation . " &nbsp;&nbsp;&nbsp; </span>";
                        }
                        $infoResultatEndoscopies .= "</div>";
                    }


                    if($resultatAutreEndoscopies){
                        $infoResultatEndoscopies .= "<div style='width: 95%; line-height: 1.2em;'>";
                        $infoResultatEndoscopies .= "&bull; <span style='font-size: 14px; text-decoration: underline; font-weight: bold;'>Autres :</span> <span style='font-size: 14px;'> ".$resultatAutreEndoscopies[0]->note." </span>";                        
                        $infoResultatEndoscopies .= "</div>";
                    }

                    

                }

                
                

            ?>

                <?php 
                    if(
                        $infoResultHemogrammes || $infoResultTps || $inforesultatIonogrammes || $inforesultGroupages || 
                        $infoResultAutreAnalyseBiologiquess || $infosResultExamenImageries || $infoResultatEndoscopies
                    ){ 
                ?>
                    <div class="corps-div-info-cons-2">
                        <div class="title title-1"> Résultats des examens complémentaires </div>
                        <div class="content-block content-block-1"> 
                            <div> 
                            
                                <?php echo $infoResultHemogrammes; ?>
                                <?php echo $infoResultTps; ?>
                                <?php echo $inforesultatIonogrammes; ?>
                                <?php echo $inforesultGroupages; ?>
                                <?php echo $infoResultAutreAnalyseBiologiquess; ?>
                                <?php echo $infosResultExamenImageries; ?>
                                <?php echo $infoResultatEndoscopies; ?>
            
                            </div>
                        </div>
                    </div>

                <?php } ?>

        <?php } ?>







        <!-- Traitement médicament (ordonnance) -->
        <?php if($infosPatConsultationPatient[1]->medicaments){ ?>

            <?php

                //Liste des ordonnance prescrites
                $infosPatOrdonnance = $infosPatConsultationPatient[1]->medicaments;

                //Tableau des informations
                $listeMedicament = "<table class='tabInfosEndoscopie designTab' style='width: 100%; margin-top: 5px;'>";
                $i=0;

                foreach ($infosPatOrdonnance as $key => $value) {

                    $forme = ($value->forme)?($value->forme):"-";
                    $quantite = ($value->quantite)?($value->quantite):"-";
                    $posologie = ($value->posologie)?($value->posologie):"-";

                    $listeMedicament .= "<tr style='width: 100%; line-height: 1.2em;'>";
                    $listeMedicament .= "<td style='font-style: italic;'>".++$i.") </td>";
                    $listeMedicament .= "<td>".$value->designation."</td>";
                    $listeMedicament .= "<td style='border-left: 1px solid rgb(185, 219, 177);'>".$forme."</td>";
                    $listeMedicament .= "<td style='border-left: 1px solid rgb(185, 219, 177);'>".str_replace('*$*',' ',$quantite)."</td>";
                    $listeMedicament .= "<td style='border-left: 1px solid rgb(185, 219, 177);'>".$posologie."</td>";

                    $listeMedicament .= "</tr>";
                }
                $listeMedicament .= "</table>";

            ?>

            <div class="corps-div-info-cons-2">
                <div class="title title-1"> Traitements médicamenteux (Ordonnance) </div>
                <div class="content-block content-block-1"> <div><span style='font-size: 14px;'> <?php echo $listeMedicament; ?> </span></div></div>
            </div>

        <?php } ?>

        <!-- Traitement Chirurgicaux -->
        <?php if($infosPatConsultationPatient[1]->traitements_chirurgicaux && $infosPatConsultationPatient[1]->traitements_chirurgicaux[0]->note){ ?>
            <div class="corps-div-info-cons-2">
                <div class="title title-1"> Traitement chirurgical </div>
                <div class="content-block content-block-1"> <div><span style='font-size: 14px;'> {{ $infosPatConsultationPatient[1]->traitements_chirurgicaux[0]->note }} </span></div></div>
            </div>
        <?php } ?>

        <!-- Traitement instrumental -->
        <?php if($infosPatConsultationPatient[1]->traitements_instrumentaux && $infosPatConsultationPatient[1]->traitements_instrumentaux[0]->note){ ?>
            <div class="corps-div-info-cons-2">
                <div class="title title-1"> Traitement instrumental </div>
                <div class="content-block content-block-1"> <div><span style='font-size: 14px;'> {{ $infosPatConsultationPatient[1]->traitements_instrumentaux[0]->note }} </span></div></div>
            </div>
        <?php } ?>




        <!-- Suivi-patient / Suivi ultérieur / Transfert / Hospitalisation -->
        <!-- Suivi-patient / Suivi ultérieur / Transfert / Hospitalisation -->

        <!-- Suivi-patient -->
        <?php if($infosPatConsultationPatient[1]->suivi_patient){ ?>

            <?php
                $suiviPatient = $infosPatConsultationPatient[1]->suivi_patient;

                $infosSuiviPatient = "";
                if($suiviPatient){
                        
                        $suiv_deces = ($suiviPatient[0]->deces==1)?"Oui":'Non';
                        $suivi_complications = ($suiviPatient[0]->complications==1)?"Oui":'Non';
                        
                        $infosSuiviPatient .= "<div style='width: 95%; line-height: 1.2em;'>";
                        $infosSuiviPatient .= "&bull; <span style='font-size: 14px; text-decoration: underline; font-weight: normal;'>Durée hospitalisation :</span> <span style='font-size: 15px;'> ".$suiviPatient[0]->duree_hospitalisation." jours </span> &nbsp;&nbsp;&nbsp;&nbsp;";        
                        $infosSuiviPatient .= "&bull; <span style='font-size: 14px; text-decoration: underline; font-weight: normal;'>D&eacute;cès :</span> <span style='font-size: 15px;'> ".$suiv_deces." </span> &nbsp;&nbsp;&nbsp;&nbsp;";                        
                        $infosSuiviPatient .= "&bull; <span style='font-size: 14px; text-decoration: underline; font-weight: normal;'>Complications Post-opératoire :</span> <span style='font-size: 15px;'> ".$suivi_complications." </span> &nbsp;";                        
                        $infosSuiviPatient .= "</div>";

                        if($suiviPatient[0]->precision){
                            $infosSuiviPatient .= "<div style='width: 95%; line-height: 1.2em;'>";
                            $infosSuiviPatient .= "&bull; <span style='font-size: 14px; text-decoration: underline; font-weight: normal;'>Précision :</span> <span style='font-size: 14px;'> ".$suiviPatient[0]->precision." </span> &nbsp;&nbsp;&nbsp;&nbsp;";        
                            $infosSuiviPatient .= "</div>";
                        }
                ?>

                <div class="corps-div-info-cons-2">
                    <div class="title title-1"> Suivi du patient </div>
                    <div class="content-block content-block-1"> 
                        <div style="padding-top: 10px;">  <?php echo $infosSuiviPatient; ?> </div>
                    </div>
                </div>


                <?php } ?>

        <?php } ?>















        <!-- Suivi ultérieur -->
        <?php if($infosPatConsultationPatient[1]->suivi_ulterieur){ ?>

            <?php

                //infos du RDV
                $infosPatSuiviUlt = $infosPatConsultationPatient[1]->suivi_ulterieur[0];

                //Tableau des informations
                $infosSuiviUlterieur = "<table class='tabInfosEndoscopie designTab' style='width: 100%; margin-top: 5px;'>";

                $motif = ($infosPatSuiviUlt->motif)?($infosPatSuiviUlt->motif):"-";
                $dateRDV = ($infosPatSuiviUlt->date)?($infosPatSuiviUlt->day_date_french):"<span style='font-style: italic; color: red; font-family: times new roman;'> RDV non encore fixé ! </span>";
                $heureRDV = ($infosPatSuiviUlt->date)?($infosPatSuiviUlt->heure):"<span style='font-style: italic; color: red;'> - </span>";


                $infosSuiviUlterieur .= "<tr class='ligne-entete-tab-endoscopie' style='width: 100%; color: rgb(10, 143, 10); line-height: 20px; font-style: italic; font-family: times new roman;'><td style='width: 55%;'>Motif</td> <td style='width: 20%;'>Délai</td> <td style='width: 15%;'>Date</td> <td style='width: 10%;'>Heure</td>  </tr>";

                $infosSuiviUlterieur .= "<tr class='ligne-entete-tab-rdv' style='width: 100%; line-height: 1.2em;'>";
                $infosSuiviUlterieur .= "<td style='text-align: justify; padding-right: 10px;'>".$motif."</td>";
                $infosSuiviUlterieur .= "<td style='border-left: 1px solid rgb(185, 219, 177);'><span>".$infosPatSuiviUlt->designation."</span></td>";
                $infosSuiviUlterieur .= "<td style='border-left: 1px solid rgb(185, 219, 177);'><span>".$dateRDV."</span></td>";
                $infosSuiviUlterieur .= "<td style='border-left: 1px solid rgb(185, 219, 177);'><span>".$heureRDV."</span></td>";

                $infosSuiviUlterieur .= "</tr>";
                $infosSuiviUlterieur .= "</table>";

            ?>

            <div class="corps-div-info-cons-2">
                <div class="title title-1"> Suivi ultérieur (Rendez-vous) </div>
                <div class="content-block content-block-1"> <div> <span style='font-size: 14px;'> <?php echo $infosSuiviUlterieur; ?> </span></div></div>
            </div>

        <?php } ?>


        <!-- Transfert -->
        <?php if($infosPatConsultationPatient[1]->transfert){ ?>

            <?php

                //infos du RDV
                $infosPatTransfert = $infosPatConsultationPatient[1]->transfert[0];

                //Tableau des informations
                $infosTransfert = "<table class='tabInfosEndoscopie designTab' style='width: 100%; margin-top: 5px;'>";

                $motif = ($infosPatTransfert->motif)?($infosPatTransfert->motif):"-";

                $infosTransfert .= "<tr class='ligne-entete-tab-endoscopie' style='width: 100%; color: rgb(10, 143, 10); line-height: 20px; font-style: italic; font-family: times new roman;'><td style='width: 50%;'>Motif</td> <td style='width: 25%;'>Hôpital</td> <td style='width: 25%;'>Service</td>  </tr>";

                $infosTransfert .= "<tr class='ligne-entete-tab-rdv' style='width: 100%; line-height: 1.2em;'>";
                $infosTransfert .= "<td style='text-align: justify; padding-right: 10px;'>".$motif."</td>";
                $infosTransfert .= "<td style='border-left: 1px solid rgb(185, 219, 177);'><span>".$infosPatTransfert->nom."</span></td>";
                $infosTransfert .= "<td style='border-left: 1px solid rgb(185, 219, 177);'><span>".$infosPatTransfert->nom_service."</span></td>";

                $infosTransfert .= "</tr>";
                $infosTransfert .= "</table>";

            ?>

            <div class="corps-div-info-cons-2">
                <div class="title title-1"> Transfert </div>
                <div class="content-block content-block-1"> <div><span style='font-size: 14px;'> <?php echo $infosTransfert; ?> </span></div></div>
            </div>

        <?php } ?>



        <!-- Hospitalisation -->
        <?php if($infosPatConsultationPatient[1]->hospitalisation){ ?>

            <?php

                //infos du RDV
                $infosPatHospitalisation = $infosPatConsultationPatient[1]->hospitalisation[0];

                //Tableau des informations
                $motif = ($infosPatHospitalisation->motif)?($infosPatHospitalisation->motif):"-";
                $infosHospitalisation = "<table class='tabInfosEndoscopie designTab' style='width: 100%; margin-top: 5px;'>";
                $infosHospitalisation .= "<tr class='ligne-entete-tab-endoscopie' style='width: 100%; color: rgb(10, 143, 10); line-height: 20px; font-style: italic; font-family: times new roman;'><td style='width: 50%;'>Motif</td> <td style='width: 50%;'>Histoire de la maladie</td> </tr>";
                $infosHospitalisation .= "<tr class='ligne-entete-tab-rdv' style='width: 100%; line-height: 1.2em;'>";
                $infosHospitalisation .= "<td style='text-align: justify; padding-right: 10px;'>".$motif."</td>";
                $infosHospitalisation .= "<td style='border-left: 1px solid rgb(185, 219, 177); text-align: justify; padding-right: 10px;'><span>".$infosPatHospitalisation->histoire_maladie."</span></td>";
                $infosHospitalisation .= "</tr>";
                $infosHospitalisation .= "</table>";

                $infosHospitalisation .= "<table class='tabInfosEndoscopie designTab' style='width: 100%; margin-top: 5px;'>";
                $infosHospitalisation .= "<tr class='ligne-entete-tab-endoscopie' style='width: 100%; color: rgb(10, 143, 10); line-height: 20px; font-style: italic; font-family: times new roman;'><td style='width: 70%;'>Examen du malade</td> <td style='width: 30%;'>Date</td> </tr>";
                $infosHospitalisation .= "<tr class='ligne-entete-tab-rdv' style='width: 100%; line-height: 1.2em;'>";
                $infosHospitalisation .= "<td style='text-align: justify; padding-right: 10px;'><span>".$infosPatHospitalisation->examen_malade."</span></td>";
                $infosHospitalisation .= "<td style='border-left: 1px solid rgb(185, 219, 177);'><span>".$infosPatHospitalisation->day_date_french."</span></td>";
                $infosHospitalisation .= "</tr>";
                $infosHospitalisation .= "</table>";

            ?>

            <div class="corps-div-info-cons-2">
                <div class="title title-1"> Hospitalisation </div>
                <div class="content-block content-block-1"> <div><span style='font-size: 14px;'> <?php echo $infosHospitalisation; ?> </span></div></div>
            </div>

        <?php } ?>







    </body>
</html>
