<!DOCTYPE html>
<html lang="fr">
    <head>
        <link href="css/global.css" rel="stylesheet" />
		<script src="js/index.js"></script>
		<script src="js/chatStyle.js"></script>
		<title>Jeu De Cartes</title>
		<meta charset="utf-8" />
    </head>
    <body>
		<div class="header">
				<div class="site-title-section">
					<h2>Jeu De Cartes</h2>
				</div>
				<div class="username-section">
					salut, <?= $data["firstName"] ?> !
					<?php
						//if ($data["isLoggedIn"]) {
							?>
							<a href="?logout=true">Déconnexion</a>
							<?php
						//}			
					?>
				</div>
				<div class="clear"></div>
				
				<div class="menu">
					<ul>
						<li><a href="index.php">Accueil</a></li>

						<?php
							if ($data["isLoggedIn"]) {
								?>
									<!-- ajouter la page menu de jeu -->
									 <a href="index.php">
								<?php
							}			
							else {
								?>
								<li><a href="login.php">Se connecter</a></li>
								<?php
							}
						?>
					</ul>
				</div>
			</div>
	
		<div class="container">
			
		