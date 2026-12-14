<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulaire</title>
</head>

<body>
    <form action="<?= isset($trajets) ? '/etudiant/update' : '/etudiant/add' ?>" method="post">

        <?php if (isset($trajets) && isset($livreurs) && isset($motos)): ?>
            <select name="trajet" id="trajet">
            <?php for ($i=0; $i < count($trajets); $i++) { ?>
                <option value="<?= $trajets[$i]['ID'] ?>"><?= $trajets[$i]['DEPOT'] ?> - <?= $trajets[$i]['ZONE'] ?> : <?= $trajets[$i]['KM'] ?></option>
           <?php } ?>

            <select name="livreur" id="livreur">
            <?php for ($i=0; $i < count($livreurs); $i++) { ?>
                <option value="<?= $livreurs[$i]['ID'] ?>"><?= $livreurs[$i]['NOM'] ?> - <?= $livreurs[$i]['PRENOM'] ?></option>
           <?php } ?>

            <select name="moto" id="moto">
            <?php for ($i=0; $i < count($motos); $i++) { ?>
                <option value="<?= $motos[$i]['ID'] ?>"><?= $motos[$i]['MARQUE'] ?> - <?= $motos[$i]['IMMATRICULATION'] ?></option>
           <?php } ?>

           </select>
        <?php endif; ?>

        <label for="date_debut">Date et heure de debut</label>
        <input type="datetime" name="date_debut" id="date_debut">

        <label for="date_fin">Date et heure de fin </label>
        <input type="datetime" name="date_fin" id="date_fin">

        <label for="m_recette">Montant recette</label>
        <input type="number" name="m_recette" id="m_recette">

         <label for="m_carburant">Montant carburant</label>
        <input type="number" name="m_carburant" id="m_carburant">


        <button>Valider</button>
    </form>
</body>

</html>