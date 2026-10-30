<?php

namespace Models;

/**
 * Model d'Inici de Sessió (SignIn).
 * S'encarrega de validar les credencials de l'usuari contra la base de dades
 * per permetre-li l'accés a la seva conta.
 */
class SignIn
{
    public \PDO $sql;

    /**
     * Constructor: rep la connexió a la base de dades i la guarda.
     */
    public function __construct(Db $db)
    {
        $this->sql = $db->getDb();
    }

    /**
     * Valida si un usuari existeix i si la contrasenya és correcta.
     * Rep el que ha escrit l'usuari ($userInput, que pot ser el correu o el nom d'usuari)
     * i la contrasenya en text pla ($password).
     */
    public function validationUser($userInput, $password)
    {
        // Busquem l'usuari a la base de dades pel correu o pel nom d'usuari
        $query = "SELECT * FROM usuari WHERE correu = :input OR nomUsuari = :input";
        $stm = $this->sql->prepare($query);
        $stm->execute([':input' => $userInput]);

        // Recuperem la fila de l'usuari (si existeix)
        $user = $stm->fetch(\PDO::FETCH_ASSOC);

        // Si l'usuari existeix a la base de dades...
        if ($user) {
            // Comprovem si la contrasenya introduïda coincideix amb el hash desat a la BD
            if (password_verify($password, $user['contrasenya'])) {
                // Si és correcta, retornem les dades de l'usuari perquè el controlador les guardi a la sessió
                return $user;
            }
        }
        
        // Si l'usuari no existeix o la contrasenya és incorrecta, retornem false
        return false;
    }
}