<?php
require_once 'outils.php';
$bdd = connexionBdd();

$id = $_POST['id_choisi'];
$choix = $_POST['reponse']; 

$requete = $bdd->prepare('SELECT * FROM question WHERE nbr_question = :id');
$requete->execute(['id' => $id]);
$question = $requete->fetch(PDO::FETCH_ASSOC);

$reponse_convertie = ($choix === 'Oui') ? 1 : 0;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Résultat</title>
</head>
<body>

    <p><a href="index.php">Accueil</a></p>

    <?php
    if ($reponse_convertie == $question['reponse']) {
        echo "<h1>Félicitations !</h1>"; // Q18
        echo "<p>Vous avez gagné " . $question['points'] . " points.</p>"; // Q19
    } else {
        echo "<h1>Erreur...</h1>"; // Q18
    }
    ?>

</body>
</html>