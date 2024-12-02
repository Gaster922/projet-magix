<?php
    require_once("action/CommonAction.php");
    require_once("action/DAO/AnswerDAO.php");


    class HistoriqueAction extends CommonAction {

        public function __construct() {
            parent::__construct(CommonAction::$VISIBILITY_ADMINISRTATOR);
        }

        protected function executeAction() {
            
            $username["name"] = $_SESSION["username"];
            $ennemy["ennemy"] = $_POST["ennemy"];

            if($_POST["type"] == "LAST_GAME_WON"){
                $type["type"] = "Gagner";
            }else{
                $type["type"] = "Perdu";
            }

            if($username && $ennemy && $type){
                AnswerDAO::setHistorique($username, $ennemy, $type);
            }



            

            return[];
        }
    }