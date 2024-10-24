<?php
	require_once("action/CommonAction.php");
	require_once("action/DAO/UserDAO.php");

	class LogoutAction extends CommonAction {
		
		public function __construct() {
			parent::__construct(CommonAction::$VISIBILITY_PUBLIC);
		}

		protected function executeAction() {

            if(!empty($_SESSION["key"])) {
                // $_SESSION["key"] = $key;
				$data = [];
				$data["key"] = $_SESSION["key"];

                $result = parent::callAPI("signout", $data);
				var_dump($result);

				if ($result == "SIGNED_OUT") {
					var_dump($result);
					header("location:login.php");
					exit;
				}
				else if ($result == "INVALID_USERNAME_PASSWORD") {
					// Pour voir les informations retournées : var_dump($result);exit;
					//je sais pas quoi mettre
					var_dump($result);
					
				}

				return compact("result");

            }

			//return compact("hasConnectionError");
		}
	}