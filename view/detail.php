
<?php ob_start(); ?>
<div class="row">
    <div class="col-5">
        <img src="<?= $produit[3] ?>" alt="">
    </div>
    <div class="col-7">
        <h3><?= $produit[1] ?>(<?= $produit[2] ?>)</h3>
        <h3>Quantite en stock: <?= $produit[4] ?></h3>
        <h3>Date d'ajout: <?= $produit[5] ?></h3>
    </div>
</div>
<?php 
$titre="Details du produits";
$contenu=ob_get_clean();
include "layout.php";
 ?>