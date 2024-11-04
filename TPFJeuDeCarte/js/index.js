window.addEventListener("load", () => {

	const chatDiv = document.getElementById("chat");
	const phoneDiv = document.querySelector(".phone");

	let phoneVisible = false;

	document.getElementById('showIframeBtn').addEventListener('click', function() {
		document.getElementById('changerDeck').style.display = 'block';
	});

	chatDiv.onclick = () =>{
        // let node = document.querySelector(".chat-container");
		// if (node.style.display == "none"){
		// 	node.style.display = "block";
		// } else {
		// 	node.style.display = "none";
		// }

		if(phoneDiv.style.display = "none"){
			phoneDiv.classList.remove("rotate-right");
			phoneDiv.classList.add("rotate-left");
			phoneDiv.style.display = "block";
			phoneVisible = true;

		} else {
			phoneDiv.classList.remove("rotate-left");
			phoneDiv.classList.add("rotate-right");
			
			phoneDiv.addEventListener("transitionend", () => {
				if(phoneDiv.classList.contains("rotote-right")){
					phoneDiv.style.display = "none";
				}
			}, {once:true});
			phoneVisible = false;
			
		}

    }


	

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