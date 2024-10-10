window.addEventListener("load", () => {

	document.getElementById('showIframeBtn').addEventListener('click', function() {
		document.getElementById('changerDeck').style.display = 'block';
	});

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