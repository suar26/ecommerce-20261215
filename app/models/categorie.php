<?php
function liste_categories() {
    $requete = Flight::db()->prepare('SELECT id, nom FROM categorie ORDER BY id');
    $requete->execute();
    return $requete->fetchAll();
}

function une_categorie($id) {
    $requete = Flight::db()->prepare('SELECT id, nom FROM categorie WHERE id = ?');
    $requete->execute([$id]);
    $resultat = $requete->fetch();
    return $resultat ? $resultat : null;
}
