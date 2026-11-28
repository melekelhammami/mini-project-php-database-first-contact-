<?php
 //remplir le tompon
ob_start();
?>
<div class="text-end m-3">
<a href="../controller/add.php" class="btn btn-primary">Ajouter un nouveau produits</a>
</div>
<table class="table">
        <tr class="table-active">
            <th>Identifiant</th>
            <th>Libellé</th>
            <th>Date d'ajout</th>
            <th colspan="3">Action</th>
        </tr>
        <?php
        foreach ($LesProduits as $produit) { ?>
            <tr>
                <td><?= $produit[0] ?></td>
                <td><?= $produit[1] ?></td>
                <td><?= $produit[5] ?></td>
                <td><a href="../controller/detail.php?id=<?=$produit[0]?>">Voir detail...</a></td>
                <td><a href="../controller/delete.php?id=<?=$produit[0]?>">Supprimer</a></td>
                <td><a href="../controller/edit.php?id=<?=$produit[0]?>">Editer</a></td>
            </tr>

        <?php } ?>
</table>
<?php 
$titre="Liste des produits";
$contenu=ob_get_clean();
include "layout.php";
?>