<?php
include "inc/infos.php";
require "inc/verif-connect.php";
require "inc/bdd.php";

// Le jeton CSRF empêche qu'un autre site envoie un formulaire au nom du membre connecté.
if (!isset($_SESSION["csrf_token_profil"])) {
    $_SESSION["csrf_token_profil"] = bin2hex(random_bytes(32));
}

// Le rôle détermine dans quelle table se trouvent les informations du compte.
$id = (int) $_SESSION["id"];
$estClient = $_SESSION["role"] === "client";
if ($estClient) {
    $requete = $pdo->prepare("SELECT prenom, nom, telephone FROM clients WHERE id = ?");
} else {
    $requete = $pdo->prepare("SELECT prenom, nom FROM utilisateurs WHERE id = ?");
}
$requete->execute([$id]);
$profil = $requete->fetch();

if (!$profil) {
    http_response_code(404);
    exit("Le compte associé à cette session est introuvable.");
}

// Ces valeurs alimentent les champs du formulaire et restent affichées après une erreur.
$prenom = $profil["prenom"];
$nom = $profil["nom"];
$telephoneclient = $estClient ? $profil["telephone"] : "";
$erreur = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Récupère les champs envoyés; l'action indique quel formulaire a été soumis.
    $token = $_POST["csrf_token"] ?? "";
    $action = $_POST["action"] ?? "modifier";
    $prenomPost = $_POST["prenom"] ?? "";
    $nomPost = $_POST["nom"] ?? "";
    $telephonePost = $_POST["telephone"] ?? "";
    $motdepasse = $_POST["motdepasse"] ?? "";
    $confirmationMotdepasse = $_POST["confirmation_motdepasse"] ?? "";
    $motdepasseSuppression = $_POST["motdepasse_suppression"] ?? "";

    // Vérifie d'abord le jeton avant d'accepter une modification ou une suppression.
    if (
        !is_string($token)
        || !hash_equals($_SESSION["csrf_token_profil"], $token)
    ) {
        $erreur = "Le formulaire a expiré. Veuillez le soumettre à nouveau.";
    } elseif ($action === "supprimer") {
        // La suppression exige le mot de passe actuel et ne vise que le compte de la session.
        if (!is_string($motdepasseSuppression) || $motdepasseSuppression === "") {
            $erreur = "Veuillez saisir votre mot de passe pour supprimer votre compte.";
        } else {
            $table = $estClient ? "clients" : "utilisateurs";
            $requete = $pdo->prepare("SELECT mot_de_passe FROM $table WHERE id = ?");
            $requete->execute([$id]);
            $motdepasseEnregistre = $requete->fetchColumn();

            // Le mot de passe est comparé à son empreinte stockée, jamais en clair.
            if (!$motdepasseEnregistre || !password_verify($motdepasseSuppression, $motdepasseEnregistre)) {
                $erreur = "Le mot de passe saisi est incorrect.";
            } else {
                $requete = $pdo->prepare("DELETE FROM $table WHERE id = ?");
                $requete->execute([$id]);
                session_unset();
                session_destroy();
                // Après suppression, la session est fermée et le membre revient à la connexion.
                header("Location: Connexion.php?compte=supprime");
                exit;
            }
        }
    } elseif ($action !== "modifier") {
        $erreur = "L'action demandée est invalide.";
    } elseif (
        // Vérifie que les champs reçus sont bien des chaînes avant de les utiliser.
        !is_string($prenomPost)
        || !is_string($nomPost)
        || !is_string($motdepasse)
        || !is_string($confirmationMotdepasse)
        || ($estClient && !is_string($telephonePost))
    ) {
        $erreur = "Veuillez vérifier les informations saisies.";
    } else {
        // Nettoie les champs puis vérifie les limites prévues pour chaque type de compte.
        $prenom = trim($prenomPost);
        $nom = trim($nomPost);
        $telephoneclient = $estClient && is_string($telephonePost) ? trim($telephonePost) : "";

        $profilValide = preg_match('/^.{1,50}$/u', $prenom)
            && preg_match('/^.{1,50}$/u', $nom);
        if ($estClient) {
            $profilValide = $profilValide
                && preg_match('/^[0-9]{10}$/D', $telephoneclient);
        }

        if (!$profilValide) {
            $erreur = $estClient
                ? "Veuillez renseigner un prénom et un nom, et un téléphone à 10 chiffres."
                : "Veuillez renseigner un prénom et un nom.";
        } elseif (
            ($motdepasse !== "" || $confirmationMotdepasse !== "")
            && (
                strlen($motdepasse) < 8
                || strlen($motdepasse) > 72
                || $motdepasse !== $confirmationMotdepasse
            )
        ) {
            $erreur = "Le nouveau mot de passe doit contenir de 8 à 72 caractères et les deux saisies doivent correspondre.";
        } else {
            // Met à jour les champs communs et, pour les clients, le téléphone; le mot de passe est facultatif.
            $changerMotdepasse = $motdepasse !== "";
            if ($estClient && $changerMotdepasse) {
                $requete = $pdo->prepare(
                    "UPDATE clients SET prenom = ?, nom = ?, telephone = ?, mot_de_passe = ? WHERE id = ?"
                );
                $requete->execute([
                    $prenom,
                    $nom,
                    $telephoneclient,
                    password_hash($motdepasse, PASSWORD_DEFAULT),
                    $id
                ]);
            } elseif ($estClient) {
                $requete = $pdo->prepare(
                    "UPDATE clients SET prenom = ?, nom = ?, telephone = ? WHERE id = ?"
                );
                $requete->execute([$prenom, $nom, $telephoneclient, $id]);
            } elseif ($changerMotdepasse) {
                $requete = $pdo->prepare(
                    "UPDATE utilisateurs SET prenom = ?, nom = ?, mot_de_passe = ? WHERE id = ?"
                );
                $requete->execute([
                    $prenom,
                    $nom,
                    password_hash($motdepasse, PASSWORD_DEFAULT),
                    $id
                ]);
            } else {
                $requete = $pdo->prepare("UPDATE utilisateurs SET prenom = ?, nom = ? WHERE id = ?");
                $requete->execute([$prenom, $nom, $id]);
            }

            $_SESSION["prenom"] = $prenom;
            $_SESSION["nom"] = $nom;
            // Redirige après l'enregistrement pour éviter une nouvelle soumission au rechargement.
            header("Location: Espace.php?modifie=ok");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
  <head>
    <meta charset="utf-8">
    <title>Modifier mes informations - TechSolutions</title>
    <link rel="stylesheet" href="CSS/style.css">
    <link rel="icon" type="image/png" href="Images/TechSolutions.png">
  </head>
  <body>
    <?php include "inc/menu.php"; ?>

    <h1>Modifier mes informations</h1>
    <?php if ($erreur !== "") { ?>
      <p class="erreur"><?php echo htmlspecialchars($erreur, ENT_QUOTES, "UTF-8"); ?></p>
    <?php } ?>

    <!-- Formulaire de modification du profil; le jeton est renvoyé pour le contrôle CSRF. -->
    <form class="formulaire" action="Modifiercompte.php" method="post">
      <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION["csrf_token_profil"], ENT_QUOTES, "UTF-8"); ?>">
      <p>
        <label style="margin-left: 20px;" for="prenom">Prénom</label><br>
        <input class="champconnexion" type="text" id="prenom" name="prenom" maxlength="50" value="<?php echo htmlspecialchars($prenom, ENT_QUOTES, "UTF-8"); ?>" required>
      </p>
      <p>
        <label style="margin-left: 20px;" for="nom">Nom</label><br>
        <input class="champconnexion" type="text" id="nom" name="nom" maxlength="50" value="<?php echo htmlspecialchars($nom, ENT_QUOTES, "UTF-8"); ?>" required>
      </p>
      <?php if ($estClient) { ?>
        <p>
          <label style="margin-left: 20px;" for="telephone">Téléphone (10 chiffres)</label><br>
          <input class="champconnexion" type="tel" id="telephone" name="telephone" maxlength="10" pattern="[0-9]{10}" value="<?php echo htmlspecialchars($telephoneclient, ENT_QUOTES, "UTF-8"); ?>" required>
        </p>
      <?php } ?>
      <p>
        <label style="margin-left: 20px;" for="motdepasse">Nouveau mot de passe</label><br>
        <input class="champconnexion" type="password" id="motdepasse" name="motdepasse" minlength="8" maxlength="72" autocomplete="new-password">
      </p>
      <p>
        <label style="margin-left: 20px;" for="confirmation_motdepasse">Confirmer le nouveau mot de passe</label><br>
        <input class="champconnexion" type="password" id="confirmation_motdepasse" name="confirmation_motdepasse" minlength="8" maxlength="72" autocomplete="new-password">
      </p>
      <p>
                <button class="buttonconnect" type="submit" name="action" value="modifier">Enregistrer les modifications</button>
      </p>
    </form>

    <!-- Formulaire séparé pour éviter de confondre le mot de passe actuel avec un nouveau. -->
    <h2>Supprimer mon compte</h2>
        <p>Cette action est définitive. Saisissez votre mot de passe pour confirmer.</p>
        <form class="formulaire" action="Modifiercompte.php" method="post">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION["csrf_token_profil"], ENT_QUOTES, "UTF-8"); ?>">
            <p>
                <label style="margin-left: 20px;" for="motdepasse_suppression">Mot de passe actuel</label><br>
                <input class="champconnexion" type="password" id="motdepasse_suppression" name="motdepasse_suppression" maxlength="72" autocomplete="current-password" required>
            </p>
            <p>
                <button class="buttonconnect" type="submit" name="action" value="supprimer">Supprimer mon compte</button>
            </p>
        </form>

    <p><a href="Espace.php" class="buttonconnect">Annuler</a></p>
    <?php include "inc/pied.php"; ?>
  </body>
</html>
