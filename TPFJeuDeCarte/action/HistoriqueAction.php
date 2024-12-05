<?php
    require_once("action/CommonAction.php");
    require_once("action/DAO/AnswerDAO.php");


    class HistoriqueAction extends CommonAction {

        public function __construct() {
            parent::__construct(CommonAction::$VISIBILITY_MEMBER);
        }

        protected function executeAction() {
            
            $username = $_SESSION["username"] /*localStorage.getItem('username');*/;
            $ennemy = $_POST["ennemy"];

            if($_POST["type"] == "LAST_GAME_WON"){
                $type = "Gagner";
            }else{
                $type = "Perdu";
            }

            if($username != null && $ennemy != null && $type != null){
                AnswerDAO::setHistorique($username, $ennemy, $type);
            }

            return ["status" => "success"];
        
        }
    }