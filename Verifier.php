<?php
session_start();
include "inc/infos.php";
require "inc/bdd.php";

// Récupère ce que la personne a tapé dans le formulaire
$identifiant = $_POST["identifiant"] ?? "";
$motdepasse = $_POST["motdepasse"] ?? "";
if (!is_string($identifiant) || !is_string($motdepasse)) {
    $identifiant = "";
    $motdepasse = "";
}

// Chercher d'abord un compte salarié
$requete = $pdo->prepare("SELECT id, mot_de_passe, prenom, nom, service, role FROM utilisateurs WHERE identifiant = ?");
$requete->execute([$identifiant]);
$utilisateur = $requete->fetch();

// L'adresse e-mail sert d'identifiant pour les clients
if (!$utilisateur || !password_verify($motdepasse, $utilisateur["mot_de_passe"])) {
    $requete = $pdo->prepare("SELECT id, mot_de_passe, prenom, nom FROM clients WHERE mail = ?");
    $requete->execute([$identifiant]);
    $client = $requete->fetch();

    if ($client && password_verify($motdepasse, $client["mot_de_passe"])) {
        session_regenerate_id(true);
        $_SESSION["id"] = $client["id"];
        $_SESSION["prenom"] = $client["prenom"];
        $_SESSION["nom"] = $client["nom"];
        $_SESSION["role"] = "client";
        header("Location: espace.php");
        exit;
    }
}

if ($utilisateur && password_verify($motdepasse, $utilisateur["mot_de_passe"])) {
    session_regenerate_id(true);
    $_SESSION["id"] = $utilisateur["id"];
    $_SESSION["prenom"] = $utilisateur["prenom"];
    $_SESSION["nom"] = $utilisateur["nom"];
    $_SESSION["service"] = $utilisateur["service"];
    $_SESSION["role"] = $utilisateur["role"];
    header("Location: espace.php");
    exit;
}
?>


<!DOCTYPE html>
<html lang="fr">
  <head>
    <meta charset="utf-8">
    <title>TechSolutions : espace salariés</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="icon" type="images/TechSolutions.png" href="Images/TechSolutions.png">
  </head>
  <body>
    <?php include "inc/menu.php"; ?>

    <h1>Mon espace</h1>
    <h2 class="erreur">Identifiant ou mot de passe incorrect.</h2>
    <a href="connexion.php" class="buttonconnect">Réessayer</a>

    <?php include "inc/pied.php"; ?>
  </body>
</html>