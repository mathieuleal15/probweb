<!DOCTYPE html>
<html lang="fr"> 
    <head> 
        <meta charset="utf-8">
        <title>Résumé du contact</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body> 
        <main class="colonne">
            <h2>Résumé de tes informations</h2>
            
            <?php
                echo "<p>Merci pour ton message <strong>" . $_GET['pseudo'] . "</strong>.</p>";
                echo "<p>Adresse email notée : " . $_GET['email'] . "</p>";

                if ($_GET['newsletter'] == "oui") {
                    echo "<p>Tu as choisi de recevoir la newsletter (Fréquence : " . $_GET['frequence'] . ").</p>";
                } else {
                    echo "<p>Tu as choisi de ne pas recevoir la newsletter.</p>";
                }

                // Affichage du lien dynamique
                $choix_cat = $_GET['categorie'];
                
                echo "<h3>Voici un lien fait pour toi :</h3>";
                if ($choix_cat == "bio") {
                    echo "<a href='index2.html' style='color: gold;'>Aller relire la Biographie</a>";
                } else if ($choix_cat == "palmares") {
                    echo "<a href='index3.html' style='color: gold;'>Aller revoir le Palmarès</a>";
                } else if ($choix_cat == "fortune") {
                    echo "<a href='index4.html' style='color: gold;'>Aller voir sa Fortune</a>";
                }
            ?>
        </main>
    </body>
</html>