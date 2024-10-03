<?php
	require_once("action/IndexAction.php");

	$action = new IndexAction();
	$data = $action->execute();

	require_once("partial/header.php");
?>

	<h1>Acceuil Jeu de Carte</h1>
	
	<!--  
    
        ajout des different lien vers les pages comme changer son decks, chercher un match, match contre IA, et ajouter le gameChat
    
    -->

<?php
	require_once("partial/footer.php");
