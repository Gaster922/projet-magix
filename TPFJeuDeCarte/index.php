<?php
	require_once("action/IndexAction.php");

	$action = new IndexAction();
	$data = $action->execute();

	require_once("partial/header.php");
?>
	<script src="js/index.js"></script>
	<!--<script src="js/logout.js"></script>
	<script src="js/chatStyle.js"></script> -->

	<h1>Acceuil Jeu de Carte</h1>
	
	<!--  
    
        ajout des different lien vers les pages comme changer son decks, chercher un match, match contre IA, et ajouter le gameChat
		onload="applyStyles(this)"
    -->

	<iframe style="width:700px;height:562px;" onload="applyStyles(this)"
        src="https://magix.apps-de-cours.com/server/chat/<?=$_SESSION["key"]?>/large">
	</iframe>

	


	
    <button id="showIframeBtn">Changer Deck</button>

    <div id="changerDeck">
		<iframe 
			src="https://magix.apps-de-cours.com/server/deck/<?=$_SESSION["key"]?>">
		</iframe>
	</div>


	<div class="carte">
		<p class="cout">2</p>
		<p class="effet">adhajhdjkahd</p>
		<div class="infoCarte">
			<p class="cartePv"> 1</p>
			<p class="carteAttack"> 1</p>
		</div>
	</div>

		

<?php
	require_once("partial/footer.php");
