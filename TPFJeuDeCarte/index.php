<?php
	require_once("action/IndexAction.php");

	$action = new IndexAction();
	$data = $action->execute();

	require_once("partial/header.php");
?>
	<script src="js/logout.js"></script>
	<script src="js/index.js"></script>
	<!--<script src="js/logout.js"></script>
	<script src="js/chatStyle.js"></script> -->


	<!-- <div class="loading-screen">
		<img src="./images/loading/loading.png" alt="">
	</div> -->

	<div id="historiqueContainer">
		<div id="pourcentage"> <p> Win rate : <?=  $data["winRate"] ?> % </p> </div>
		<div id="Historique">
			<div id="historiqueHeader">
				<div class="title"> <h3>Historique</h3></div>
			</div>

			<?php
				foreach($data["answer"] as $reponse){
					?>
					<div class="answer">

						<div class="nom_joueur">
								<?=  $reponse["nom_joueur"] ?>
						</div>
						<div class="nom_ennemi">
							<?=  $reponse["nom_ennemi"] ?>
						</div>
						<div class="resultat">
							<?=  $reponse["resultat"] ?>
						</div>
						<div class="date_match">
							<?=  $reponse["date_match"] ?>
						</div>
					</div>
					<?php
				}
			?>
			
		</div>
	</div>

	
	<div class="index-form-frame">

		<audio id="lobbyMusic" loop muted>
			<source src="./musique/lobby/P5 OST 29 Beneath the Mask.mp3" type="audio/mpeg">
			Votre navigateur ne supporte pas l'élément audio.
		</audio>

		<video autoplay muted loop id="myVideo">
			<source src="background/backgroundLobby.mp4" type="video/mp4">
		</video>

		<div id="bloque"></div>

		<div class="chat-option">
			<div id="chat">
				<p>Chat</p>
			</div>
		</div>

		<div class="deck-option">
			<div id="deck">
				<p>Changer le deck</p>
			</div>
		</div>

		<div class="launch-training">
			<div id="training">
				<p>Lancer l'entrainmenent</p>
			</div>
		</div>

		<div class="launch-fight">
			<div id="fight">
				<p>Lancer le combat</p>
			</div>
		</div>

		<div class="logout-option">
			<div id="logout">
				<p>Partir</p>
			</div>
		</div>

		<div class="show-historic">
			<div id="historique">
				<p>Historique</p>
			</div>
		</div>
		
		
		<!--  
		
			ajout des different lien vers les pages comme changer son decks, chercher un match, match contre IA, et ajouter le gameChat
			onload="applyStyles(this)"
		-->

		<div class="phone">
			<div class="chat-container">
				<iframe style="width:22.4vw;height:52vh;" onload="applyStyles(this)"
					src="https://magix.apps-de-cours.com/server/chat/<?=$_SESSION["key"]?>/large">
				</iframe>
			</div>
		</div>
		

		<!-- <button id="showIframeBtn">Changer Deck</button> -->

		<div id="changerDeck">
			<iframe 
				src="https://magix.apps-de-cours.com/server/deck/<?=$_SESSION["key"]?>">
			</iframe>
		</div>

		


		<!-- <div id="next-turn">
			<p>Finir le tour</p>
		</div> -->



		<!-- <div class="carte">
			<p class="cout">2</p>
			<p class="effet">adhajhdjkahd</p>
			<div class="infoCarte">
				<p class="cartePv"> 10</p>
				<p>/</p>
				<p class="carteAttack"> 19</p>
			</div>
		</div> -->

	</div>

<?php
	require_once("partial/footer.php");
