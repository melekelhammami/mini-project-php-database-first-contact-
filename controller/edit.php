<?php
require_once "../model/produits_crud.php";
$crud = new produit_crud();
$id=$_GET['id'];
require_once "../view/edit.php";
if (isset($_POST['ok'])) {
    $p = new produits();
    $lib=htmlspecialchars($_POST['libelle']);
    $image=htmlspecialchars($_POST['image']);
    $date_ajout=htmlspecialchars($_POST['date_ajout']);
    $prix=htmlspecialchars($_POST['prix']);
    $qte=htmlspecialchars($_POST['qte']);
    $p->setLibelle($lib);
    $p->setImage($image);
    $p->setPrix($prix);
    $p->setQte_stock($qte);
    $p->setDate_ajout($date_ajout);
    $res=$crud->update($p,$id);
    if ($res>0) {
    header('Location:findAll_produits.php');
    exit;
}

}
