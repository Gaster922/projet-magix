<?php
    require_once("action/DAO/Connection.php");
    
    class UserDAO {

        public static function authenticate($username, $password) {
            $user = null;

            $connection = Connection::getConnection();

            $statement = $connection->prepare("SELECT * FROM users WHERE username = ?");
            $statement->bindParam(1, $username); // 1 = 1er ?

            $statement->execute();

            //$result = $statement->fetchAll(); // Retourne un tableau de tous les résultats
            //$result = $statement->fetch(); // Amène un résultat de la BD à PHP dans $result (1ière ligne)

            if ($result = $statement->fetch()) {
                if (password_verify($password, $result["password"])) {
                    $user = [
                        "username" => $username,
                        "first_name" => $result["first_name"],
                        "visibility" => $result["visibility"],
                    ];
                }
            }

            return $user;
        }

        public static function register($firstName, $lastName, $username, $password) {
            $connection = Connection::getConnection();

            $statement = $connection->prepare("INSERT INTO users (first_name, ...) VALUES (?, ?...)");
            $statement->bindParam(1, $firstName); // 1 = 1er ?
            $statement->bindParam(2, $lastName);
        }
    }
    