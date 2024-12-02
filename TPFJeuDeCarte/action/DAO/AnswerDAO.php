<?php
    require_once("action/DAO/Connection.php");
    
    class AnswerDAO {

        public static function setHistorique($username, $ennemy, $types) {
            $connection = Connection::getConnection();

            $statement = $connection->prepare("INSERT INTO historique(username, ennemy, types) VALUES (?, ?, ?)");

            $statement->bindParam(1, $username); 
            $statement->bindParam(2, $ennemy);
            $statement->bindParam(3, $types); 


            $statement->execute();
        }

        public static function getHistorique() {
            $answer = null;

            $connection = Connection::getConnection();

            $statement = $connection->prepare("SELECT * FROM Historique");

            $statement->execute();

            return $statement->fetchAll();
        }
    }
    