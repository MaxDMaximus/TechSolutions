<?php
require "inc/verif-admin.php";
include "inc/infos.php";
?>
<!DOCTYPE html>
<html lang="fr">
  <head>
    <meta charset="utf-8">
    <title>TechSolutions : ajouter une actualité</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="icon" type="images/TechSolutions.png" href="Images/TechSolutions.png">

  </head>
  <body>
    <?php include "inc/menu.php"; ?>

    <h1>Ajouter une actualité</h1>
    <h2 class="slogan">Publier une nouvelle actualité</h2>

    <form class="formulaireactu" action="Gereractus.php" method="post" enctype="multipart/form-data">
      <p>
        <label style="margin-left: 50px;" style="margin-left: 20px;" for="titre">Titre</label><br>
        <input class="champactu" type="text" id="titre" name="titre" required>
      </p>
      <p>
        <label style="margin-left: 50px;" style="margin-left: 20px;" for="image">Image</label><br>
        <input class="champactu" type="file" id="image" name="image" required>
      </p>
      <p>
        <label style="margin-left: 50px;" style="margin-left: 20px;" for="resume">Résumé de l'article</label><br>
        <textarea class="message" id="resume" name="resume" rows="10" required></textarea>
      </p>
      <p>
        <label style="margin-left: 50px;" style="margin-left: 20px;" for="lien">Lien</label><br>
        <input class="champactu" type="text" id="lien" name="lien" required>
      </p>
      <p>
        <button class="buttonconnect" style="margin-left: 50px;" type="submit">Créer l'article</button>
      </p>
    </form>

    <p><a href="Actualités.php" class="buttonconnect">Retour aux actualités</a></p>

    <?php include "inc/pied.php"; ?>
  </body>
</html>