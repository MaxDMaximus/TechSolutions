<?php include "inc/infos.php"; ?>
<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <title>Contact</title>
        <link rel="stylesheet" href="CSS/style.css">
        <link rel="icon" type="images/TechSolutions.png" href="Images/TechSolutions.png">
    </head>

    <body>
        <?php include "inc/menu.php"; ?>

        <h2 class="slogan">Une question ? Appelez-nous</h2>
        <h1>Nos coordonnées</h1>
        <p><strong>Téléphone :</strong> <?php echo $telephone; ?></p>
        <p><strong>Adresse :</strong> <?php echo $adresse; ?></p>
        <h2>Nos horaires</h2>
        <table>
            <tr>
                <th class="entete">Jours</th>
                <th class="entete">Horaires</th>
            </tr>
            <tr style="width=40px">
                <td>Du lundi au vendredi</td>
                <td>8h30 - 18h</td>
            </tr>
            <tr>
                <td>Samedi</td>
                <td>9h - 12h</td>
            </tr>
        </table>

        <h2>Envoyez-nous un message !</h2>
       <form class="formulairecontact">
            <p>
                <label style="margin-left: 50px;" for="nom">Nom</label><br>
                <input class="champcontact" type="text" id="nom" name="nom" maxlength="100" required>
            </p>
            <p>
                <label style="margin-left: 50px;" for="nom">Prénom</label><br>
                <input class="champcontact" type="text" id="prenom" name="prenom" maxlength="100" required>
            </p>
            <p>
                <label style="margin-left: 50px;" for="email">Adresse e-mail</label><br>
                <input class="champcontact" type="email" id="email" name="email" maxlength="100" required>
            </p>
            <p>
                <label style="margin-left: 50px;" for="email">Numéro de téléphone (optionnel)</label><br>
                <input class="champcontact" type="email" id="tel" name="tel" maxlength="100">
            </p>
            <p>
                <label style="margin-left: 50px;" for="sujet">Sujet</label><br>
                <input class="champcontact" type="text" id="sujet" name="sujet" maxlength="100" required>
            </p>
            <p>
                <label style="margin-left: 50px;" for="message">Message</label><br>
                <textarea class="messagecontact" id="message" name="message" rows="10" required></textarea>
            </p>
            <p>
                <button class="buttonconnect" type="submit">Envoyer le message</button>
            </p>
        </form>

        <?php include "inc/pied.php"; ?>
    </body>
</html>    
