<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ordonnance Médicale - Consultation n°<?php echo e($consultation->id); ?></title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Tahoma', sans-serif;
            background-color: #fff;
            color: #000;
            line-height: 1.2;
        }

        .a4-container {
            width: 210mm;
            min-height: 280mm;
            max-height: 280mm;
            margin: 0 auto;
            padding: 8mm;
            position: relative;
            overflow: hidden;
        }

        @page {
            size: A4;
            margin: 10mm;;
        }

        .header {
            text-align: center;
            font-size: 12px;
            margin-bottom: 5px;
        }

        .header img {
            width: 120px;
            height: auto;
            margin: 5px 0;
        }

        .title {
            text-align: center;
            font-size: 16px;
            font-weight: bold;
            color: green;
            border-top: 1px solid #aaa;
            border-bottom: 2px solid green;
            padding: 3px 0;
            margin-bottom: 5px;
        }

        .patient-info {
            font-size: 14px;
            color: green;
            margin-bottom: 6px;
            line-height: 14px;
        }


       .medicaments-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
            margin-bottom: 8px;
            table-layout: fixed; /* Important pour éviter le débordement */
        }

        .medicaments-table th, .medicaments-table td {
            padding: 2px 4px;
            text-align: left;
            word-break: break-word;
        }

        .medicaments-table th {
            font-weight: bold;
            border-bottom: 1px solid #aaa;
        }

        .medicaments-table tr:nth-child(even) {
            background-color: #f9f9f9;
        }


        .signature {
            position: absolute;
            bottom: 25mm;
            right: 17mm;
            font-style: italic;
            color: green;
            font-size: 12px;
            max-width: 35%;
            word-break: break-word;
            overflow: hidden;
        }

        .footer {
            position: absolute;
            bottom: 8mm;
            left: 8mm;
            right: 8mm;
            font-size: 11px;
            color: green;
            border-top: 2px solid green;
            display: flex;
            justify-content: space-between;
            padding-top: 2px;
        }
    </style>
</head>
<body>
<div class="a4-container">
    <!-- En-tête -->
    <div class="header">
        République Islamique de la Mauritanie <br>
        Centre Hospitalier Régional de Nouakchott <br>
        <img src="<?php echo e(public_path('asset/img/chrsl.png')); ?>" alt="Logo CHRSL"> <br>
        Service de <strong>Drépanocytose</strong>
    </div>

    <!-- Titre -->
    <div class="title">ORDONNANCE</div>

    <!-- Infos patient -->
    <div class="patient-info">
        <strong>Prénom & Nom :</strong> <?php echo e($patient->personne->prenom ?? 'Non spécifié'); ?> <?php echo e($patient->personne->nom ?? ''); ?> <br>
        <strong >Sexe :</strong> <?php echo e($patient->personne->sexe == 1 ? 'Masculin' : 'Féminin'); ?> <br>
        <strong>Âge :</strong> <?php echo e($patient->personne->age ?? 'N/A'); ?> ans <br>
        <strong>Adresse :</strong> <?php echo e($patient->personne->adresse->village_ville ?? 'N/A'); ?> <br>
        <strong>Tél :</strong> <?php echo e($patient->personne->telephone_personnel ?? 'N/A'); ?> <?php echo e($patient->personne->telephone_secondaire ? ' / ' . $patient->personne->telephone_secondaire : ''); ?> <br>
        <strong>N° Dossier :</strong> <?php echo e($patient->numero_dossier ?? 'N/A'); ?> <br>
        <strong>Consultation :</strong> N° <?php echo e($consultation->id); ?> &nbsp;&nbsp;&nbsp; <strong>Date :</strong> <?php echo e($date); ?>

    </div>

    <?php if($medicaments->isEmpty()): ?>
    <p style="text-align: center; color: #777; font-family: Tahoma, sans-serif; font-size: 13px;">
        Aucun médicament prescrit pour cette consultation.
    </p>
    <?php else: ?>
    <table class="medicaments-table" style="width: 100%; border-collapse: collapse; font-size: 12px;">
        <thead>
            <tr>
                <th style="width: 4%; text-align: left; border-bottom: 1px solid #ccc;">N°</th>
                <th style="width: 28%; text-align: left; border-bottom: 1px solid #ccc;">Médicament</th>
                <th style="width: 18%; text-align: left; border-bottom: 1px solid #ccc;">Forme</th>
                <th style="width: 10%; text-align: left; border-bottom: 1px solid #ccc;">Qté</th>
                <th style="width: 40%; text-align: left; border-bottom: 1px solid #ccc;">Posologie</th>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $medicaments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $medicament): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr style="border-bottom: 1px dotted #ddd;">
                <td><?php echo e($index + 1); ?></td>
                <td style="word-break: break-word;"><?php echo e($medicament->medicament ?? 'N/A'); ?></td>
                <td><?php echo e($medicament->forme ?? 'N/A'); ?></td>
                <td><?php echo e($medicament->quantite ?? 'N/A'); ?></td>
                <td style="word-break: break-word;"><?php echo e($medicament->posologie ?? 'N/A'); ?></td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>
    <?php endif; ?>

    <!-- Signature -->
    <div class="signature">
        Cachet et signature : Dr. <?php echo e($user->personne->prenom ?? 'Non spécifié'); ?> <?php echo e($user->personne->nom ?? 'Non spécifié'); ?>

    </div>

    <!-- Bas de page -->
    <div class="footer">
        <div>www.simens.sn</div>
        <div>Tél: 77 000 00 00</div>
    </div>
</div>
</body>
</html><?php /**PATH /Applications/MAMP/htdocs/pyramidhis-drepano/resources/views/consultations/ordonnance.blade.php ENDPATH**/ ?>