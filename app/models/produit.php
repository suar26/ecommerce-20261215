<?php
function produits_par_categorie($idCategorie) {
    $requete = Flight::db()->prepare('SELECT * FROM produit WHERE categorie_id = ? ORDER BY id');
    $requete->execute([$idCategorie]);
    return $requete->fetchAll();
}
function fiche_produit($id) {
    $requete = Flight::db()->prepare('SELECT * FROM produit WHERE id = ?');
    $requete->execute([$id]);
    return $requete->fetch();
}