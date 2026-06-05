<?php
require_once 'outils.php'; 
$bdd = connexionBdd();

$requete = $bdd->query('SELECT * FROM question'); 
$questions = $requete->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page admin</title>
</head>
<body>
    <h1>Page admin</h1>

    <table border="1">
        <tr>
            <th>ID</th>
            <th>Questions</th>
            <th>Points</th>
            <th>Réponse</th>
        </tr>

        <?php foreach ($questions as $q): ?>
            <tr>
                <td><?php echo $q['nbr_question'];?></td>
                <td><?php echo $q['question'];?></td>
                <td><?php echo $q['points'];?></td>
                <td><?php echo $q['reponse'] ? 'Oui' : 'Non';?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>