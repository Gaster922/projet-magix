// faire en sorte que quand je fait une action si il y a un lag faire en sorte que tant qu'aucune reponse du serveur recu empecher de faire une autre action

const createNewCard = (data, div) => {
    const board = document.querySelector(div);
    
    board.innerHTML = '';
    
    data.forEach(card => {
        const carteDiv = document.createElement("div");
        carteDiv.classList.add("carte");
        image = '../images/Cartes/carte-' + card.cost + '.png'
        carteDiv.style.backgroundImage = 'url('+image+')';

        const cout = document.createElement("p");
        cout.classList.add("cout");
        cout.textContent = card.cost;
        carteDiv.appendChild(cout);

        const effet = document.createElement("p");
        effet.classList.add("effet");
        effet.textContent = card.mechanics.join(", ");
        carteDiv.appendChild(effet);

        const infoCarte = document.createElement("div");
        infoCarte.classList.add("infoCarte");

        // Ajouter les PV
        const cartePv = document.createElement("p");
        cartePv.classList.add("cartePv");
        cartePv.textContent = card.hp;
        infoCarte.appendChild(cartePv);

        // Ajouter le séparateur "/"
        const separateur = document.createElement("p");
        separateur.textContent = "/";
        infoCarte.appendChild(separateur);

        // Ajouter l'attaque
        const carteAttack = document.createElement("p");
        carteAttack.classList.add("carteAttack");
        carteAttack.textContent = card.atk;
        infoCarte.appendChild(carteAttack);

        // Ajouter le conteneur d'informations à la carte
        carteDiv.appendChild(infoCarte);


        if(board == document.querySelector(".myHand")) {
            carteDiv.onclick = () => {
                jouerCarte("PLAY", card.uid);
            } 
        } 
        else if(board == document.querySelector("#myBoard")) { //selectioner la carte qui vas attaquer
            carteDiv.onclick = () => {
                document.querySelectorAll("#myBoard .carte").forEach(c => c.classList.remove("selected"));

                carteDiv.classList.add("selected");
                carteUID = card.uid;
            };
        } 
        else if(board == document.querySelector("#ennemy-board")) { //selectioner la carte qui vas ce faire attaquer
            carteDiv.onclick = () => {
                if(carteUID != null){
                    console.log(card.uid);
                    attackCarte("ATTACK", carteUID, card.uid);
                    carteUID = null
                    document.querySelectorAll("#myBoard .carte").forEach(c => c.classList.remove("selected"));
                }
            }; 
        }else if(board == document.querySelector("#ennemy-HUD")){
            document.querySelector("#ennemy-HUD .profile-img").onclick = () => {
                if(carteUID != null){
                    //console.log("yo");
                    attackCarte("ATTACK", carteUID, 0);
                    carteUID = null
                }
            }; 
        }

        board.appendChild(carteDiv);
    });

};

const updateEnnemyInfo = (data) => {
    const profileImg = document.querySelector("#ennemy-HUD .profile-img");
    ennemyMana = data.mp;

    document.querySelector("#ennemy-HUD .name").textContent = data.username;
    document.querySelector("#ennemy-HUD .classe").textContent = data.heroClass;

    document.querySelector("#ennemy-HUD .point-hp").textContent = data.hp;
    document.querySelector("#ennemy-HUD .point-mana").textContent = data.mp;

    document.querySelector("#ennemy-HUD .bar-hp").style.width = (data.hp / data.maxHp) * 100 + '%';
    document.querySelector("#ennemy-HUD .bar-mana").style.width = (data.mp / data.maxMp) * 100 + '%';

    document.getElementById("ennemy-nbr-carte").textContent = 'carte en main : ' + data.handSize;
    //document.getElementById("ennemy-message").textContent = data.welcomeText;

    image = '../images/Autres/' + data.heroClass + '.png'

    profileImg.style.backgroundImage = 'url('+image+')';

}

