window.onload = function() {
    var score = localStorage.getItem("monScore");
    if (score == null) {
        score = 0;
    }
    document.getElementById("affichage-score").innerHTML = score;
}


function ajouterPoint() {
    var score = localStorage.getItem("monScore");
    if (score == null) {
        score = 0;
    }
    
    score = Number(score) + 1;
    
    localStorage.setItem("monScore", score);
    document.getElementById("affichage-score").innerHTML = score; 
}



function question1(choix) {
    if (choix == 'non') {
        document.getElementById("message1").innerHTML = "Vrai ! Il n'a jamais joué à Paris.";
        document.getElementById("message1").style.color = "lightgreen";
        ajouterPoint();
    } else {
        document.getElementById("message1").innerHTML = "Faux !";
        document.getElementById("message1").style.color = "red";
    }
}

function question2(choix) {
    if (choix == 'oui') {
        document.getElementById("message2").innerHTML = "Vrai ! Contre la France.";
        document.getElementById("message2").style.color = "lightgreen";
        ajouterPoint();
    } else {
        document.getElementById("message2").innerHTML = "Faux !";
        document.getElementById("message2").style.color = "red";
    }
}

function question3(choix) {
    if (choix == 'oui') {
        document.getElementById("message3").innerHTML = "Vrai ! En 1985.";
        document.getElementById("message3").style.color = "lightgreen";
        ajouterPoint();
    } else {
        document.getElementById("message3").innerHTML = "Faux !";
        document.getElementById("message3").style.color = "red";
    }
}

