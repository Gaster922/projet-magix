const createNewCard = (data, div) => {
    const board = document.querySelector(div);
    
    board.innerHTML = '';
    
    data.forEach(card => {
        const carteDiv = document.createElement("div");
        carteDiv.classList.add("carte");
        image = '../images/Cartes/carte-' + card.cost + '.png'
        carteDiv.style.backgroundImage = 'url('+image+')';

        const cout = document.createElement("p");
        cout.classList.add("effet");
        cout.textContent = card.cost;
        carteDiv.appendChild(cout);

        carteDiv.onclick = () => {
            jouerCarte("PLAY", card.uid);
        } 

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
    //document.querySelector("#ennemy-HUD .name").textContent = data.username;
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
    //document.getElementById("message").textContent = data.welcomeText;

}

const state = () => {
    fetch("ajax-game.php", {   // Il faut créer cette page et son contrôleur appelle 
     method : "POST"        // l’API (games/state)
    })
    .then(response => response.json())
    .then(data => {
        console.log(data); // contient les cartes/état du jeu.
        if(data != "WAITING") {
            updateEnnemyInfo(data.opponent);
            updateMyInfo(data)
            createNewCard(data.opponent.board, '#ennemy-board');
            createNewCard(data.hand, '.myHand');
            if(data.board.size != 0){
                createNewCard(data.board, '#myBoard');
            }
            
            document.getElementById('Turn').textContent = 'ton tour : ' + data.yourTurn;
        }


    setTimeout(state, 1000); // Attendre 1 seconde avant de relancer l’appel
    })

}

const Gameaction = (action) => {
    let form = new FormData();
    form.append("type", action)
    fetch("action.php", {   // Il faut créer cette page et son contrôleur appelle 
        method : "POST",        // l’API (games/state)
        body: form
       })
       .then(response => response.json())
       .then(data => {
           console.log(data); // contient les cartes/état du jeu.
       })
}

const jouerCarte = (action, uid) => {
    console.log(uid)
    let form = new FormData();
    form.append("type", action)
    form.append("uid", uid)
    fetch("action.php", {   
        method : "POST",        
        body: form
       })
       .then(response => response.json())
       .then(data => {
           console.log(data); 
       })

    
}

window.addEventListener("load", () => {
    setTimeout(state, 1000); // Appel initial (attendre 1 seconde)

    document.getElementById("next-turn").onclick = () =>{
        Gameaction("END_TURN")
    }

    document.getElementById("surrender").onclick = () =>{
        Gameaction("SURRENDER")
    }

    document.getElementById("power").onclick = () =>{
        Gameaction("HERO_POWER")
    }

    

});
