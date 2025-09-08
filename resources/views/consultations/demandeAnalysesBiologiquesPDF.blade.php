<!DOCTYPE html>
<html xmlns="">
<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    </head>
    <body>

        <?php
            $tabTypesAnalyses = array();
            $tabTypesAnalyses[1] = 'HEMATOLOGIE';
            $tabTypesAnalyses[2] = 'BIOCHIMIE';
            $tabTypesAnalyses[3] = 'PARASITOLOGIE';
            $tabTypesAnalyses[4] = 'BACTERIOLOGIE';
            $tabTypesAnalyses[5] = 'IMMUNO-ENZYMOLOGIE';
        ?>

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
                height: 190px;
                /* border: 1px solid gray; */
                vertical-align: top;
                line-height: 20px;
            }
            .tr-width-2 td{ /*Corps du document - part 1*/
                width: 100%;
                height: 35px;
                border-top: 1px solid #adafad;
                border-bottom: 2px solid #099115;
                /* background: #f1f1f1; */
            }
            .tr-width-3 td{ /*Corps du document - part 2*/
                width: 100%;
                height: 540px;
                vertical-align: top;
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

            body{
                /* border: 1px solid red; */
            }

            .bas-page{
                width: 100%;
                height: 10px;
                border-top: 2px solid green;
                position: absolute;
                bottom: 0px;
            }

            .tr-width-2 td div{
                font-family: Times;
                font-size: 18px;
                text-align: center;
                color: rgb(10, 143, 10);
            }
            .tr-width-1 img{
                width: 200px;
                height: 70px;
            }
            .tr-width-1 .col3{
                line-height: 21px;
                width: 35%;
                font-family: Times;
            }
            .corps-document-part2, .corps-document-part2-2{
                border-collapse:collapse;
            }
            .corps-document-part2{
                margin-top: 10px;
                margin-bottom: 1.5px;
            }
            .corps-document-part2 .part2-tete td{
                border: 2px solid #b6b4b4;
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

            .bas-page {
                width: 100%;
                text-align: left;
                padding-top: 3px;
            }
            .bp-block {
                width: 300px;
                display: inline-block;
            }
            .block-2 {
                float: right;
                /* border: 1px solid red; */
                text-align: right;
            }

        </style>

        <table class="table-width">
            <!-- En tête du document -->
            <tr class="tr-width-1">
                <td class="col3">
                    {{ $infosPatAnaBio[0][0]->prenom.' '.$infosPatAnaBio[0][0]->nom }} <br>
                    Sexe {{ ($infosPatAnaBio[0][0]->sexe == 1)?'masculin':'Féminin' }}, {{ $infosPatAnaBio[0][0]->age.' ans'}} <br>
                    {{ $infosPatAnaBio[0][0]->adresse }}<br>
                    Tel : {{ $infosPatAnaBio[0][0]->telephone_personnel }} {{ ($infosPatAnaBio[0][0]->telephone_secondaire)?' / '.$infosPatAnaBio[0][0]->telephone_secondaire:'' }}<br>
                    <div style="height: 8px;"></div>
                    <span style="color: gray;"><i>N° dossier :</i></span> {{ $infosPatAnaBio[0][0]->numero_dossier }}<br>
                    <span style="color: gray;"><i>N° consultation :</i></span> {{ $infosPatAnaBio[0][0]->numeroConsultation }}<br>
                    <span style="color: gray;"><i>Date :</i></span> {{ $infosPatAnaBio[0][0]->dateAjourdhui }}<br>

                </td>
                <td></td>
                <td style="text-align: center;">
                    République du Sénégal<br>
                    Centre Hospitalier Régional de Saint-Louis (CHRSL) / Sénégal<br><br>
                    <img alt="logo_chrsl" src="{{ public_path('asset/img/chrsl.png') }}">
                    <div> Service de <span style="font-weight: bold;">Chirurgie générale</span> </div>
                </td>

            </tr>

            <!-- Corps du document - part 1 -->
            <tr class="tr-width-2">
                <td colspan="3">
                    <div> DEMANDE D'ANALYSES BIOLOGIQUES </div>
                </td>
            </tr>
            <!-- Corps du document - part 2 -->
            <tr class="tr-width-3">
                <td colspan="3">

                    <table class="table-width corps-document-part2">
                        <tr class="tr-width-1 part2-tete">
                            <td style="width: 30%;">Types</td>
                            <td style="width: 70%;">Analyses</td>
                        </tr>
                    </table>

                    <?php
                        $tabType = array();
                        $tabChaineAnalyses = array();
                    ?>
                    <?php foreach ($infosPatAnaBio[1] as $value) { ?>
                        <?php
                            if(!in_array($value->type_analyse_biologique_id, $tabType)){
                                $tabType[] = $value->type_analyse_biologique_id;
                                $tabChaineAnalyses[$value->type_analyse_biologique_id]= array();
                                $tabChaineAnalyses[$value->type_analyse_biologique_id][0] = $value->designation.'  ;  ';
                            }else{
                                $tabChaineAnalyses[$value->type_analyse_biologique_id][0] .= $value->designation.'  ;  ';
                            }
                        ?>
                    <?php } ?>

                    <?php for($i=0 ; $i<count($tabType) ; $i++) { ?>
                        <?php if(($i%2) == 0) { ?>
                            <table class="table-width corps-document-part2-2 line-white">
                                <tr class="tr-width-1 part2-corps ">
                                    <td style="width: 30%;"><?php echo $tabTypesAnalyses[$tabType[$i]]; ?> </td>
                                    <td style="width: 70%;"> <?php echo $tabChaineAnalyses[$tabType[$i]][0]; ?> </td>
                                </tr>
                            </table>
                        <?php }else{ ?>
                            <table class="table-width corps-document-part2-2 line-gray">
                                <tr class="tr-width-1 part2-corps ">
                                    <td style="width: 30%;"><?php echo $tabTypesAnalyses[$tabType[$i]]; ?> </td>
                                    <td style="width: 70%;"> <?php echo $tabChaineAnalyses[$tabType[$i]][0]; ?> </td>
                                </tr>
                            </table>
                        <?php } ?>

                    <?php } ?>

                    <div style="float:right; font-style:italic; margin-top: 40px; margin-right: 25px; text-decoration: underline; "> Cachet et signature </div>

                </td>
            </tr>

            <!-- Corps du document - part 3 -->
            <tr class="tr-width-4">
                <td></td>
                <td></td>
                <td></td>
            </tr>

        </table>

        <!-- Bas de page-->
        <div class="bas-page">
            <div class="bp-block block-1">www.simens.sn</div>
            <div class="bp-block block-2">Tél: 77 000 00 00</div>
        </div>

    </body>
</html>
