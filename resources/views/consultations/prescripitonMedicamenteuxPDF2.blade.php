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

            .separateur-line{
                width: 100%;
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
                padding: 3px 2 3px;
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
                font-style: italic;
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
                margin-top: 8px;
                padding-left: 10px;
                padding-right: 10px;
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

            .corps-div-info-cons .type-2{
                min-width: 69%;
                max-width: 69%;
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
                font-style: italic;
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

            .designTab{
                border-collapse:collapse;
                width: 100%;
                margin-top: 3px;
            }
            .designTab tr{
                width: 100%;
            }
            .designTab tr td{
                border-top: 1px solid rgb(185, 219, 177);
                border-bottom: 1px solid rgb(185, 219, 177);
                padding: 5px;
            }


            .designTab .ligne-entete-tab-endoscopie td{
                border-top: 1px solid rgba(185, 219, 177, 0);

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
                    <div> ORDONNANCE </div>
                </td>
            </tr>

        </table>

        <!-- Informations du patient -->
        <div class="corps-document-div">
            <div class="row" style="background: re;">
                <div class="block block-photo">
                    <img alt="image-profil-patient" src="{{ ($infosPatMedocPrescrit[0][0]->sexe == 1)?public_path('asset/img/People-Patient-Male-icon-2.png'):public_path('asset/img/People-Patient-Female-icon-2.png') }}">
                </div>
                <div class="block block-info-part1">
                    <div class="prenomNom"> {{ $infosPatMedocPrescrit[0][0]->prenom.' '.$infosPatMedocPrescrit[0][0]->nom }} </div>
                    <div class="sexeAge"> <span>Sexe : </span> {{ ($infosPatMedocPrescrit[0][0]->sexe == 1)?'Masculin':'Féminin' }} <span> &nbsp;&nbsp;&nbsp;&nbsp; Age : </span> {{ $infosPatMedocPrescrit[0][0]->age.' ans'}} &nbsp;&nbsp;&nbsp;&nbsp;  <span>Stat. mat.</span> - </div>
                    <div class="adresse"> <span>Adresse : </span> {{ $infosPatMedocPrescrit[0][0]->adresse }} </div>
                    <div class="phone adresse"> <span>Téléphone : </span> {{ $infosPatMedocPrescrit[0][0]->telephone_personnel }} {{ ($infosPatMedocPrescrit[0][0]->telephone_secondaire)?' / '.$infosPatMedocPrescrit[0][0]->telephone_secondaire:'' }}</div>
                </div>
                <div class="block block-info-part2">
                    <div class="adresse"> <span>Num. dossier : </span> {{ $infosPatMedocPrescrit[0][0]->numero_dossier }} </div>
                    <div class="adresse"> <span>Num. consultation : </span> {{ $infosPatMedocPrescrit[0][0]->numeroConsultation }} </div>
                    <div class="adresse"> <span>Consulté le </span> {{ $infosPatMedocPrescrit[0][0]->date }} à {{ $infosPatMedocPrescrit[0][0]->heure }} </div>
                </div>
            </div>
        </div>
        <div class="separateur-line"> </div>


        <!-- Traitement médicament (ordonnance) -->
        <?php if($infosPatMedocPrescrit[1]){ ?>

            <?php

                //Liste des ordonnance prescrites
                $infosPatOrdonnance = $infosPatMedocPrescrit[1];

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
                <div style="margin-top: 15px; ">  </div>
                <div class="content-block content-block-1"> <div> <?php echo $listeMedicament; ?> </div></div>
            </div>

            <div style="float:right; font-style:italic; margin-top: 40px; margin-right: 25px; text-decoration: underline; "> Cachet et signature </div>
        <?php } ?>












        <?php /*?>




        <!-- Informations de la consultation -->
        <div class="corps-div-info-cons">
            <div class="title title-1"> Motif de l'admission </div>
            <div class="content-block content-block-1 type-1"> <div> {{ $infosPatMedocPrescrit[0][0]->admission_motif }} </div></div>
        </div>

        <!-- Motif de consultation -->
        <?php if($infosPatMedocPrescrit[1]->motifs_consultation && strlen( $infosPatMedocPrescrit[1]->motifs_consultation[0]->motif) < 63 ){ ?> <!-- Lorsque le motif est court -->
            <div class="corps-div-info-cons">
                <div class="title title-1"> Motif de consultation </div>
                <div class="content-block content-block-1 type-1"> <div> {{ $infosPatMedocPrescrit[1]->motifs_consultation[0]->motif }}  </div></div>
            </div>
        <?php }elseif($infosPatMedocPrescrit[1]->motifs_consultation){ ?>
            <div class="corps-div-info-cons-2">
                <div class="title title-1"> Motif de consultation </div>
                <div class="content-block content-block-1"> <div> {{ $infosPatMedocPrescrit[1]->motifs_consultation[0]->motif }}  </div></div>
            </div>
        <?php } ?>

        <!-- Histoire de la maladie -->
        <?php if($infosPatMedocPrescrit[1]->histoire_maladie && $infosPatMedocPrescrit[1]->histoire_maladie[0]->renseignement){ ?>
            <div class="corps-div-info-cons-2">
                <div class="title title-1"> Histoire de la maladie </div>
                <div class="content-block content-block-1"> <div> {{ $infosPatMedocPrescrit[1]->histoire_maladie[0]->renseignement }} </div></div>
            </div>
        <?php } ?>

        <!-- Résumé médical -->
        <?php if($infosPatMedocPrescrit[1]->resume_medical && $infosPatMedocPrescrit[1]->resume_medical[0]->resume){ ?>
            <div class="corps-div-info-cons-2">
                <div class="title title-1"> Résumé médical </div>
                <div class="content-block content-block-1"> <div> {{ $infosPatMedocPrescrit[1]->resume_medical[0]->resume }} </div></div>
            </div>
        <?php } ?>

        <!-- Examen Physique -->
        <?php if($infosPatMedocPrescrit[1]->examen_physique && $infosPatMedocPrescrit[1]->examen_physique[0]->libelle){ ?>
            <div class="corps-div-info-cons-2">
                <div class="title title-1"> Examen Physique </div>
                <div class="content-block content-block-1"> <div> {{ $infosPatMedocPrescrit[1]->examen_physique[0]->libelle }} </div></div>
            </div>
        <?php } ?>

        <!-- Examens complémentaires -->
        <!-- Examens complémentaires -->

        <!-- Analyses biologiques -->
        <?php if($infosPatMedocPrescrit[1]->analyses_biologiques){ ?>

            <?php
                $listeAnalyseBio = "";
                $infosPatConsultation = $infosPatMedocPrescrit[1]->analyses_biologiques;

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
        <?php if($infosPatMedocPrescrit[1]->analyses_radiologiques){ ?>

            <?php
                $listeAnalyseRadio = "";
                $infosPatConsultation = $infosPatMedocPrescrit[1]->analyses_radiologiques;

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
        <?php if($infosPatMedocPrescrit[1]->endoscopies){ ?>

            <?php
                //Liste des délais de RDV
                $listeDelaisRdv = array();
                $listeDelaisRdv = (array)$infosPatMedocPrescrit[1]->liste_delais_rdv;

                //Liste des endoscopies prescrites
                $infosPatConsultation = $infosPatMedocPrescrit[1]->endoscopies;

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




        <!-- Suivi ultérieur / Transfert / Hospitalisation -->
        <!-- Suivi ultérieur / Transfert / Hospitalisation -->
        <!-- Suivi ultérieur -->
        <?php if($infosPatMedocPrescrit[1]->suivi_ulterieur){ ?>

            <?php

                //infos du RDV
                $infosPatSuiviUlt = $infosPatMedocPrescrit[1]->suivi_ulterieur[0];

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
                <div class="content-block content-block-1"> <div> <?php echo $infosSuiviUlterieur; ?> </div></div>
            </div>

        <?php } ?>


        <!-- Transfert -->
        <?php if($infosPatMedocPrescrit[1]->transfert){ ?>

            <?php

                //infos du RDV
                $infosPatTransfert = $infosPatMedocPrescrit[1]->transfert[0];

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
                <div class="content-block content-block-1"> <div> <?php echo $infosTransfert; ?> </div></div>
            </div>

        <?php } ?>



        <!-- Hospitalisation -->
        <?php if($infosPatMedocPrescrit[1]->hospitalisation){ ?>

            <?php

                //infos du RDV
                $infosPatHospitalisation = $infosPatMedocPrescrit[1]->hospitalisation[0];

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
                <div class="content-block content-block-1"> <div> <?php echo $infosHospitalisation; ?> </div></div>
            </div>

        <?php } */ ?>







    </body>
</html>
