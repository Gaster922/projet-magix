<?php
    require_once("action/DAO/Connection.php");
    
    class AnswerDAO {

        public static function setHistorique($username, $ennemy, $types){
            $connection = Connection::getConnection();

            $statement = $connection->prepare("INSERT INTO historique(nom_joueur, nom_ennemi, resultat) VALUES (?, ?, ?)");

            $statement->bindParam(1, $username); 
            $statement->bindParam(2, $ennemy);
            $statement->bindParam(3, $types); 


            $statement->execute();
        }

        public static function getHistorique($username) {
            $answer = null;

            $connection = Connection::getConnection();

            $statement = $connection->prepare("SELECT * FROM historique WHERE nom_joueur = ?");

            $statement->execute([$username]);

            return $statement->fetchAll();
        }

        public static function getWinRate($username) {
            $answer = null;

            $connection = Connection::getConnection();

            $statement = $connection->prepare("SELECT * FROM historique WHERE nom_joueur = ?");

            $statement->execute([$username]);

            return $statement->fetchAll();
        }
    }
    