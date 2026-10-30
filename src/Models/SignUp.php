<?php

namespace Models;

/**
 * Model de Registre (SignUp).
 * S'encarrega d'inserir un usuari nou a la base de dades quan es registra a la web.
 */
class SignUp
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
     * Crea un usuari nou a la taula `usuari`.
     * Retorna true si s'ha creat correctament, o false si hi ha hagut algun error 
     * (per exemple, si el correu o el nom d'usuari ja existeixen).
     */
    public function createUser($nom, $cognoms, $username, $email, $passwordSegura, $avatar): bool
    {
        // Preparem la consulta SQL per inserir les dades. 
        // La contrasenya ja arriba encriptada (passwordSegura) des del controlador.
        $stm = $this->sql->prepare('INSERT INTO usuari (nom, cognoms, nomUsuari, correu, contrasenya, avatar)
        VALUES (:nom, :cognoms, :nomUsuari, :correu, :contrasenya, :avatar)');
        
        $result = false;
        
        try {
            // Executem la inserció amb els paràmetres de seguretat
            $result = $stm->execute([
                ':nom' => $nom,
                ':cognoms' => $cognoms,
                ':nomUsuari' => $username,
                ':correu' => $email,
                ':contrasenya' => $passwordSegura,
                ':avatar' => $avatar
            ]);
        } catch (\PDOException $e) {
            // Si la base de dades llança un error (per exemple, per duplicitat d'email), el capturem aquí
            echo "Error";
        }
        
        return $result;
    }
}