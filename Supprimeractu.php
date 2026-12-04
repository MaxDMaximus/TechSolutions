<?php
require "inc/verif-admin.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    header("Allow: POST");
    exit("Méthode non autorisée.");
}

$token = $_POST["csrf_token"] ?? "";
if (
    !is_string($token)
    || !isset($_SESSION["csrf_token"])
    || !hash_equals($_SESSION["csrf_token"], $token)
) {
    http_response_code(403);
    exit("Requête invalide.");
}

$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
if ($id === false || $id === null || $id < 1) {
    http_response_code(400);
    exit("Identifiant d'actualité invalide.");
}

require "inc/bdd.php";

$requete = $pdo->prepare("DELETE FROM actualites WHERE id = ?");
$requete->execute([$id]);
if ($requete->rowCount() !== 1) {
    http_response_code(404);
    exit("Cette actualité n'existe pas ou a déjà été supprimée.");
}

header("Location: Actus.php?supprime=1#suppression");
exit;
