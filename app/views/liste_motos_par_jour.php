<?php ob_start(); ?>
<h1>Liste des motos avec leur livreur</h1>
<table>
<tr>
    <th>#</th>
    <th>Moto</th>
    <th>Livreur</th>

</tr>
<?php foreach ($listeMotos as $lm): ?>
<tr>
    <td><?= $lm['DATE'] ?></td>
    <td><?= $lm['id'] ?></td>
    <td><?= $lm['MOTO']['MARQUE'] ?> - <?= $lm['MOTO']['IMMATRICULATION'] ?></td>
    <td><?= $lm['LIVREUR'] ?></td>

</tr>
<?php endforeach; ?>
</table>
<?php $content = ob_get_clean(); include __DIR__ . '/layout.php'; ?>