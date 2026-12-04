<?php
include "inc/infos.php";
if (isset($_SESSION["id"])) {
    header("Location: Espace.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <title>Connexion</title>
        <link rel="stylesheet" href="CSS/style.css">
        <link rel="icon" type="images/TechSolutions.png" href="Images/TechSolutions.png">
    </head>

    <body>

        <?php include "inc/menu.php"; ?>
        
        <h1>Mon espace</h1>

        <h2 class="slogan">Connectez-vous avec vos identifiants</h2>
        
        <form class="formulaire" action="verifier.php" method="post">
            <?php if (isset($_GET["inscription"]) && $_GET["inscription"] === "ok") { ?>
                <p>Votre compte client a été créé. Vous pouvez maintenant vous connecter.</p>
            <?php } ?>
            <p>
                <label style="margin-left: 20px;" for="identifiant">Identifiant ou e-mail</label><br>
                <input class="champconnexion" type="text" id="identifiant" name="identifiant" required>
            </p>
            <p>
                <label style="margin-left: 20px;" for="motdepasse">Mot de passe</label><br>
                <input class="champconnexion" type="password" id="motdepasse" name="motdepasse" required>
            </p>
            <p>
                <button class="buttonconnect" type="submit">Se connecter</button>
            </p>
        </form>
        <p style="margin-left: 20px;">Pas encore de compte ? Inscrivez vous :<a href=Inscriptionclient.php>ici</a></p>
        <p><a href="index.php" class="buttonconnect">Revenir à la page d'accueil</a></p>
















        <?php include "inc/pied.php"; ?>
    </body>
</html>