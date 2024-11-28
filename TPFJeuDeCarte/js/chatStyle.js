const applyStyles = iframe => {
	let styles = {
		fontColor : "#0000",
		// backgroundColor : "rgba(87, 41, 5, 0.2)",
		fontGoogleName : "Arsenal",
		fontSize : "20px",
		fontColor: "black",
		hideIcons : true,
		// inputBackgroundColor : "red",
		padding: "10px",
		// width: "100px",
		inputFontColor : "blue",
		memberListFontColor : "#ff00dd",
		borderColor : "blue",
		memberListBackgroundColor : "white",
		hideScrollBar: true, // pour cacher le scroll bar
		rotate:"20deg"
	}
	
	setTimeout(() => {
		iframe.contentWindow.postMessage(JSON.stringify(styles), "*");	
    }, 100);
}