<?php
require_once "../model/produits_crud.php";
$crud = new produit_crud();
$id=$_GET['id'];
$res=$crud->delete($id);
if ($res>0) {
    header('Location:findAll_produits.php');
    exit;
}
