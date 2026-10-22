<?php
class SignUp{
    private $db;

    // El constructor fa la connexió a la base de dades

    public function __construct($config){
        $this->db = new PDO(
            $config["db"]["dsn"],
            $config["db"]["user"],
            $config["db"]["password"]
        );
    }

    // Mètode per fer insert a la taula
    public function createUser($nom, $cognoms, $username, $email, $passwordSegura, $avatar){
        $sql = "INSERT INTO usuari (nom, cognoms, nomUsuari, correu, contrasenya, avatar)
        VALUES (:nom, :cognoms, :nomUsuari, :correu, :contrasenya, :avatar)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':nom' => $nom,
            ':cognoms' => $cognoms,
            ':nomUsuari' => $username,
            ':correu' => $email,
            ':contrasenya' => $passwordSegura,
            ':avatar' => $avatar
        ]);
    }
}