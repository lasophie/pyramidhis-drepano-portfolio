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
                vertical-align: middle;
                text-align: left;
                height: 10px;
                font-size: 18px;
                font-weight: bold;
                padding-left: 10px;
            }
            .corps-document-part2-2 .part2-corps td{
                padding-left: 10px;
                height: 35px;
                background: #fefefe;
                vertical-align: middle;
                border-top: 1px solid #eeeeee;
                border-left: 1px solid #ffffff;
                border-right: 1px solid #f1eeee;
                border-bottom: 1px solid #eeeeee;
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
                    {{ $infosPatMedocPrescrit[0][0]->prenom.' '.$infosPatMedocPrescrit[0][0]->nom }} <br>
                    Sexe {{ ($infosPatMedocPrescrit[0][0]->sexe == 1)?'masculin':'Féminin' }}, {{ $infosPatMedocPrescrit[0][0]->age.' ans'}} <br>
                    {{ $infosPatMedocPrescrit[0][0]->adresse }}<br>
                    Tel : {{ $infosPatMedocPrescrit[0][0]->telephone_personnel }} {{ ($infosPatMedocPrescrit[0][0]->telephone_secondaire)?' / '.$infosPatMedocPrescrit[0][0]->telephone_secondaire:'' }}<br>
                    <div style="height: 8px;"></div>
                    <span style="color: gray;"><i>N° dossier :</i></span> {{ $infosPatMedocPrescrit[0][0]->numero_dossier }}<br>
                    <span style="color: gray;"><i>N° consultation :</i></span> {{ $infosPatMedocPrescrit[0][0]->numeroConsultation }} <br>
                    <span style="color: gray;"><i>Date :</i></span> {{ $infosPatMedocPrescrit[0][0]->dateAjourdhui }}<br>

                </td>
                <td></td>
                <td style="text-align: center;">
                    République du Sénégal<br>
                    Centre Hospitalier Régional de Saint-Louis (CHRSL) / Sénégal<br><br>
                    <img alt="logo_chrsl" src="{{ public_path('asset/img/chrsl.png') }}">
                    <div> Service de <span style="font-weight: bold;">Chirurgie généraleeeee</span> </div>
                </td>

            </tr>

            <!-- Corps du document - part 1 -->
            <tr class="tr-width-2">
                <td colspan="3">
                    <div> ORDONNANCE </div>
                </td>
            </tr>
            <!-- Corps du document - part 2 -->
            <tr class="tr-width-3">
                <td colspan="3">

                    <table class="table-width corps-document-part2">
                        <tr class="tr-width-1 part2-tete">
                            <td style="width: 30%;"></td>
                            <td style="width: 70%;"></td>
                        </tr>
                    </table>


                    <?php $ij = 1; ?>
                    <?php foreach ($infosPatMedocPrescrit[1] as $value) { ?>

                        <?php if(($ij%2) == 0) { ?>

                            <table class="table-width corps-document-part2-2 line-white">
                                <tr class="tr-width-1 part2-corps ">
                                    <td style="width: 5%; font-style: italic"><?php echo $ij++.') '; ?> </td>
                                    <td style="width: 25%;"><?php echo $value->designation; ?> </td>
                                    <td style="width: 25%;"> <?php echo $value->forme; ?> </td>
                                    <td style="width: 25%;"> <?php echo str_replace('*$*', ' ', $value->quantite); ?> </td>
                                    <td style="width: 20%;"> <?php echo $value->posologie; ?> </td>
                                </tr>
                            </table>

                        <?php }else{ ?>

                            <table class="table-width corps-document-part2-2 line-gray">
                                <tr class="tr-width-1 part2-corps ">
                                    <td style="width: 5%; font-style: italic"><?php echo $ij++.') '; ?> </td>
                                    <td style="width: 25%;"><?php echo $value->designation; ?> </td>
                                    <td style="width: 25%;"> <?php echo $value->forme; ?> </td>
                                    <td style="width: 25%;"> <?php echo str_replace('*$*', ' ', $value->quantite); ?> </td>
                                    <td style="width: 20%;"> <?php echo $value->posologie; ?> </td>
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
