
<!DOCTYPE html>
<html lang="fr">
    <head>
        <link href="css/global.css" rel="stylesheet" />
		<link href="css/login.css" rel="stylesheet" />
		<link href="css/index.css" rel="stylesheet" />
		<link href="css/game.css" rel="stylesheet" />


		<title>Jeu De Cartes</title>
		<meta charset="utf-8" />
    </head>
    <body>
		<div class="header">
				<div class="site-title-section">
					<h2>Jeu De Cartes</h2>
				</div>
				<div class="username-section">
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
							
							
						?>
					</ul>
				</div>
			</div>
	
		<div class="container">
			
		