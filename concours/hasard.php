<?php
require_once 'outils.php';
$db = connexionBdd();

$req = $db->query('SELECT * FROM question ORDER BY RAND() LIMIT 1');
$q = $req->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Hasard</title>
</head>
<body>

    <p><a href="index.php">Accueil</a></p>

    <h1>Question au hasard</h1>

    <p>Points : <?php echo $q['points']; ?></p>
    <h2><?php echo $q['question']; ?></h2>

    <form action="hasard-resultat.php" method="POST">
        <input type="hidden" name="id_choisi" value="<?php echo $q['nbr_question']; ?>">
        
        <button type="submit" name="reponse" value="Oui">OUI</button>
        <button type="submit" name="reponse" value="Non">NON</button>
    </form>

</body>
</html>