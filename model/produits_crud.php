<?php
include_once "produits.php";
require_once "../config.php";
class produit_crud
{
    private $pdo; // objet pdo
    function __construct()
    {
        $obj = new config();
        $this->pdo = $obj->getConnexion();
    }

    function findAll()
    {

        //2- formuler la requete sql
        $sql = "select * from produits";
        $res = $this->pdo->query($sql);  // $res est de type PDOStratement: object

        return $res->fetchAll(PDO::FETCH_NUM); // tableau resultat php
    }
    function find($id) {
        $sql = "select * from produits where id=".$id;
        $res = $this->pdo->query($sql);
        return $res->fetch(PDO::FETCH_NUM);

    }
    function delete($id) {
        $sql="delete from produits where id=".$id;
        return $this->pdo->exec($sql); //entier 3dad les lignes li tfaskhou
    }
    function add(produits $p) {
        $sql="insert into produits values(NULL,'{$p->getLibelle()}',{$p->getPrix()},'{$p->getImage()}',{$p->getQte_stock()},'{$p->getDate_ajout()}')";
        return $this->pdo->exec($sql);
    }
    function update(produits $p,$id) {
        $sql="update produits set libelle='{$p->getLibelle()}',prix={$p->getPrix()},image='{$p->getImage()}',qte_stock={$p->getQte_stock()},date_ajout='{$p->getDate_ajout()}' where id=".$id;
        return $this->pdo->exec($sql);
    }
}