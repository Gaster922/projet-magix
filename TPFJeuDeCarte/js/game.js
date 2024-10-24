const createNewCard = (data, div) => {
    const board = document.querySelector(div);
    
    board.innerHTML = '';
    
    data.forEach(card => {
        const carteDiv = document.createElement("div");
        carteDiv.classList.add("carte");
        board.appendChild(carteDiv);
    });

}

const createCardMyHand = (data, div) => {
    const hand = document.querySelector(div);
    
    hand.innerHTML = '';
    
    data.forEach(card => {
        const carteDiv = document.createElement("div");
        carteDiv.classList.add("carte");
        hand.appendChild(carteDiv);
    });

} 

const updateEnnemyInfo = (data) => {
    document.querySelector("#ennemy-HUD .name").textContent = data.username;
    document.querySelector("#ennemy-HUD .classe").textContent = data.heroClass;

    document.querySelector("#ennemy-HUD .hp").textContent = data.hp;
    document.querySelector("#ennemy-HUD .mana").textContent = data.mp;

    document.getElementById("ennemy-nbr-carte").textContent = 'carte en main : ' + data.handSize;
    document.getElementById("ennemy-message").textContent = data.welcomeText;

}

const updateMyInfo = (data) => {
    document.querySelector("#myInfo .name").textContent = data.username;
    document.querySelector("#myInfo .classe").textContent = data.heroClass;

    document.querySelector("#myInfo .hp").textContent = data.hp;
    document.querySelector("#myInfo .mana").textContent = data.mp;

    document.getElementById("nbrCarte").textContent = 'carte en main : ' + (data.hand).size;
    document.getElementById("message").textContent = data.welcomeText;

}



const state = () => {
    fetch("ajax-game.php", {   // Il faut créer cette page et son contrôleur appelle 
     method : "POST"        // l’API (games/state)
    })
    .then(response => response.json())
    .then(data => {
        console.log(data); // contient les cartes/état du jeu.
        updateEnnemyInfo(data.opponent);
        updateMyInfo(data)
        createNewCard(data.opponent.board, '#ennemy-board');
        createNewCard(data.hand, '.myHand');
        document.getElementById('Turn').textContent = 'ton tour : ' + data.yourTurn;

    setTimeout(state, 1000); // Attendre 1 seconde avant de relancer l’appel
    })
}

window.addEventListener("load", () => {
setTimeout(state, 1000); // Appel initial (attendre 1 seconde)


});
