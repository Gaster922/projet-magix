<?php
	require_once("action/CommonAction.php");

	class IndexAction extends CommonAction {
		
		public function __construct() {
			parent::__construct(CommonAction::$VISIBILITY_PUBLIC);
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

			return compact("hasConnectionError");
		}
	}	
