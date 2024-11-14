<?php
	require_once("action/CommonAction.php");
	require_once("action/DAO/UserDAO.php");

	class LoginAction extends CommonAction {
		
		public function __construct() {
			parent::__construct(CommonAction::$VISIBILITY_PUBLIC);
		}

		protected function executeAction() {
			$hasConnectionError = false;

			if (isset($_POST["username"]) && isset($_POST["pwd"])) {
				$data = [];
				$data["username"] = $_POST["username"];
				$data["password"] = $_POST["pwd"];

				$result = parent::callAPI("signin", $data);

				if ($result == "INVALID_USERNAME_PASSWORD") {
					$hasConnectionError = true;
				}
				else {
					// Pour voir les informations retournées : var_dump($result);exit;
					$key = $result->key;

					if(empty($_SESSION["key"])) {
						$_SESSION["key"] = $key;
					}
					$_SESSION["visibility"] = CommonAction::$VISIBILITY_MEMBER;
					//$_SESSION["username"] = $key;
					header("location:index.php");
					exit;
					
				}

				//var_dump($_SESSION["key"]);

				

				// else {
				// 	$hasConnectionError = true;
				// }
			}

			return compact("hasConnectionError");
		}
	}
