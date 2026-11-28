
<?php ob_start(); ?>
<form action="../controller/edit.php?id=<?= $_GET['id'] ?>" method="post">
    <div class="mt-3">
    <input type="text" name="libelle" placeholder="libelle du produit" class="form-control">
    </div>
    <div class="mt-3">
    <input type="text" name="prix" placeholder="prix du produit" class="form-control">
    </div>
    <div class="mt-3">
    <input type="text" name="image" placeholder="" class="form-control">
    </div>
    <div class="mt-3">
    <input type="text" name="qte" placeholder="quantite du produit ajouter" class="form-control">
    </div>
    <div class="mt-3">
    <input type="date" name="date_ajout" placeholder="date d'ajout" class="form-control">
    </div>
    <div class="mt-3">
    <input type="submit" name="ok" value="Modifier" class="btn btn-primary">
    </div>
</form>
<?php 
$titre="Editer in produits";
$contenu=ob_get_clean();
include "layout.php";
 ?>