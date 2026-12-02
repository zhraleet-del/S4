<?php
$titre = "Ma boutique";

$produits = [
    ["nom" => "Casque audio", "prix" => 59.90, "stock" => 12],
    ["nom" => "Clavier",      "prix" => 35.00, "stock" => 0],
    ["nom" => "Souris",       "prix" => 19.50, "stock" => 3],
];

// Logique : on prépare les données avant l'affichage
foreach ($produits as &$p) {
    $p["statut"] = $p["stock"] === 0 ? "Rupture" : ($p["stock"] < 5 ? "Dernières pièces" : "Disponible");
}
unset($p);

$nbProduits = count($produits);

require "views/home.php";