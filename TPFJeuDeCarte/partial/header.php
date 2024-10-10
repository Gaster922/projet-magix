
<!DOCTYPE html>
<html lang="fr">
    <head>
        <link href="css/global.css" rel="stylesheet" />
		<script src="js/logout.js"></script>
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
						if (!empty($_SESSION["key"])) {
							?>
								<button id="logoutButton">Déconnexion</button>
							<?php
						}			
					?>
				</div>
				<div class="clear"></div>
				
				<div class="menu">
					<ul>

						<?php
							
							?>
								<li><a href="login.php">Se connecter</a></li>
							<?php
							if (!empty($_SESSION["key"])) {
								?>
									<li id = "online" type="PVP"  name ="PVP" >
										<a href="index.php?type=PVP">Chercher un Match</a>
									</li>
									<li id = "IA" type ="TRAINING" name ="TRAINING" >
										<a href="index.php?type=TRAINING">Entrainement contre IA</a>
									</li>
								<?php
							}
							
						?>
					</ul>
				</div>
			</div>
	
		<div class="container">
			
		