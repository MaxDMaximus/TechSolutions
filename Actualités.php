<?php

require "inc/verif-admin.php";
include "inc/infos.php";
require "inc/bdd.php";

$requete = $pdo->query("SELECT id, titre, images, resume, lien FROM actualites ORDER BY id");
$actualites = $requete->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <title>Accueil</title>
        <link rel="stylesheet" href="CSS/style.css">
        <link rel="icon" type="image/png" href="Images/TechSolutions.png">
    </head>

    <body class="bodyactu">
        <table class="tablenav">
            <?php include "inc/menu.php"; ?>
        </table>
        <h1>Nos actualités</h1>

        <table class="tableactu">
            <?php foreach ($actualites as $actualite) { ?>
                <tr class="tractu">
                    <td class="tdactu">
                        <h2 class="h2actu"><?php echo htmlspecialchars($actualite["titre"], ENT_QUOTES, "UTF-8"); ?></h2>
                        <img class="actuimg" src="<?php echo htmlspecialchars($actualite["images"], ENT_QUOTES, "UTF-8"); ?>" alt="<?php echo htmlspecialchars($actualite["titre"], ENT_QUOTES, "UTF-8"); ?>">
                        <p class="pactu"><?php echo htmlspecialchars($actualite["resume"], ENT_QUOTES, "UTF-8"); ?></p>
                        <a href="<?php echo htmlspecialchars($actualite["lien"], ENT_QUOTES, "UTF-8"); ?>" class="boutonactu">Lire l'article</a>
                    </td>
                </tr>
            <?php } ?>
        </table>

        <?php include "inc/pied.php"; ?>
    </body>
</html>