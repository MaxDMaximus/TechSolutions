<?php
session_start();

require "inc/verif-connect.php";
include "inc/infos.php";
?>
<!DOCTYPE html>
<html lang="fr">
  <head>
    <meta charset="utf-8">
    <title>TechSolutions : mon espace</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="icon" type="images/TechSolutions.png" href="Images/TechSolutions.png">
  </head>
  <body>
    <?php include "inc/menu.php"; ?>

    <h1>Mon espace</h1>
    <h2 class="slogan">Bonjour <?php echo htmlspecialchars($_SESSION["prenom"] . " " . $_SESSION["nom"], ENT_QUOTES, "UTF-8"); ?> !</h2>
    <?php if (isset($_GET["modifie"]) && $_GET["modifie"] === "ok") { ?>
      <p>Vos informations ont été mises à jour.</p>
    <?php } ?>

    <?php if ($_SESSION["role"] === "client") { ?>
      <p>Compte : Client</p>
    <?php } else { ?>
      <p>Service : <?php echo htmlspecialchars($_SESSION["service"], ENT_QUOTES, "UTF-8"); ?></p>
      <p>Rôle : <?php echo htmlspecialchars($_SESSION["role"], ENT_QUOTES, "UTF-8"); ?></p>
    <?php } ?>
    <p><a href="Modifiercompte.php" class="buttonconnect">Modifier mes informations</a></p>
    <?php if ($_SESSION["role"] == "admin") { ?>
      <a href="utilisateurs.php" class="buttonconnect">Gérer les utilisateurs</a>
      <a href="Actus.php" class="buttonconnect">Gérer les actualités</a>
    <?php } ?>
    <?php include "inc/pied.php"; ?>
  </body>
</html>