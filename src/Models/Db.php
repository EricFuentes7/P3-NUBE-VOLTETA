<?php

namespace Models;

/**
 * Model de la Base de Dades (Db).
 * S'encarrega de crear la connexió amb el servidor MySQL a través de PDO
 * i de proporcionar-la a la resta de models que la necessitin.
 */
class Db {

    // Variable que guardarà l'objecte de la connexió PDO
    private \PDO $db;

    /**
     * Constructor: fa la connexió a la base de dades.
     * Li passem les dades d'accés (usuari, contrasenya, nom de la BD, etc.).
     */
    public function __construct($user, $password, $dbName, $host = '127.0.0.1', $port = 3306)
    {
        // Creem el DSN (Data Source Name), que és la cadena de text que diu a PDO
        // a quin motor connectar-se, a quin host, port i base de dades.
        $dsn = "mysql:dbname=$dbName;host=$host;port=$port";
        
        // Intentem fer la connexió
        try {
            $this->db = new \PDO($dsn, $user, $password);
        } catch (\PDOException $e) {
            // Si la connexió falla, mostrem el DSN i parem l'execució amb un missatge d'error
            echo $dsn;
            die('Ha fallat la connexió: ' . $e->getMessage());
        }
    }

    /**
     * Retorna l'objecte de la connexió PDO perquè els altres models
     * (com Bicycles, Cancellation, SignIn, etc.) el puguin fer servir.
     */
    public function getDb() : \PDO
    {
        return $this->db;
    }
}