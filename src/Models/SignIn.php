<?php

class SignIn {
    private $db;

    public function __construct($config) {
        $this->db = new PDO(
            $config["db"]["dsn"], 
            $config["db"]["user"], 
            $config["db"]["password"]
        );
    }

    public function validationUser($userInput, $password) {
        $sql = "SELECT * FROM usuari WHERE correu = :input OR nomUsuari = :input";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':input' => $userInput]);
        
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            
            if (password_verify($password, $user['contrasenya'])) {
                return $user;
            }
        }
        return false;
    }
}