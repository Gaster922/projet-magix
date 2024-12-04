<?php
	require_once("action/CommonAction.php");
    require_once("action/DAO/AnswerDAO.php");

	class IndexAction extends CommonAction {
		
		public function __construct() {
			parent::__construct(CommonAction::$VISIBILITY_MEMBER);
		}

		protected function executeAction() {
			$hasConnectionError = false;
            


			if (isset($_GET['type'])) {
                $data = [];
                $data["key"] = $_SESSION["key"];
                $data["type"] = $_GET['type'];
                //var_dump($data);
                if ($_GET['type'] == "PVP") {
                    $result = parent::callAPI("games/auto-match", $data);
                    header("location:game.php");
                    exit;

                } elseif ($_GET['type'] == "TRAINING") {
                    $result = parent::callAPI("games/auto-match", $data);
                    header("location:game.php");
                   	exit;
                }else{
                    $hasConnectionError = true;
                }
                
            }

            $answer = AnswerDAO::getHistorique($_SESSION["username"]);

            $totalGame = count($answer);
            $wins = 0;
            $winRate = 0;

            foreach ($answer as $reponse){
                if($reponse["resultat"] == "Victoire"){
                    $wins++;
                }
            }

            if($totalGame > 0){
                $winRate = round(($wins/ $totalGame) * 100, 2);
            }


			return compact("answer", "winRate");
		}
	}	
