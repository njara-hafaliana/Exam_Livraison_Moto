<?php ob_start(); ?>
<a href="/show_form_tournee">Nouvelle tournée</a>
<h1>Liste des tournœ</h1>
<table>
<tr>
    <th>#</th>
    <th>Trajet</th>
    <th>Livreur</th>
    <th>Moto</th>
    <th>Date et heure de debut</th>
    <th>Date et heure de fin</th>
    <th>Montant de recette</th>
    <th>Montant de carburant</th>
</tr>
<?php foreach ($tournees as $t): ?>
<tr>
    <td><?= $t['id'] ?></td>
    <td><?= $t['TRAJET']['DEPOT'] ?> - <?= $t['trajet']['ZONE'] ?></td>
    <td><?= $t['LIVREUR']['NOM'] ?> - <?= $t['LIVREUR']['PRENOM'] ?></td>
    <td><?= $t['MOTO']['MARQUE'] ?> - <?= $t['MOTO']['IMMATRICULATION'] ?></td>
    <td><?= $t['DATE_DEBUT'] ?></td>
    <td><?= $t['DATE_FIN'] ?></td>
    <td><?= $t['M_RECETTE'] ?></td>
    <td><?= $t['M_CARBURANT'] ?></td>
</tr>
<?php endforeach; ?>
</table>
<?php $content = ob_get_clean(); include __DIR__ . '/layout.php'; ?>