<?php ob_start(); ?>
<a href="/show_form_panne">Nouvelle panne</a>
<h1>Liste des pannes</h1>
<table>
<tr>
    <th>#</th>
    <th>Moto</th>
    <th>Date</th>

</tr>
<?php foreach ($pannes as $p): ?>
<tr>
    <td><?= $p['id'] ?></td>
    <td><?= $p['MOTO']['MARQUE'] ?> - <?= $p['MOTO']['IMMATRICULATION'] ?></td>
    <td><?= $p['DATE_PANNE'] ?></td>

</tr>
<?php endforeach; ?>
</table>
<?php $content = ob_get_clean(); include __DIR__ . '/layout.php'; ?>