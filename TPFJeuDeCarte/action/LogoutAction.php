<?php
	require_once("action/CommonAction.php");
	require_once("action/DAO/UserDAO.php");

	class LogoutAction extends CommonAction {
		
		public function __construct() {
			parent::__construct(CommonAction::$VISIBILITY_MEMBER);
		}

		protected function executeAction() {

            if(!empty($_SESSION["key"])) {
                // $_SESSION["key"] = $key;
				$data = [];
				$data["key"] = $_SESSION["key"];

                $result = parent::callAPI("signout", $data);
				var_dump($result);

				var_dump($result);
				session_destroy();
				session_start();
				exit;
				
				return[];
            }

			//return compact("hasConnectionError");
		}
	}