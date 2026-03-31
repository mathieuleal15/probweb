function Quizz(){
    const reponse = prompt('Combien de de ligue des champions à cr7?');
    const p = document.getElementById('msg');

    if (reponse === "5"){
        p.textContent = 'Oui il en a bien gagné 5!';
    } else {
        p.textContent = 'Non la réponse est 5';
    }
}

window.addEventListener('load', Quizz);