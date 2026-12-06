<?php
include "inc/infos.php";

$contactStatus = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = isset($_POST['nom']) && is_string($_POST['nom']) ? trim($_POST['nom']) : '';
    $prenom = isset($_POST['prenom']) && is_string($_POST['prenom']) ? trim($_POST['prenom']) : '';
    $email = isset($_POST['email']) && is_string($_POST['email']) ? trim($_POST['email']) : '';
    $telephoneContact = isset($_POST['tel']) && is_string($_POST['tel']) ? trim($_POST['tel']) : '';
    $sujet = isset($_POST['sujet']) && is_string($_POST['sujet']) ? trim($_POST['sujet']) : '';
    $message = isset($_POST['message']) && is_string($_POST['message']) ? trim($_POST['message']) : '';

    if ($nom === '' || $prenom === '' || $sujet === '' || $message === '' ||
        filter_var($email, FILTER_VALIDATE_EMAIL) === false ||
        preg_match('/[\r\n]/', $email)) {
        $contactStatus = 'Veuillez remplir tous les champs obligatoires avec des informations valides.';
    } else {
        $corps = "Nom : $nom\nPrénom : $prenom\nAdresse e-mail : $email\n";
        $corps .= "Téléphone : $telephoneContact\nSujet : $sujet\n\n$message";
        $entetes = "From: contact@techsolutions.fr\r\n";
        $entetes .= "Reply-To: $email\r\n";
        $entetes .= "Content-Type: text/plain; charset=UTF-8";

        if (mail('contact@techsolutions.fr', 'Message depuis le formulaire de contact', $corps, $entetes)) {
            $contactStatus = 'Votre message a bien été envoyé.';
        } else {
            error_log('Le formulaire de contact n’a pas pu envoyer le courriel.');
            $contactStatus = 'L’envoi du message a échoué. Veuillez réessayer plus tard.';
        }
    }
}
?>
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
       <?php if ($contactStatus !== ''): ?>
            <p role="status"><?php echo htmlspecialchars($contactStatus, ENT_QUOTES, 'UTF-8'); ?></p>
        <?php endif; ?>
       <form class="formulairecontact" method="post">
            <p>
                <label style="margin-left: 50px;" for="nom">Nom</label><br>
                <input class="champcontact" type="text" id="nom" name="nom" maxlength="100" required>
            </p>
            <p>
                <label style="margin-left: 50px;" for="prenom">Prénom</label><br>
                <input class="champcontact" type="text" id="prenom" name="prenom" maxlength="100" required>
            </p>
            <p>
                <label style="margin-left: 50px;" for="email">Adresse e-mail</label><br>
                <input class="champcontact" type="email" id="email" name="email" maxlength="100" required>
            </p>
            <p>
                <label style="margin-left: 50px;" for="tel">Numéro de téléphone (optionnel)</label><br>
                <input class="champcontact" type="tel" id="tel" name="tel" maxlength="10" pattern="[0-9]{10}">
            </p>
            <p>
                <label style="margin-left: 50px;" for="sujet">Sujet</label><br>
                <input class="champcontact" type="text" id="sujet" name="sujet" maxlength="100" required>
            </p>
            <p>
                <label style="margin-left: 50px;" for="message">Message</label><br>
                <textarea class="message" id="message" name="message" rows="10" required></textarea>
            </p>
            <p>
                <button class="buttonconnect" type="submit">Envoyer le message</button>
            </p>
        </form>

        <?php include "inc/pied.php"; ?>
    </body>
</html>    
