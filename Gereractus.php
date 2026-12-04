<?php
require "inc/verif-admin.php";
include "inc/infos.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: Actus.php");
    exit;
}

require "inc/bdd.php";

$titre = trim($_POST["titre"] ?? "");
$resume = trim($_POST["resume"] ?? "");
$lien = trim($_POST["lien"] ?? "");
$image = $_FILES["image"] ?? null;
$erreur = "";

if ($titre === "" || $resume === "" || $lien === "") {
    $erreur = "Veuillez renseigner tous les champs.";
} elseif (
    !is_array($image)
    || !isset($image["error"], $image["size"], $image["tmp_name"])
    || $image["error"] !== UPLOAD_ERR_OK
) {
    $erreur = "Veuillez sélectionner une image valide.";
} elseif ($image["size"] > 5 * 1024 * 1024) {
    $erreur = "L'image ne doit pas dépasser 5 Mo.";
} else {
    $imageInfo = getimagesize($image["tmp_name"]);
    $extensions = [
        "image/jpeg" => "jpg",
        "image/png" => "png",
        "image/gif" => "gif",
        "image/webp" => "webp"
    ];
    if ($imageInfo === false || !isset($imageInfo["mime"])) {
        $erreur = "Le fichier sélectionné doit être une image JPEG, PNG, GIF ou WebP.";
    } else {
        $typeImage = $imageInfo["mime"];
        if (!isset($extensions[$typeImage])) {
            $erreur = "Le fichier sélectionné doit être une image JPEG, PNG, GIF ou WebP.";
        }
    }
}

if ($erreur !== "") {
    http_response_code(400);
    include "inc/infos.php";
    ?>
    <!DOCTYPE html>
    <html lang="fr">
      <head>
        <meta charset="utf-8">
        <title>Erreur - ajouter une actualité</title>
        <link rel="stylesheet" href="css/style.css">
      </head>
      <body>
        <?php include "inc/menu.php"; ?>
        <h1>Impossible d'ajouter l'actualité</h1>
        <p class="erreur"><?php echo htmlspecialchars($erreur, ENT_QUOTES, "UTF-8"); ?></p>
        <p><a href="Actus.php">Recommencer</a></p>
        <?php include "inc/pied.php"; ?>
      </body>
    </html>
    <?php
    exit;
}

$dossierImages = __DIR__ . DIRECTORY_SEPARATOR . "images";
if (!is_dir($dossierImages) && !mkdir($dossierImages, 0775, true) && !is_dir($dossierImages)) {
    throw new RuntimeException("Impossible de créer le dossier des images.");
}

$nomImage = bin2hex(random_bytes(16)) . "." . $extensions[$typeImage];
$cheminImage = $dossierImages . DIRECTORY_SEPARATOR . $nomImage;
if (!move_uploaded_file($image["tmp_name"], $cheminImage)) {
    throw new RuntimeException("Impossible d'enregistrer l'image téléversée.");
}

$cheminEnregistre = "images/" . $nomImage;
try {
    $requete = $pdo->prepare("INSERT INTO actualites (titre, images, resume, lien) VALUES (?, ?, ?, ?)");
    $requete->execute([$titre, $cheminEnregistre, $resume, $lien]);
    $idActualite = $pdo->lastInsertId();
} catch (PDOException $exception) {
    error_log("Insertion d'actualité impossible : " . $exception->getMessage());
    http_response_code(500);
    include "inc/infos.php";
    ?>
    <!DOCTYPE html>
    <html lang="fr">
      <head>
        <meta charset="utf-8">
        <title>Erreur - ajouter une actualité</title>
        <link rel="stylesheet" href="css/style.css">
      </head>
      <body>
        <?php include "inc/menu.php"; ?>
        <h1>Impossible d'enregistrer l'actualité</h1>
        <p class="erreur">Aucune ligne n'a été ajoutée à la base de données « techsolutions ». Vérifiez que la table actualites possède les colonnes titre, images, resume et lien.</p>
        <p><a href="Actus.php">Recommencer</a></p>
        <?php include "inc/pied.php"; ?>
      </body>
    </html>
    <?php
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
  <head>
    <meta charset="utf-8">
    <title>Actualité ajoutée</title>
    <link rel="stylesheet" href="css/style.css">
  </head>
  <body>
    <?php include "inc/menu.php"; ?>
    <h1>Actualité ajoutée</h1>
    <p>L'actualité a été enregistrée dans la base « techsolutions » avec l'identifiant <?php echo htmlspecialchars($idActualite, ENT_QUOTES, "UTF-8"); ?>.</p>
    <p><a href="Actus.php" class="buttonconnect">Ajouter une autre actualité</a></p>
    <p><a href="Actualités.php" class="buttonconnect">Retour aux actualités</a></p>
    <?php include "inc/pied.php"; ?>
  </body>
</html>