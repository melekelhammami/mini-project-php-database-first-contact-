<?php
require_once "../model/produits_crud.php";

$crud = new produit_crud();

$LesProduits = $crud->findAll();
include "../view/findAll_produits.php";