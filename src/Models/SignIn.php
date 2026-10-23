<?php

namespace Models;

class SignIn
{
    public \PDO $sql;

    public function __construct(Db $db)
    {
        $this->sql = $db->getDb();
    }

    public function validationUser($userInput, $password)
    {
        $query = "SELECT * FROM usuari WHERE correu = :input OR nomUsuari = :input";
        $stm = $this->sql->prepare($query);
        $stm->execute([':input' => $userInput]);

        $user = $stm->fetch(\PDO::FETCH_ASSOC);

        if ($user) {

            if (password_verify($password, $user['contrasenya'])) {
                return $user;
            }
        }
        return false;
    }
}