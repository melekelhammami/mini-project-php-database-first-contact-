<?php
require_once "../model/produits_crud.php";
$crud = new produit_crud();
$id=$_GET['id'];
$produit=$crud->find($id);
include "../view/detail.php";