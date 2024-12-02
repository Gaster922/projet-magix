<?php
    require_once("action/CommonAction.php");

    class AjaxGameAction extends CommonAction {

        public function __construct() {
            parent::__construct(CommonAction::$VISIBILITY_ADMINISRTATOR);
        }

        protected function executeAction() {
            
            $data = [];
            $data["key"] = $_SESSION["key"];
            

            
            $result = parent::callAPI("games/state", $data);


            return compact("result");
        }
    }