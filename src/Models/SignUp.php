<?php

namespace Models;

class SignUp
{
    public \PDO $sql;

    public function __construct(Db $db)
    {
        $this->sql = $db->getDb();
    }

    // Insert a la taula
    public function createUser($nom, $cognoms, $username, $email, $passwordSegura, $avatar): bool
    {
        $stm = $this->sql->prepare('INSERT INTO usuari (nom, cognoms, nomUsuari, correu, contrasenya, avatar)
        VALUES (:nom, :cognoms, :nomUsuari, :correu, :contrasenya, :avatar)');
        $result = false;
        try {
            $result = $stm->execute([
                ':nom' => $nom,
                ':cognoms' => $cognoms,
                ':nomUsuari' => $username,
                ':correu' => $email,
                ':contrasenya' => $passwordSegura,
                ':avatar' => $avatar
            ]);
        } catch (\PDOException $e) {
            echo "Error";
        }
        return $result;
    }
}