const updateMyInfo = (data) => {
    const profileImg = document.querySelector("#myInfo .profile-img");
    myMana = data.mp;

    document.querySelector("#myInfo .classe").textContent = data.heroClass;

    document.querySelector("#myInfo .point-hp").textContent = data.hp;
    document.querySelector("#myInfo .point-mana").textContent = data.mp;

    document.querySelector("#myInfo .bar-hp").style.width = (data.hp / data.maxHp) * 100 + '%';
    document.querySelector("#myInfo .bar-mana").style.width = (data.mp / data.maxMp) * 100 + '%';

    //document.getElementById("message").textContent = data.welcomeText;

    image = '../images/Autres/' + data.heroClass + '.png'

    profileImg.style.backgroundImage = 'url('+image+')';

}

const loadingImg = () =>{
    const laodingImage = document.querySelector(".loading-screen img");
    let rotation = 0;
    intervalLoading = setInterval(() => {
        rotation += 360;
        laodingImage.style.transition = 'transform 0.8s linear';
        laodingImage.style.transform = 'rotateY('+rotation+'deg)';
        console.log(rotation);
        setTimeout(() => {
            laodingImage.style.transition = "none";
        }, 1000)
    },1500);
    
}

const state = () => {
    fetch("ajax-game.php", {   // Il faut créer cette page et son contrôleur appelle 
     method : "POST"        // l’API (games/state)
    })
    .then(response => response.json())
    .then(data => {
        console.log(data); // contient les cartes/état du jeu.
        const laodingScreen = document.querySelector('.loading-screen')
        if(data != "WAITING" && data != "LAST_GAME_WON" && data != "LAST_GAME_LOST") {
            laodingScreen.style.display = "none";
            clearInterval(intervalLoading);
            const audio = document.getElementById('fightMusic');
 	        audio.volume = 0.1;
	        audio.muted = false;
            audio.play();
            updateEnnemyInfo(data.opponent);
            updateMyInfo(data)
            createNewCard(data.opponent.board, '#ennemy-board');
            createNewCard(data.hand, '.myHand');
            if(data.board.size != 0){
                createNewCard(data.board, '#myBoard');
            }
            
            document.getElementById('Turn').textContent = 'ton tour : ' + data.yourTurn;
        } else if(data == "LAST_GAME_WON" || data == "LAST_GAME_LOST"){
            setTimeout(() => {
                window.location.href = "index.php";
            })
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

const jouerCarte = (action, uid,) => {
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

const attackCarte = (action, uid, targetuid) => {
    console.log(uid)
    let form = new FormData();
    form.append("type", action);
    form.append("uid", uid);
    form.append("targetuid", targetuid);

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

    let carteUID = null;
    let myPv = null;
    let myMana = null;
    let ennemyPv = null;
    let ennemyMana = null;
    

    console.log(myMana);


    // fair ene sorte que quand la partie ce lance arreter le setInterval et mettre display none
    loadingImg();   
    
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

    //selectioner l'ennemie pour l'attaquer
    // document.querySelector("#ennemy-HUD .profile-img").onclick = () => {
    //     if(carteUID != null){
    //         //console.log("yo");
    //         attackCarte("ATTACK", carteUID, 0);
    //         carteUID = null
    //     }
    // }; 

    //regler le probleme de attack l'ennemy
    //faire en sorte que si c pas mon tour rendre tout mon cotes gris/transparent
    //faire en sorte que si j'ai pas assez de mana la carte et griser/transparent
    //faire afficher le message d'erreur peut pas jouer/ carte sleep etc
    //faire afficher un bulle de dialogue au debut du fight
    //terminer la bd creer une bd pour l'historique et rajouter un porcentage de win (pas dans la bd)
    // faire un ecran de win et de lose

});


window.addEventListener("click", () => {
    const audio = document.getElementById('fightMusic');
    audio.muted = false;
    audio.volume = 0.1;
    audio.play();
    
 	
});
