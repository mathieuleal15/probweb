<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <title>Résultat</title>
    </head>
    <body>
        <?php
            $essai = $_POST['chiffre'];

            if ($essai < 5) {
                echo "C'est plus !";
            } else if ($essai > 5) {
                echo "C'est moins !";
            } else {
                echo "C'est exact !";
            }
        ?>
        <br><br>
        <a href="quizz_cr7.html">Retour au quizz</a>
    </body>
</html>
