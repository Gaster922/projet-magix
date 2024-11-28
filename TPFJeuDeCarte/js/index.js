window.addEventListener("load", () => {

	const chatDiv = document.getElementById("chat");
	const phoneDiv = document.querySelector(".phone");
	const trainingDiv = document.getElementById("training");
	const fightDiv = document.getElementById("fight");
	const indexFrame = document.querySelector(".index-form-frame");
	

	let phoneVisible = false;
	let deckVisible = false;
	let historyVisible = false;

	const audio = document.getElementById('lobbyMusic');
	audio.muted = false;
	audio.play();
 	audio.volume = 0.2;

	document.getElementById('deck').addEventListener('click', function() {
		if(!deckVisible){
			document.getElementById('changerDeck').style.display = 'block';
			deckVisible = true;
		}else{
			document.getElementById('changerDeck').style.display = 'none';
			deckVisible = false;
		}
	});

	window.addEventListener('click', () => {
		if(historyVisible) {
			console.log("yo");
			document.getElementById('historiqueContainer').style.display = 'none';
			document.getElementById('bloque').style.display = 'none';
			indexFrame.classList.remove("floue");
			historyVisible = false;
			
		}
	});


	//si sa marche pas faire un event.stoppropagation()

	document.getElementById('historique').addEventListener('click', function(event) {
		if(!historyVisible){
			document.getElementById('historiqueContainer').style.display = 'block';
			document.getElementById('bloque').style.display = 'block';
			indexFrame.classList.add("floue");
			
			historyVisible = true;
			event.stopPropagation();
		}
	});

	

	chatDiv.addEventListener('click', () => {
     
		console.log("yo");
		if(!phoneVisible){
			console.log("none");
			phoneDiv.style.display = "block";

			setTimeout(() => {
				phoneDiv.style.transition = 'transform 0.1s linear';
				phoneDiv.style.transform = "rotate("+0+"deg)";
			}, 50);
			phoneVisible = true;

		}else{
			console.log("lol");

			setTimeout(() => {
				phoneDiv.style.display = "none";
			}, 200)
			phoneDiv.style.transition = 'transform 0.1s linear';
			phoneDiv.style.transform = "rotate("+180+"deg)";
			
			phoneVisible = false;
		}
    });

	trainingDiv.onclick = () => {
		window.location.href = "index.php?type=TRAINING";
	};

	fightDiv.onclick = () => {
		window.location.href = "index.php?type=PVP";
	};


});


const applyStyles = iframe => {
	let styles = {
		fontColor : "#333",
		backgroundColor : "rgba(87, 41, 5, 0.2)",
		fontGoogleName : "Sofia",
		fontSize : "20px",
		hideIcons : true,
		inputBackgroundColor : "red",
		inputFontColor : "blue",
		memberListFontColor : "#ff00dd",
		borderColor : "blue",
		memberListBackgroundColor : "white",
		hideScrollBar: false, // pour cacher le scroll bar
	}
	
	setTimeout(() => {
		iframe.contentWindow.postMessage(JSON.stringify(styles), "*");	
    }, 100);
}

window.addEventListener("click", () => {
		const audio = document.getElementById('lobbyMusic');
		audio.muted = false;
		audio.volume = 0.2;
		audio.play();
 	
});