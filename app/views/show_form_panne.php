<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulaire</title>
</head>

<body>
    <form action="<?= isset($e) ? '/etudiant/update' : '/etudiant/add' ?>" method="post">

        <?php if (isset($motos)): ?>
            <select name="moto" id="moto">
            <?php for ($i=0; $i < count($motos); $i++) { ?>
                <option value="<?= $motos[$i]['ID'] ?>"><?= $motos[$i]['MARQUE'] ?> - <?= $motos[$i]['IMMATRICULATION'] ?></option>
           <?php } ?>

        <?php endif; ?>

        <label for="date_debut">Date et heure de debut</label>
        <input type="datetime" name="date_debut" id="date_debut">

        <label for="date_fin">Date et heure de fin </label>
        <input type="datetime" name="date_fin" id="date_fin">

       
        <button>Valider</button>
    </form>
</body>

</html>