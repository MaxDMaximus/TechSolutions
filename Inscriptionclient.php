<?php
include "inc/infos.php";

if (isset($_SESSION["id"])) {
    header("Location: Espace.php");
    exit;
}

if (!isset($_SESSION["csrf_token_client"])) {
    $_SESSION["csrf_token_client"] = bin2hex(random_bytes(32));
}

$erreur = "";
$prenom = "";
$nom = "";
$mail = "";
$telephone = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $token = $_POST["csrf_token"] ?? "";
    $prenomPost = $_POST["prenom"] ?? "";
    $nomPost = $_POST["nom"] ?? "";
    $mailPost = $_POST["mail"] ?? "";
    $telephonePost = $_POST["telephone"] ?? "";
    $motdepasse = $_POST["motdepasse"] ?? "";
    $confirmation = $_POST["confirmation_motdepasse"] ?? "";

    if (
        !is_string($token)
        || !hash_equals($_SESSION["csrf_token_client"], $token)
    ) {
        $erreur = "Le formulaire a expiré. Veuillez le soumettre à nouveau.";
    } elseif (
        !is_string($prenomPost)
        || !is_string($nomPost)
        || !is_string($mailPost)
        || !is_string($telephonePost)
        || !is_string($motdepasse)
        || !is_string($confirmation)
    ) {
        $erreur = "Veuillez vérifier les informations saisies.";
    } else {
        $prenom = trim($prenomPost);
        $nom = trim($nomPost);
        $mail = trim($mailPost);
        $telephone = trim($telephonePost);

        if (
            !preg_match('/^.{1,50}$/u', $prenom)
            || !preg_match('/^.{1,50}$/u', $nom)
            || filter_var($mail, FILTER_VALIDATE_EMAIL) === false
            || strlen($mail) > 150
            || !preg_match('/^[0-9]{10}$/D', $telephone)
            || strlen($motdepasse) < 8
            || strlen($motdepasse) > 72
        ) {
            $erreur = "Vérifiez les champs : nom et prénom requis, e-mail valide, téléphone à 10 chiffres et mot de passe de 8 à 72 caractères.";
        } elseif ($motdepasse !== $confirmation) {
            $erreur = "Les mots de passe ne correspondent pas.";
        } else {
            require "inc/bdd.php";
            $requete = $pdo->prepare("SELECT id FROM clients WHERE mail = ?");
            $requete->execute([$mail]);

            if ($requete->fetch()) {
                $erreur = "Cette adresse e-mail est déjà associée à un compte client.";
            } else {
                $empreinte = password_hash($motdepasse, PASSWORD_DEFAULT);
                $requete = $pdo->prepare(
                    "INSERT INTO clients (mot_de_passe, prenom, nom, mail, telephone) VALUES (?, ?, ?, ?, ?)"
                );
                $requete->execute([$empreinte, $prenom, $nom, $mail, $telephone]);
                header("Location: Connexion.php?inscription=ok");
                exit;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
  <head>
    <meta charset="utf-8">
    <title>Créer un compte client - TechSolutions</title>
    <link rel="stylesheet" href="CSS/style.css">
    <link rel="icon" type="image/png" href="Images/TechSolutions.png">
  </head>
  <body>
    <?php include "inc/menu.php"; ?>

    <h1>Créer un compte client</h1>
    <h2 class="slogan">Renseignez vos informations pour vous inscrire</h2>

    <?php if ($erreur !== "") { ?>
      <p class="erreur"><?php echo htmlspecialchars($erreur, ENT_QUOTES, "UTF-8"); ?></p>
    <?php } ?>

    <form class="formulaire" action="InscriptionClient.php" method="post">
      <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION["csrf_token_client"], ENT_QUOTES, "UTF-8"); ?>">
      <p>
        <label style="margin-left: 20px;" for="prenom">Prénom</label><br>
        <input class="champconnexion" type="text" id="prenom" name="prenom" maxlength="50" value="<?php echo htmlspecialchars($prenom, ENT_QUOTES, "UTF-8"); ?>" required>
      </p>
      <p>
        <label style="margin-left: 20px;" for="nom">Nom</label><br>
        <input class="champconnexion" type="text" id="nom" name="nom" maxlength="50" value="<?php echo htmlspecialchars($nom, ENT_QUOTES, "UTF-8"); ?>" required>
      </p>
      <p>
        <label style="margin-left: 20px;" for="mail">Adresse e-mail</label><br>
        <input class="champconnexion" type="email" id="mail" name="mail" maxlength="150" value="<?php echo htmlspecialchars($mail, ENT_QUOTES, "UTF-8"); ?>" required>
      </p>
      <p>
        <label style="margin-left: 20px;" for="telephone">Téléphone (10 chiffres)</label><br>
        <input class="champconnexion" type="tel" id="telephone" name="telephone" maxlength="10" pattern="[0-9]{10}" value="<?php echo htmlspecialchars($telephone, ENT_QUOTES, "UTF-8"); ?>" required>
      </p>
      <p>
        <label style="margin-left: 20px;" for="motdepasse">Mot de passe (8 à 72 caractères)</label><br>
        <input class="champconnexion" type="password" id="motdepasse" name="motdepasse" minlength="8" maxlength="72" required>
      </p>
      <p>
        <label style="margin-left: 20px;" for="confirmation_motdepasse">Confirmer le mot de passe</label><br>
        <input class="champconnexion" type="password" id="confirmation_motdepasse" name="confirmation_motdepasse" minlength="8" maxlength="72" required>
      </p>
      <p>
        <button class="buttonconnect" type="submit">Créer mon compte</button>
      </p>
    </form>

    <p><a href="Connexion.php" class="buttonconnect">Retour à la connexion</a></p>
    <?php include "inc/pied.php"; ?>
  </body>
</html>
